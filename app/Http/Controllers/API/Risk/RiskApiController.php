<?php

namespace App\Http\Controllers\API\Risk;

use App\Http\Controllers\Controller;
use App\Mail\Hira_management\AtarCaEmail;
use App\Mail\Hira_management\HiraAtarEmail;
use App\Mail\Hira_management\HiraEmail;
use App\Mail\Hira_management\HiraUpdateEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Hira_management\HiraAction_log;
use App\Models\Admin\Hira_management\Hira_atar_flow;
use App\Models\Admin\Hira_management\Hira_atar_images;
use App\Models\Admin\Hira_management\Hira_cause_modal;
use App\Models\Admin\Hira_management\Hira_ex_risk_modal;
use App\Models\Admin\Hira_management\Hira_hazard_modal;
use App\Models\Admin\Hira_management\Hira_main_log;
use App\Models\Admin\Hira_management\Hira_Model;
use App\Models\Admin\Hira_management\Hira_risk_flow;
use App\Models\Admin\Hira_management\Risk_Master_Model;
use App\Models\Admin\Hira_management\StatusMain;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Project;
use App\Models\Admin\Master\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RiskApiController extends Controller
{
    private $hira;
    private $company;
    private $location;
    private $project;
    private $unit;
    private $department;
    private $employee;
    private $StatusMain;
    private $Hira_main_log;
    private $Hira_atar_flow;
    private $Hira_atar_images;
    private $Hira_ex_risk_modal;
    private $Hira_hazard_modal;
    private $Hira_cause_modal;
    private $Hira_risk_flow;
    private $HiraAction_log;
    private $risk_master;

    public function __construct()
    {
        $this->hira = new Hira_Model();
        $this->Hira_main_log = new Hira_main_log();
        $this->Hira_atar_flow = new Hira_atar_flow();
        $this->Hira_atar_images = new Hira_atar_images();
        $this->Hira_risk_flow = new Hira_risk_flow();
        $this->Hira_hazard_modal = new Hira_hazard_modal();
        $this->Hira_cause_modal = new Hira_cause_modal();
        $this->Hira_ex_risk_modal = new Hira_ex_risk_modal();
        $this->risk_master = new Risk_Master_Model();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->department = new Department();
        $this->project = new Project();
        $this->employee = new Employee();
        $this->StatusMain = new StatusMain();
        $this->HiraAction_log = new HiraAction_log();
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

    /**
     * Plain-text Risk flow status labels matching Web Hira_Model status map.
     */
    private function statusLabel($status): string
    {
        $statusList = [
            0   => __('hira.drafted'),
            1   => __('hira.waiting_to_perform_hira'),
            2   => __('hira.waiting_for_reviewer_approval'),
            6   => __('hira.waiting_for_verifier_approval'),
            11  => __('hira.waiting_for_approver_approval'),
            3   => __('hira.approver_approved'),
            4   => __('hira.hira_completed'),
            7   => __('hira.reviewer_rejected'),
            10  => __('hira.verifier_rejected'),
            12  => __('hira.approver_rejected'),
            -3  => __('hira.reviewer_rejected'),
            -4  => __('hira.hira_rejected'),
        ];

        return $statusList[(int) $status] ?? strip_tags((string) (Hira_status[$status] ?? ''));
    }

    /**
     * Queue email (optional) and deliver mobile push notifications only (no web notifications).
     */
    private function notifyMobileAndEmail($userIds, array $mobileData, $mailable = null): void
    {
        $ids = array_values(array_unique(array_filter(array_map('trim', (array) $userIds), fn($v) => $v !== '')));
        if (empty($ids)) {
            return;
        }

        if ($mailable !== null) {
            $emails = getMultiUseremail($ids);
            if (!empty($emails)) {
                Mail::to($emails)->queue($mailable);
            }
        }

        foreach ($ids as $uid) {
            mobilePushNotification($uid, $mobileData);
        }
    }

    private function getReviewerEmployees()
    {
        $reviewRoles = array_map('strval', (array) (HIRA_PER['review'] ?? []));
        $employees = $this->employee
            ->select('user_id', 'emp_name', 'user_role')
            ->where('status', '2')
            ->where('trash', 'NO')
            ->get();

        return $employees->filter(function ($emp) use ($reviewRoles) {
            $roles = array_map('trim', explode(',', (string) $emp->user_role));
            return !empty(array_intersect($roles, $reviewRoles));
        })->values();
    }

    private function dropdownOptions(): array
    {
        return [
            'severity' => [
                '' => __('hira.label_select_severity'),
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
                '5' => '5',
            ],
            'likelihood' => [
                '' => __('hira.label_select_likelihood'),
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
                '5' => '5',
            ],
            'statusDatas' => [
                '' => __('hira.select_status'),
                '1' => __('hira.status_low'),
                '2' => __('hira.status_moderate'),
                '3' => __('hira.status_high'),
            ],
            'RecoCntrlDatas' => [
                '' => __('hira.select_recommendation_atar'),
                '1' => 'N/A',
                '2' => __('common.yes'),
            ],
            'atarStatus' => [
                '' => __('hira.select_status'),
                '1' => __('common.open'),
                '2' => __('common.closed'),
            ],
        ];
    }

    private function buildRiskRowData(array $row, int $userId, bool $isUpdate = false): array
    {
        $deptId = !empty($row['department']) ? $this->resolveId($row['department']) : null;
        $recYesText = (($row['recommendation'] ?? null) == 2) ? (string) ($row['rec_yes_text'] ?? '') : '';
        $status = (int) ($row['status'] ?? 0);

        $data = [
            'fk_dept_id'              => $deptId,
            'hira_sub_num'            => $row['hira_no'] ?? null,
            'aps_details'             => $row['activity'] ?? null,
            'fk_haz_type_id'          => $row['hazard_status'] ?? null,
            'severity'                => $row['severity'] ?? null,
            'likelihood'              => $row['likelihood'] ?? null,
            'fk_risk_rate'            => $row['risk_rate'] ?? null,
            'fk_risk_level_col_code'  => $row['color_code'] ?? null,
            'recommened_control'      => $row['recommendation'] ?? null,
            'recommened_control_text' => $recYesText,
            'risk_pro_end_status'     => $isUpdate ? $status : ($row['status'] ?? null),
        ];

        if ($isUpdate) {
            $data['updated_by'] = $userId;
            $data['updated_at'] = now();
        } else {
            $data['created_by'] = $userId;
            $data['created_at'] = now();
        }

        return [$data, $deptId, $recYesText, $status];
    }

    private function notifyAtarCreated(Hira_atar_flow $atar, Hira_Model $hira, $user): void
    {
        $assignedUser = $hira->review_by ?? null;
        $message = __('hira.hira_atar_created_notification') . ' - ' . ($atar->atar_id ?? '');
        $mobilePayload = [
            'title'   => $message,
            'message' => __('hira.hira_atar_created_by', [
                'user' => getUsername($user->id) ?? '',
                'date' => displaydateformat(now()),
                'hira' => $hira->hirarc_unique_id ?? '',
            ]),
            'icon'    => url('assets/images/notifcation.png'),
            'module'  => 1,
            'style'   => 'font-size: 1rem;',
        ];

        $this->notifyMobileAndEmail(
            $assignedUser,
            $mobilePayload,
            new HiraAtarEmail(['atar_id' => $atar->atar_id])
        );
    }

    public function Add()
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
            $projectList = $this->project->select('id', 'project_name')->where('status', '1')->get();
            $employeeList = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->where('trash', 'NO')->get();
            $reviewerEmployees = $this->getReviewerEmployees();

            $user_id = $user->id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');

            $data = array_merge([
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'departmentList' => $departmentList,
                'projectList' => $projectList,
                'employeeList' => $employeeList,
                'reviewerEmployees' => $reviewerEmployees,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
            ], $this->dropdownOptions());

            return response()->json([
                'status' => true,
                'message' => 'Risk Add Data',
                'data' => $data,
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

    public function store(Request $request)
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
                'cont_company'   => 'required',
                'cont_location'  => 'required',
                'cont_unit'      => 'required',
                'cont_dept'      => 'required',
                'fk_project_id'  => 'required',
            ];
            $messages = [
                'cont_company.required'  => __('hira.val_company_required'),
                'cont_location.required' => __('hira.val_location_required'),
                'cont_unit.required'     => __('hira.val_unit_required'),
                'cont_dept.required'     => __('hira.val_department_required'),
                'fk_project_id.required' => __('hira.val_project_required'),
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            $companyId = $this->resolveId($request->cont_company);
            $locationId = $this->resolveId($request->cont_location);
            $unitId = $this->resolveId($request->cont_unit);
            $deptId = $this->resolveId($request->cont_dept);
            $projectId = $this->resolveId($request->fk_project_id);
            $reviewBy = $this->resolveId($request->review_by);
            $revisionNo = $this->resolveId($request->revision_no);

            $areaShortTwoLetters = strtoupper(substr((string) getLocationname($locationId), 0, 2));
            $deptFirstLetter = strtoupper(substr((string) getDepartment($deptId), 0, 1));
            $lastId = $this->hira->max('main_auto_id');
            $formattedId = str_pad($lastId ? $lastId + 1 : 1, 4, '0', STR_PAD_LEFT);
            $uniqueHiraNumber = 'HIRA - ' . $areaShortTwoLetters . ' - ' . $deptFirstLetter . $formattedId;

            $action = (int) ($request->action_type ?? 1);
            $reporterId = $request->reporter_id ?: $user->id;
            $reporterRoleId = $request->reporter_role_id ?: $user->role;
            $reporterDesigId = $request->user_desgination_id ?: $user->designation_id;
            $reportDateTime = $request->report_datetime ? DBdatetimeformat($request->report_datetime) : now();

            $id = $this->hira->create([
                'hirarc_unique_id'        => $uniqueHiraNumber,
                'reporter_id'             => $reporterId,
                'reporter'                => $request->reporter ?: getUsername($reporterId),
                'reporter_role_id'        => $reporterRoleId,
                'reporter_designation_id' => $reporterDesigId,
                'reporter_designation'    => $request->DES_NAME ?: getUserdesignation($reporterDesigId),
                'reported_datetime'       => $reportDateTime,
                'fk_company_id'           => $companyId,
                'fk_location_id'          => $locationId,
                'fk_unit_id'              => $unitId,
                'fk_department_id'        => $deptId,
                'fk_project_id'           => $projectId,
                'review_by'               => $reviewBy,
                'hira_no'                 => $request->doc_no ?: null,
                'activity_details'        => $request->activity_details ?: null,
                'hira_issue_no'           => $request->issue_no ?: null,
                'hira_revision_no'        => $revisionNo,
                'hira_revision_date'      => $request->revision_date ? DBdateformat($request->revision_date) : null,
                'hira_issue_date'         => $request->issue_date ? DBdateformat($request->issue_date) : null,
                'hirarc_flow_status'      => ($action === 1) ? '2' : '0',
                'created_by'              => $user->id,
            ]);

            $this->Hira_main_log->create([
                'fk_hir_main_id' => $id->main_auto_id,
                'hir_type_id'    => 1,
                'exec_login_id'  => $reporterId,
                'exec_role_id'   => $reporterRoleId,
                'exec_des_id'    => $reporterDesigId,
                'exec_report_dt' => now(),
                'log_issue_no'   => $request->issue_no ?: null,
                'log_rev_no'     => $revisionNo,
                'log_rev_date'   => $request->revision_date ? DBdateformat($request->revision_date) : null,
                'log_issue_date' => $request->issue_date ? DBdateformat($request->issue_date) : null,
                'created_by'     => $user->id,
            ]);

            $risk = $request->input('risk');
            if (!empty($risk) && is_array($risk)) {
                foreach ($risk as $row) {
                    $hazardItems = array_filter((array) ($row['hazard'] ?? $row['hazard_name'] ?? []));
                    $latestItems = array_filter((array) ($row['latest_action'] ?? []));
                    $requiredItems = array_filter((array) ($row['required_action'] ?? []));

                    $hasAnyValue =
                        !empty($row['department']) ||
                        !empty($row['activity']) ||
                        !empty($row['hira_no']) ||
                        !empty($row['severity']) ||
                        !empty($row['likelihood']) ||
                        !empty($row['risk_rate']) ||
                        !empty($hazardItems) ||
                        !empty($latestItems) ||
                        !empty($requiredItems);

                    if (!$hasAnyValue) {
                        continue;
                    }

                    [$riskAttrs, $rowDeptId, $recYesText, $status] = $this->buildRiskRowData($row, $user->id, false);
                    $riskAttrs['fk_hirarc_main_id'] = $id->main_auto_id;
                    $riskData = $this->Hira_risk_flow->create($riskAttrs);

                    if ($status === 1) {
                        $locFour = substr((string) getLocationname($locationId), 0, 4);
                        $atarID = getAtarNumberHiratar('HIR', $locFour, $locationId);
                        $atar = Hira_atar_flow::create([
                            'atar_main_hira_id'      => $id->main_auto_id,
                            'atar_fk_risk_id'        => $riskData->rp_auto_id,
                            'atar_reporter_type_id'  => $user->role,
                            'atar_reporter_id'       => $user->id,
                            'atar_reporter_desig_id' => $user->designation_id,
                            'atar_company_id'        => $companyId,
                            'atar_location_id'       => $locationId,
                            'atar_unit_id'           => $unitId,
                            'atar_department_id'     => $rowDeptId,
                            'atar_report_datetime'   => now(),
                            'atar_recommended'       => $recYesText,
                            'atar_app_status'        => 1,
                            'atar_id'                => $atarID,
                            'created_at'             => now(),
                            'updated_at'             => now(),
                        ]);

                        if ($action !== 0) {
                            $this->notifyAtarCreated($atar, $id, $user);
                        }
                    }

                    foreach ($hazardItems as $hazard) {
                        $this->Hira_hazard_modal->create([
                            'main_hirarc_id' => $id->main_auto_id,
                            'main_risk_id'   => $riskData->rp_auto_id,
                            'hazard_name'    => $hazard,
                            'created_by'     => $user->id,
                        ]);
                    }

                    foreach ($latestItems as $cause) {
                        $this->Hira_cause_modal->create([
                            'main_hirarc_id' => $id->main_auto_id,
                            'main_risk_id'   => $riskData->rp_auto_id,
                            'cause_name'     => $cause,
                            'created_by'     => $user->id,
                        ]);
                    }

                    foreach ($requiredItems as $control) {
                        $this->Hira_ex_risk_modal->create([
                            'main_hirarc_id' => $id->main_auto_id,
                            'main_risk_id'   => $riskData->rp_auto_id,
                            'control_name'   => $control,
                            'created_by'     => $user->id,
                        ]);
                    }
                }
            }

            if ($action !== 0) {
                $details = [
                    'main_auto_id'            => $id->main_auto_id,
                    'hirarc_unique_id'        => $id->hirarc_unique_id,
                    'reporter_id'             => $id->reporter_id,
                    'reporter_designation_id' => $id->reporter_designation_id,
                    'reported_datetime'       => $id->reported_datetime,
                    'fk_company_id'           => $id->fk_company_id,
                    'fk_location_id'          => $id->fk_location_id,
                    'fk_unit_id'              => $id->fk_unit_id,
                    'fk_department_id'        => $id->fk_department_id,
                    'fk_project_id'           => $id->fk_project_id,
                    'review_by'               => $id->review_by,
                    'created_at'              => $id->created_at,
                    'web_link'                => admin_url('hira/view/' . encryptId($id->main_auto_id)),
                ];
                $message = __('hira.hira_created_notification') . ' - ' . ($details['hirarc_unique_id'] ?? '');
                $mobilePayload = [
                    'title'   => $message,
                    'message' => __('hira.hira_created_by', [
                        'user'     => getUsername($details['reporter_id']),
                        'date'     => displaydateformat($details['created_at']),
                        'datetime' => Displaydatetimeformat($details['reported_datetime']),
                    ]),
                    'icon'    => url('assets/images/notifcation.png'),
                    'module'  => 1,
                    'style'   => 'font-size: 1rem;',
                ];

                $this->notifyMobileAndEmail(
                    $details['review_by'],
                    $mobilePayload,
                    new HiraEmail($details)
                );
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => $action !== 0
                    ? 'Risk Submitted Successfully'
                    : 'Risk Saved as Draft Successfully',
                'data' => $id,
            ], 200);
        } catch (\Exception $ex) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
                'file' => $ex->getFile(),
            ], 500);
        }
    }

    public function hiraList(Request $request)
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
            $userClid = $user->company_id;
            $Permission = PERMIS;

            $revSub = DB::table(HIRA_MAIN_LOG . ' as l1')
                ->join(DB::raw('(SELECT fk_hir_main_id, MAX(hir_app_auto_id) as max_id FROM ' . HIRA_MAIN_LOG . ' WHERE approval_type_id IN (6, 7) AND trash = "NO" GROUP BY fk_hir_main_id) as m1'), 'l1.hir_app_auto_id', '=', 'm1.max_id')
                ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', DB::raw('COALESCE(l1.approver_login_id, l1.exec_login_id)'))
                ->select(
                    'l1.fk_hir_main_id',
                    DB::raw('CASE WHEN l1.approval_type_id = 6 THEN COALESCE(l1.approver_login_id, l1.exec_login_id) ELSE NULL END as rev_user_id'),
                    DB::raw('CASE WHEN l1.approval_type_id = 6 THEN COALESCE(l1.action_datetime, l1.exec_report_dt) ELSE NULL END as review_datetime'),
                    DB::raw('CASE WHEN l1.approval_type_id = 6 THEN emp1.emp_name ELSE NULL END as reviewed_by')
                );

            $verSub = DB::table(HIRA_MAIN_LOG . ' as l2')
                ->join(DB::raw('(SELECT fk_hir_main_id, MAX(hir_app_auto_id) as max_id FROM ' . HIRA_MAIN_LOG . ' WHERE approval_type_id IN (10, 11) AND trash = "NO" GROUP BY fk_hir_main_id) as m2'), 'l2.hir_app_auto_id', '=', 'm2.max_id')
                ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', DB::raw('COALESCE(l2.approver_login_id, l2.exec_login_id)'))
                ->select(
                    'l2.fk_hir_main_id',
                    DB::raw('CASE WHEN l2.approval_type_id = 11 THEN COALESCE(l2.approver_login_id, l2.exec_login_id) ELSE NULL END as ver_user_id'),
                    DB::raw('CASE WHEN l2.approval_type_id = 11 THEN COALESCE(l2.action_datetime, l2.exec_report_dt) ELSE NULL END as verifier_datetime'),
                    DB::raw('CASE WHEN l2.approval_type_id = 11 THEN emp2.emp_name ELSE NULL END as verified_by')
                );

            $appSub = DB::table(HIRA_MAIN_LOG . ' as l3')
                ->join(DB::raw('(SELECT fk_hir_main_id, MAX(hir_app_auto_id) as max_id FROM ' . HIRA_MAIN_LOG . ' WHERE approval_type_id IN (3, 12) AND trash = "NO" GROUP BY fk_hir_main_id) as m3'), 'l3.hir_app_auto_id', '=', 'm3.max_id')
                ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', DB::raw('COALESCE(l3.approver_login_id, l3.exec_login_id)'))
                ->select(
                    'l3.fk_hir_main_id',
                    DB::raw('CASE WHEN l3.approval_type_id = 3 THEN COALESCE(l3.approver_login_id, l3.exec_login_id) ELSE NULL END as app_user_id'),
                    DB::raw('CASE WHEN l3.approval_type_id = 3 THEN COALESCE(l3.action_datetime, l3.exec_report_dt) ELSE NULL END as approve_datetime'),
                    DB::raw('CASE WHEN l3.approval_type_id = 3 THEN emp3.emp_name ELSE NULL END as approved_by')
                );

            $query = Hira_Model::query()
                ->select(
                    HIRA_MAIN . '.*',
                    DB::raw('CASE WHEN ' . COMP . ".status = '0' THEN NULL ELSE " . COMP . '.company_name END AS company_name'),
                    DB::raw('CASE WHEN ' . LOC . ".status = '0' THEN NULL ELSE " . LOC . '.location_name END AS location_name'),
                    DB::raw('CASE WHEN ' . UNT . ".status = '0' THEN NULL ELSE " . UNT . '.unit_name END AS unit_name'),
                    DB::raw('CASE WHEN ' . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . '.department_name END AS department_name'),
                    DB::raw('CASE WHEN ' . PRO . ".status = '0' THEN NULL ELSE " . PRO . '.project_name END AS project_name'),
                    'rev_log.reviewed_by',
                    'rev_log.review_datetime',
                    'ver_log.verified_by',
                    'ver_log.verifier_datetime',
                    'app_log.approved_by',
                    'app_log.approve_datetime'
                )
                ->leftJoin(COMP, HIRA_MAIN . '.fk_company_id', '=', COMP . '.id')
                ->leftJoin(LOC, HIRA_MAIN . '.fk_location_id', '=', LOC . '.id')
                ->leftJoin(DEPT, HIRA_MAIN . '.fk_department_id', '=', DEPT . '.id')
                ->leftJoin(UNT, HIRA_MAIN . '.fk_unit_id', '=', UNT . '.id')
                ->leftJoin(PRO, HIRA_MAIN . '.fk_project_id', '=', PRO . '.id')
                ->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_hir_main_id', '=', HIRA_MAIN . '.main_auto_id')
                ->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_hir_main_id', '=', HIRA_MAIN . '.main_auto_id')
                ->leftJoinSub($appSub, 'app_log', 'app_log.fk_hir_main_id', '=', HIRA_MAIN . '.main_auto_id')
                ->leftJoin(HIRA_RISK . ' as hr', function ($join) {
                    $join->on(HIRA_MAIN . '.main_auto_id', '=', 'hr.fk_hirarc_main_id')
                        ->whereRaw('hr.rp_auto_id = (SELECT MAX(x.rp_auto_id) FROM ' . HIRA_RISK . ' x WHERE x.fk_hirarc_main_id = ' . HIRA_MAIN . '.main_auto_id)');
                });

            // Role-based visibility matching Hira_Model::list()
            $userRoleIds = getUserRoleId($userid);
            if (
                !empty(array_intersect($userRoleIds, $Permission['view_supadmin'] ?? [])) ||
                !empty(array_intersect($userRoleIds, $Permission['reviewer'] ?? [])) ||
                !empty(array_intersect($userRoleIds, $Permission['verifier'] ?? [])) ||
                !empty(array_intersect($userRoleIds, $Permission['approve'] ?? []))
            ) {
                $query->where(HIRA_MAIN . '.hirarc_status', '1');
            } elseif (!empty(array_intersect($userRoleIds, $Permission['view_ad'] ?? []))) {
                $query->where(HIRA_MAIN . '.hirarc_status', '1')
                    ->where(HIRA_MAIN . '.fk_company_id', $userClid);
            } else {
                $query->where(HIRA_MAIN . '.hirarc_status', '1')
                    ->where(HIRA_MAIN . '.reporter_id', $userid);
            }

            // Search (supports both API ?search=... and DataTables ?search[value]=...)
            $searchVal = is_array($request->search) ? ($request->search['value'] ?? '') : ($request->search ?? '');
            if ($searchVal !== '') {
                $query->where(function ($q) use ($searchVal) {
                    $q->orWhere(HIRA_MAIN . '.hirarc_unique_id', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(COMP . '.company_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(LOC . '.location_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(HIRA_MAIN . '.hira_no', 'LIKE', '%' . $searchVal . '%');
                });
            }

            // Org & Project filters
            $compFilter = $request->cont_company ?: ($request->company_id ?: $request->dashboard_comp);
            if (!empty($compFilter)) {
                $query->where(HIRA_MAIN . '.fk_company_id', $this->resolveId($compFilter));
            }
            $locFilter = $request->cont_location ?: ($request->location_id ?: $request->dashboard_loc);
            if (!empty($locFilter)) {
                $query->where(HIRA_MAIN . '.fk_location_id', $this->resolveId($locFilter));
            }
            $unitFilter = $request->cont_unit ?: ($request->unit_id ?: $request->dashboard_unit);
            if (!empty($unitFilter)) {
                $query->where(HIRA_MAIN . '.fk_unit_id', $this->resolveId($unitFilter));
            }
            $deptFilter = $request->cont_dept ?: ($request->department_id ?: $request->dashboard_department);
            if (!empty($deptFilter)) {
                $query->where(HIRA_MAIN . '.fk_department_id', $this->resolveId($deptFilter));
            }
            $projFilter = $request->fk_project_id ?: ($request->project_id ?: $request->dashboard_project);
            if (!empty($projFilter)) {
                $query->where(HIRA_MAIN . '.fk_project_id', $this->resolveId($projFilter));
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

            $startDateVal = $request->start_date ?: $request->dashboard_start_date;
            if (!empty($startDateVal)) {
                try {
                    $startDate = (strpos($startDateVal, '-') !== false && strlen(explode('-', $startDateVal)[0]) === 2)
                        ? Carbon::createFromFormat('d-m-Y', $startDateVal)->startOfDay()->format('Y-m-d H:i:s')
                        : Carbon::parse($startDateVal)->startOfDay()->format('Y-m-d H:i:s');
                    $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
                } catch (\Exception $e) {
                }
            }

            $endDateVal = $request->end_date ?: $request->dashboard_end_date;
            if (!empty($endDateVal)) {
                try {
                    $endDate = (strpos($endDateVal, '-') !== false && strlen(explode('-', $endDateVal)[0]) === 2)
                        ? Carbon::createFromFormat('d-m-Y', $endDateVal)->endOfDay()->format('Y-m-d H:i:s')
                        : Carbon::parse($endDateVal)->endOfDay()->format('Y-m-d H:i:s');
                    $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
                } catch (\Exception $e) {
                }
            }

            $statusFilter = ($request->has('hirarc_flow_status') && $request->hirarc_flow_status !== '' && $request->hirarc_flow_status !== null)
                ? $this->resolveId($request->hirarc_flow_status)
                : (($request->has('dashboard_status') && $request->dashboard_status !== '' && $request->dashboard_status !== null)
                    ? $this->resolveId($request->dashboard_status)
                    : null);
            if ($statusFilter !== null && $statusFilter !== '') {
                $query->where(HIRA_MAIN . '.hirarc_flow_status', $statusFilter);
            }

            if ($request->filled('dashboard_likelihood')) {
                $query->where('hr.likelihood', $request->dashboard_likelihood);
            }
            if ($request->filled('dashboard_severity')) {
                $query->where('hr.severity', $request->dashboard_severity);
            }
            if ($request->filled('dashboard_risk')) {
                $query->where('hr.fk_haz_type_id', $request->dashboard_risk);
            }
            if ($request->filled('dashboard_month')) {
                $query->whereMonth(HIRA_MAIN . '.created_at', (int) $request->dashboard_month);
            }

            $totalRecords = $query->count();
            $start = (int) ($request->start ?? 0);
            $length = (int) ($request->length ?? 1000);

            $query->orderBy(HIRA_MAIN . '.main_auto_id', 'DESC');
            if ($length !== -1) {
                $query->offset($start)->limit($length);
            }

            $rows = $query->get();

            $formattedData = $rows->map(function ($row) {
                return [
                    'main_auto_id'            => $row->main_auto_id,
                    'hirarc_unique_id'        => $row->hirarc_unique_id,
                    'reported_datetime'       => !empty($row->reported_datetime) ? Displaydatetimeformat($row->reported_datetime) : null,
                    'reporter_id'             => $row->reporter_id,
                    'reporter'                => $row->reporter,
                    'reporter_role_id'        => $row->reporter_role_id,
                    'reporter_designation_id' => $row->reporter_designation_id,
                    'reporter_designation'    => $row->reporter_designation,
                    'fk_company_id'           => $row->fk_company_id,
                    'company_name'            => $row->company_name ?? null,
                    'fk_location_id'          => $row->fk_location_id,
                    'location_name'           => $row->location_name ?? null,
                    'fk_unit_id'              => $row->fk_unit_id,
                    'unit_name'               => $row->unit_name ?? null,
                    'fk_department_id'        => $row->fk_department_id,
                    'department_name'         => $row->department_name ?? null,
                    'fk_project_id'           => $row->fk_project_id,
                    'project_name'            => $row->project_name ?? null,
                    'review_by'               => $row->review_by,
                    'hira_no'                 => $row->hira_no,
                    'activity_details'        => $row->activity_details,
                    'hira_issue_no'           => $row->hira_issue_no,
                    'hira_revision_no'        => $row->hira_revision_no,
                    'hira_revision_date'      => $row->hira_revision_date,
                    'hira_issue_date'         => $row->hira_issue_date,
                    'hirarc_flow_status'      => $row->hirarc_flow_status,
                    'status_text'             => $this->statusLabel($row->hirarc_flow_status),
                    'reviewed_by'             => !empty($row->reviewed_by) ? $row->reviewed_by : '-',
                    'review_datetime'         => !empty($row->review_datetime) ? Displaydatetimeformat($row->review_datetime) : '-',
                    'verified_by'             => !empty($row->verified_by) ? $row->verified_by : '-',
                    'verifier_datetime'       => !empty($row->verifier_datetime) ? Displaydatetimeformat($row->verifier_datetime) : '-',
                    'approved_by'             => !empty($row->approved_by) ? $row->approved_by : '-',
                    'approve_datetime'        => !empty($row->approve_datetime) ? Displaydatetimeformat($row->approve_datetime) : '-',
                    'can_edit'                => in_array((int) $row->hirarc_flow_status, [0, 7, -3], true),
                    'created_at'              => $row->created_at,
                    'updated_at'              => $row->updated_at,
                ];
            });

            return response()->json([
                'status' => true,
                'message' => 'Risk List',
                'total_records' => $totalRecords,
                'filter_records' => $totalRecords,
                'count' => count($formattedData),
                'data' => $formattedData,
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

    public function edit($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $mainId = $this->resolveId($id);
            $hiraData = $this->hira->find($mainId);
            if (!$hiraData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Risk Data Not Found',
                ], 404);
            }

            $risks = $this->Hira_risk_flow
                ->where('fk_hirarc_main_id', $mainId)
                ->get()
                ->map(function ($risk) {
                    $risk->hazards = $this->Hira_hazard_modal->where('main_risk_id', $risk->rp_auto_id)->where('hazard_status', 1)->get();
                    $risk->requiredActions = $this->Hira_ex_risk_modal->where('main_risk_id', $risk->rp_auto_id)->where('control_status', 1)->get();
                    $risk->latestActions = $this->Hira_cause_modal->where('main_risk_id', $risk->rp_auto_id)->where('cause_status', 1)->get();
                    return $risk;
                });

            $companyList = $this->company->select('id', 'company_name')->where('status', 1)->get();
            $locationList = $this->location->select('id', 'location_name', 'company_id')->where('status', 1)->get();
            $unitList = $this->unit->select('id', 'unit_name', 'company_id', 'location_id')->where('status', 1)->get();
            $departmentList = $this->department->select('id', 'department_name', 'company_id', 'location_id', 'unit_id')->where('status', 1)->get();
            $ProjectList = $this->project->select('id', 'project_name')->where('status', 1)->get();
            $employeeList = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', 2)->where('trash', 'NO')->get();
            $reviewerEmployees = $this->getReviewerEmployees();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');

            $data = array_merge([
                'hiraData' => $hiraData,
                'risks' => $risks,
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'departmentList' => $departmentList,
                'ProjectList' => $ProjectList,
                'employeeList' => $employeeList,
                'reviewerEmployees' => $reviewerEmployees,
                'currentDateTime' => $currentDateTime,
                'user_id' => $user->id,
                'username' => getUsername($user->id),
                'Designation' => getUserdesignation($user->designation_id),
                'user' => $user,
            ], $this->dropdownOptions());

            return response()->json([
                'status' => true,
                'message' => 'Risk Edit Data',
                'data' => $data,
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

    public function update(Request $request, $id)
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

            $mainId = $this->resolveId($id);
            $hiraData = $this->hira->find($mainId);
            if (!$hiraData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Risk not found',
                ], 404);
            }

            $actionType = (int) ($request->action_type ?? 1);
            $rules = [
                'cont_company'   => 'required',
                'cont_location'  => 'required',
                'cont_unit'      => 'required',
                'cont_dept'      => 'required',
                'fk_project_id'  => 'required',
            ];
            if ($actionType == 1) {
                $rules = array_merge($rules, [
                    'report_datetime' => 'required',
                    'review_by'       => 'required',
                ]);
            }

            $messages = [
                'cont_company.required'    => __('hira.val_company_required'),
                'cont_location.required'   => __('hira.val_location_required'),
                'cont_unit.required'       => __('hira.val_unit_required'),
                'cont_dept.required'       => __('hira.val_department_required'),
                'fk_project_id.required'   => __('hira.val_project_required'),
                'report_datetime.required' => 'Reported Date Time is required.',
                'review_by.required'       => 'Reviewer is required.',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            $companyId = $this->resolveId($request->cont_company);
            $locationId = $this->resolveId($request->cont_location);
            $unitId = $this->resolveId($request->cont_unit);
            $deptId = $this->resolveId($request->cont_dept);
            $projectId = $this->resolveId($request->fk_project_id);
            $reviewBy = $this->resolveId($request->review_by);
            $revisionNo = $this->resolveId($request->revision_no);

            $reporterId = $request->reporter_id ?: ($hiraData->reporter_id ?: $user->id);
            $reporterRoleId = $request->reporter_role_id ?: ($hiraData->reporter_role_id ?: $user->role);
            $reporterDesigId = $request->user_desgination_id ?: ($hiraData->reporter_designation_id ?: $user->designation_id);

            $this->hira->where('main_auto_id', $mainId)->update([
                'reporter_id'             => $reporterId,
                'reporter'                => $request->reporter ?: ($hiraData->reporter ?: getUsername($reporterId)),
                'reporter_role_id'        => $reporterRoleId,
                'reporter_designation_id' => $reporterDesigId,
                'reporter_designation'    => $request->DES_NAME ?: ($hiraData->reporter_designation ?: getUserdesignation($reporterDesigId)),
                'reported_datetime'       => $request->report_datetime ? DBdatetimeformat($request->report_datetime) : $hiraData->reported_datetime,
                'fk_company_id'           => $companyId,
                'fk_location_id'          => $locationId,
                'fk_unit_id'              => $unitId,
                'fk_department_id'        => $deptId,
                'fk_project_id'           => $projectId,
                'review_by'               => $reviewBy,
                'hira_no'                 => $request->doc_no ?: null,
                'activity_details'        => $request->activity_details ?: null,
                'hira_issue_no'           => $request->issue_no ?: null,
                'hira_revision_no'        => $revisionNo,
                'hira_revision_date'      => $request->revision_date ? DBdateformat($request->revision_date) : null,
                'hira_issue_date'         => $request->issue_date ? DBdateformat($request->issue_date) : null,
                'hirarc_flow_status'      => ($actionType === 1) ? 2 : 0,
                'updated_by'              => $user->id,
                'updated_at'              => now(),
            ]);

            $this->Hira_main_log->create([
                'fk_hir_main_id' => $mainId,
                'hir_type_id'    => 1,
                'exec_login_id'  => $reporterId,
                'exec_role_id'   => $reporterRoleId,
                'exec_des_id'    => $reporterDesigId,
                'exec_report_dt' => now(),
                'log_issue_no'   => $request->issue_no ?: null,
                'log_rev_no'     => $revisionNo,
                'log_rev_date'   => $request->revision_date ? DBdateformat($request->revision_date) : null,
                'log_issue_date' => $request->issue_date ? DBdateformat($request->issue_date) : null,
                'created_by'     => $user->id,
            ]);

            $hiraMain = $this->hira->find($mainId);

            if (!empty($request->risk) && is_array($request->risk)) {
                foreach ($request->risk as $row) {
                    $hazNames = (array) ($row['hazard_name'] ?? $row['hazard'] ?? []);
                    $laNames = (array) ($row['required_action'] ?? []);
                    $raNames = (array) ($row['latest_action'] ?? []);

                    $isEmptyRow =
                        empty($row['department']) &&
                        empty($row['hira_no']) &&
                        empty($row['activity']) &&
                        empty($row['severity']) &&
                        empty($row['likelihood']) &&
                        empty($row['risk_rate']) &&
                        empty(array_filter($hazNames)) &&
                        empty(array_filter($laNames)) &&
                        empty(array_filter($raNames));

                    if ($isEmptyRow) {
                        continue;
                    }

                    [$riskData, $rowDeptId, $recYesText, $status] = $this->buildRiskRowData($row, $user->id, true);
                    $riskData['fk_hirarc_main_id'] = $mainId;
                    $hiddenRisk = $row['risk_id'] ?? null;

                    if (!empty($hiddenRisk)) {
                        Hira_risk_flow::where('rp_auto_id', $hiddenRisk)->update($riskData);
                        $riskId = $hiddenRisk;
                    } else {
                        $riskData['created_by'] = $user->id;
                        $riskData['created_at'] = now();
                        $riskModel = Hira_risk_flow::create($riskData);
                        $riskId = $riskModel->rp_auto_id;
                    }

                    $atarBase = [
                        'atar_main_hira_id'      => $mainId,
                        'atar_fk_risk_id'        => $riskId,
                        'atar_reporter_type_id'  => $user->role,
                        'atar_reporter_id'       => $user->id,
                        'atar_reporter_desig_id' => $user->designation_id,
                        'atar_company_id'        => $companyId,
                        'atar_location_id'       => $locationId,
                        'atar_unit_id'           => $unitId,
                        'atar_department_id'     => $rowDeptId,
                        'atar_report_datetime'   => now(),
                        'atar_recommended'       => $recYesText,
                        'atar_app_status'        => 1,
                        'updated_at'             => now(),
                    ];

                    if ($status === 1) {
                        $atarBase['atar_status'] = '1';
                        $exists = Hira_atar_flow::where('atar_fk_risk_id', $riskId)->where('atar_status', '1')->first();
                        if ($exists) {
                            Hira_atar_flow::where('atar_fk_risk_id', $riskId)->update($atarBase);
                            $atar = Hira_atar_flow::where('atar_fk_risk_id', $riskId)->where('atar_status', '1')->first();
                        } else {
                            $locFour = substr((string) getLocationname($locationId), 0, 4);
                            $atarBase['atar_id'] = getAtarNumberHiratar('HIR', $locFour, $locationId);
                            $atarBase['created_at'] = now();
                            $atar = Hira_atar_flow::create($atarBase);
                        }

                        if ($actionType !== 0 && $atar) {
                            $this->notifyAtarCreated($atar, $hiraMain, $user);
                        }
                    } else {
                        $atarBase['atar_status'] = '0';
                        Hira_atar_flow::where('atar_fk_risk_id', $riskId)->update($atarBase);
                    }

                    $hazIds = (array) ($row['haz_hidden_id'] ?? []);
                    foreach ($hazNames as $h => $hazName) {
                        $hazName = trim((string) $hazName);
                        if ($hazName === '') {
                            continue;
                        }
                        $hazId = $hazIds[$h] ?? null;
                        if (!empty($hazId)) {
                            Hira_hazard_modal::where('haz_id', $hazId)->update([
                                'hazard_name' => $hazName,
                                'updated_by'  => $user->id,
                                'updated_at'  => now(),
                            ]);
                        } else {
                            Hira_hazard_modal::create([
                                'main_hirarc_id' => $mainId,
                                'main_risk_id'   => $riskId,
                                'hazard_name'    => $hazName,
                                'hazard_status'  => 1,
                                'created_by'     => $user->id,
                                'created_at'     => now(),
                            ]);
                        }
                    }

                    $laIds = (array) ($row['required_action_id'] ?? []);
                    foreach ($laNames as $l => $laName) {
                        $laName = trim((string) $laName);
                        if ($laName === '') {
                            continue;
                        }
                        $laId = $laIds[$l] ?? null;
                        if (!empty($laId)) {
                            Hira_ex_risk_modal::where('control_auto_id', $laId)->update([
                                'control_name' => $laName,
                                'updated_by'   => $user->id,
                                'updated_at'   => now(),
                            ]);
                        } else {
                            Hira_ex_risk_modal::create([
                                'main_hirarc_id' => $mainId,
                                'main_risk_id'   => $riskId,
                                'control_name'   => $laName,
                                'control_status' => 1,
                                'created_by'     => $user->id,
                                'created_at'     => now(),
                            ]);
                        }
                    }

                    $raIds = (array) ($row['latest_action_id'] ?? []);
                    foreach ($raNames as $r => $raName) {
                        $raName = trim((string) $raName);
                        if ($raName === '') {
                            continue;
                        }
                        $raId = $raIds[$r] ?? null;
                        if (!empty($raId)) {
                            Hira_cause_modal::where('cause_auto_id', $raId)->update([
                                'cause_name' => $raName,
                                'updated_by' => $user->id,
                                'updated_at' => now(),
                            ]);
                        } else {
                            Hira_cause_modal::create([
                                'main_hirarc_id' => $mainId,
                                'main_risk_id'   => $riskId,
                                'cause_name'     => $raName,
                                'cause_status'   => 1,
                                'created_by'     => $user->id,
                                'created_at'     => now(),
                            ]);
                        }
                    }
                }
            }

            if ($actionType !== 0) {
                $details = [
                    'main_auto_id'            => $hiraMain->main_auto_id,
                    'hirarc_unique_id'        => $hiraMain->hirarc_unique_id,
                    'reporter_id'             => $hiraMain->reporter_id,
                    'reporter_designation_id' => $hiraMain->reporter_designation_id,
                    'reported_datetime'       => $hiraMain->reported_datetime,
                    'fk_company_id'           => $hiraMain->fk_company_id,
                    'fk_location_id'          => $hiraMain->fk_location_id,
                    'fk_unit_id'              => $hiraMain->fk_unit_id,
                    'fk_department_id'        => $hiraMain->fk_department_id,
                    'fk_project_id'           => $hiraMain->fk_project_id,
                    'review_by'               => $hiraMain->review_by,
                    'created_at'              => $hiraMain->created_at,
                    'web_link'                => admin_url('hira/view/' . encryptId($hiraMain->main_auto_id)),
                ];
                $message = __('hira.hira_updated_notification') . ' - ' . ($details['hirarc_unique_id'] ?? '');
                $mobilePayload = [
                    'title'   => $message,
                    'message' => __('hira.hira_updated_by', [
                        'user'     => getUsername($details['reporter_id']) ?? __('common.someone'),
                        'date'     => displaydateformat($details['created_at']),
                        'datetime' => Displaydatetimeformat($details['reported_datetime']),
                    ]),
                    'icon'    => url('assets/images/notifcation.png'),
                    'module'  => 1,
                    'style'   => 'font-size: 1rem;',
                ];

                $this->notifyMobileAndEmail(
                    $details['review_by'],
                    $mobilePayload,
                    new HiraUpdateEmail($details)
                );
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Risk updated successfully',
                'data' => $hiraMain,
            ], 200);
        } catch (\Exception $error) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $error->getMessage(),
                'line' => $error->getLine(),
                'file' => $error->getFile(),
            ], 500);
        }
    }

    public function deleteHira(Request $request)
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
                    'message' => 'Risk ID is required',
                ], 400);
            }

            $id = $this->resolveId($request->id);
            $hira = $this->hira->find($id);
            if (!$hira) {
                return response()->json([
                    'status' => false,
                    'message' => 'Risk not found',
                ], 404);
            }

            $delete = $this->hira->deleterecord($id);
            if ($delete) {
                return response()->json([
                    'status' => true,
                    'message' => 'Risk deleted successfully',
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
                'file' => $ex->getFile(),
            ], 500);
        }
    }

    public function viewHira($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $hira_id = $this->resolveId($id);
            $user_id = $user->id;
            $user_type = $user->role;
            $userRoleId = getUserRoleId($user_id);
            $username = getUsername($user_id);
            $designation = getUserdesignation($user->designation_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');

            $hiraData = Hira_Model::query()
                ->select(
                    HIRA_MAIN . '.*',
                    COMP . '.company_name',
                    LOC . '.location_name',
                    UNT . '.unit_name',
                    DEPT . '.department_name',
                    PRO . '.project_name'
                )
                ->leftJoin(COMP, HIRA_MAIN . '.fk_company_id', '=', COMP . '.id')
                ->leftJoin(LOC, HIRA_MAIN . '.fk_location_id', '=', LOC . '.id')
                ->leftJoin(UNT, HIRA_MAIN . '.fk_unit_id', '=', UNT . '.id')
                ->leftJoin(DEPT, HIRA_MAIN . '.fk_department_id', '=', DEPT . '.id')
                ->leftJoin(PRO, HIRA_MAIN . '.fk_project_id', '=', PRO . '.id')
                ->where(HIRA_MAIN . '.main_auto_id', $hira_id)
                ->first();

            if (!$hiraData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Risk not found',
                ], 404);
            }

            $hiraData->status_text = $this->statusLabel($hiraData->hirarc_flow_status);
            $hiraData->review_by_name = !empty($hiraData->review_by) ? getUsername($hiraData->review_by) : null;

            $approvolData = $this->Hira_main_log->approvaldata($hira_id);
            $finalapprovaldata = $this->Hira_main_log->finalapprovaldata($hira_id);
            $reviewerApprovalData = $this->Hira_main_log->reviewerapprovaldata($hira_id);
            $verifierApprovalData = $this->Hira_main_log->verifierapprovaldata($hira_id);
            $approverApprovalData = $this->Hira_main_log->approverapprovaldata($hira_id);
            $hira_permission = HIRA_PER;

            $risks = $this->Hira_risk_flow
                ->where('fk_hirarc_main_id', $hira_id)
                ->get()
                ->map(function ($risk) {
                    $risk->hazards = $this->Hira_hazard_modal->where('main_risk_id', $risk->rp_auto_id)->where('hazard_status', 1)->get();
                    $risk->requiredActions = $this->Hira_ex_risk_modal->where('main_risk_id', $risk->rp_auto_id)->where('control_status', 1)->get();
                    $risk->latestActions = $this->Hira_cause_modal->where('main_risk_id', $risk->rp_auto_id)->where('cause_status', 1)->get();
                    return $risk;
                });

            $companyList = $this->company->select('id', 'company_name')->where('status', 1)->get();
            $locationList = $this->location->select('id', 'location_name', 'company_id')->where('status', 1)->get();
            $unitList = $this->unit->select('id', 'unit_name', 'company_id', 'location_id')->where('status', 1)->get();
            $departmentList = $this->department->select('id', 'department_name', 'company_id', 'location_id', 'unit_id')->where('status', 1)->get();
            $ProjectList = $this->project->select('id', 'project_name')->where('status', 1)->get();
            $employeeList = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', 2)->where('trash', 'NO')->get();

            return response()->json([
                'status' => true,
                'message' => 'Risk View',
                'data' => array_merge([
                    'user' => $user,
                    'user_id' => $user_id,
                    'username' => $username,
                    'designation' => $designation,
                    'user_type' => $user_type,
                    'userRoleId' => $userRoleId,
                    'currentDateTime' => $currentDateTime,
                    'hiraData' => $hiraData,
                    'risks' => $risks,
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                    'departmentList' => $departmentList,
                    'ProjectList' => $ProjectList,
                    'employeeList' => $employeeList,
                    'hira_permission' => $hira_permission,
                    'approvolData' => $approvolData,
                    'finalapprovaldata' => $finalapprovaldata,
                    'reviewerApprovalData' => $reviewerApprovalData,
                    'verifierApprovalData' => $verifierApprovalData,
                    'approverApprovalData' => $approverApprovalData,
                ], $this->dropdownOptions()),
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

    public function saveCADetails(Request $request)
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

            $id = $this->resolveId($request->atar_auto_id);
            if (empty($id)) {
                return response()->json([
                    'status' => false,
                    'message' => 'ATAR ID is required',
                ], 400);
            }

            $hiradata = $this->Hira_atar_flow->find($id);
            if (!$hiradata) {
                return response()->json([
                    'status' => false,
                    'message' => 'ATAR not found',
                ], 404);
            }

            if (!in_array((int) $hiradata->atar_app_status, [4, 7], true)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Corrective action cannot be submitted in the current ATAR status.',
                ], 422);
            }

            $validator = Validator::make(
                $request->all(),
                ['atar_assigner_desc' => 'required'],
                ['atar_assigner_desc.required' => __('hira.val_description_required')]
            );
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            $this->Hira_atar_flow->where('atar_auto_id', $id)->update([
                'atar_assign_hod_date' => todayDbdate(),
                'atar_app_status'      => 5,
                'atar_assign_hod_desc' => $request->atar_assigner_desc,
                'updated_by'           => $user->id,
            ]);

            $caAction = $this->HiraAction_log->create([
                'fk_atar_auto_main_id'      => $id,
                'fk_atar_assigner_login_id' => $request->atar_reporter_id ?? $user->id,
                'fk_atar_assigner_role_id'  => $request->atar_reporter_role_id ?? $user->role,
                'fk_atar_assigner_des_id'   => $request->atar_reporter_des_id ?? $user->designation_id,
                'fk_atar_ca_desc'           => $request->atar_assigner_desc,
                'fk_atar_ca_datetime'       => now(),
                'created_by'                => $user->id,
            ]);
            $ca_log_id = $caAction->ca_log_id;

            // Upload Images (supports single file or file array)
            if ($request->hasFile('useeafterfix')) {
                $files = $request->file('useeafterfix');
                $files = is_array($files) ? $files : [$files];
                $destinationPath = public_path('uploads/hira_atar_images/');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true, true);
                }

                foreach ($files as $file) {
                    if (!$file || !$file->isValid()) {
                        continue;
                    }
                    $fileExt = $file->getClientOriginalExtension();
                    $fileName = Str::uuid()->toString() . '.' . $fileExt;
                    $fileSize = $file->getSize();
                    $fileType = $file->getMimeType();
                    $file->move($destinationPath, $fileName);
                    $filePath = 'uploads/hira_atar_images/' . $fileName;

                    $this->Hira_atar_images->create([
                        'fk_atar_main_id' => $id,
                        'fk_ca_log_id'    => $ca_log_id,
                        'atar_file_type'  => '1',
                        'atar_filename'   => $fileName,
                        'atar_file_path'  => $filePath,
                        'atar_file_ext'   => $fileExt,
                        'atar_file_size'  => $fileSize,
                        'atar_filetype'   => $fileType,
                        'created_by'      => $user->id,
                    ]);
                }
            }

            $hiradata = $this->Hira_atar_flow->find($id);
            $details = [
                'atar_id'                  => $hiradata->atar_id,
                'atar_reporter_id'         => $hiradata->atar_reporter_id,
                'atar_reporter_desig_id'   => $hiradata->atar_reporter_desig_id,
                'atar_hsse_id'             => $hiradata->atar_hsse_id,
                'atar_report_datetime'     => $hiradata->atar_report_datetime,
                'atar_assign_unit_id'      => $hiradata->atar_assign_unit_id,
                'atar_hsse_desc'           => $hiradata->atar_hsse_desc,
                'atar_assign_target_date'  => $hiradata->atar_hsse_date,
                'atar_final_tar_date_time' => $hiradata->atar_final_tar_date_time ?? $hiradata->atar_hsse_date,
                'atar_assign_hod_desc'     => $hiradata->atar_assign_hod_desc,
                'atar_company_id'          => $hiradata->atar_company_id,
                'atar_location_id'         => $hiradata->atar_location_id,
                'atar_unit_id'             => $hiradata->atar_unit_id,
                'atar_department_id'       => $hiradata->atar_department_id,
            ];

            $HiraPermission = HIRA_PER;
            $employeeId = getMulEmpIds($HiraPermission['review']);
            $message = __('hira.waiting_for_reviewer_approval');
            $mobileData = [
                'title'   => $message,
                'message' => __('hira.reviewer_waiting_message', [
                    'assigner' => getUsername($details['atar_hsse_id']),
                    'assignee' => getUsername($details['atar_assign_unit_id']),
                    'date'     => Displaydatetimeformat($details['atar_assign_target_date']),
                ]),
                'icon'    => asset('assets/images/notifcation.png'),
                'module'  => 1,
                'style'   => 'font-size: 1rem;',
            ];

            $this->notifyMobileAndEmail(
                $employeeId,
                $mobileData,
                new AtarCaEmail($details)
            );

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'CA Details updated successfully',
                'data' => [
                    'atar_auto_id' => $id,
                    'ca_log_id' => $ca_log_id,
                    'details' => $details,
                ],
            ], 200);
        } catch (\Exception $ex) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
                'file' => $ex->getFile(),
            ], 500);
        }
    }

    public function getHiraVerifier($company)
    {
        $Empautid = DB::table(MAS_EMP)
            ->where('status', 2)
            ->where('trash', 'NO')
            ->where('company', $company)
            ->where('user_role', 6)
            ->get();
        if (!$Empautid->isEmpty()) {
            return $Empautid->pluck('user_id')->toArray();
        }
        return [];
    }

    public function riskMatrixList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $request->merge([
                'start'  => $request->start ?? 0,
                'length' => $request->length ?? 1000,
            ]);
            $data = $this->risk_master->list();

            $formattedData = collect($data['data'])->map(function ($row) {
                return [
                    'risk_rate_auto_id'   => $row->risk_rate_auto_id,
                    'severity'            => $row->severity,
                    'likelihood'          => $row->likelihood,
                    'risk_rate'           => $row->risk_rate ?? null,
                    'risk_level_col_code' => $row->risk_level_col_code ?? null,
                    'risk_rate_status'    => $row->risk_rate_status ?? null,
                    'risk_value'          => $row->risk_rate ?? $row->risk_value ?? null,
                    'risk_status'         => $row->risk_rate_status ?? $row->risk_status ?? null,
                    'risk_color'          => $row->risk_level_col_code ?? $row->risk_color ?? null,
                    'created_at'          => !empty($row->created_at) ? Displaydateformat($row->created_at) : null,
                    'updated_at'          => $row->updated_at,
                ];
            });

            return response()->json([
                'status' => true,
                'message' => 'Risk Matrix List',
                'total_records' => $data['total_records'] ?? 0,
                'filter_records' => $data['filter_records'] ?? ($data['total_records'] ?? 0),
                'count' => count($formattedData),
                'data' => $formattedData,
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
