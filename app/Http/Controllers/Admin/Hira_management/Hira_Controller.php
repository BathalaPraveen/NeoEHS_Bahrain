<?php

namespace App\Http\Controllers\Admin\Hira_management;

use Session;
use DateTime;
use Response;
use Exception;
use DataTables;
use App\Models\Admin\Master\Unit;
use Illuminate\Http\Request;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Project;
use App\Models\UserRole;
use App\Models\Admin\Master\Designation;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Hira_management\Hira_Model;
use App\Models\Admin\Hira_management\Hira_main_log;
use App\Models\Admin\Hira_management\Hira_atar_flow;
use App\Models\Admin\Hira_management\Hira_risk_flow;
use App\Models\Admin\Hira_management\Hira_hazard_modal;
use App\Models\Admin\Hira_management\Hira_ex_risk_modal;
use App\Models\Admin\Hira_management\Hira_cause_modal;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Hira_management\StatusMain;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\Hira_management\HiraEmail;
use App\Mail\Hira_management\HiraUpdateEmail;
use App\Mail\Hira_management\HiraApprovalEmail;
use App\Mail\Hira_management\HiraFinalApprovalEmail;
use App\Mail\Hira_management\HiraAtarEmail;
use App\Mail\Hira_management\HiraMainReviewerEmail;
use App\Mail\Hira_management\HiraMainVerifierEmail;
use App\Mail\Hira_management\HiraMainApproverEmail;

class Hira_Controller extends Controller
{
    private $hira;
    private $company;
    private $location;
    private $project;
    private $unit;
    private $UserRole;
    private $Designation;
    private $EmployeeType;
    private $employee;
    private $StatusMain;
    private $Hira_main_log;
    private $Hira_atar_flow;
    private $Hira_ex_risk_modal;
    private $Hira_hazard_modal;
    private $Hira_cause_modal;
    private $Hira_risk_flow;
    public function __construct()
    {
        $this->hira = new Hira_Model();
        $this->Hira_main_log = new Hira_main_log();
        $this->Hira_atar_flow = new Hira_atar_flow();
        $this->Hira_risk_flow = new Hira_risk_flow();
        $this->Hira_hazard_modal = new Hira_hazard_modal();
        $this->Hira_cause_modal = new Hira_cause_modal();
        $this->Hira_ex_risk_modal = new Hira_ex_risk_modal();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->project = new Project();
        $this->UserRole = new UserRole();
        $this->Designation = new Designation();
        $this->EmployeeType = new EmployeeType();
        $this->employee = new Employee();
        $this->StatusMain = new StatusMain();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->hira->list($request);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('reported_datetime', function ($row) {
                            return Displaydatetimeformat($row->reported_datetime);
                        })
                        ->addColumn('reviewed_by', function ($row) {
                            return $row->reviewed_by ?? '-';
                        })
                        ->addColumn('review_datetime', function ($row) {
                            return $row->review_datetime ?? '-';
                        })
                        ->addColumn('verified_by', function ($row) {
                            return $row->verified_by ?? '-';
                        })
                        ->addColumn('verifier_datetime', function ($row) {
                            return $row->verifier_datetime ?? '-';
                        })
                        ->addColumn('approved_by', function ($row) {
                            return $row->approved_by ?? '-';
                        })
                        ->addColumn('approve_datetime', function ($row) {
                            return $row->approve_datetime ?? '-';
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('hira/view/' . encryptId($row->main_auto_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('edit') && in_array($row->hirarc_flow_status, [0, 7, -3])) {
                                $btn .= '<a href="' . admin_url('hira/edit/' . encryptId($row->main_auto_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->main_auto_id) . '" data-login_id="' . encryptId($row->main_auto_id) . '" title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            if (CheckUserPermission('export')) {
                                $btn .= ' <a href="' . admin_url('hira/pdf/' . encryptId($row->main_auto_id)) . '" class="" title="' . __('common.pdf') . '">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'reported_datetime', 'status_text', 'reviewed_by', 'review_datetime', 'verified_by', 'verifier_datetime', 'approved_by', 'approve_datetime'])
                        ->setFilteredRecords($data['filter_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    report($ex);
                    return response()->json(['status' => 'error', 'msg' => __('hira.something_went_wrong_retry')], 406);
                }
            }
        }
        $companyList  = $this->company->CompanyList();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $ProjectList  = $this->project->ProjectList();
        $Hira_status  = Hira_status;
        $employeeList = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->where('trash', 'NO')->get();
        $Permission = HIRA_PER;
        $reviewerEmployees = $employeeList->filter(function ($emp) use ($Permission) {
            $roles = array_map('trim', explode(',', (string)$emp->user_role));
            return !empty(array_intersect($roles, (array)($Permission['review'] ?? [])));
        })->values();
        $verifierEmployees = $employeeList->filter(function ($emp) use ($Permission) {
            $roles = array_map('trim', explode(',', (string)$emp->user_role));
            return !empty(array_intersect($roles, (array)($Permission['verify'] ?? [])));
        })->values();
        $approverEmployees = $employeeList->filter(function ($emp) use ($Permission) {
            $roles = array_map('trim', explode(',', (string)$emp->user_role));
            return !empty(array_intersect($roles, (array)($Permission['approve'] ?? [])));
        })->values();
        $main_status = [
            '0' => __('common.open'),
            '1' => __('common.closed'),
        ];
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'Hira_status' => $Hira_status,
            'unitList' => $unitList,
            'ProjectList' => $ProjectList,
            'main_status' => $main_status,
            'reviewerEmployees' => $reviewerEmployees,
            'verifierEmployees' => $verifierEmployees,
            'approverEmployees' => $approverEmployees,
            // Dashboard Filter pass
            'month' => $request->get('month'),
            'hira_status' => $request->get('hira_status'),
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'fk_project_id' => $request->get('fk_project_id'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'dashboard_likelihood' => $request->get('likelihood'),
            'dashboard_severity' => $request->get('severity'),
            'dashboard_risk' => $request->get('risk_status'),
            'delete_url' => admin_url('hira/delete'),
        );
        return view('admin.hira_management.list', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->CompanyList();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $ProjectList  = $this->project->ProjectList();
            // $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            // dd($user);
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation(Auth::user()->designation_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $severity = ['' => __('hira.label_select_severity'), '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'];
            $likelihood = ['' => __('hira.label_select_likelihood'), '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'];
            $statusDatas = ['' => __('hira.select_status'), '1' => __('hira.status_low'), '2' => __('hira.status_moderate'), '3' => __('hira.status_high')];
            $RecoCntrlDatas = ['' => __('hira.select_recommendation_atar'), '1' => ' N/A', '2' => __('common.yes')];
            $atarStatus = ['' => __('hira.select_status'), '1' => __('common.open'), '2' => __('common.closed')];
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'ProjectList' => $ProjectList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'severity' => $severity,
                'likelihood' => $likelihood,
                'statusDatas' =>  $statusDatas,
                'RecoCntrlDatas' =>  $RecoCntrlDatas,
                'atarStatus' =>  $atarStatus,
            );
            // dd($data);
            return view('admin.hira_management.add', $data);
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            if ($request->action_type != 0) {
                $rules = [
                    'cont_company' => 'required|string|max:255',
                    'cont_location' => 'required|string|max:255',
                    'cont_unit' => 'required|string|max:255',
                    'cont_dept' => 'required|string|max:255',
                    'fk_project_id' => 'required|string|max:255',
                ];
                $messages = [
                    'cont_company.required' => __('hira.val_company_required'),
                    'cont_location.required' => __('hira.val_location_required'),
                    'cont_unit.required' => __('hira.val_unit_required'),
                    'cont_dept.required' => __('hira.val_department_required'),
                    'fk_project_id.required' => __('hira.val_project_required'),
                ];
            } else {
                $rules = [
                    'cont_company' => 'required|string|max:255',
                    'cont_location' => 'required|string|max:255',
                    'cont_unit' => 'required|string|max:255',
                    'cont_dept' => 'required|string|max:255',
                    'fk_project_id' => 'required|string|max:255',
                ];
                $messages = [
                    'cont_company.required' => __('hira.val_company_required'),
                    'cont_location.required' => __('hira.val_location_required'),
                    'cont_unit.required' => __('hira.val_unit_required'),
                    'cont_dept.required' => __('hira.val_department_required'),
                    'fk_project_id.required' => __('hira.val_project_required'),
                ];
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $id = $this->hira->store();
                $hira_log = $this->Hira_main_log->log_store($id->main_auto_id);
                $risk = $request->input('risk');
                // dd($risk);
                if (!empty($risk) && is_array($risk)) {
                    foreach ($risk as $row) {
                        $hasAnyValue =
                            !empty($row['department']) ||
                            !empty($row['activity']) ||
                            !empty($row['hira_no']) ||
                            !empty($row['severity']) ||
                            !empty($row['likelihood']) ||
                            !empty($row['risk_rate']) ||
                            (!empty($row['hazard']) && array_filter($row['hazard'])) ||
                            (!empty($row['latest_action']) && array_filter($row['latest_action'])) ||
                            (!empty($row['required_action']) && array_filter($row['required_action']));
                        if (!$hasAnyValue) {
                            continue;
                        }
                        // also avoid decrypt on null
                        $deptId = !empty($row['department']) ? decryptId($row['department']) : null;
                        $recYesText = '';
                        if (($row['recommendation'] ?? null) == 2) {
                            $recYesText = $row['rec_yes_text'] ?? '';
                        }
                        $status     = (int) ($row['status'] ?? 0);
                        $riskData = $this->Hira_risk_flow->create([
                            'fk_hirarc_main_id'       => $id->main_auto_id,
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
                            'risk_pro_end_status'     => $row['status'] ?? null,
                            'created_by'              => Auth::id(),
                            'created_at'              => now(),
                        ]);
                        $atarBase = [
                            'atar_main_hira_id'       => $id->main_auto_id,
                            'atar_fk_risk_id'         => $riskData->rp_auto_id,
                            'atar_reporter_type_id'   => Auth::user()->role,
                            'atar_reporter_id'        => Auth::id(),
                            'atar_reporter_desig_id'  => Auth::user()->designation_id,
                            'atar_company_id'         => decryptId($request->cont_company),
                            'atar_location_id'        => decryptId($request->cont_location),
                            'atar_unit_id'            => decryptId($request->cont_unit),
                            'atar_department_id'      => $deptId,
                            'atar_report_datetime'    => now(),
                            'atar_recommended'        => $recYesText,
                            'atar_app_status'         => 1,
                            'updated_at'              => now(),
                        ];
                        if ($status === 1) {
                            $locName = getLocationname(decryptId($request->cont_location));
                            $locFour = substr($locName, 0, 4);
                            $atarID  = getAtarNumberHiratar('HIR', $locFour, decryptId($request->cont_location));
                            $atarBase['atar_id']    = $atarID;
                            $atarBase['created_at'] = now();
                            $atar = Hira_atar_flow::create($atarBase);
                            if ((int)$request->action_type !== 0) {
                                $notfid = $atar->atar_auto_id ?? $atar->atar_auto_id ?? null;
                                $atar_uni_id = $atar->atar_id ?? $atar->atar_id ?? null;
                                $message = __('hira.hira_atar_created_notification') . ' - ' . ($atar_uni_id ?? '');
                                $img = url('assets/images/notifcation.png');
                                $mobilePayload = [
                                    'title'   => $message,
                                    'message' => __('hira.hira_atar_created_by', [
                                        'user' => getUsername(Auth::id()),
                                        'date' => displaydateformat(now()),
                                        'hira' => $id->hirarc_unique_id
                                    ]),
                                    'icon'    => $img,
                                    'module'  => 1,
                                    'style'   => 'font-size: 1rem;',
                                ];
                                $assignedUser = $id->review_by ?? null;
                                if (!empty($assignedUser)) {
                                    $officer_email = getUseremail($assignedUser);
                                    if (!empty($officer_email)) {
                                        Mail::to($officer_email)->queue(new HiraAtarEmail(['atar_id' => $atar_uni_id]));
                                    }
                                }
                                $notificationData = [
                                    'notification_type'    => 1,
                                    'module_type'          => 14,
                                    'notification_message' => $message,
                                    'mobile_notification'  => json_encode($mobilePayload),
                                    'web_link'             => 'hira_atar/view/' . encryptId($atar->atar_auto_id ?? $atar->atar_auto_id),
                                    'assigned_user'        => $assignedUser,
                                    'created_by'           => Auth::id(),
                                ];
                                notificationSave($notificationData);
                            }
                        }
                        if (!empty($row['hazard'])) {
                            foreach (array_filter($row['hazard']) as $hazard) {
                                $this->Hira_hazard_modal->create([
                                    'main_hirarc_id' => $id->main_auto_id,
                                    'main_risk_id'   => $riskData->rp_auto_id,
                                    'hazard_name'    => $hazard,
                                    'created_by'     => Auth::id(),
                                ]);
                            }
                        }
                        if (!empty($row['latest_action'])) {
                            foreach (array_filter($row['latest_action']) as $cause) {
                                $this->Hira_cause_modal->create([
                                    'main_hirarc_id' => $id->main_auto_id,
                                    'main_risk_id'   => $riskData->rp_auto_id,
                                    'cause_name'     => $cause,
                                    'created_by'     => Auth::id(),
                                ]);
                            }
                        }
                        if (!empty($row['required_action'])) {
                            foreach (array_filter($row['required_action']) as $control) {
                                $this->Hira_ex_risk_modal->create([
                                    'main_hirarc_id' => $id->main_auto_id,
                                    'main_risk_id'   => $riskData->rp_auto_id,
                                    'control_name'   => $control,
                                    'created_by'     => Auth::id(),
                                ]);
                            }
                        }
                    }
                }
                if ((int)$request->action_type !== 0) {
                    $details = [
                        'main_auto_id'               => $id->main_auto_id,
                        'hirarc_unique_id'           => $id->hirarc_unique_id,
                        'reporter_id'                => $id->reporter_id,
                        'reporter_designation_id'    => $id->reporter_designation_id,
                        'reported_datetime'          => $id->reported_datetime,
                        'fk_company_id'              => $id->fk_company_id,
                        'fk_location_id'             => $id->fk_location_id,
                        'fk_unit_id'                 => $id->fk_unit_id,
                        'fk_department_id'           => $id->fk_department_id,
                        'fk_project_id'              => $id->fk_project_id,
                        'review_by'                  => $id->review_by,     // can be null
                        'created_at'                 => $id->created_at,
                        'web_link'                   => admin_url('hira/view/' . encryptId($id->main_auto_id)),
                    ];
                    $notfid     = $details['main_auto_id'];
                    $employeeId = $details['review_by']; // reviewer user id
                    $message = __('hira.hira_created_notification') . ' - ' . ($details['hirarc_unique_id'] ?? '');
                    $img = url('assets/images/notifcation.png');
                    $mobilePayload = [
                        'title'   => $message,
                        'message' => __('hira.hira_created_by', [
                            'user' => getUsername($details['reporter_id']),
                            'date' => displaydateformat($details['created_at']),
                            'datetime' => Displaydatetimeformat($details['reported_datetime'])
                        ]),
                        'icon'    => $img,
                        'module'  => 1,
                        'style'   => 'font-size: 1rem;',
                    ];
                    if (!empty($employeeId)) {
                        $officer_email = getUseremail($employeeId);
                        if (!empty($officer_email)) {
                            Mail::to($officer_email)->queue(new HiraEmail($details));
                        }
                    }
                    $notificationData = [
                        'notification_type'    => 1,
                        'module_type'          => 14,
                        'notification_message' => $message,
                        'mobile_notification'  => json_encode($mobilePayload),
                        'web_link'             => 'hira/view/' . encryptId($notfid),
                        'assigned_user'        => $employeeId ?? null,
                        'created_by'           => Auth::id(),
                    ];
                    notificationSave($notificationData);
                }
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('hira.something_went_wrong_retry'));
            }
            return redirect(admin_url('hira/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect(admin_url('hira/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->main_auto_id);
            $hiraData = $this->hira->findOrFail($id);
            $risks = $this->Hira_risk_flow
                ->where('fk_hirarc_main_id', $id)
                ->get()
                ->map(function ($risk) {
                    $risk->hazards = $this->Hira_hazard_modal
                        ->where('main_risk_id', $risk->rp_auto_id)
                        ->where('hazard_status', 1)
                        ->get();
                    $risk->requiredActions = $this->Hira_ex_risk_modal
                        ->where('main_risk_id', $risk->rp_auto_id)
                        ->where('control_status', 1)
                        ->get();
                    $risk->latestActions = $this->Hira_cause_modal
                        ->where('main_risk_id', $risk->rp_auto_id)
                        ->where('cause_status', 1)
                        ->get();
                    return $risk;
                });
            $companyList = $this->company
                ->select('id', 'company_name')
                ->where('status', 1)
                ->get();
            $ProjectList = $this->project
                ->select('id', 'project_name')
                ->where('status', 1)
                ->get();
            $user = Auth::user();
            $user_id = Auth::id();
            $employeeList = $this->employee
                ->select('user_id', 'emp_name')
                ->where('status', 2)
                ->where('trash', 'NO')
                ->get();
            $severity = ['' => __('hira.label_select_severity'), '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'];
            $likelihood = ['' => __('hira.label_select_likelihood'), '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'];
            $RecoCntrlDatas = ['' => __('hira.select_recommendation_atar'), '1' => 'N/A', '2' => __('common.yes')];
            $statusDatas = ['' => __('hira.select_status'), '1' => __('hira.status_low'), '2' => __('hira.status_moderate'), '3' => __('hira.status_high')];
            $atarStatus = ['' => __('hira.select_status'), '1' => __('common.open'), '2' => __('common.closed')];
            return view('admin.hira_management.edit', compact(
                'hiraData',
                'risks',
                'companyList',
                'ProjectList',
                'employeeList',
                'severity',
                'likelihood',
                'statusDatas',
                'RecoCntrlDatas',
                'atarStatus'
            ));
        } catch (Exception $e) {
            report($e);
            abort(500);
        }
    }
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            $mainId = decryptId($request->id);
            $this->hira->updateHira($mainId);
            $hira_log = $this->Hira_main_log->log_store($mainId);
            $id = $this->hira->find($mainId);
            // dd($request->risk);
            foreach ($request->risk as $riskIndex => $row) {
                $isEmptyRow =
                    empty($row['department']) &&
                    empty($row['hira_no']) &&
                    empty($row['activity']) &&
                    empty($row['severity']) &&
                    empty($row['likelihood']) &&
                    empty($row['risk_rate']) &&
                    empty(array_filter($row['hazard_name'] ?? [])) &&
                    empty(array_filter($row['required_action'] ?? [])) &&
                    empty(array_filter($row['latest_action'] ?? []));
                if ($isEmptyRow) {
                    continue;
                }
                $recYesText = '';
                if (($row['recommendation'] ?? null) == 2) {
                    $recYesText = $row['rec_yes_text'] ?? '';
                }
                $status     = (int) ($row['status'] ?? 0);
                $hiddenRisk = $row['risk_id'] ?? null;
                $deptId = !empty($row['department']) ? decryptId($row['department']) : null;
                $riskData = [
                    'fk_hirarc_main_id'       => $mainId,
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
                    'risk_pro_end_status'     => $status,
                    'updated_by'              => Auth::id(),
                    'updated_at'              => now(),
                ];
                if (!empty($hiddenRisk)) {
                    Hira_risk_flow::where('rp_auto_id', $hiddenRisk)->update($riskData);
                    $riskId = $hiddenRisk;
                } else {
                    $riskData['created_by'] = Auth::id();
                    $riskData['created_at'] = now();
                    $riskModel = Hira_risk_flow::create($riskData);
                    $riskId = $riskModel->rp_auto_id;
                }
                $atarBase = [
                    'atar_main_hira_id'       => $mainId,
                    'atar_fk_risk_id'         => $riskId,
                    'atar_reporter_type_id'   => Auth::user()->role,
                    'atar_reporter_id'        => Auth::id(),
                    'atar_reporter_desig_id'  => Auth::user()->designation_id,
                    'atar_company_id'         => decryptId($request->cont_company),
                    'atar_location_id'        => decryptId($request->cont_location),
                    'atar_unit_id'            => decryptId($request->cont_unit),
                    'atar_department_id'      => $deptId,
                    'atar_report_datetime'    => now(),
                    'atar_recommended'        => $recYesText,
                    'atar_app_status'         => 1,
                    'updated_at'              => now(),
                ];
                if ($status === 1) {
                    $atarBase['atar_status'] = '1';
                    $exists = Hira_atar_flow::where('atar_fk_risk_id', $riskId)
                        ->where('atar_status', '1')
                        ->first();
                    if ($exists) {
                        Hira_atar_flow::where('atar_fk_risk_id', $riskId)->update($atarBase);
                        $atar = Hira_atar_flow::where('atar_fk_risk_id', $riskId)
                            ->where('atar_status', '1')
                            ->first();
                    } else {
                        $locName = getLocationname(decryptId($request->cont_location));
                        $locFour = substr($locName, 0, 4);
                        $atarID  = getAtarNumberHiratar('HIR', $locFour, decryptId($request->cont_location));
                        $atarBase['atar_id']    = $atarID;
                        $atarBase['created_at'] = now();
                        $atar = Hira_atar_flow::create($atarBase);
                    }
                    if ((int)$request->action_type !== 0) {
                        $notfid = $atar->atar_auto_id ?? $atar->atar_auto_id ?? null;
                        $atar_uni_id = $atar->atar_id ?? $atar->atar_id ?? null;
                        $message = __('hira.hira_atar_created_notification') . ' - ' . ($atar_uni_id ?? '');
                        $img = url('assets/images/notifcation.png');
                        $mobilePayload = [
                            'title'   => $message,
                            'message' => __('hira.hira_atar_created_by', [
                                'user' => getUsername(Auth::id()),
                                'date' => displaydateformat(now()),
                                'hira' => $id->hirarc_unique_id
                            ]),
                        ];
                        $assignedUser = $id->review_by ?? null;
                        if (!empty($assignedUser)) {
                            $officer_email = getUseremail($assignedUser);
                            if (!empty($officer_email)) {
                                Mail::to($officer_email)->queue(new HiraAtarEmail(['atar_id' => $atar_uni_id]));
                            }
                        }
                        $notificationData = [
                            'notification_type'    => 1,
                            'module_type'          => 14,
                            'notification_message' => $message,
                            'mobile_notification'  => json_encode($mobilePayload),
                            'web_link'             => 'hira_atar/view/' . encryptId($atar->atar_auto_id ?? $atar->atar_auto_id),
                            'assigned_user'        => $assignedUser,
                            'created_by'           => Auth::id(),
                        ];
                        notificationSave($notificationData);
                    }
                } else {
                    $atarBase['atar_status'] = '0';
                    Hira_atar_flow::where('atar_fk_risk_id', $riskId)->update($atarBase);
                }
                $hazNames = $row['hazard_name'] ?? [];
                $hazIds   = $row['haz_hidden_id'] ?? [];
                foreach ($hazNames as $h => $hazName) {
                    $hazName = trim((string)$hazName);
                    if ($hazName === '') continue;
                    $hazId = $hazIds[$h] ?? null;
                    if (!empty($hazId)) {
                        Hira_hazard_modal::where('haz_id', $hazId)->update([
                            'hazard_name' => $hazName,
                            'updated_by'  => Auth::id(),
                            'updated_at'  => now(),
                        ]);
                    } else {
                        Hira_hazard_modal::create([
                            'main_hirarc_id' => $mainId,
                            'main_risk_id'   => $riskId,
                            'hazard_name'    => $hazName,
                            'hazard_status'  => 1,
                            'created_by'     => Auth::id(),
                            'created_at'     => now(),
                        ]);
                    }
                }
                $laNames = $row['required_action'] ?? [];
                $laIds   = $row['required_action_id'] ?? [];
                foreach ($laNames as $l => $laName) {
                    $laName = trim((string)$laName);
                    if ($laName === '') continue;
                    $laId = $laIds[$l] ?? null;
                    if (!empty($laId)) {
                        Hira_ex_risk_modal::where('control_auto_id', $laId)->update([
                            'control_name' => $laName,
                            'updated_by'   => Auth::id(),
                            'updated_at'   => now(),
                        ]);
                    } else {
                        Hira_ex_risk_modal::create([
                            'main_hirarc_id' => $mainId,
                            'main_risk_id'   => $riskId,
                            'control_name'   => $laName,
                            'control_status' => 1,
                            'created_by'     => Auth::id(),
                            'created_at'     => now(),
                        ]);
                    }
                }
                $raNames = $row['latest_action'] ?? [];
                $raIds   = $row['latest_action_id'] ?? [];
                foreach ($raNames as $r => $raName) {
                    $raName = trim((string)$raName);
                    if ($raName === '') continue;
                    $raId = $raIds[$r] ?? null;
                    if (!empty($raId)) {
                        Hira_cause_modal::where('cause_auto_id', $raId)->update([
                            'cause_name' => $raName,
                            'updated_by' => Auth::id(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        Hira_cause_modal::create([
                            'main_hirarc_id' => $mainId,
                            'main_risk_id'   => $riskId,
                            'cause_name'     => $raName,
                            'cause_status'   => 1,
                            'created_by'     => Auth::id(),
                            'created_at'     => now(),
                        ]);
                    }
                }
            }
            $hiraData = $this->hira->find($mainId);
            if ((int)$request->action_type !== 0) {
                $details = [
                    'main_auto_id'               => $hiraData->main_auto_id,
                    'hirarc_unique_id'           => $hiraData->hirarc_unique_id,
                    'reporter_id'                => $hiraData->reporter_id,
                    'reporter_designation_id'    => $hiraData->reporter_designation_id,
                    'reported_datetime'          => $hiraData->reported_datetime,
                    'fk_company_id'              => $hiraData->fk_company_id,
                    'fk_location_id'             => $hiraData->fk_location_id,
                    'fk_unit_id'                 => $hiraData->fk_unit_id,
                    'fk_department_id'           => $hiraData->fk_department_id,
                    'fk_project_id'              => $hiraData->fk_project_id,
                    'review_by'                  => $hiraData->review_by,     // can be null
                    'created_at'                 => $hiraData->created_at,
                    'web_link'                   => admin_url('hira/view/' . encryptId($hiraData->main_auto_id)),
                ];
                $notfid     = $details['main_auto_id'];
                $employeeId = $details['review_by']; // reviewer user id
                $message = __('hira.hira_updated_notification') . ' - ' . ($details['hirarc_unique_id'] ?? '');
                $img = url('assets/images/notifcation.png');
                $mobilePayload = [
                    'title'   => $message,
                    'message' => __('hira.hira_updated_by', [
                        'user' => getUsername($details['reporter_id']) ?? __('common.someone'),
                        'date' => displaydateformat($details['created_at']),
                        'datetime' => Displaydatetimeformat($details['reported_datetime'])
                    ]),
                ];
                if (!empty($employeeId)) {
                    $officer_email = getUseremail($employeeId);
                    if (!empty($officer_email)) {
                        Mail::to($officer_email)->queue(new HiraUpdateEmail($details));
                    }
                }
                $notificationData = [
                    'notification_type'    => 1,
                    'module_type'          => 14,
                    'notification_message' => $message,
                    'mobile_notification'  => json_encode($mobilePayload),
                    'web_link'             => 'hira/view/' . encryptId($notfid),
                    'assigned_user'        => $employeeId ?? null,
                    'created_by'           => Auth::id(),
                ];
                notificationSave($notificationData);
            }
            DB::commit();
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('hira/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('hira.something_went_wrong_try_again_later'));
            return redirect(admin_url('hira/list'));
        }
    }
    public function view(Request $request)
    {
        try {
            $user = Auth::user();
            $user_id = Auth::id();
            $user_type = $user->role;
            $id = decryptId($request->main_auto_id);
            $hiraData = $this->hira->find($id);
            $approvolData = $this->Hira_main_log->approvaldata($id);
            $finalapprovaldata = $this->Hira_main_log->finalapprovaldata($id);
            $reviewerApprovalData = $this->Hira_main_log->reviewerapprovaldata($id);
            $verifierApprovalData = $this->Hira_main_log->verifierapprovaldata($id);
            $approverApprovalData = $this->Hira_main_log->approverapprovaldata($id);
            $hira_permission  = HIRA_PER;
            $userRoleId = getUserRoleId($user_id);
            $risks = $this->Hira_risk_flow
                ->where('fk_hirarc_main_id', $id)
                ->get()
                ->map(function ($risk) {
                    $risk->hazards = $this->Hira_hazard_modal
                        ->where('main_risk_id', $risk->rp_auto_id)
                        ->where('hazard_status', 1)
                        ->get();
                    $risk->requiredActions = $this->Hira_ex_risk_modal
                        ->where('main_risk_id', $risk->rp_auto_id)
                        ->where('control_status', 1)
                        ->get();
                    $risk->latestActions = $this->Hira_cause_modal
                        ->where('main_risk_id', $risk->rp_auto_id)
                        ->where('cause_status', 1)
                        ->get();
                    return $risk;
                });
            $companyList = $this->company
                ->select('id', 'company_name')
                ->where('status', 1)
                ->get();
            $ProjectList = $this->project
                ->select('id', 'project_name')
                ->where('status', 1)
                ->get();
            $user = Auth::user();
            $user_id = Auth::id();
            $employeeList = $this->employee
                ->select('user_id', 'emp_name')
                ->where('status', 2)
                ->where('trash', 'NO')
                ->get();
            $severity = ['' => __('hira.label_select_severity'), '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'];
            $likelihood = ['' => __('hira.label_select_likelihood'), '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'];
            $RecoCntrlDatas = ['' => __('hira.select_recommendation_atar'), '1' => 'N/A', '2' => __('common.yes')];
            $statusDatas = ['' => __('hira.select_status'), '1' => __('hira.status_low'), '2' => __('hira.status_moderate'), '3' => __('hira.status_high')];
            $atarStatus = ['' => __('hira.select_status'), '1' => __('common.open'), '2' => __('common.closed')];
            $data = array(
                'hiraData' => $hiraData,
                'user_id' => $user_id,
                'risks' => $risks,
                'companyList' => $companyList,
                'ProjectList' => $ProjectList,
                'employeeList' => $employeeList,
                'severity' => $severity,
                'likelihood' => $likelihood,
                'statusDatas' => $statusDatas,
                'atarStatus' => $atarStatus,
                'RecoCntrlDatas' => $RecoCntrlDatas,
                'hira_permission' => $hira_permission,
                'user_type' => $user_type,
                'userRoleId' => $userRoleId,
                'finalapprovaldata' => $finalapprovaldata,
                'approvolData' => $approvolData,
                'reviewerApprovalData' => $reviewerApprovalData,
                'verifierApprovalData' => $verifierApprovalData,
                'approverApprovalData' => $approverApprovalData,
            );
            // dd($risks);
            return view('admin.hira_management.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->hira->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('common.deleted_success_msg')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('hira.something_went_wrong_retry')], 406);
        }
    }
    public function DeleteHazard(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->Hira_hazard_modal->deleteRecord($id);
            return response()->json(['status' => 'success', 'msg' => __('hira.hazard_deleted_successfully')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('hira.something_went_wrong_retry')], 406);
        }
    }
    public function DeleteLatestReq(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->Hira_cause_modal->deleteRecord($id);
            return response()->json(['status' => 'success', 'msg' => __('hira.latest_action_deleted_successfully')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('hira.something_went_wrong_retry')], 406);
        }
    }
    public function DeleteReqAction(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->Hira_ex_risk_modal->deleteRecord($id);
            return response()->json(['status' => 'success', 'msg' => __('hira.required_action_deleted_successfully')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('hira.something_went_wrong_retry')], 406);
        }
    }
    public function deleteRiskRow(Request $request)
    {
        try {
            $request->validate([
                'risk_id' => 'required|integer',
            ]);
            $riskId = (int) $request->risk_id;
            // optional: check exists
            $exists = Hira_risk_flow::where('rp_auto_id', $riskId)->exists();
            if (!$exists) {
                return response()->json([
                    'status' => false,
                    'msg'    => __('hira.risk_row_not_found'),
                ], 404);
            }
            DB::transaction(function () use ($riskId) {
                Hira_hazard_modal::where('main_risk_id', $riskId)->update([
                    'hazard_status' => 0,
                    'trash'         => 'YES',
                    'updated_at'    => now(),
                ]);
                Hira_ex_risk_modal::where('main_risk_id', $riskId)->update([
                    'control_status' => 0,
                    'trash'          => 'YES',
                    'updated_at'     => now(),
                ]);
                Hira_cause_modal::where('main_risk_id', $riskId)->update([
                    'cause_status' => 0,
                    'trash'        => 'YES',
                    'updated_at'   => now(),
                ]);
                Hira_risk_flow::where('rp_auto_id', $riskId)->update([
                    'risk_pro_status' => 0,     // keep if column exists
                    'trash'       => 'YES',
                    'updated_at'  => now(),
                ]);
                Hira_atar_flow::where('atar_fk_risk_id', $riskId)->update([
                    'atar_status' => '0',
                    'updated_at'  => now(),
                ]);
            });
            return response()->json([
                'status' => true,
                'msg'    => __('hira.risk_row_deleted_successfully'),
            ]);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json([
                'status' => false,
                'msg'    => __('hira.something_went_wrong_retry'),
            ], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->hira->exportdata();
            $hira_status = Hira_status;
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('hira.label_hira_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('common.project_name'),
                __('hira.label_doc_no'),
                __('hira.label_activity_details'),
                __('common.reported_date_time'),
                __('hira.col_reviewed_by'),
                __('hira.col_reviewed_date_time'),
                __('hira.col_verifier_by'),
                __('hira.col_verified_date_time'),
                __('hira.col_approved_by'),
                __('hira.col_approved_date_time'),
                __('common.status'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->hirarc_unique_id;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =   $data->project_name;
                $export[] =  $data->hira_no;
                $export[] =  $data->activity_details;
                $export[] =  Displaydatetimeformat($data->reported_datetime);
                $export[] =  $data->reviewed_by;
                $export[] =  $data->review_datetime;
                $export[] =  $data->verified_by;
                $export[] =  $data->verifier_datetime;
                $export[] =  $data->approved_by;
                $export[] =  $data->approve_datetime;
                $text = strip_tags($hira_status[$data->hirarc_flow_status] ?? '');
                $export[] = substr($text, 0, 50);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('hira.hira_management') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->hira->exportdata();
            $hira_status = Hira_status;
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('hira.label_hira_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('common.project_name'),
                __('hira.label_doc_no'),
                __('hira.label_activity_details'),
                __('common.reported_date_time'),
                __('hira.col_reviewed_by'),
                __('hira.col_reviewed_date_time'),
                __('hira.col_verifier_by'),
                __('hira.col_verified_date_time'),
                __('hira.col_approved_by'),
                __('hira.col_approved_date_time'),
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('hira.hira_management'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('admin.hira_management.import_pdf', $data);
            $html = $view->render();
            // dd($html);
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('hira.hira_management_pdf_filename_capital');
            if (!str_ends_with(strtolower($filename), '.pdf')) {
                $filename .= '.pdf';
            }
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function saveApproveDetails(Request $request)
    {
        $Permission = HIRA_PER;
        $id = $request->main_auto_id;
        try {
            $rules = [
                'hira_approval_reason' => 'required',
            ];
            $messages = [
                'hira_approval_reason.required' => __('hira.val_description_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->hira->hiraApprove($id);
                $ca_log_id = $this->Hira_main_log->hiraApprove($id);
                $hiradata = $this->hira->find($id);
                $details = [
                    'main_auto_id'               => $hiradata->main_auto_id,
                    'hirarc_unique_id'           => $hiradata->hirarc_unique_id,
                    'reporter_id'                => $hiradata->reporter_id,
                    'reporter_designation_id'    => $hiradata->reporter_designation_id,
                    'reported_datetime'          => $hiradata->reported_datetime,
                    'fk_company_id'              => $hiradata->fk_company_id,
                    'fk_location_id'             => $hiradata->fk_location_id,
                    'fk_unit_id'                 => $hiradata->fk_unit_id,
                    'fk_department_id'           => $hiradata->fk_department_id,
                    'fk_project_id'              => $hiradata->fk_project_id,
                    'review_by'                  => $hiradata->review_by,     // can be null
                    'created_at'                 => $hiradata->created_at,
                    'hirarc_flow_status'         => $hiradata->hirarc_flow_status,
                    'reported_hod_id'            => $hiradata->reported_hod_id,
                    'hod_reason'                 => $hiradata->hod_reason,
                    'web_link'                   => admin_url('hira/view/' . encryptId($hiradata->main_auto_id)),
                ];
                $notfid     = $details['main_auto_id'];
                // reviewer user id
                if ($details['hirarc_flow_status'] == 3) {
                    $message = __('hira.reviewer_approved_waiting_verifier', [
                        'id' => $details['hirarc_unique_id']
                    ]);
                } else {
                    $message = __('hira.reviewer_rejected_hira');
                }
                $img = url('assets/images/notifcation.png');
                $notificationMessage = getUsername($details['reported_hod_id']) . ' has ';
                if ($details['hirarc_flow_status'] == 3) {
                    $notificationMessage .= __('hira.approved_waiting_verifier');
                    $verifier = $this->getHiraVerifier($details['fk_company_id']);
                    $employeeId = array_unique($verifier);
                } else {
                    $notificationMessage .= __('common.rejected');
                    $employeeId = $details['reporter_id'];
                }
                $mobilePayload = [
                    'title'   => $message,
                    'message' =>  $notificationMessage,
                    'icon'    => $img,
                    'module'  => 1,
                    'style'   => 'font-size: 1rem;',
                ];
                $assignedUser = is_array($employeeId)
                    ? implode(',', array_filter(array_map('strval', $employeeId)))
                    : (string) $employeeId;
                if (!empty($employeeId)) {
                    $officer_email = getUseremail($assignedUser);
                    if (!empty($officer_email)) {
                        Mail::to($officer_email)->queue(new HiraApprovalEmail($details));
                    }
                }
                $notificationData = [
                    'notification_type'    => 1,
                    'module_type'          => 14,
                    'notification_message' => $message,
                    'mobile_notification'  => json_encode($mobilePayload),
                    'web_link'             => 'hira/view/' . encryptId($notfid),
                    'assigned_user'        => $assignedUser ?? null,
                    'created_by'           => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('hira.something_went_wrong_retry'));
            }
            return redirect(admin_url('hira/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect(admin_url('hira/list'));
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
    public function getHiraReviewer($company)
    {
        $Empautid = DB::table(MAS_EMP)
            ->where('status', 2)
            ->where('trash', 'NO')
            ->where('company', $company)
            ->where('user_role', 15)
            ->get();
        if (!$Empautid->isEmpty()) {
            return $Empautid->pluck('user_id')->toArray();
        }
        return [];
    }
    public function saveFinalApproveDetails(Request $request)
    {
        $Permission = HIRA_PER;
        $id = $request->main_auto_id;
        try {
            $rules = [
                'hira_approval_reason' => 'required',
            ];
            $messages = [
                'hira_approval_reason.required' => __('hira.val_description_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->hira->hiraFinalApprove($id);
                $ca_log_id = $this->Hira_main_log->hiraFinalApprove($id);
                $hiradata = $this->hira->find($id);
                $details = [
                    'main_auto_id'               => $hiradata->main_auto_id,
                    'hirarc_unique_id'           => $hiradata->hirarc_unique_id,
                    'reporter_id'                => $hiradata->reporter_id,
                    'reporter_designation_id'    => $hiradata->reporter_designation_id,
                    'reported_datetime'          => $hiradata->reported_datetime,
                    'fk_company_id'              => $hiradata->fk_company_id,
                    'fk_location_id'             => $hiradata->fk_location_id,
                    'fk_unit_id'                 => $hiradata->fk_unit_id,
                    'fk_department_id'           => $hiradata->fk_department_id,
                    'fk_project_id'              => $hiradata->fk_project_id,
                    'review_by'                  => $hiradata->review_by,     // can be null
                    'created_at'                 => $hiradata->created_at,
                    'hirarc_flow_status'         => $hiradata->hirarc_flow_status,
                    'reported_hod_id'            => $hiradata->reported_hod_id,
                    'hod_reason'                 => $hiradata->hod_reason,
                    'reported_hsse_id'           => $hiradata->reported_hsse_id,
                    'hsse_reason'                => $hiradata->hsse_reason,
                    'web_link'                   => admin_url('hira/view/' . encryptId($hiradata->main_auto_id)),
                ];
                $notfid     = $details['main_auto_id'];
                // reviewer user id
                if ($details['hirarc_flow_status'] == 4) {
                    $message = __('hira.verifier_approved_completed', [
                        'id' => $details['hirarc_unique_id']
                    ]);
                } else {
                    $message = __('hira.verifier_rejected_hira');
                }
                $img = url('assets/images/notifcation.png');
                $notificationMessage = getUsername($details['reported_hod_id']) . ' has ';
                if ($details['hirarc_flow_status'] == 4) {
                    $notificationMessage .= __('hira.approved_hira_completed');
                    $reviewer  = $details['review_by'];
                    $employeeId = array_unique(array_filter(array_merge((array) $details['reporter_id'], (array) $reviewer)));
                } else {
                    $notificationMessage .= __('common.rejected');
                    $employeeId = $details['reporter_id'];
                }
                $mobilePayload = [
                    'title'   => $message,
                    'message' =>  $notificationMessage,
                    'icon'    => $img,
                    'module'  => 1,
                    'style'   => 'font-size: 1rem;',
                ];
                $assignedUser = is_array($employeeId)
                    ? implode(',', array_filter(array_map('strval', $employeeId)))
                    : (string) $employeeId;
                if (!empty($employeeId)) {
                    $officer_email = getUseremail($assignedUser);
                    if (!empty($officer_email)) {
                        Mail::to($officer_email)->queue(new HiraFinalApprovalEmail($details));
                    }
                }
                $notificationData = [
                    'notification_type'    => 1,
                    'module_type'          => 14,
                    'notification_message' => $message,
                    'mobile_notification'  => json_encode($mobilePayload),
                    'web_link'             => 'hira/view/' . encryptId($notfid),
                    'assigned_user'        => $assignedUser ?? null,
                    'created_by'           => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('hira.something_went_wrong_retry'));
            }
            return redirect(admin_url('hira/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect(admin_url('hira/list'));
        }
    }

    public function saveMainReviewerApprove(Request $request)
    {
        $id = $request->main_auto_id;
        $Permission = HIRA_PER;
        $userRoleId = getUserRoleId(Auth::id());
        if (
            !array_intersect($userRoleId, $Permission['review']) &&
            !array_intersect($userRoleId, $Permission['view_supadmin'])
        ) {
            Session::flash('error', __('master.unauthorized'));
            return redirect()->back();
        }
        try {
            $hira = $this->hira->find($id);
            if (!$hira) {
                Session::flash('error', __('common.data_not_found'));
                return redirect()->back();
            }
            if (!in_array((int) $hira->hirarc_flow_status, [1, 2, 10], true)) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect(admin_url('hira/list'));
            }
            $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
            $isReject  = strtolower((string)($request->reject ?? '')) === 'reject' || strtolower((string)($request->approve ?? '')) === 'reject';
            if (!$isApprove && !$isReject) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect()->back()->withInput();
            }
            $rules = [
                'main_reviewer_res' => 'required',
            ];
            $messages = [
                'main_reviewer_res.required' => __('common.reason_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $this->Hira_main_log->main_reviewerapproval($id);
            $this->hira->mainReviewerApprove($id);

            $hira = $this->hira->find($id);
            $isApprove = strtolower((string)$request->approve) === 'approve';
            $details = [
                'main_auto_id'            => $hira->main_auto_id,
                'hirarc_unique_id'        => $hira->hirarc_unique_id,
                'reporter_id'             => $hira->reporter_id,
                'reporter_designation_id' => $hira->reporter_designation_id,
                'reported_datetime'       => $hira->reported_datetime,
                'fk_company_id'           => $hira->fk_company_id,
                'fk_location_id'          => $hira->fk_location_id,
                'fk_unit_id'              => $hira->fk_unit_id,
                'fk_department_id'        => $hira->fk_department_id,
                'fk_project_id'           => $hira->fk_project_id,
                'review_by'               => $hira->review_by,
                'hirarc_flow_status'      => $hira->hirarc_flow_status,
                'reported_hod_id'         => Auth::id(),
                'hod_reason'              => $request->main_reviewer_res,
                'created_at'              => $hira->created_at,
                'web_link'                => 'hira/view/' . encryptId($hira->main_auto_id),
            ];

            if ($isApprove) {
                $assignedUsers = getMulEmpIds($Permission['verify']);
                if (empty($assignedUsers)) {
                    $assignedUsers = [$hira->reporter_id];
                }
                $assignedUsers = array_unique(array_filter($assignedUsers));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraMainReviewerEmail($details));
                }
                $notifMsg = __('hira.approved_waiting_verifier') . ' - ' . ($hira->hirarc_unique_id ?? '');
            } else {
                $assignedUsers = array_unique(array_filter([$hira->reporter_id]));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraMainReviewerEmail($details));
                }
                $notifMsg = __('hira.reviewer_rejected_hira') . ' - ' . ($hira->hirarc_unique_id ?? '');
            }

            notificationSave([
                'notification_type'    => 1,
                'module_type'          => 14,
                'notification_message' => $notifMsg,
                'mobile_notification'  => json_encode([
                    'title'   => $notifMsg,
                    'message' => $notifMsg,
                    'icon'    => url('assets/images/notifcation.png'),
                    'module'  => 1,
                ]),
                'web_link'      => 'hira/view/' . encryptId($id),
                'assigned_user' => implode(',', $assignedUsers),
                'created_by'    => Auth::id(),
            ]);

            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('hira/list'));
        } catch (Exception $ex) {
            Log::error('Error in saveMainReviewerApprove: ' . $ex->getMessage());
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect()->back();
        }
    }

    public function saveMainVerifierApprove(Request $request)
    {
        $id = $request->main_auto_id;
        $Permission = HIRA_PER;
        $userRoleId = getUserRoleId(Auth::id());
        if (
            !array_intersect($userRoleId, $Permission['verify']) &&
            !array_intersect($userRoleId, $Permission['view_supadmin'])
        ) {
            Session::flash('error', __('master.unauthorized'));
            return redirect()->back();
        }
        try {
            $hira = $this->hira->find($id);
            if (!$hira) {
                Session::flash('error', __('common.data_not_found'));
                return redirect()->back();
            }
            if (!in_array((int) $hira->hirarc_flow_status, [6, 12], true)) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect(admin_url('hira/list'));
            }
            $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
            $isReject  = strtolower((string)($request->reject ?? '')) === 'reject' || strtolower((string)($request->approve ?? '')) === 'reject';
            if (!$isApprove && !$isReject) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect()->back()->withInput();
            }
            $rules = [
                'main_verifier_res' => 'required',
            ];
            $messages = [
                'main_verifier_res.required' => __('common.reason_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $this->Hira_main_log->main_verifierapproval($id);
            $this->hira->mainVerifierApprove($id);

            $hira = $this->hira->find($id);
            $isApprove = strtolower((string)$request->approve) === 'approve';
            $details = [
                'main_auto_id'            => $hira->main_auto_id,
                'hirarc_unique_id'        => $hira->hirarc_unique_id,
                'reporter_id'             => $hira->reporter_id,
                'reporter_designation_id' => $hira->reporter_designation_id,
                'reported_datetime'       => $hira->reported_datetime,
                'fk_company_id'           => $hira->fk_company_id,
                'fk_location_id'          => $hira->fk_location_id,
                'fk_unit_id'              => $hira->fk_unit_id,
                'fk_department_id'        => $hira->fk_department_id,
                'fk_project_id'           => $hira->fk_project_id,
                'review_by'               => $hira->review_by,
                'hirarc_flow_status'      => $hira->hirarc_flow_status,
                'reported_hsse_id'        => Auth::id(),
                'hsse_reason'             => $request->main_verifier_res,
                'created_at'              => $hira->created_at,
                'web_link'                => 'hira/view/' . encryptId($hira->main_auto_id),
            ];

            if ($isApprove) {
                $assignedUsers = getMulEmpIds($Permission['approve']);
                if (empty($assignedUsers)) {
                    $assignedUsers = [$hira->reporter_id];
                }
                $assignedUsers = array_unique(array_filter($assignedUsers));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraMainVerifierEmail($details));
                }
                $notifMsg = __('hira.waiting_approver_approval') . ' - ' . ($hira->hirarc_unique_id ?? '');
            } else {
                $assignedUsers = getMulEmpIds($Permission['review']);
                if (empty($assignedUsers)) {
                    $assignedUsers = [$hira->reporter_id];
                }
                $assignedUsers = array_unique(array_filter($assignedUsers));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraMainVerifierEmail($details));
                }
                $notifMsg = __('hira.verifier_rejected_hira') . ' - ' . ($hira->hirarc_unique_id ?? '');
            }

            notificationSave([
                'notification_type'    => 1,
                'module_type'          => 14,
                'notification_message' => $notifMsg,
                'mobile_notification'  => json_encode([
                    'title'   => $notifMsg,
                    'message' => $notifMsg,
                    'icon'    => url('assets/images/notifcation.png'),
                    'module'  => 1,
                ]),
                'web_link'      => 'hira/view/' . encryptId($id),
                'assigned_user' => implode(',', $assignedUsers),
                'created_by'    => Auth::id(),
            ]);

            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('hira/list'));
        } catch (Exception $ex) {
            Log::error('Error in saveMainVerifierApprove: ' . $ex->getMessage());
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect()->back();
        }
    }

    public function saveMainApproverApprove(Request $request)
    {
        $id = $request->main_auto_id;
        $Permission = HIRA_PER;
        $userRoleId = getUserRoleId(Auth::id());
        if (
            !array_intersect($userRoleId, $Permission['approve']) &&
            !array_intersect($userRoleId, $Permission['view_supadmin'])
        ) {
            Session::flash('error', __('master.unauthorized'));
            return redirect()->back();
        }
        try {
            $hira = $this->hira->find($id);
            if (!$hira) {
                Session::flash('error', __('common.data_not_found'));
                return redirect()->back();
            }
            if ((int) $hira->hirarc_flow_status !== 11) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect(admin_url('hira/list'));
            }
            $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
            $isReject  = strtolower((string)($request->reject ?? '')) === 'reject' || strtolower((string)($request->approve ?? '')) === 'reject';
            if (!$isApprove && !$isReject) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect()->back()->withInput();
            }
            $rules = [
                'main_approver_res' => 'required',
            ];
            $messages = [
                'main_approver_res.required' => __('common.reason_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $this->Hira_main_log->main_approverapproval($id);
            $this->hira->mainApproverApprove($id);

            $hira = $this->hira->find($id);
            $isApprove = strtolower((string)$request->approve) === 'approve';
            $details = [
                'main_auto_id'            => $hira->main_auto_id,
                'hirarc_unique_id'        => $hira->hirarc_unique_id,
                'reporter_id'             => $hira->reporter_id,
                'reporter_designation_id' => $hira->reporter_designation_id,
                'reported_datetime'       => $hira->reported_datetime,
                'fk_company_id'           => $hira->fk_company_id,
                'fk_location_id'          => $hira->fk_location_id,
                'fk_unit_id'              => $hira->fk_unit_id,
                'fk_department_id'        => $hira->fk_department_id,
                'fk_project_id'           => $hira->fk_project_id,
                'review_by'               => $hira->review_by,
                'hirarc_flow_status'      => $hira->hirarc_flow_status,
                'reported_app_id'         => Auth::id(),
                'app_reason'              => $request->main_approver_res,
                'created_at'              => $hira->created_at,
                'web_link'                => 'hira/view/' . encryptId($hira->main_auto_id),
            ];

            if ($isApprove) {
                $assignedUsers = array_unique(array_filter(array_merge(
                    [$hira->reporter_id],
                    getMulEmpIds($Permission['review']),
                    getMulEmpIds($Permission['verify'])
                )));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraMainApproverEmail($details));
                }
                $notifMsg = __('hira.approver_approved_completed', ['id' => $hira->hirarc_unique_id]);
            } else {
                $assignedUsers = getMulEmpIds($Permission['verify']);
                if (empty($assignedUsers)) {
                    $assignedUsers = [$hira->reporter_id];
                }
                $assignedUsers = array_unique(array_filter($assignedUsers));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraMainApproverEmail($details));
                }
                $notifMsg = __('hira.approver_rejected_hira') . ' - ' . ($hira->hirarc_unique_id ?? '');
            }

            notificationSave([
                'notification_type'    => 1,
                'module_type'          => 14,
                'notification_message' => $notifMsg,
                'mobile_notification'  => json_encode([
                    'title'   => $notifMsg,
                    'message' => $notifMsg,
                    'icon'    => url('assets/images/notifcation.png'),
                    'module'  => 1,
                ]),
                'web_link'      => 'hira/view/' . encryptId($id),
                'assigned_user' => implode(',', $assignedUsers),
                'created_by'    => Auth::id(),
            ]);

            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('hira/list'));
        } catch (Exception $ex) {
            Log::error('Error in saveMainApproverApprove: ' . $ex->getMessage());
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect()->back();
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $id = decryptId($request->main_auto_id);
            $hiraData = $this->hira->find($id);
            $approvolData = $this->Hira_main_log->approvaldata($id);
            $finalapprovaldata = $this->Hira_main_log->finalapprovaldata($id);
            $reviewerApprovalData = $this->Hira_main_log->reviewerapprovaldata($id);
            $verifierApprovalData = $this->Hira_main_log->verifierapprovaldata($id);
            $approverApprovalData = $this->Hira_main_log->approverapprovaldata($id);
            $risks = $this->Hira_risk_flow
                ->where('fk_hirarc_main_id', $id)
                ->get()
                ->map(function ($risk) {
                    $risk->hazards = $this->Hira_hazard_modal
                        ->where('main_risk_id', $risk->rp_auto_id)
                        ->where('hazard_status', 1)
                        ->get();
                    $risk->requiredActions = $this->Hira_ex_risk_modal
                        ->where('main_risk_id', $risk->rp_auto_id)
                        ->where('control_status', 1)
                        ->get();
                    $risk->latestActions = $this->Hira_cause_modal
                        ->where('main_risk_id', $risk->rp_auto_id)
                        ->where('cause_status', 1)
                        ->get();
                    return $risk;
                });
            $companyList = $this->company
                ->select('id', 'company_name')
                ->where('status', 1)
                ->get();
            $ProjectList = $this->project
                ->select('id', 'project_name')
                ->where('status', 1)
                ->get();
            $user = Auth::user();
            $user_id = Auth::id();
            $employeeList = $this->employee
                ->select('user_id', 'emp_name')
                ->where('status', 2)
                ->where('trash', 'NO')
                ->get();
            $severity = ['' => __('hira.label_select_severity'), '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'];
            $likelihood = ['' => __('hira.label_select_likelihood'), '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'];
            $RecoCntrlDatas = ['' => __('hira.select_recommendation_atar'), '1' => 'N/A', '2' => __('common.yes')];
            $statusDatas = ['' => __('hira.select_status'), '1' => __('hira.status_low'), '2' => __('hira.status_moderate'), '3' => __('hira.status_high')];
            $atarStatus = ['' => __('hira.select_status'), '1' => __('common.open'), '2' => __('common.closed')];
            $data = array(
                'pagetitle' => __('hira.hira_management'),
                'hiraData' => $hiraData,
                'user_id' => $user_id,
                'risks' => $risks,
                'companyList' => $companyList,
                'ProjectList' => $ProjectList,
                'employeeList' => $employeeList,
                'severity' => $severity,
                'likelihood' => $likelihood,
                'statusDatas' => $statusDatas,
                'atarStatus' => $atarStatus,
                'RecoCntrlDatas' => $RecoCntrlDatas,
                'approvolData' => $approvolData,
                'finalapprovaldata' => $finalapprovaldata,
                'reviewerApprovalData' => $reviewerApprovalData,
                'verifierApprovalData' => $verifierApprovalData,
                'approverApprovalData' => $approverApprovalData,
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('admin.hira_management.action_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('hira.hira_management_pdf_filename');
            if (!str_ends_with(strtolower($filename), '.pdf')) {
                $filename .= '.pdf';
            }
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function getRiskMatrixColor(Request $request)
    {
        $severity   = $request->seve_val;
        $likelihood = $request->likel_val;
        if (!$severity || !$likelihood) {
            return response()->json([
                'status' => false
            ]);
        }
        $risk = DB::table('hira_risk_rate')
            ->where('severity', $severity)
            ->where('likelihood', $likelihood)
            ->first();
        // dd($request);
        if ($risk) {
            return response()->json([
                'status'    => true,
                'risk_rate' => $risk->risk_rate,
                'clr_code'  => $risk->risk_level_col_code
            ]);
        }
        return response()->json([
            'status' => false
        ]);
    }
}
