<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\Incident\IncReportEmail;
use App\Mail\Incident\IncReportUpdateEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Incident\Incident_Active_Audits;
use App\Models\Admin\Incident\Incident_Emp_Details;
use App\Models\Admin\Incident\Masters\Incident_Event_Relate;
use App\Models\Admin\Incident\Masters\Incident_Event_Type;
use App\Models\Admin\Incident\Notification\Incident_Notif_Attachment;
use App\Models\Admin\Incident\Notification\Incident_Notif_Contractor;
use App\Models\Admin\Incident\Notification\Incident_Notif_Person;
use App\Models\Admin\Incident\Notification\Incident_Notification;
use App\Models\Admin\Incident\Notification\Incident_Notification_Status_Master;
use App\Models\Admin\Incident\Notification\Incident_Reviewer_Log;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class IncidentApiController extends Controller
{
    private $inc_notif;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $employee;
    private $event_type;
    private $event_related;
    private $inc_status;
    private $inc_notf_person;
    private $inc_notf_contr;
    private $inc_notf_attach;
    private $inc_emp_details;
    private $inc_active_audit;

    public function __construct()
    {
        $this->inc_notif = new Incident_Notification();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->department = new Department();
        $this->event_type = new Incident_Event_Type();
        $this->employee = new Employee();
        $this->inc_notf_person = new Incident_Notif_Person();
        $this->event_related = new Incident_Event_Relate();
        $this->inc_status = new Incident_Notification_Status_Master();
        $this->inc_notf_contr = new Incident_Notif_Contractor();
        $this->inc_notf_attach = new Incident_Notif_Attachment();
        $this->inc_emp_details = new Incident_Emp_Details();
        $this->inc_active_audit = new Incident_Active_Audits();
    }

    /**
     * Resolve plain numeric IDs directly and fall back to decryptId for Web-encrypted IDs.
     */
    private function resolveId($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $str = trim((string) $value);
        if (is_numeric($str)) {
            return $str;
        }
        $decoded = decryptId($str);
        return ($decoded !== false && $decoded !== null && $decoded !== '') ? (string) $decoded : $str;
    }

    private function statusText($status): string
    {
        return trim(strip_tags((string) getIncRepStatus($status)));
    }

    /**
     * Deliver queued email + mobile push notifications only (no web notifications).
     */
    private function notifyMobileAndEmail(array $userIds, array $emails, array $mobileData, $mailable): void
    {
        $cleanEmails = array_values(array_unique(array_filter(array_map('trim', $emails), fn($e) => $e !== '')));
        if (!empty($cleanEmails)) {
            Mail::to($cleanEmails)->queue($mailable);
        }

        $cleanIds = array_values(array_unique(array_filter(array_map('strval', $userIds), fn($id) => $id !== '')));
        foreach ($cleanIds as $userId) {
            mobilePushNotification($userId, $mobileData);
        }
    }

    private function incidentValidationRules(): array
    {
        return [
            [
                'eventDate'      => 'required',
                'eventTime'      => 'required',
                'cont_company'   => 'required',
                'cont_unit'      => 'required',
                'cont_location'  => 'required',
                'cont_dept'      => 'required',
                'eventType'      => 'required|array|min:1',
                'eventRelatedTo' => 'required|array|min:1',
                'description'    => 'required|string|max:255',
            ],
            [
                'eventDate.required'      => __('incident.event_date_required'),
                'eventTime.required'      => __('incident.event_time_required'),
                'cont_company.required'   => __('incident.company_required'),
                'cont_unit.required'      => __('incident.unit_required'),
                'cont_location.required'  => __('incident.location_required'),
                'cont_dept.required'      => __('incident.department_required'),
                'eventType.required'      => __('incident.event_type_required'),
                'eventRelatedTo.required' => __('incident.event_related_to_required'),
                'description.required'    => __('incident.description_required'),
            ],
        ];
    }

    private function generateUniqueNotifyId(string $prefix): string
    {
        $latest = Incident_Notification::where('incident_notify_id', 'like', "$prefix%")
            ->orderBy('incident_id', 'desc')
            ->value('incident_notify_id');
        if ($latest) {
            $lastNumber = (int) substr($latest, strlen($prefix));
            return $prefix . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }
        return $prefix . '0001';
    }

    private function saveIncidentPhotos(Request $request, int $incidentId, int $userId, bool $isUpdate = false): void
    {
        if (!$request->hasFile('photos')) {
            return;
        }
        $files = $request->file('photos');
        $files = is_array($files) ? $files : [$files];
        $filesIds = (array) $request->input('inc_notify_attach_id', []);
        $destinationPath = public_path('uploads/incident/' . $incidentId . '/');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }

        foreach ($files as $index => $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }
            $fileExt = $file->getClientOriginalExtension();
            $fileSize = $file->getSize();
            $fileMime = $file->getMimeType();
            $fileOrg = $file->getClientOriginalName();
            $fileName = Str::uuid()->toString() . '.' . $fileExt;
            $filePath = 'uploads/incident/' . $incidentId . '/' . $fileName;

            $file->move($destinationPath, $fileName);

            $fileData = [
                'inc_notify_id'     => $incidentId,
                'file_name'         => $fileName,
                'file_path'         => $filePath,
                'file_ext'          => $fileExt,
                'file_size'         => $fileSize,
                'file_type'         => $fileMime,
                'file_org_filename' => $fileOrg,
            ];

            $existingAttachId = $filesIds[$index] ?? null;
            if ($isUpdate && !empty($existingAttachId)) {
                $fileData['updated_by'] = $userId;
                $this->inc_notf_attach->where('inc_notify_attach_id', $existingAttachId)->update($fileData);
            } else {
                $fileData['created_by'] = $userId;
                $this->inc_notf_attach->create($fileData);
            }
        }
    }

    private function savePersonsAndContractors(Request $request, int $incidentId, string $notifyId, int $userId, int $reporterId, string $reporterName, bool $isUpdate = false): void
    {
        foreach ((array) $request->input('personDatas', []) as $person) {
            if (empty($person['perEmployeeId'])) {
                continue;
            }
            $result = [
                'emp_name'           => $person['perEmployeeName'] ?? null,
                'emp_id'             => $person['perEmployeeId'],
                'job_title'          => $person['personJobTitleId'] ?? null,
                'phone'              => $person['personMobile'] ?? null,
                'incident_notify_id' => $incidentId,
            ];

            if ($isUpdate && !empty($person['incident_notify_person_id'])) {
                $result['updated_by'] = $userId;
                $this->inc_notf_person->where('incident_notify_person_id', $person['incident_notify_person_id'])->update($result);
                $process = 'Update';
            } else {
                $result['created_by'] = $userId;
                $this->inc_notf_person->create($result);
                $process = 'Insert';
            }

            $this->inc_active_audit->create([
                'user_id'                    => $reporterId,
                'incident_notify_id_decrypt' => $isUpdate ? $incidentId : encrypt($notifyId),
                'id'                         => $reporterName,
                'incident_notify_id'         => $isUpdate ? encrypt($notifyId) : $incidentId,
                'module'                     => 'Incident Reporting',
                'process'                    => $process,
                'value'                      => "Incident/Accident Investigation {$process}: " . serialize($result),
                'created_by'                 => $userId,
            ]);
        }

        foreach ((array) $request->input('personconDatas', []) as $data) {
            if (!is_array($data) || empty(array_filter($data))) {
                continue;
            }
            $contractorData = [
                'con_name'           => $data['con_name'] ?? null,
                'job_title'          => $data['DESIGNATION_NAME'] ?? null,
                'phone'              => $data['personMobile'] ?? null,
                'remark'             => $data['remarks'] ?? null,
                'incident_notify_id' => $incidentId,
            ];

            if ($isUpdate && !empty($data['incident_notify_person_id'])) {
                $contractorData['updated_by'] = $userId;
                $this->inc_notf_contr->where('incident_notify_person_id', $data['incident_notify_person_id'])->update($contractorData);
            } else {
                $contractorData['created_by'] = $userId;
                $this->inc_notf_contr->create($contractorData);
            }
        }
    }

    public function addIncident()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $companyList = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList = $this->location->select('id', 'location_name', 'company_id')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name', 'company_id', 'location_id')->where('status', '1')->get();
            $departmentList = $this->department->select('id', 'department_name', 'company_id', 'location_id', 'unit_id')->where('status', '1')->get();
            $user_id = $user->id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $Desig_id = $user->designation_id;
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $event_related = $this->event_related->select('incident_event_id', 'incident_event_name')->where('incident_event_status', '1')->get();
            $event_type = $this->event_type->select('event_type_id', 'event_type_name')->where('event_type_status', '1')->get();
            $employee = $this->employee->emp_with_des();

            return response()->json([
                'status' => true,
                'message' => 'Incident Add Data',
                'data' => [
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                    'departmentList' => $departmentList,
                    'username' => $username,
                    'user_id' => $user_id,
                    'user' => $user,
                    'currentDateTime' => $currentDateTime,
                    'Designation' => $Designation,
                    'Desig_id' => $Desig_id,
                    'event_related' => $event_related,
                    'event_type' => $event_type,
                    'employee' => $employee,
                ],
            ], 200);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
            ], 500);
        }
    }

    public function storeIncident(Request $request)
    {
        DB::beginTransaction();
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            [$rules, $messages] = $this->incidentValidationRules();
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            $companyId = $this->resolveId($request->cont_company);
            $unitId = $this->resolveId($request->cont_unit);
            $locationId = $this->resolveId($request->cont_location);
            $deptId = $this->resolveId($request->cont_dept);

            $reporterId = (int) ($request->obs_reporter_id ?: $user->id);
            $reporterName = $request->obs_reporter ?: getUsername($reporterId);
            $notifyId = $this->generateUniqueNotifyId('NOI-' . date('Y'));

            $incdata = $this->inc_notif->create([
                'incident_notify_id'       => $notifyId,
                'event_date'               => $request->filled('eventDate') ? date('Y-m-d', strtotime($request->eventDate)) : '0000-00-00',
                'event_time'               => $request->eventTime,
                'company_id'               => $companyId,
                'location_id'              => $unitId,
                'specific_location_id'     => $locationId,
                'dept_id'                  => $deptId,
                'event_related_to_ids'     => is_array($request->eventRelatedTo) ? implode(',', $request->eventRelatedTo) : null,
                'event_type_ids'           => is_array($request->eventType) ? implode(',', $request->eventType) : null,
                'event_desc'               => $request->description,
                'immediate_action_taken'   => $request->immediateAction,
                'equipment_involved'       => $request->equipmentInvolved,
                'police'                   => $request->police_check ?? 'N',
                'police_case_no'           => $request->police_caseno,
                'police_other_info'        => $request->police_otherinifo,
                'hospital'                 => $request->hospital_check ?? 'N',
                'hospital_case_no'         => $request->hospital_caseno,
                'hospital_other_info'      => $request->hospital_otherinifo,
                'other'                    => $request->other_check ?? 'N',
                'other_case_no'            => $request->other_caseno,
                'other_other_info'         => $request->other_otherinifo,
                'event_reported_by'        => $reporterId,
                'event_report_name'        => $reporterName,
                'event_report_designation' => $user->designation_id,
                'ic_passport_no'           => $request->reported_icpassno,
                'phone_no'                 => $request->reported_phoneno,
                'notify_status'            => 'Y',
                'status'                   => '1',
                'ins_app_status'           => '1',
                'prepared_date'            => !empty($request->obs_report_datetime) ? DBdatetimeformat($request->obs_report_datetime) : now(),
                'prepared_by'              => $reporterId,
                'exact_location'           => $request->exactlocation,
                'created_by'               => $user->id,
            ]);

            $this->savePersonsAndContractors(
                $request,
                (int) $incdata->incident_id,
                (string) $incdata->incident_notify_id,
                (int) $user->id,
                $reporterId,
                (string) $reporterName,
                false
            );
            $this->saveIncidentPhotos($request, (int) $incdata->incident_id, (int) $user->id, false);

            if ((int) ($request->action_type ?? 1) !== 0) {
                $details = [
                    'incident_id'          => $incdata->incident_id,
                    'incident_notify_id'   => $incdata->incident_notify_id,
                    'location_id'          => $incdata->location_id,
                    'specific_location_id' => $incdata->specific_location_id,
                    'dept_id'              => $incdata->dept_id,
                    'event_reported_by'    => $incdata->event_reported_by,
                ];
                $heads = getDeptHead($details['dept_id'], ROLE_DEPT_HEAD);
                $headIds = array_map(fn($head) => is_object($head) ? $head->user_id : $head, $heads);
                $headEmails = array_map(fn($head) => is_object($head) ? ($head->email ?? '') : '', $heads);

                $message = __('incident.new_incident_reporting_created');
                $mobileData = [
                    'title'   => $message,
                    'message' => __('incident.new_incident_report_notification', [
                        'user' => getUsername($details['event_reported_by']),
                    ]),
                    'icon'    => asset('assets/images/notifcation.png'),
                    'module'  => 8,
                    'style'   => 'font-size: 1rem;',
                ];

                $this->notifyMobileAndEmail(
                    $headIds,
                    $headEmails,
                    $mobileData,
                    new IncReportEmail($details)
                );
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Incident created successfully',
                'incident_id' => $incdata->incident_id,
                'incident_notify_id' => $incdata->incident_notify_id,
                'data' => $incdata,
            ], 200);
        } catch (\Exception $ex) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
            ], 500);
        }
    }

    public function IncidentList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $userid = $user->id;
            $userRoles = getUserRoleId($userid);
            $userDeptId = $user->department_id;
            $IncidentPermission = INCPERM;

            $query = Incident_Notification::query()
                ->select(
                    MAIN_INS_NOTIF . '.*',
                    DB::raw('CASE WHEN ' . COMP . ".status = '0' THEN NULL ELSE " . COMP . '.company_name END AS company_name'),
                    DB::raw('CASE WHEN ' . UNT . ".status = '0' THEN NULL ELSE " . UNT . '.unit_name END AS unit_name'),
                    DB::raw('CASE WHEN ' . LOC . ".status = '0' THEN NULL ELSE " . LOC . '.location_name END AS location_name'),
                    DB::raw('CASE WHEN ' . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . '.department_name END AS department_name'),
                    DB::raw('(SELECT GROUP_CONCAT(CASE WHEN event_type_status = \'0\' THEN NULL ELSE event_type_name END SEPARATOR \', \') FROM ' . MAS_EVN_TYP . ' WHERE FIND_IN_SET(event_type_id, ' . MAIN_INS_NOTIF . '.event_type_ids)) AS event_type_names')
                )
                ->leftJoin(COMP, MAIN_INS_NOTIF . '.company_id', '=', COMP . '.id')
                ->leftJoin(UNT, MAIN_INS_NOTIF . '.location_id', '=', UNT . '.id')
                ->leftJoin(LOC, MAIN_INS_NOTIF . '.specific_location_id', '=', LOC . '.id')
                ->leftJoin(DEPT, MAIN_INS_NOTIF . '.dept_id', '=', DEPT . '.id');

            // Role-based permission scoping matching Incident_Notification::list()
            if (
                !empty(array_intersect($userRoles, $IncidentPermission['view_supadmin'] ?? [])) ||
                !empty(array_intersect($userRoles, $IncidentPermission['view_ad'] ?? [])) ||
                !empty(array_intersect($userRoles, $IncidentPermission['view_assigner'] ?? [])) ||
                !empty(array_intersect($userRoles, $IncidentPermission['listadd'] ?? []))
            ) {
                $query->where(MAIN_INS_NOTIF . '.status', '1');
            } elseif (!empty(array_intersect($userRoles, $IncidentPermission['dept_head'] ?? []))) {
                $query->where(MAIN_INS_NOTIF . '.status', '1')
                    ->where(MAIN_INS_NOTIF . '.dept_id', $userDeptId);
            } elseif (
                !empty(array_intersect($userRoles, $IncidentPermission['view_filter'] ?? [])) ||
                !empty(array_intersect($userRoles, $IncidentPermission['fix'] ?? []))
            ) {
                $query->where(MAIN_INS_NOTIF . '.status', '1')
                    ->where(MAIN_INS_NOTIF . '.event_reported_by', $userid);
            } else {
                $query->where(MAIN_INS_NOTIF . '.status', '1')
                    ->where(function ($q) use ($userid) {
                        $q->where(MAIN_INS_NOTIF . '.lead_investigator_id', $userid)
                            ->orWhere(MAIN_INS_NOTIF . '.created_by', $userid);
                    });
            }

            // Search (supports both API ?search=... and DataTables ?search[value]=...)
            $searchVal = is_array($request->search) ? ($request->search['value'] ?? '') : ($request->search ?? '');
            if ($searchVal !== '') {
                $query->where(function ($q) use ($searchVal) {
                    $q->orWhere(MAIN_INS_NOTIF . '.incident_notify_id', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(COMP . '.company_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(LOC . '.location_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $searchVal . '%');
                });
            }

            // Filters (plain numeric or encrypted IDs)
            $compFilter = $request->cont_company ?: ($request->company_id ?: $request->dashboard_comp);
            if (!empty($compFilter)) {
                $query->where(MAIN_INS_NOTIF . '.company_id', $this->resolveId($compFilter));
            }
            $unitFilter = $request->cont_unit ?: ($request->unit_id ?: $request->dashboard_unit);
            if (!empty($unitFilter)) {
                $query->where(MAIN_INS_NOTIF . '.location_id', $this->resolveId($unitFilter));
            }
            $locFilter = $request->cont_location ?: ($request->location_id ?: $request->dashboard_loc);
            if (!empty($locFilter)) {
                $query->where(MAIN_INS_NOTIF . '.specific_location_id', $this->resolveId($locFilter));
            }
            $deptFilter = $request->cont_dept ?: ($request->department_id ?: $request->dashboard_dept);
            if (!empty($deptFilter)) {
                $query->where(MAIN_INS_NOTIF . '.dept_id', $this->resolveId($deptFilter));
            }
            $eventTypeFilter = $request->event_type ?: $request->inc_type;
            if (!empty($eventTypeFilter)) {
                $query->whereRaw('FIND_IN_SET(?, ' . MAIN_INS_NOTIF . '.event_type_ids)', [$this->resolveId($eventTypeFilter)]);
            }
            $statusFilter = ($request->has('inc_app_status') && $request->inc_app_status !== '' && $request->inc_app_status !== null)
                ? $this->resolveId($request->inc_app_status)
                : (($request->has('dashboard_status') && $request->dashboard_status !== '' && $request->dashboard_status !== null)
                    ? $this->resolveId($request->dashboard_status)
                    : null);
            if ($statusFilter !== null && $statusFilter !== '') {
                $query->where(MAIN_INS_NOTIF . '.ins_app_status', $statusFilter);
            }

            $startDateVal = $request->start_date ?: $request->dashboard_start_date;
            if (!empty($startDateVal)) {
                try {
                    $startDate = (strpos($startDateVal, '-') !== false && strlen(explode('-', $startDateVal)[0]) === 2)
                        ? Carbon::createFromFormat('d-m-Y', $startDateVal)->startOfDay()->format('Y-m-d H:i:s')
                        : Carbon::parse($startDateVal)->startOfDay()->format('Y-m-d H:i:s');
                    $query->where(MAIN_INS_NOTIF . '.created_at', '>=', $startDate);
                } catch (\Exception $e) {
                }
            }

            $endDateVal = $request->end_date ?: $request->dashboard_end_date;
            if (!empty($endDateVal)) {
                try {
                    $endDate = (strpos($endDateVal, '-') !== false && strlen(explode('-', $endDateVal)[0]) === 2)
                        ? Carbon::createFromFormat('d-m-Y', $endDateVal)->endOfDay()->format('Y-m-d H:i:s')
                        : Carbon::parse($endDateVal)->endOfDay()->format('Y-m-d H:i:s');
                    $query->where(MAIN_INS_NOTIF . '.created_at', '<=', $endDate);
                } catch (\Exception $e) {
                }
            }

            if ($request->filled('dashboard_month')) {
                $query->whereMonth(MAIN_INS_NOTIF . '.created_at', (int) $request->dashboard_month);
            }

            $totalRecords = $query->count();
            $start = (int) ($request->start ?? 0);
            $length = (int) ($request->length ?? 1000);

            $query->orderBy(MAIN_INS_NOTIF . '.incident_id', 'DESC');
            if ($length !== -1) {
                $query->offset($start)->limit($length);
            }

            $rows = $query->get()->map(function ($row) {
                $row->status_text = $this->statusText($row->ins_app_status);
                $row->event_datetime = (!empty($row->event_date) && !empty($row->event_time))
                    ? Displaydatetimeformat($row->event_date . ' ' . $row->event_time)
                    : null;
                $row->can_edit = in_array((int) $row->ins_app_status, [1, 15], true);
                return $row;
            });

            return response()->json([
                'status' => true,
                'message' => 'Incident List',
                'total_records' => $totalRecords,
                'filter_records' => $totalRecords,
                'count' => count($rows),
                'data' => $rows,
            ], 200);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
                'file' => $ex->getFile(),
            ], 500);
        }
    }

    public function incidentView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $user_type = $user->role;
            $userRoles = getUserRoleId($user->id);
            $DeptHeadRole = ROLE_DEPT_HEAD;
            $IncidentPermission = INCPERM;
            $notif_main_id = $this->resolveId($id);

            $NotificationDetails = Incident_Notification::query()
                ->select(
                    MAIN_INS_NOTIF . '.*',
                    COMP . '.company_name',
                    UNT . '.unit_name',
                    LOC . '.location_name',
                    DEPT . '.department_name',
                    DB::raw('(SELECT GROUP_CONCAT(CASE WHEN event_type_status = \'0\' THEN NULL ELSE event_type_name END SEPARATOR \', \') FROM ' . MAS_EVN_TYP . ' WHERE FIND_IN_SET(event_type_id, ' . MAIN_INS_NOTIF . '.event_type_ids)) AS event_type_names')
                )
                ->leftJoin(COMP, MAIN_INS_NOTIF . '.company_id', '=', COMP . '.id')
                ->leftJoin(UNT, MAIN_INS_NOTIF . '.location_id', '=', UNT . '.id')
                ->leftJoin(LOC, MAIN_INS_NOTIF . '.specific_location_id', '=', LOC . '.id')
                ->leftJoin(DEPT, MAIN_INS_NOTIF . '.dept_id', '=', DEPT . '.id')
                ->where(MAIN_INS_NOTIF . '.incident_id', $notif_main_id)
                ->first();

            if (!$NotificationDetails) {
                return response()->json([
                    'status' => false,
                    'message' => 'Incident not found',
                ], 404);
            }

            $NotificationDetails->status_text = $this->statusText($NotificationDetails->ins_app_status);

            $EmployeeDetails = $this->inc_notf_person->getpersondetails($notif_main_id);
            $ContractorDetails = $this->inc_notf_contr->getcontdetails($notif_main_id);
            $Attachments = $this->inc_notf_attach->getattachments($notif_main_id);
            $employee = $this->employee->emp_with_des($NotificationDetails->company_id);
            $Empdepthead = $this->employee->emp_depthead();
            $Empdetailswithdept = $this->employee->emp_with_dept();
            $NotReqEmpDetails = $this->inc_emp_details->getempdetails($notif_main_id);
            $DeptHead = getDeptHead($NotificationDetails->dept_id, $DeptHeadRole);
            $DeptHeadIds = array_column($DeptHead, 'user_id');
            $ReviewerLogs = Incident_Reviewer_Log::where('incident_id', $notif_main_id)
                ->where('trash', 'NO')
                ->orderBy('id', 'desc')
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Incident View Details',
                'data' => [
                    'NotificationDetails' => $NotificationDetails,
                    'EmployeeDetails' => $EmployeeDetails,
                    'ContractorDetails' => $ContractorDetails,
                    'Attachments' => $Attachments,
                    'employee' => $employee,
                    'Empdepthead' => $Empdepthead,
                    'Empdetailswithdept' => $Empdetailswithdept,
                    'NotReqEmpDetails' => $NotReqEmpDetails,
                    'ReviewerLogs' => $ReviewerLogs,
                    'user_type' => $user_type,
                    'userRoles' => $userRoles,
                    'DeptHeadIds' => $DeptHeadIds,
                    'IncidentPermission' => $IncidentPermission,
                    'user' => $user,
                ],
            ], 200);
        } catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => $error->getMessage(),
                'line' => $error->getLine(),
            ], 500);
        }
    }

    public function deleteIncident(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }
            if (empty($request->id)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Incident ID is required',
                ], 400);
            }

            $id = $this->resolveId($request->id);
            $incident = $this->inc_notif->find($id);
            if (!$incident) {
                return response()->json([
                    'status' => false,
                    'message' => 'Incident not found',
                ], 404);
            }

            $delete = $this->inc_notif->deleterecord($id);
            if ($delete) {
                return response()->json([
                    'status' => true,
                    'message' => 'Incident deleted successfully',
                ], 200);
            }

            return response()->json([
                'status' => false,
                'message' => 'Delete failed',
            ], 500);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
            ], 500);
        }
    }

    public function editIncident($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $incident_id = $this->resolveId($id);
            $inc_nodif_data = $this->inc_notif->find($incident_id);
            if (!$inc_nodif_data) {
                return response()->json([
                    'status' => false,
                    'message' => 'Incident not found',
                ], 404);
            }

            $inc_nodif_data->status_text = $this->statusText($inc_nodif_data->ins_app_status);

            $companyList = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList = $this->location->select('id', 'location_name', 'company_id')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name', 'company_id', 'location_id')->where('status', '1')->get();
            $departmentList = $this->department->select('id', 'department_name', 'company_id', 'location_id', 'unit_id')->where('status', '1')->get();
            $user_id = $user->id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $Desig_id = $user->designation_id;
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $event_related = $this->event_related->select('incident_event_id', 'incident_event_name')->where('incident_event_status', '1')->get();
            $event_type = $this->event_type->select('event_type_id', 'event_type_name')->where('event_type_status', '1')->get();
            $employee = $this->employee->emp_with_des();
            $IncidentPhotos = $this->inc_notf_attach->getIncidentPhotos($incident_id);
            $Incidentemployee = $this->inc_notf_person->getpersondetails($incident_id);
            $Incidentcontractor = $this->inc_notf_contr->getcontdetails($incident_id);

            return response()->json([
                'status' => true,
                'message' => 'Incident Edit Data',
                'data' => [
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                    'departmentList' => $departmentList,
                    'username' => $username,
                    'user_id' => $user_id,
                    'user' => $user,
                    'currentDateTime' => $currentDateTime,
                    'Designation' => $Designation,
                    'Desig_id' => $Desig_id,
                    'event_related' => $event_related,
                    'event_type' => $event_type,
                    'employee' => $employee,
                    'incident_id' => $incident_id,
                    'can_edit' => in_array((int) $inc_nodif_data->ins_app_status, [1, 15], true),
                    'inc_nodif_data' => $inc_nodif_data,
                    'IncidentPhotos' => $IncidentPhotos,
                    'Incidentemployee' => $Incidentemployee,
                    'Incidentcontractor' => $Incidentcontractor,
                ],
            ], 200);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
            ], 500);
        }
    }

    public function updateIncident(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $incident_id = $this->resolveId($id);
            $existing = $this->inc_notif->find($incident_id);
            if (!$existing) {
                return response()->json([
                    'status' => false,
                    'message' => 'Incident not found',
                ], 404);
            }

            if (!in_array((int) $existing->ins_app_status, [1, 15], true)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Incident cannot be edited in its current status.',
                ], 422);
            }

            [$rules, $messages] = $this->incidentValidationRules();
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            $companyId = $this->resolveId($request->cont_company);
            $unitId = $this->resolveId($request->cont_unit);
            $locationId = $this->resolveId($request->cont_location);
            $deptId = $this->resolveId($request->cont_dept);

            $actionType = (int) ($request->action_type ?? 1);
            $reporterId = (int) ($request->obs_reporter_id ?: ($existing->event_reported_by ?: $user->id));
            $reporterName = $request->obs_reporter ?: ($existing->event_report_name ?: getUsername($reporterId));

            $updateData = [
                'event_date'               => $request->filled('eventDate') ? date('Y-m-d', strtotime($request->eventDate)) : '0000-00-00',
                'event_time'               => $request->eventTime,
                'company_id'               => $companyId,
                'location_id'              => $unitId,
                'specific_location_id'     => $locationId,
                'dept_id'                  => $deptId,
                'event_related_to_ids'     => is_array($request->eventRelatedTo) ? implode(',', $request->eventRelatedTo) : null,
                'event_type_ids'           => is_array($request->eventType) ? implode(',', $request->eventType) : null,
                'event_desc'               => $request->description,
                'immediate_action_taken'   => $request->immediateAction,
                'equipment_involved'       => $request->equipmentInvolved,
                'police'                   => $request->police_check ?? 'N',
                'police_case_no'           => $request->police_caseno,
                'police_other_info'        => $request->police_otherinifo,
                'hospital'                 => $request->hospital_check ?? 'N',
                'hospital_case_no'         => $request->hospital_caseno,
                'hospital_other_info'      => $request->hospital_otherinifo,
                'other'                    => $request->other_check ?? 'N',
                'other_case_no'            => $request->other_caseno,
                'other_other_info'         => $request->other_otherinifo,
                'event_reported_by'        => $reporterId,
                'event_report_name'        => $reporterName,
                'event_report_designation' => $user->designation_id,
                'ic_passport_no'           => $request->reported_icpassno,
                'phone_no'                 => $request->reported_phoneno,
                'notify_status'            => 'Y',
                'status'                   => '1',
                'prepared_date'            => !empty($request->obs_report_datetime) ? DBdatetimeformat($request->obs_report_datetime) : ($existing->prepared_date ?: now()),
                'prepared_by'              => $reporterId,
                'exact_location'           => $request->exactlocation,
                'updated_by'               => $user->id,
            ];

            if ((int) $existing->ins_app_status === 15 && $actionType !== 0) {
                $updateData['ins_app_status'] = '1';
                $updateData['incident_type'] = null;
                $updateData['incident_type_selected_by'] = null;
                $updateData['incident_type_selected_at'] = null;
                $updateData['reviewer_status'] = null;
                $updateData['reviewer_id'] = null;
                $updateData['reviewer_remarks'] = null;
                $updateData['reviewed_at'] = null;
            }

            $this->inc_notif->where('incident_id', $incident_id)->update($updateData);
            $incident = $this->inc_notif->find($incident_id);

            $this->savePersonsAndContractors(
                $request,
                (int) $incident->incident_id,
                (string) $incident->incident_notify_id,
                (int) $user->id,
                $reporterId,
                (string) $reporterName,
                true
            );
            $this->saveIncidentPhotos($request, (int) $incident->incident_id, (int) $user->id, true);

            if ($actionType !== 0) {
                $details = [
                    'incident_id'          => $incident->incident_id,
                    'incident_notify_id'   => $incident->incident_notify_id,
                    'location_id'          => $incident->location_id,
                    'specific_location_id' => $incident->specific_location_id,
                    'dept_id'              => $incident->dept_id,
                    'event_reported_by'    => $incident->event_reported_by,
                ];
                $heads = getDeptHead($details['dept_id'], ROLE_DEPT_HEAD);
                $headIds = array_map(fn($head) => is_object($head) ? $head->user_id : $head, $heads);
                $headEmails = array_map(fn($head) => is_object($head) ? ($head->email ?? '') : '', $heads);

                $message = __('incident.incident_reporting_updated');
                $mobileData = [
                    'title'   => $message,
                    'message' => __('incident.incident_report_updated_notification', [
                        'user' => getUsername($details['event_reported_by']),
                    ]),
                    'icon'    => asset('assets/images/notifcation.png'),
                    'module'  => 8,
                    'style'   => 'font-size: 1rem;',
                ];

                $this->notifyMobileAndEmail(
                    $headIds,
                    $headEmails,
                    $mobileData,
                    new IncReportUpdateEmail($details)
                );
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Incident Report updated successfully',
                'incident_id' => $incident->incident_id,
                'data' => $incident,
            ], 200);
        } catch (\Exception $ex) {
            DB::rollBack();
            Log::error('Error in IncidentReport: ' . $ex->getMessage());
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
            ], 500);
        }
    }
}
