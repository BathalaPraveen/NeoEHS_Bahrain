<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\Audit\AuditAtarEmail;
use App\Mail\Audit\AuditPlanStoreEmail;
use App\Mail\Audit\AuditPlanUpdateEmail;
use App\Mail\Audit\AuditReportReviewerEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Audit\Audit_CA_Model;
use App\Models\Audit\Audit_Plan_Model;
use App\Models\Audit\Audit_Status;
use App\Models\Audit\Audit_report\Audit_Approval_Log;
use App\Models\Audit\Audit_report\Audit_Other_Details;
use App\Models\Audit\Audit_report\Audit_Report_Escalation_log;
use App\Models\Audit\Audit_report\Audit_Report_Model;
use App\Models\Audit\Audit_type_model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuditApiController extends Controller
{
    private $audit_plan;
    private $audit_report;
    private $audit_type;
    private $StatusMain;
    private $company;
    private $location;
    private $department;
    private $unit;
    private $EmployeeType;
    private $employee;
    private $atar_other;
    private $atar;
    private $auditapproval_log;
    private $auditescalation_log;

    public function __construct()
    {
        $this->audit_plan = new Audit_Plan_Model();
        $this->audit_report = new Audit_Report_Model();
        $this->audit_type = new Audit_type_model();
        $this->StatusMain = new Audit_Status();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->department = new Department();
        $this->EmployeeType = new EmployeeType();
        $this->employee = new Employee();
        $this->atar_other = new Audit_Other_Details();
        $this->atar = new Audit_CA_Model();
        $this->auditapproval_log = new Audit_Approval_Log();
        $this->auditescalation_log = new Audit_Report_Escalation_log();
    }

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

    private function planStatusText($status): string
    {
        return trim(strip_tags((string) getAuditPlanStatus($status)));
    }

    private function reportStatusText($status): string
    {
        return trim(strip_tags((string) getAuditReportStatus($status)));
    }

    /**
     * Send queued email + mobile push notification only (no web notificationSave).
     */
    private function notifyMobileAndEmail($userIds, array $mobileData, $mailable = null): void
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('strval', (array) $userIds), fn($v) => trim($v) !== '')));
        if (empty($cleanIds)) {
            return;
        }

        if ($mailable !== null) {
            $emails = array_values(array_unique(array_filter((array) getMultiUseremail($cleanIds))));
            if (!empty($emails)) {
                Mail::to($emails)->queue($mailable);
            }
        }

        foreach ($cleanIds as $uid) {
            mobilePushNotification($uid, $mobileData);
        }
    }

    private function reportMailDetails(int $planId): ?array
    {
        $row = DB::table(AUD_PLAN)
            ->leftJoin(AUD_MAIN_FLOW, AUD_PLAN . '.audit_fk_id', '=', AUD_MAIN_FLOW . '.audit_auto_id')
            ->where(AUD_PLAN . '.audit_plan_auto_id', $planId)
            ->select(
                AUD_PLAN . '.audit_plan_auto_id',
                AUD_PLAN . '.audit_plan_app_status',
                AUD_PLAN . '.audit_dept_id',
                AUD_PLAN . '.auditor',
                AUD_PLAN . '.auditee',
                AUD_PLAN . '.report_form_submited_by',
                AUD_MAIN_FLOW . '.audit_id',
                AUD_MAIN_FLOW . '.audit_com_id',
                AUD_MAIN_FLOW . '.audit_loc_id',
                AUD_MAIN_FLOW . '.audit_spec_loc_id'
            )
            ->first();

        if (!$row) {
            return null;
        }

        return [
            'plan_id'      => $row->audit_plan_auto_id,
            'ref_no'       => 'AUDIT-REF-' . str_pad($row->audit_plan_auto_id, 5, '0', STR_PAD_LEFT),
            'audit_id'     => $row->audit_id,
            'comp_id'      => $row->audit_com_id,
            'unit_id'      => $row->audit_loc_id,
            'loc_id'       => $row->audit_spec_loc_id,
            'dept_id'      => $row->audit_dept_id,
            'auditor'      => $row->auditor,
            'auditee'      => $row->auditee,
            'submitted_by' => $row->report_form_submited_by,
            'status_label' => $this->reportStatusText($row->audit_plan_app_status),
        ];
    }

    private function saveCaAndOtherDetails(Request $request, int $auditFkId, int $planId, $user, bool $isUpdate): array
    {
        $capa = (array) $request->input('corrective_preventive', []);
        $audReport = $request->input('action_type');
        $reqCa = (string) $request->input('checkaccOptin', '2');
        $filesGroup = $request->file('corrective_preventive');
        $uploadData = [];
        $destinationPath = storage_path('app/public/audit/capa');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }

        if (is_array($filesGroup)) {
            foreach ($filesGroup as $index => $group) {
                if (isset($group['image']) && $group['image'] && $group['image']->isValid()) {
                    $file = $group['image'];
                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $file->move($destinationPath, $fileName);
                    $uploadData[$index] = 'storage/audit/capa/' . $fileName;
                }
            }
        }

        $caIds = [];
        $normalizedActionItems = [];
        foreach ($capa as $index => $cval) {
            $desc = $cval['desc'] ?? ($cval['nc_description'] ?? '');
            $actionBy = !empty($cval['action_by']) ? $this->resolveId($cval['action_by']) : null;
            $cval['desc'] = $desc;
            $cval['action_by'] = $actionBy;
            $normalizedActionItems[$index] = $cval;

            if ($desc === '' || empty($actionBy)) {
                continue;
            }

            $targetDate = !empty($cval['target_date']) ? DBdateformat($cval['target_date']) : null;
            if ($isUpdate) {
                $ncId = $cval['nc_id'] ?? null;
                $caData = [
                    'audit_plan_id'      => $auditFkId,
                    'audit_plan_loc_id'  => $planId,
                    'nc_image'           => $uploadData[$index] ?? null,
                    'nc_type'            => $cval['non_con'] ?? ($cval['nc_type'] ?? ''),
                    'nc_description'     => $desc,
                    'action_by'          => $actionBy,
                    'send_atar'          => $cval['send_atar'] ?? '',
                    'target_date'        => $targetDate,
                    'nc_draft_status'    => $audReport,
                    'nc_created_by'      => $user->id,
                    'nc_created_role_by' => $user->role,
                    'nc_status'          => $reqCa === '2' ? '0' : '1',
                    'updated_by'         => $user->id,
                ];
                if (!empty($ncId)) {
                    $filtered = array_filter($caData, fn($v) => !is_null($v));
                    $this->atar->where('nc_id', $ncId)->update($filtered);
                    $caIds[$index] = $ncId;
                } else {
                    $caData['ca_reference_no'] = 'CA-' . strtoupper(uniqid());
                    $caData['created_by'] = $user->id;
                    $created = $this->atar->create($caData);
                    $caIds[$index] = $created->nc_id;
                }
            } else {
                if ($reqCa == '1') {
                    $created = $this->atar->create([
                        'ca_reference_no'    => 'CA-' . strtoupper(uniqid()),
                        'audit_plan_id'      => $auditFkId,
                        'audit_plan_loc_id'  => $planId,
                        'nc_image'           => $uploadData[$index] ?? null,
                        'nc_type'            => $cval['non_con'] ?? ($cval['nc_type'] ?? ''),
                        'nc_description'     => $desc,
                        'action_by'          => $actionBy,
                        'send_atar'          => $cval['send_atar'] ?? '',
                        'target_date'        => $targetDate ?? '',
                        'nc_draft_status'    => $audReport,
                        'nc_created_by'      => $user->id,
                        'nc_created_role_by' => $user->role,
                        'nc_status'          => $reqCa === '2' ? '0' : '1',
                        'created_by'         => $user->id,
                    ]);
                    $caIds[$index] = $created->nc_id;
                }
            }
        }

        // Save/Update Recommendation ('imp') and Follow-up ('follow')
        $groups = [
            1 => (array) $request->input('imp', []),
            2 => (array) $request->input('follow', []),
        ];
        foreach ($groups as $detailsType => $items) {
            foreach ($items as $item) {
                $description = trim((string) ($item['desc'] ?? ''));
                if ($description === '') {
                    continue;
                }
                $rawActionBy = $detailsType === 1
                    ? ($item['imp_action_by'] ?? null)
                    : ($item['follow_action_by'] ?? null);
                $resolvedActionBy = !empty($rawActionBy) ? (int) $this->resolveId($rawActionBy) : null;

                $otherId = null;
                if ($isUpdate) {
                    $rawId = $detailsType === 1
                        ? ($item['nc_oth_details_id'] ?? null)
                        : ($item['nc_folow_details_id'] ?? null);
                    $otherId = !empty($rawId) ? $this->resolveId($rawId) : null;
                }

                $otherData = [
                    'audit_plan_id'              => $auditFkId,
                    'audit_plan_loc_id'          => $planId,
                    'nc_details_type'            => $detailsType,
                    'nc_details_desc'            => $description,
                    'action_by'                  => $resolvedActionBy,
                    'nc_details_created_by'      => $user->id,
                    'nc_details_created_by_role' => $user->role,
                ];

                if ($isUpdate && !empty($otherId)) {
                    $otherData['updated_by'] = $user->id;
                    $this->atar_other->where('nc_oth_details_id', $otherId)->update(array_filter($otherData, fn($v) => !is_null($v)));
                } else {
                    $otherData['created_by'] = $user->id;
                    $this->atar_other->create($otherData);
                }
            }
        }

        // Upload overall images (supports single file or array)
        $uploadedPaths = [];
        if ($request->hasFile('imgUpload_inj')) {
            $uploadedFiles = $request->file('imgUpload_inj');
            $uploadedFiles = is_array($uploadedFiles) ? $uploadedFiles : [$uploadedFiles];
            foreach ($uploadedFiles as $file) {
                if ($file && $file->isValid()) {
                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $file->move($destinationPath, $fileName);
                    $uploadedPaths[] = ($isUpdate ? 'storage/audit/capa/' : 'storage/app/public/audit/capa/') . $fileName;
                }
            }
        }

        $allPaths = $isUpdate
            ? array_merge((array) $request->input('imgup_inj', []), $uploadedPaths)
            : $uploadedPaths;

        return [$caIds, $normalizedActionItems, implode(',', $allPaths)];
    }

    public function addAudit()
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
            $employeetype = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $employee = $this->employee->getEmployeesByRole();
            $audit_types = $this->audit_type->select('audit_id', 'audit_type')->where('audit_type_status', '1')->get();
            $user_id = $user->id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('d-m-Y H:i:s');

            return response()->json([
                'status' => true,
                'message' => 'Audit Add Data',
                'data' => [
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                    'departmentList' => $departmentList,
                    'employeetype' => $employeetype,
                    'username' => $username,
                    'user_id' => $user_id,
                    'user' => $user,
                    'currentDateTime' => $currentDateTime,
                    'Designation' => $Designation,
                    'audit_types' => $audit_types,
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

    public function storeAudit(Request $request)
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

            $rules = [
                'cont_company'  => 'required',
                'cont_unit'     => 'required',
                'cont_location' => 'required',
            ];
            $messages = [
                'cont_company.required'  => __('audit.select_company_required'),
                'cont_unit.required'     => __('audit.select_unit_required'),
                'cont_location.required' => __('audit.select_location_required'),
            ];
            if ((int) $request->input('action_type') !== 0) {
                $rules = array_merge($rules, [
                    'audit_type'                => 'required',
                    'standards'                 => 'required',
                    'auditplans.0.department'   => 'required',
                    'auditplans.0.start_date'   => 'required|date',
                    'auditplans.0.end_date'     => ['required', 'date', 'after:auditplans.0.start_date'],
                    'auditplans.0.auditor'      => 'required|array|min:1',
                    'auditplans.0.lead_auditor' => 'required',
                    'auditplans.0.auditee'      => 'required|array|min:1',
                    'auditplans.0.lead_auditee' => 'required',
                ]);
            }

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            $lastId = $this->audit_plan->max('audit_auto_id');
            $uniqueAuditId = 'AUD-' . str_pad($lastId ? $lastId + 1 : 1, 4, '0', STR_PAD_LEFT);
            $actionType = (string) ($request->action_type ?? '1');

            $created = $this->audit_plan->create([
                'audit_id'               => $uniqueAuditId,
                'audit_reporter_id'      => $request->obs_reporter_id ?: $user->id,
                'audit_reporter_type_id' => $request->obs_reporter_role_id ?: $user->role,
                'audit_reporter_desg_id' => $request->user_desgination_id ?: $user->designation_id,
                'audit_report_datetime'  => !empty($request->obs_report_datetime) ? DBdatetimeformat($request->obs_report_datetime) : now(),
                'audit_com_id'           => $this->resolveId($request->cont_company),
                'audit_loc_id'           => $this->resolveId($request->cont_unit),
                'audit_spec_loc_id'      => $this->resolveId($request->cont_location),
                'audit_type'             => $this->resolveId($request->audit_type),
                'scope'                  => $request->scope,
                'objective'              => $request->objective,
                'standards'              => $request->standards,
                'criteria'               => $request->criteria,
                'audit_app_status'       => $actionType,
                'created_by'             => $user->id,
            ]);

            $lastReport = null;
            foreach ((array) $request->input('auditplans', []) as $plan) {
                $auditor = isset($plan['auditor']) ? implode(',', (array) $plan['auditor']) : null;
                $auditee = isset($plan['auditee']) ? implode(',', (array) $plan['auditee']) : null;
                $lastReport = $this->audit_report->create([
                    'audit_plan_id'         => $created->audit_id,
                    'audit_fk_id'           => $created->audit_auto_id,
                    'audit_dept_id'         => isset($plan['department']) ? $this->resolveId($plan['department']) : null,
                    'start_date'            => $plan['start_date'] ?? null,
                    'end_date'              => $plan['end_date'] ?? null,
                    'time'                  => $plan['time'] ?? null,
                    'auditor'               => $auditor,
                    'auditee'               => $auditee,
                    'lead_auditor'          => $plan['lead_auditor'] ?? null,
                    'lead_auditee'          => $plan['lead_auditee'] ?? null,
                    'comments'              => $plan['comment'] ?? null,
                    'audit_plan_app_status' => $actionType,
                    'created_by'            => $user->id,
                ]);
            }

            if ((int) $actionType !== 0 && $lastReport) {
                $auditreportdata = $this->audit_report->auditopedata($created->audit_auto_id);
                foreach ($auditreportdata as $report) {
                    $item = [
                        'audit_plan_id'          => $report->audit_plan_id,
                        'audit_fk_id'            => $report->audit_fk_id,
                        'audit_plan_auto_id'     => $report->audit_plan_auto_id,
                        'audit_dept_id'          => $report->audit_dept_id,
                        'start_date'             => $report->start_date,
                        'end_date'               => $report->end_date,
                        'time'                   => $report->time,
                        'audit_com_id'           => $created->audit_com_id,
                        'audit_spec_loc_id'      => $created->audit_spec_loc_id,
                        'audit_loc_id'           => $created->audit_loc_id,
                        'audit_reporter_id'      => $created->audit_reporter_id,
                        'audit_reporter_desg_id' => $created->audit_reporter_desg_id,
                    ];

                    $heads = getDeptHead($item['audit_dept_id'], ROLE_DEPT_HEAD);
                    $headIds = array_map(fn($head) => is_object($head) ? $head->user_id : $head, $heads);
                    $message = __('audit.audit_plan_waiting_approval_notif');
                    $mobileData = [
                        'title'   => $message,
                        'message' => $item['audit_plan_id'] . ' ' . __('audit.plan_created_from_dept') . ' ' .
                            getDepartment($item['audit_dept_id']) . ' ' . __('audit.plan_start_date_label') . ' ' .
                            Displaydateformat($item['start_date']) . ' ' . __('audit.plan_end_date_label') . ' ' . Displaydateformat($item['end_date']),
                        'icon'    => asset('assets/images/notifcation.png'),
                        'module'  => 1,
                        'style'   => 'font-size: 1rem;',
                    ];

                    $this->notifyMobileAndEmail($headIds, $mobileData, new AuditPlanStoreEmail($item));
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Audit Plan created successfully',
                'data' => [
                    'audit_auto_id'          => $created->audit_auto_id,
                    'audit_id'               => $created->audit_id,
                    'audit_com_id'           => $created->audit_com_id,
                    'audit_spec_loc_id'      => $created->audit_spec_loc_id,
                    'audit_loc_id'           => $created->audit_loc_id,
                    'audit_reporter_id'      => $created->audit_reporter_id,
                    'audit_reporter_desg_id' => $created->audit_reporter_desg_id,
                ],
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

    public function AuditList(Request $request)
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
            $AuditPermission = AUDITPERM;

            $query = Audit_Plan_Model::query()
                ->select(
                    AUD_MAIN_FLOW . '.*',
                    DB::raw('CASE WHEN ' . COMP . ".status = '0' THEN NULL ELSE " . COMP . '.company_name END AS company_name'),
                    DB::raw('CASE WHEN ' . UNT . ".status = '0' THEN NULL ELSE " . UNT . '.unit_name END AS unit_name'),
                    DB::raw('CASE WHEN ' . LOC . ".status = '0' THEN NULL ELSE " . LOC . '.location_name END AS location_name'),
                    DB::raw('CASE WHEN ' . MAS_AUD_TYP . ".audit_type_status = '0' THEN NULL ELSE " . MAS_AUD_TYP . '.audit_type END AS audit_type_name')
                )
                ->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id')
                ->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id')
                ->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id')
                ->leftJoin(MAS_AUD_TYP, AUD_MAIN_FLOW . '.audit_type', '=', MAS_AUD_TYP . '.audit_id')
                ->leftJoin(AUD_PLAN, AUD_MAIN_FLOW . '.audit_auto_id', '=', AUD_PLAN . '.audit_fk_id')
                ->distinct();

            if (
                !empty(array_intersect($userRoles, $AuditPermission['view_supadmin'] ?? [])) ||
                !empty(array_intersect($userRoles, $AuditPermission['view_ad'] ?? [])) ||
                !empty(array_intersect($userRoles, $AuditPermission['listadd'] ?? []))
            ) {
                $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1');
            } elseif (!empty(array_intersect($userRoles, $AuditPermission['view_assigner'] ?? []))) {
                $query->where(AUD_PLAN . '.status', '1')
                    ->where(function ($q) use ($userid) {
                        $q->orWhere(AUD_PLAN . '.lead_auditee', $userid)
                            ->orWhere(AUD_PLAN . '.lead_auditor', $userid);
                    });
            } elseif (!empty(array_intersect($userRoles, $AuditPermission['dept_head'] ?? []))) {
                $query->where(AUD_PLAN . '.status', '1')
                    ->where(AUD_PLAN . '.audit_dept_id', $userDeptId);
            } elseif (
                !empty(array_intersect($userRoles, $AuditPermission['approve'] ?? [])) ||
                !empty(array_intersect($userRoles, $AuditPermission['approve_final'] ?? []))
            ) {
                $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1')
                    ->where(AUD_MAIN_FLOW . '.audit_app_status', '3');
            } else {
                $query->where(AUD_MAIN_FLOW . '.auditplan_status', '1')
                    ->where(function ($q) use ($userid) {
                        $q->orWhere(AUD_MAIN_FLOW . '.audit_reporter_id', $userid)
                            ->orWhere(AUD_PLAN . '.lead_auditee', $userid)
                            ->orWhere(AUD_PLAN . '.lead_auditor', $userid);
                    });
            }

            $searchVal = is_array($request->search) ? ($request->search['value'] ?? '') : ($request->search ?? '');
            if ($searchVal !== '') {
                $query->where(function ($q) use ($searchVal) {
                    $q->orWhere(AUD_MAIN_FLOW . '.audit_id', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(COMP . '.company_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(LOC . '.location_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(MAS_AUD_TYP . '.audit_type', 'LIKE', '%' . $searchVal . '%');
                });
            }

            $compFilter = $request->cont_company ?: ($request->company_id ?: $request->dashboard_comp);
            if (!empty($compFilter)) {
                $query->where(AUD_MAIN_FLOW . '.audit_com_id', $this->resolveId($compFilter));
            }
            $unitFilter = $request->cont_unit ?: ($request->unit_id ?: $request->dashboard_unit);
            if (!empty($unitFilter)) {
                $query->where(AUD_MAIN_FLOW . '.audit_loc_id', $this->resolveId($unitFilter));
            }
            $locFilter = $request->cont_location ?: ($request->location_id ?: $request->dashboard_loc);
            if (!empty($locFilter)) {
                $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', $this->resolveId($locFilter));
            }
            if ($request->filled('audit_type')) {
                $query->where(AUD_MAIN_FLOW . '.audit_type', $this->resolveId($request->audit_type));
            }
            $statusFilter = ($request->has('audit_app_status') && $request->audit_app_status !== '' && $request->audit_app_status !== null)
                ? $this->resolveId($request->audit_app_status)
                : (($request->has('dashboard_status') && $request->dashboard_status !== '' && $request->dashboard_status !== null)
                    ? $this->resolveId($request->dashboard_status)
                    : null);
            if ($statusFilter !== null && $statusFilter !== '') {
                $query->where(AUD_MAIN_FLOW . '.audit_app_status', $statusFilter);
            }

            $startDateVal = $request->start_date ?: $request->dashboard_start_date;
            if (!empty($startDateVal)) {
                try {
                    $query->where(AUD_MAIN_FLOW . '.created_at', '>=', Carbon::parse($startDateVal)->startOfDay()->format('Y-m-d H:i:s'));
                } catch (\Exception $e) {
                }
            }
            $endDateVal = $request->end_date ?: $request->dashboard_end_date;
            if (!empty($endDateVal)) {
                try {
                    $query->where(AUD_MAIN_FLOW . '.created_at', '<=', Carbon::parse($endDateVal)->endOfDay()->format('Y-m-d H:i:s'));
                } catch (\Exception $e) {
                }
            }
            if ($request->filled('dashboard_month')) {
                $query->whereMonth(AUD_MAIN_FLOW . '.created_at', (int) $request->dashboard_month);
            }

            $totalRecords = (clone $query)->distinct(AUD_MAIN_FLOW . '.audit_auto_id')->count(AUD_MAIN_FLOW . '.audit_auto_id');
            $start = (int) ($request->start ?? 0);
            $length = (int) ($request->length ?? 1000);

            $query->orderBy(AUD_MAIN_FLOW . '.audit_auto_id', 'DESC');
            if ($length !== -1) {
                $query->offset($start)->limit($length);
            }

            $rows = $query->get()->map(function ($row) {
                $row->audit_type_label = $row->audit_type_name;
                $row->status_text = $this->planStatusText($row->audit_app_status);
                $row->audit_report_datetime_formatted = !empty($row->audit_report_datetime) ? Displaydatetimeformat($row->audit_report_datetime) : null;
                $row->can_edit = in_array((int) $row->audit_app_status, [0, 1, 3], true);
                return $row;
            });

            return response()->json([
                'status' => true,
                'message' => 'Audit List',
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

    public function deleteAudit(Request $request)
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
                    'message' => 'Audit ID is required',
                ], 400);
            }

            $id = $this->resolveId($request->id);
            $audit = $this->audit_plan->find($id);
            if (!$audit) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit not found',
                ], 404);
            }

            $delete = $this->audit_plan->deleterecord($id);
            $this->audit_report->deletereport($id);

            if ($delete) {
                return response()->json([
                    'status' => true,
                    'message' => 'Audit deleted successfully',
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

    public function viewAudit($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $audit_auto_id = $this->resolveId($id);
            $AuditPlanData = Audit_Plan_Model::query()
                ->select(
                    AUD_MAIN_FLOW . '.*',
                    COMP . '.company_name',
                    UNT . '.unit_name',
                    LOC . '.location_name',
                    MAS_AUD_TYP . '.audit_type as audit_type_name'
                )
                ->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id')
                ->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id')
                ->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id')
                ->leftJoin(MAS_AUD_TYP, AUD_MAIN_FLOW . '.audit_type', '=', MAS_AUD_TYP . '.audit_id')
                ->where(AUD_MAIN_FLOW . '.audit_auto_id', $audit_auto_id)
                ->first();

            if (!$AuditPlanData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit not found',
                ], 404);
            }

            $AuditPlanData->status_text = $this->planStatusText($AuditPlanData->audit_app_status);
            $AuditOpertionalData = Audit_Report_Model::query()
                ->select(AUD_PLAN . '.*', DEPT . '.department_name')
                ->leftJoin(DEPT, AUD_PLAN . '.audit_dept_id', '=', DEPT . '.id')
                ->where(AUD_PLAN . '.audit_fk_id', $audit_auto_id)
                ->get()
                ->map(function ($row) {
                    $row->status_text = $this->reportStatusText($row->audit_plan_app_status);
                    return $row;
                });

            return response()->json([
                'status' => true,
                'message' => 'Audit View Details',
                'data' => [
                    'AuditPlanData' => $AuditPlanData,
                    'AuditOpertionalData' => $AuditOpertionalData,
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

    public function editAudit($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $audit_id = $this->resolveId($id);
            $audit_plan_data = $this->audit_plan->find($audit_id);
            if (!$audit_plan_data) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit not found',
                ], 404);
            }

            $audit_plan_data->status_text = $this->planStatusText($audit_plan_data->audit_app_status);

            $companyList = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList = $this->location->select('id', 'location_name', 'company_id')->where('status', '1')->get();
            $departments = $this->department->select('id', 'department_name', 'company_id', 'location_id', 'unit_id')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name', 'company_id', 'location_id')->where('status', '1')->get();
            $employeetype = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $employee = $this->employee->getEmployeesByRole();
            $audit_types = $this->audit_type->select('audit_id', 'audit_type')->where('audit_type_status', '1')->get();
            $user_id = $user->id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('d-m-Y H:i:s');
            $audit_report_data = $this->audit_report->get_audit_report($audit_id);

            return response()->json([
                'status' => true,
                'message' => 'Audit Edit Details',
                'data' => [
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'departments' => $departments,
                    'unitList' => $unitList,
                    'employeetype' => $employeetype,
                    'username' => $username,
                    'user_id' => $user_id,
                    'user' => $user,
                    'currentDateTime' => $currentDateTime,
                    'Designation' => $Designation,
                    'audit_types' => $audit_types,
                    'employee' => $employee,
                    'can_edit' => in_array((int) $audit_plan_data->audit_app_status, [0, 1, 3], true),
                    'audit_plan_data' => $audit_plan_data,
                    'audit_report_data' => $audit_report_data,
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

    public function updateAudit(Request $request, $id)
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

            $auditId = $this->resolveId($id);
            $existing = $this->audit_plan->find($auditId);
            if (!$existing) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit not found',
                ], 404);
            }

            if (!in_array((int) $existing->audit_app_status, [0, 1, 3], true)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit Plan cannot be edited in its current status.',
                ], 422);
            }

            $rules = [
                'cont_company'  => 'required',
                'cont_unit'     => 'required',
                'cont_location' => 'required',
            ];
            $messages = [
                'cont_company.required'  => __('audit.select_company_required'),
                'cont_unit.required'     => __('audit.select_unit_required'),
                'cont_location.required' => __('audit.select_location_required'),
            ];
            if ((int) $request->input('action_type') !== 0) {
                $rules = array_merge($rules, [
                    'audit_type' => 'required',
                    'standards'  => 'required',
                ]);
                $messages = array_merge($messages, [
                    'audit_type.required' => __('audit.select_audit_type_required'),
                    'standards.required'  => __('audit.enter_standards_required'),
                ]);
            }

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            $actionType = (string) ($request->action_type ?? '1');
            $this->audit_plan->where('audit_auto_id', $auditId)->update([
                'audit_reporter_id'      => $request->obs_reporter_id ?: ($existing->audit_reporter_id ?: $user->id),
                'audit_reporter_type_id' => $request->obs_reporter_role_id ?: ($existing->audit_reporter_type_id ?: $user->role),
                'audit_reporter_desg_id' => $request->user_desgination_id ?: ($existing->audit_reporter_desg_id ?: $user->designation_id),
                'audit_report_datetime'  => !empty($request->obs_report_datetime) ? DBdatetimeformat($request->obs_report_datetime) : ($existing->audit_report_datetime ?: now()),
                'audit_com_id'           => $this->resolveId($request->cont_company),
                'audit_loc_id'           => $this->resolveId($request->cont_unit),
                'audit_spec_loc_id'      => $this->resolveId($request->cont_location),
                'audit_type'             => $this->resolveId($request->audit_type),
                'scope'                  => $request->scope,
                'objective'              => $request->objective,
                'standards'              => $request->standards,
                'criteria'               => $request->criteria,
                'audit_app_status'       => $actionType,
                'updated_by'             => $user->id,
            ]);

            foreach ((array) $request->input('auditplans', []) as $plan) {
                $auditee = isset($plan['auditee']) ? implode(',', (array) $plan['auditee']) : null;
                $auditor = isset($plan['auditor']) ? implode(',', (array) $plan['auditor']) : null;
                $planData = [
                    'audit_fk_id'           => $auditId,
                    'audit_dept_id'         => isset($plan['department']) ? $this->resolveId($plan['department']) : null,
                    'start_date'            => $plan['start_date'] ?? null,
                    'end_date'              => $plan['end_date'] ?? null,
                    'time'                  => $plan['time'] ?? null,
                    'auditor'               => $auditor,
                    'auditee'               => $auditee,
                    'lead_auditor'          => $plan['lead_auditor'] ?? null,
                    'lead_auditee'          => $plan['lead_auditee'] ?? null,
                    'comments'              => $plan['comment'] ?? null,
                    'audit_plan_app_status' => $actionType,
                    'updated_by'            => $user->id,
                ];
                if (!empty($plan['audit_plan_auto_id'])) {
                    $this->audit_report->where('audit_plan_auto_id', $plan['audit_plan_auto_id'])->update($planData);
                } else {
                    $planData['audit_plan_id'] = $existing->audit_id;
                    $planData['created_by'] = $user->id;
                    $this->audit_report->create($planData);
                }
            }

            if ((int) $actionType !== 0) {
                $auditreportdata = $this->audit_report->auditopedata($auditId);
                foreach ($auditreportdata as $report) {
                    $item = [
                        'audit_plan_id'      => $report->audit_plan_id,
                        'audit_fk_id'        => $report->audit_fk_id,
                        'audit_plan_auto_id' => $report->audit_plan_auto_id,
                        'audit_dept_id'      => $report->audit_dept_id,
                        'start_date'         => $report->start_date,
                        'end_date'           => $report->end_date,
                        'time'               => $report->time,
                    ];
                    $heads = getDeptHead($item['audit_dept_id'], ROLE_DEPT_HEAD);
                    $headIds = array_map(fn($head) => is_object($head) ? $head->user_id : $head, $heads);
                    $message = __('audit.audit_plan_waiting_approval_notif');
                    $mobileData = [
                        'title'   => $message,
                        'message' => $item['audit_plan_id'] . ' ' . __('audit.plan_updated_from_dept') . ' ' .
                            getDepartment($item['audit_dept_id']) . ' ' . __('audit.plan_start_date_label') . ' ' .
                            Displaydateformat($item['start_date']) . ' ' . __('audit.plan_end_date_label') . ' ' . Displaydateformat($item['end_date']),
                        'icon'    => asset('assets/images/notifcation.png'),
                        'module'  => 1,
                        'style'   => 'font-size: 1rem;',
                    ];

                    $this->notifyMobileAndEmail($headIds, $mobileData, new AuditPlanUpdateEmail($item));
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Audit updated successfully',
                'audit_id' => $auditId,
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

    public function caReport($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $audit_plan_auto_id = $this->resolveId($id);
            $AuditReportData = $this->audit_report->find($audit_plan_auto_id);
            if (!$AuditReportData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit Report not found',
                ], 404);
            }

            $AuditReportData->status_text = $this->reportStatusText($AuditReportData->audit_plan_app_status);
            $Auditfkid = $AuditReportData->audit_fk_id;
            $AuditPlanData = $this->audit_plan->find($Auditfkid);
            $employee = $this->employee->getEmployeesByRole();
            $Designation = getUserdesignation($user->designation_id);

            return response()->json([
                'status' => true,
                'message' => 'Audit CA Report Details',
                'data' => [
                    'AuditPlanData' => $AuditPlanData,
                    'audit_plan_auto_id' => $audit_plan_auto_id,
                    'auditfkid' => $Auditfkid,
                    'can_submit' => (int) $AuditReportData->audit_plan_app_status === 6,
                    'Designation' => $Designation,
                    'employee' => $employee,
                    'AuditReportData' => $AuditReportData,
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

    public function storereport(Request $request)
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

            $validator = Validator::make($request->all(), [
                'audit_plan_auto_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            $planId = (int) $this->resolveId($request->input('audit_plan_auto_id'));
            $report = $this->audit_report->find($planId);
            if (!$report) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit Report not found',
                ], 404);
            }

            if ((int) $report->audit_plan_app_status !== 6) {
                return response()->json([
                    'status' => false,
                    'message' => 'CA report cannot be created in the current audit plan status.',
                ], 422);
            }

            $auditFkId = (int) ($this->resolveId($request->input('auditfkid')) ?: $report->audit_fk_id);
            $req_ca = (string) $request->input('checkaccOptin', '2');

            $report->update(['req_ca' => $req_ca]);
            [$ca_ids, $actionItems, $imgpath] = $this->saveCaAndOtherDetails($request, $auditFkId, $planId, $user, false);

            $report->update([
                'nc_overall_cmd'          => $request->input('overall.desc'),
                'nc_overall_image_upload' => $imgpath,
            ]);

            if ((string) $request->action_type === '2') {
                $report->update([
                    'audit_plan_app_status'    => AUDIT_REPORT_STATUS['WAITING_REVIEWER'],
                    'report_form_submited_by'  => $user->id,
                    'report_form_submited_role'=> $user->role,
                    'updated_by'               => $user->id,
                ]);

                // Notify Reviewers (PERMIS) with AuditReportReviewerEmail + mobile push
                $reviewerIds = getMulEmpIds((array) (PERMIS[AUDIT_STAGE['reviewer']['role']] ?? []));
                $mailDetails = $this->reportMailDetails($planId);
                $revMessage = __('audit.stage_waiting_notif_msg', [
                    'record' => __('audit.record_audit_report'),
                    'stage'  => __('common.reviewer'),
                ]);
                $revMobileData = [
                    'title'   => $revMessage,
                    'message' => ($mailDetails['ref_no'] ?? '') . ' - ' . $revMessage,
                    'icon'    => asset('assets/images/notifcation.png'),
                    'module'  => 1,
                    'style'   => 'font-size: 1rem;',
                ];
                $this->notifyMobileAndEmail(
                    $reviewerIds,
                    $revMobileData,
                    $mailDetails ? new AuditReportReviewerEmail($mailDetails) : null
                );

                // Notify CA Assignees
                foreach ($actionItems as $key => $item) {
                    $actiontakenby = $item['action_by'] ?? null;
                    $target_date = $item['target_date'] ?? null;
                    if (!$actiontakenby || !$target_date) {
                        continue;
                    }
                    $caMessage = __('audit.ca_created_mail_msg');
                    $caMobileData = [
                        'title'   => $caMessage,
                        'message' => __('audit.ca_created_notif_msg') . ' ' . Displaydateformat($target_date) . ' ' . __('audit.target_date_is'),
                        'icon'    => asset('assets/images/notifcation.png'),
                        'module'  => 1,
                        'style'   => 'font-size: 1rem;',
                    ];
                    $this->notifyMobileAndEmail([$actiontakenby], $caMobileData, new AuditAtarEmail($item));
                }

                DB::commit();
                return response()->json([
                    'status' => true,
                    'message' => 'Audit Plan CA Created Successfully',
                ], 200);
            }

            if ((string) $request->action_type === '1') {
                $report->update([
                    'audit_plan_app_status'    => 7,
                    'report_form_submited_by'  => $user->id,
                    'report_form_submited_role'=> $user->role,
                    'updated_by'               => $user->id,
                ]);
                DB::commit();
                return response()->json([
                    'status' => true,
                    'message' => 'Audit Plan CA Drafted Successfully',
                ], 200);
            }

            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Audit Report CA Not Created',
            ], 400);
        } catch (\Exception $error) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $error->getMessage(),
                'line' => $error->getLine(),
            ], 500);
        }
    }

    public function reportview($id)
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
            $audit_plan_auto_id = (int) $this->resolveId($id);
            $AuditReportData = Audit_Report_Model::query()
                ->select(AUD_PLAN . '.*', DEPT . '.department_name')
                ->leftJoin(DEPT, AUD_PLAN . '.audit_dept_id', '=', DEPT . '.id')
                ->where(AUD_PLAN . '.audit_plan_auto_id', $audit_plan_auto_id)
                ->first();

            if (!$AuditReportData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit Report not found',
                ], 404);
            }

            $AuditReportData->audit_reference = 'AUDIT-REF-' . str_pad($AuditReportData->audit_plan_auto_id, 5, '0', STR_PAD_LEFT);
            $AuditReportData->status_text = $this->reportStatusText($AuditReportData->audit_plan_app_status);

            $Permission = PERMIS;
            $reviewer_ids = getMulEmpIds((array) ($Permission[AUDIT_STAGE['reviewer']['role']] ?? []));
            $verifier_ids = array_map(fn($v) => is_object($v) ? $v->user_id : $v, getVerifiers($Permission['verifier']));
            $approver_ids = array_map(fn($a) => is_object($a) ? $a->user_id : $a, getApprovers($Permission['approve']));
            $heads = getDeptHead($AuditReportData->audit_dept_id, ROLE_DEPT_HEAD);
            $Department_head_ids = array_map(fn($h) => is_object($h) ? $h->user_id : $h, $heads);

            $Auditfkid = $AuditReportData->audit_fk_id;
            $AuditPlanData = Audit_Plan_Model::query()
                ->select(
                    AUD_MAIN_FLOW . '.*',
                    COMP . '.company_name',
                    UNT . '.unit_name',
                    LOC . '.location_name',
                    MAS_AUD_TYP . '.audit_type as audit_type_name'
                )
                ->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id')
                ->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id')
                ->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id')
                ->leftJoin(MAS_AUD_TYP, AUD_MAIN_FLOW . '.audit_type', '=', MAS_AUD_TYP . '.audit_id')
                ->where(AUD_MAIN_FLOW . '.audit_auto_id', $Auditfkid)
                ->first();

            if ($AuditPlanData) {
                $AuditPlanData->status_text = $this->planStatusText($AuditPlanData->audit_app_status);
            }

            $AuditorApprovalDetails = $this->auditapproval_log->getapprovaldata($audit_plan_auto_id);
            $CaDetails = $this->atar->getplanautodata($audit_plan_auto_id);
            $stageLogs = $this->auditescalation_log->getApprovalLogs($audit_plan_auto_id);
            $audit_ca = $this->atar->getdata($audit_plan_auto_id);
            $audit_other_recom_rep = $this->atar_other->recom_rep_getdata($audit_plan_auto_id);
            $audit_other_folow_rep = $this->atar_other->folow_rep_getdata($audit_plan_auto_id);

            $user_id = $user->id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user->designation_id);

            return response()->json([
                'status' => true,
                'message' => 'Audit Report Approval Details',
                'data' => [
                    'AuditPlanData' => $AuditPlanData,
                    'AuditReportData' => $AuditReportData,
                    'Aupprovar_type_id' => $AuditPlanData->audit_reporter_type_id ?? '',
                    'user_id' => $user_id,
                    'user' => $user,
                    'username' => $username,
                    'Designation' => $Designation,
                    'AuditorApprovalDetails' => $AuditorApprovalDetails,
                    'CaDetails' => $CaDetails,
                    'stageLogs' => $stageLogs,
                    'audit_ca' => $audit_ca,
                    'audit_other_recom_rep' => $audit_other_recom_rep,
                    'audit_other_folow_rep' => $audit_other_folow_rep,
                    'user_type' => $user_type,
                    'lead_auditor' => $AuditReportData->lead_auditor,
                    'lead_auditee' => $AuditReportData->lead_auditee,
                    'reviewer_ids' => $reviewer_ids,
                    'verifier_ids' => $verifier_ids,
                    'approver_ids' => $approver_ids,
                    'Department_head_ids' => $Department_head_ids,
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

    public function deleteAuditReport(Request $request)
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
                    'message' => 'Audit Report ID is required',
                ], 400);
            }

            $id = $this->resolveId($request->id);
            $report = $this->audit_report->find($id);
            if (!$report) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit Report not found',
                ], 404);
            }

            $delete = $this->audit_report->deleterecord($id);
            if ($delete) {
                return response()->json([
                    'status' => true,
                    'message' => 'Audit Report deleted successfully',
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

    public function caReportEdit($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $audit_plan_auto_id = $this->resolveId($id);
            $AuditReportData = $this->audit_report->find($audit_plan_auto_id);
            if (!$AuditReportData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit Report not found',
                ], 404);
            }

            $AuditReportData->status_text = $this->reportStatusText($AuditReportData->audit_plan_app_status);
            $Auditfkid = $AuditReportData->audit_fk_id;
            $AuditPlanData = $this->audit_plan->find($Auditfkid);
            $employee = $this->employee->getEmployeesByRole();
            $audit_ca = $this->atar->getdata($audit_plan_auto_id);
            $audit_other_recom_rep = $this->atar_other->recom_rep_getdata($audit_plan_auto_id);
            $audit_other_folow_rep = $this->atar_other->folow_rep_getdata($audit_plan_auto_id);
            $Designation = getUserdesignation($user->designation_id);

            return response()->json([
                'status' => true,
                'message' => 'Audit CA Edit Details',
                'data' => [
                    'AuditPlanData' => $AuditPlanData,
                    'AuditReportData' => $AuditReportData,
                    'audit_plan_auto_id' => $audit_plan_auto_id,
                    'auditfkid' => $Auditfkid,
                    'can_edit' => in_array((int) $AuditReportData->audit_plan_app_status, [AUDIT_REPORT_STATUS['DRAFTED'], AUDIT_REPORT_STATUS['REVIEWER_REJECTED']], true),
                    'Designation' => $Designation,
                    'employee' => $employee,
                    'audit_ca' => $audit_ca,
                    'audit_other_recom_rep' => $audit_other_recom_rep,
                    'audit_other_folow_rep' => $audit_other_folow_rep,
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

    public function auditReportUpdate(Request $request)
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

            $validator = Validator::make($request->all(), [
                'audit_plan_auto_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            $planId = (int) $this->resolveId($request->input('audit_plan_auto_id'));
            $report = $this->audit_report->find($planId);
            if (!$report) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit Report not found',
                ], 404);
            }

            if (!in_array((int) $report->audit_plan_app_status, [AUDIT_REPORT_STATUS['DRAFTED'], AUDIT_REPORT_STATUS['REVIEWER_REJECTED']], true)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Audit Report cannot be edited in its current status.',
                ], 422);
            }

            $auditFkId = (int) ($this->resolveId($request->input('auditfkid')) ?: $report->audit_fk_id);
            $req_ca = (string) $request->input('checkaccOptin', '2');

            $report->update(['req_ca' => $req_ca]);
            [$nc_ids, $actionItems, $imgpath] = $this->saveCaAndOtherDetails($request, $auditFkId, $planId, $user, true);

            $report->update([
                'nc_overall_cmd'          => $request->input('overall.desc'),
                'nc_overall_image_upload' => $imgpath,
            ]);

            if ((string) $request->action_type === '2') {
                $report->update([
                    'audit_plan_app_status'    => AUDIT_REPORT_STATUS['WAITING_REVIEWER'],
                    'report_form_submited_by'  => $user->id,
                    'report_form_submited_role'=> $user->role,
                    'updated_by'               => $user->id,
                ]);

                // Notify Reviewers (PERMIS)
                $reviewerIds = getMulEmpIds((array) (PERMIS[AUDIT_STAGE['reviewer']['role']] ?? []));
                $mailDetails = $this->reportMailDetails($planId);
                $revMessage = __('audit.stage_waiting_notif_msg', [
                    'record' => __('audit.record_audit_report'),
                    'stage'  => __('common.reviewer'),
                ]);
                $revMobileData = [
                    'title'   => $revMessage,
                    'message' => ($mailDetails['ref_no'] ?? '') . ' - ' . $revMessage,
                    'icon'    => asset('assets/images/notifcation.png'),
                    'module'  => 1,
                    'style'   => 'font-size: 1rem;',
                ];
                $this->notifyMobileAndEmail(
                    $reviewerIds,
                    $revMobileData,
                    $mailDetails ? new AuditReportReviewerEmail($mailDetails) : null
                );

                // Notify CA Assignees
                foreach ($actionItems as $item) {
                    $actiontakenby = $item['action_by'] ?? null;
                    $target_date = $item['target_date'] ?? null;
                    if (!$actiontakenby || !$target_date) {
                        continue;
                    }
                    $caMessage = __('audit.ca_updated_mail_msg');
                    $caMobileData = [
                        'title'   => $caMessage,
                        'message' => __('audit.ca_updated_notif_msg') . ' ' . Displaydateformat($target_date) . ' ' . __('audit.target_date_is'),
                        'icon'    => asset('assets/images/notifcation.png'),
                        'module'  => 1,
                        'style'   => 'font-size: 1rem;',
                    ];
                    $this->notifyMobileAndEmail([$actiontakenby], $caMobileData, new AuditAtarEmail($item));
                }

                DB::commit();
                return response()->json([
                    'status' => true,
                    'message' => 'Audit Report Updated Successfully',
                ], 200);
            }

            if ((string) $request->action_type === '1') {
                $report->update([
                    'audit_plan_app_status'    => 7,
                    'report_form_submited_by'  => $user->id,
                    'report_form_submited_role'=> $user->role,
                    'updated_by'               => $user->id,
                ]);
                DB::commit();
                return response()->json([
                    'status' => true,
                    'message' => 'Audit Report Draft Updated Successfully',
                ], 200);
            }

            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
            ], 400);
        } catch (\Exception $error) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $error->getMessage(),
                'line' => $error->getLine(),
            ], 500);
        }
    }

    public function AuditReportList(Request $request)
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
            $AuditPermission = AUDITPERM;
            $type = AUDIT_REPORT_LOG_TYPE;

            $stageLogSub = function (array $approvalTypes, $alias, $userCol, $dateCol, $nameCol) {
                $types = implode(',', array_map('intval', $approvalTypes));
                $approvedType = (int) $approvalTypes[0];
                return DB::table(AUD_REP_ESC_LOG . ' as ' . $alias)
                    ->join(
                        DB::raw('(SELECT fk_audit_app_id, MAX(audit_app_auto_id) as max_id FROM ' . AUD_REP_ESC_LOG . ' WHERE approval_type_id IN (' . $types . ') AND trash = "NO" GROUP BY fk_audit_app_id) as ' . $alias . '_max'),
                        $alias . '.audit_app_auto_id',
                        '=',
                        $alias . '_max.max_id'
                    )
                    ->leftJoin(MAS_EMP . ' as ' . $alias . '_emp', $alias . '_emp.user_id', '=', $alias . '.approver_login_id')
                    ->select(
                        $alias . '.fk_audit_app_id',
                        DB::raw("CASE WHEN CAST({$alias}.approval_type_id AS UNSIGNED) = {$approvedType} THEN {$alias}.approver_login_id ELSE NULL END as {$userCol}"),
                        DB::raw("CASE WHEN CAST({$alias}.approval_type_id AS UNSIGNED) = {$approvedType} THEN COALESCE({$alias}.approver_report_dt, {$alias}.created_at) ELSE NULL END as {$dateCol}"),
                        DB::raw("CASE WHEN CAST({$alias}.approval_type_id AS UNSIGNED) = {$approvedType} THEN {$alias}_emp.emp_name ELSE NULL END as {$nameCol}")
                    );
            };

            $revSub = $stageLogSub([$type['REVIEWER_APPROVED'], $type['REVIEWER_REJECTED']], 'rl', 'rev_user_id', 'review_datetime', 'reviewed_by');
            $verSub = $stageLogSub([$type['VERIFIER_APPROVED'], $type['VERIFIER_REJECTED']], 'vl', 'ver_user_id', 'verifier_datetime', 'verified_by');
            $appSub = $stageLogSub([$type['APPROVER_APPROVED'], $type['APPROVER_REJECTED']], 'al', 'app_user_id', 'approve_datetime', 'approved_by');

            $query = Audit_Report_Model::query()
                ->select(
                    AUD_PLAN . '.*',
                    AUD_MAIN_FLOW . '.audit_auto_id',
                    AUD_MAIN_FLOW . '.audit_loc_id',
                    AUD_MAIN_FLOW . '.audit_spec_loc_id',
                    DB::raw('CASE WHEN ' . COMP . ".status = '0' THEN NULL ELSE " . COMP . '.company_name END AS company_name'),
                    DB::raw('CASE WHEN ' . UNT . ".status = '0' THEN NULL ELSE " . UNT . '.unit_name END AS unit_name'),
                    DB::raw('CASE WHEN ' . LOC . ".status = '0' THEN NULL ELSE " . LOC . '.location_name END AS location_name'),
                    DB::raw('CASE WHEN ' . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . '.department_name END AS department_name'),
                    'rev_log.reviewed_by',
                    'rev_log.review_datetime',
                    'ver_log.verified_by',
                    'ver_log.verifier_datetime',
                    'app_log.approved_by',
                    'app_log.approve_datetime'
                )
                ->where(AUD_PLAN . '.audit_plan_app_status', '!=', 0)
                ->leftJoin(AUD_MAIN_FLOW, AUD_PLAN . '.audit_fk_id', '=', AUD_MAIN_FLOW . '.audit_auto_id')
                ->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id')
                ->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id')
                ->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id')
                ->leftJoin(DEPT, AUD_PLAN . '.audit_dept_id', '=', DEPT . '.id')
                ->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_audit_app_id', '=', AUD_PLAN . '.audit_plan_auto_id')
                ->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_audit_app_id', '=', AUD_PLAN . '.audit_plan_auto_id')
                ->leftJoinSub($appSub, 'app_log', 'app_log.fk_audit_app_id', '=', AUD_PLAN . '.audit_plan_auto_id');

            if (
                !empty(array_intersect($userRoles, $AuditPermission['view_supadmin'] ?? [])) ||
                !empty(array_intersect($userRoles, $AuditPermission['view_ad'] ?? [])) ||
                !empty(array_intersect($userRoles, $AuditPermission['listadd'] ?? []))
            ) {
                $query->where(AUD_PLAN . '.status', '1');
            } elseif (!empty(array_intersect($userRoles, $AuditPermission['dept_head'] ?? []))) {
                $query->where(AUD_PLAN . '.status', '1')
                    ->where(AUD_PLAN . '.audit_dept_id', $userDeptId);
            } elseif (!empty(array_intersect($userRoles, $AuditPermission['view_assigner'] ?? []))) {
                $query->where(AUD_PLAN . '.status', '1')
                    ->where(function ($q) use ($userid) {
                        $q->orWhere(AUD_PLAN . '.lead_auditee', $userid)
                            ->orWhere(AUD_PLAN . '.lead_auditor', $userid);
                    });
            } elseif (!empty(array_intersect($userRoles, $AuditPermission['approve'] ?? []))) {
                $query->where(AUD_PLAN . '.status', '1')
                    ->where(AUD_PLAN . '.audit_plan_app_status', '8');
            } elseif (!empty(array_intersect($userRoles, $AuditPermission['approve_final'] ?? []))) {
                $query->where(AUD_PLAN . '.status', '1')
                    ->where(AUD_PLAN . '.audit_plan_app_status', '10');
            } else {
                $query->where(AUD_PLAN . '.status', '1')
                    ->where(function ($q) use ($userid) {
                        $q->orWhere(AUD_PLAN . '.lead_auditee', $userid)
                            ->orWhere(AUD_PLAN . '.lead_auditor', $userid);
                    });
            }

            $searchVal = is_array($request->search) ? ($request->search['value'] ?? '') : ($request->search ?? '');
            if ($searchVal !== '') {
                $query->where(function ($q) use ($searchVal) {
                    $q->orWhere(AUD_PLAN . '.audit_plan_id', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(COMP . '.company_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(LOC . '.location_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere('rev_log.reviewed_by', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere('ver_log.verified_by', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere('app_log.approved_by', 'LIKE', '%' . $searchVal . '%');
                });
            }

            $compFilter = $request->cont_company ?: ($request->company_id ?: $request->dashboard_comp);
            if (!empty($compFilter)) {
                $query->where(AUD_MAIN_FLOW . '.audit_com_id', $this->resolveId($compFilter));
            }
            $unitFilter = $request->cont_unit ?: ($request->unit_id ?: $request->dashboard_unit);
            if (!empty($unitFilter)) {
                $query->where(AUD_MAIN_FLOW . '.audit_loc_id', $this->resolveId($unitFilter));
            }
            $locFilter = $request->cont_location ?: ($request->location_id ?: $request->dashboard_loc);
            if (!empty($locFilter)) {
                $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', $this->resolveId($locFilter));
            }
            if ($request->filled('audit_type')) {
                $query->where(AUD_MAIN_FLOW . '.audit_type', $this->resolveId($request->audit_type));
            }
            if ($request->filled('start_date')) {
                $query->where(AUD_PLAN . '.start_date', DBdateformat($request->start_date));
            }
            if ($request->filled('end_date')) {
                $query->where(AUD_PLAN . '.end_date', DBdateformat($request->end_date));
            }

            $statusFilter = ($request->has('audit_status') && $request->audit_status !== '' && $request->audit_status !== null)
                ? $this->resolveId($request->audit_status)
                : (($request->has('dashboard_status') && $request->dashboard_status !== '' && $request->dashboard_status !== null)
                    ? $this->resolveId($request->dashboard_status)
                    : null);
            if ($statusFilter !== null && $statusFilter !== '') {
                $query->where(AUD_PLAN . '.audit_plan_app_status', $statusFilter);
            }

            if ($request->filled('reviewer_id')) {
                $query->where('rev_log.rev_user_id', $this->resolveId($request->reviewer_id));
            }
            if ($request->filled('verifier_id')) {
                $query->where('ver_log.ver_user_id', $this->resolveId($request->verifier_id));
            }
            if ($request->filled('approver_id')) {
                $query->where('app_log.app_user_id', $this->resolveId($request->approver_id));
            }
            if ($request->filled('dashboard_month')) {
                $query->whereMonth(AUD_PLAN . '.created_at', (int) $request->dashboard_month);
            }

            $totalRecords = $query->count();
            $start = (int) ($request->start ?? 0);
            $length = (int) ($request->length ?? 1000);

            $query->orderBy(AUD_PLAN . '.audit_plan_auto_id', 'DESC');
            if ($length !== -1) {
                $query->offset($start)->limit($length);
            }

            $rows = $query->get()->map(function ($row) {
                $row->audit_reference = 'AUDIT-REF-' . str_pad($row->audit_plan_auto_id, 5, '0', STR_PAD_LEFT);
                $row->status_text = $this->reportStatusText($row->audit_plan_app_status);
                $row->reviewed_by = !empty($row->reviewed_by) ? $row->reviewed_by : '-';
                $row->review_datetime = !empty($row->review_datetime) ? Displaydatetimeformat($row->review_datetime) : '-';
                $row->verified_by = !empty($row->verified_by) ? $row->verified_by : '-';
                $row->verifier_datetime = !empty($row->verifier_datetime) ? Displaydatetimeformat($row->verifier_datetime) : '-';
                $row->approved_by = !empty($row->approved_by) ? $row->approved_by : '-';
                $row->approve_datetime = !empty($row->approve_datetime) ? Displaydatetimeformat($row->approve_datetime) : '-';
                $row->can_add_ca = (int) $row->audit_plan_app_status === 6;
                $row->can_edit_ca = in_array((int) $row->audit_plan_app_status, [AUDIT_REPORT_STATUS['DRAFTED'], AUDIT_REPORT_STATUS['REVIEWER_REJECTED']], true);
                return $row;
            });

            return response()->json([
                'status' => true,
                'message' => 'Audit Report List',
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
}
