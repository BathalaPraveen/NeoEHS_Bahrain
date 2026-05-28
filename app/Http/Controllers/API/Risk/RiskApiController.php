<?php

namespace App\Http\Controllers\API\Risk;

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
use App\Models\Admin\Hira_management\HiraAction_log;
use App\Models\Admin\Hira_management\Hira_cause_modal;
use App\Models\Admin\Hira_management\Risk_Master_Model;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Admin\Employee;
use App\Models\Admin\Hira_management\StatusMain;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\Hira_management\HiraEmail;
use App\Mail\Hira_management\HiraUpdateEmail;
use App\Mail\Hira_management\HiraApprovalEmail;
use App\Mail\Hira_management\HiraFinalApprovalEmail;
use App\Mail\Hira_management\HiraAtarEmail;
use App\Mail\Hira_management\AtarCaEmail;



class RiskApiController extends Controller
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
    private $HiraAction_log;
    private $risk_master;


    public function __construct()
    {

        $this->hira = new Hira_Model();
        $this->Hira_main_log = new Hira_main_log();
        $this->Hira_atar_flow = new Hira_atar_flow();
        $this->Hira_risk_flow = new Hira_risk_flow();
        $this->Hira_hazard_modal = new Hira_hazard_modal();
        $this->Hira_cause_modal = new Hira_cause_modal();
        $this->Hira_ex_risk_modal = new Hira_ex_risk_modal();

        $this->risk_master = new Risk_Master_Model();

        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->project = new Project();

        $this->UserRole = new UserRole();
        $this->Designation = new Designation();
        $this->EmployeeType = new EmployeeType();

        $this->employee = new Employee();
        $this->StatusMain = new StatusMain();
        $this->HiraAction_log = new HiraAction_log();
    }

    public function Add()
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $companyList = $this->company
                ->select('id', 'company_name')
                ->where('status', '1')
                ->get();

            $locationList = $this->location
                ->select('id', 'location_name')
                ->where('status', '1')
                ->get();

            $unitList = $this->unit
                ->select('id', 'unit_name')
                ->where('status', '1')
                ->get();

            $projectList = $this->project
                ->select('id', 'project_name')
                ->where('status', '1')
                ->get();

            $user_id = $user->id;

            $user_type = $user->designation_id;

            $username = getUsername($user_id);

            $Designation = getUserdesignation($user_type);

            $currentDateTime = Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');

            $severity = [
                '' => 'Select Severity',
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
                '5' => '5'
            ];

            $likelihood = [
                '' => 'Select Likelihood',
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
                '5' => '5'
            ];

            $statusDatas = [
                '' => 'Select Status',
                '1' => 'Low',
                '2' => 'Moderate',
                '3' => 'High'
            ];

            $RecoCntrlDatas = [
                '' => 'Select Recommendation (ATAR)',
                '1' => 'N/A',
                '2' => 'Yes'
            ];

            $atarStatus = [
                '' => 'Select Status',
                '1' => 'Open',
                '2' => 'Closed'
            ];

            $data = [

                'companyList' => $companyList,

                'locationList' => $locationList,

                'unitList' => $unitList,

                'projectList' => $projectList,

                'username' => $username,

                'user_id' => $user_id,

                'user' => $user,

                'currentDateTime' => $currentDateTime,

                'Designation' => $Designation,

                'severity' => $severity,

                'likelihood' => $likelihood,

                'statusDatas' => $statusDatas,

                'RecoCntrlDatas' => $RecoCntrlDatas,

                'atarStatus' => $atarStatus,
            ];

            return response()->json([
                'status' => true,
                'message' => 'Risk Add Data',
                'data' => $data
            ], 200);
        } catch (\Exception $ex) {

            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
                'file' => $ex->getFile()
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
                    'message' => 'Unauthenticated'
                ], 401);
            }

            if ($request->action_type != 0) {

                $rules = [

                    'cont_company'   => 'required',
                    'cont_location'  => 'required',
                    'cont_unit'      => 'required',
                    'cont_dept'      => 'required',
                    'fk_project_id'  => 'required',
                ];

                $messages = [

                    'cont_company.required'  => 'Company Name is required.',
                    'cont_location.required' => 'Location Name is required.',
                    'cont_unit.required'     => 'Unit Name is required.',
                    'cont_dept.required'     => 'Department Name is required.',
                    'fk_project_id.required' => 'Project is required.',
                ];
            } else {

                $rules = [

                    'cont_company'   => 'required',
                    'cont_location'  => 'required',
                    'cont_unit'      => 'required',
                    'cont_dept'      => 'required',
                    'fk_project_id'  => 'required',
                ];

                $messages = [

                    'cont_company.required'  => 'Company Name is required.',
                    'cont_location.required' => 'Location Name is required.',
                    'cont_unit.required'     => 'Unit Name is required.',
                    'cont_dept.required'     => 'Department Name is required.',
                    'fk_project_id.required' => 'Project is required.',
                ];
            }

            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages
            );

            if ($validator->fails()) {

                return response()->json([

                    'status' => false,

                    'message' => $validator->errors()->first(),

                    'errors' => $validator->errors()

                ], 422);
            }

            $id = $this->hira->store();

            $this->Hira_main_log->log_store($id->main_auto_id);

            $risk = $request->input('risk');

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

                    $deptId = !empty($row['department'])
                        ? decryptId($row['department'])
                        : null;

                    $recYesText = '';

                    if (($row['recommendation'] ?? null) == 2) {

                        $recYesText =
                            $row['rec_yes_text'] ?? '';
                    }

                    $status =
                        (int) ($row['status'] ?? 0);

                    $riskData =
                        $this->Hira_risk_flow->create([

                            'fk_hirarc_main_id' =>
                            $id->main_auto_id,

                            'fk_dept_id' =>
                            $deptId,

                            'hira_sub_num' =>
                            $row['hira_no'] ?? null,

                            'aps_details' =>
                            $row['activity'] ?? null,

                            'fk_haz_type_id' =>
                            $row['hazard_status'] ?? null,

                            'severity' =>
                            $row['severity'] ?? null,

                            'likelihood' =>
                            $row['likelihood'] ?? null,

                            'fk_risk_rate' =>
                            $row['risk_rate'] ?? null,

                            'fk_risk_level_col_code' =>
                            $row['color_code'] ?? null,

                            'recommened_control' =>
                            $row['recommendation'] ?? null,

                            'recommened_control_text' =>
                            $recYesText,

                            'risk_pro_end_status' =>
                            $row['status'] ?? null,

                            'created_by' =>
                            $user->id,

                            'created_at' =>
                            now(),
                        ]);

                    $atarBase = [

                        'atar_main_hira_id' =>
                        $id->main_auto_id,

                        'atar_fk_risk_id' =>
                        $riskData->rp_auto_id,

                        'atar_reporter_type_id' =>
                        $user->role,

                        'atar_reporter_id' =>
                        $user->id,

                        'atar_reporter_desig_id' =>
                        $user->designation_id,

                        'atar_company_id' =>
                        decryptId($request->cont_company),

                        'atar_location_id' =>
                        decryptId($request->cont_location),

                        'atar_unit_id' =>
                        decryptId($request->cont_unit),

                        'atar_department_id' =>
                        $deptId,

                        'atar_report_datetime' =>
                        now(),

                        'atar_recommended' =>
                        $recYesText,

                        'atar_app_status' =>
                        1,

                        'updated_at' =>
                        now(),
                    ];

                    if ($status === 1) {

                        $locName = getLocationname(
                            decryptId($request->cont_location)
                        );

                        $locFour = substr($locName, 0, 4);

                        $atarID = getAtarNumberHiratar(
                            'HIR',
                            $locFour,
                            decryptId($request->cont_location)
                        );

                        $atarBase['atar_id'] =
                            $atarID;

                        $atarBase['created_at'] =
                            now();

                        $atar =
                            Hira_atar_flow::create(
                                $atarBase
                            );

                        if ((int) $request->action_type !== 0) {

                            $message =
                                'New HIRA ATAR has been created - ' .
                                ($atar->atar_id ?? '');

                            $img = url(
                                'assets/images/notifcation.png'
                            );

                            $mobilePayload = [

                                'title' =>
                                $message,

                                'message' => (getUsername($user->id) ?? '') .
                                    ' created a HIRA ATAR on ' .
                                    displaydateformat(now()) .
                                    ' (HIRA: ' .
                                    ($id->hirarc_unique_id ?? '') .
                                    ')',

                                'icon' =>
                                $img,

                                'module' =>
                                1,

                                'style' =>
                                'font-size: 1rem;',
                            ];

                            $assignedUser =
                                $id->review_by ?? null;

                            if (!empty($assignedUser)) {

                                $officer_email =
                                    getUseremail(
                                        $assignedUser
                                    );

                                if (!empty($officer_email)) {

                                    Mail::to($officer_email)
                                        ->queue(
                                            new HiraAtarEmail(
                                                $officer_email
                                            )
                                        );
                                }
                            }

                            $notificationData = [

                                'notification_type' =>
                                1,

                                'module_type' =>
                                14,

                                'notification_message' =>
                                $message,

                                'mobile_notification' =>
                                json_encode($mobilePayload),

                                'web_link' =>
                                'hira_atar/view/' .
                                    (
                                        $atar->atar_auto_id
                                    ),

                                'assigned_user' =>
                                $assignedUser,

                                'created_by' =>
                                $user->id,
                            ];

                            notificationSave(
                                $notificationData
                            );
                        }
                    }

                    if (!empty($row['hazard'])) {

                        foreach (
                            array_filter($row['hazard'])
                            as $hazard
                        ) {

                            $this->Hira_hazard_modal->create([

                                'main_hirarc_id' =>
                                $id->main_auto_id,

                                'main_risk_id' =>
                                $riskData->rp_auto_id,

                                'hazard_name' =>
                                $hazard,

                                'created_by' =>
                                $user->id,
                            ]);
                        }
                    }

                    if (!empty($row['latest_action'])) {

                        foreach (
                            array_filter($row['latest_action'])
                            as $cause
                        ) {

                            $this->Hira_cause_modal->create([

                                'main_hirarc_id' =>
                                $id->main_auto_id,

                                'main_risk_id' =>
                                $riskData->rp_auto_id,

                                'cause_name' =>
                                $cause,

                                'created_by' =>
                                $user->id,
                            ]);
                        }
                    }

                    if (!empty($row['required_action'])) {

                        foreach (
                            array_filter($row['required_action'])
                            as $control
                        ) {

                            $this->Hira_ex_risk_modal->create([

                                'main_hirarc_id' =>
                                $id->main_auto_id,

                                'main_risk_id' =>
                                $riskData->rp_auto_id,

                                'control_name' =>
                                $control,

                                'created_by' =>
                                $user->id,
                            ]);
                        }
                    }
                }
            }

            if ((int) $request->action_type !== 0) {

                $details = [

                    'main_auto_id' =>
                    $id->main_auto_id,

                    'hirarc_unique_id' =>
                    $id->hirarc_unique_id,

                    'reporter_id' =>
                    $id->reporter_id,

                    'reporter_designation_id' =>
                    $id->reporter_designation_id,

                    'reported_datetime' =>
                    $id->reported_datetime,

                    'fk_company_id' =>
                    $id->fk_company_id,

                    'fk_location_id' =>
                    $id->fk_location_id,

                    'fk_unit_id' =>
                    $id->fk_unit_id,

                    'fk_department_id' =>
                    $id->fk_department_id,

                    'fk_project_id' =>
                    $id->fk_project_id,

                    'review_by' =>
                    $id->review_by,

                    'created_at' =>
                    $id->created_at,

                    'web_link' =>
                    admin_url(
                        'hira/view/' .
                            ($id->main_auto_id)
                    ),
                ];

                $employeeId =
                    $details['review_by'];

                $message =
                    'New Hira has been created - ' .
                    ($details['hirarc_unique_id'] ?? '');

                $img =
                    url(
                        'assets/images/notifcation.png'
                    );

                $mobilePayload = [

                    'title' =>
                    $message,

                    'message' => (getUsername($details['reporter_id']) ?? '') .
                        ' has created a New Hira on ' .
                        displaydateformat(
                            $details['created_at']
                        ) .
                        ' and Reported Date & Time ' .
                        Displaydatetimeformat(
                            $details['reported_datetime']
                        ),

                    'icon' =>
                    $img,

                    'module' =>
                    1,

                    'style' =>
                    'font-size: 1rem;',
                ];

                if (!empty($employeeId)) {

                    $officer_email =
                        getUseremail($employeeId);

                    if (!empty($officer_email)) {

                        Mail::to($officer_email)
                            ->queue(
                                new HiraEmail($details)
                            );
                    }
                }

                $notificationData = [

                    'notification_type' =>
                    1,

                    'module_type' =>
                    14,

                    'notification_message' =>
                    $message,

                    'mobile_notification' =>
                    json_encode($mobilePayload),

                    'web_link' =>
                    'hira/view/' .
                        (
                            $details['main_auto_id']
                        ),

                    'assigned_user' =>
                    $employeeId ?? null,

                    'created_by' =>
                    $user->id,
                ];

                notificationSave(
                    $notificationData
                );
            }

            DB::commit();

            return response()->json([

                'status' => true,

                'message' =>
                $request->action_type != 0
                    ? 'HIRA Submitted Successfully'
                    : 'HIRA Saved as Draft Successfully',

                'data' => $id

            ], 200);
        } catch (\Exception $ex) {

            DB::rollback();

            return response()->json([

                'status' => false,

                'message' =>
                $ex->getMessage(),

                'line' =>
                $ex->getLine(),

                'file' =>
                $ex->getFile()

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

                    'message' => 'Unauthenticated'

                ], 401);
            }

            $request->merge([

                'start'  => $request->start ?? 0,

                'length' => $request->length ?? 1000

            ]);

            $data = $this->hira->list($request);

            $formattedData = collect($data['data'])->map(function ($row) {

                return [

                    'main_auto_id' =>
                    $row->main_auto_id,

                    'hirarc_unique_id' =>
                    $row->hirarc_unique_id,

                    'reported_datetime' =>
                    !empty($row->reported_datetime)
                        ? Displaydatetimeformat(
                            $row->reported_datetime
                        )
                        : null,

                    'reporter_id' =>
                    $row->reporter_id,

                    'reporter' =>
                    $row->reporter,

                    'reporter_role_id' =>
                    $row->reporter_role_id,

                    'reporter_designation_id' =>
                    $row->reporter_designation_id,

                    'reporter_designation' =>
                    $row->reporter_designation,

                    'fk_company_id' =>
                    $row->fk_company_id,

                    'company_name' =>
                    $row->company_name ?? null,

                    'fk_location_id' =>
                    $row->fk_location_id,

                    'location_name' =>
                    $row->location_name ?? null,

                    'fk_unit_id' =>
                    $row->fk_unit_id,

                    'unit_name' =>
                    $row->unit_name ?? null,

                    'fk_department_id' =>
                    $row->fk_department_id,

                    'department_name' =>
                    $row->department_name ?? null,

                    'fk_project_id' =>
                    $row->fk_project_id,

                    'project_name' =>
                    $row->project_name ?? null,

                    'review_by' =>
                    $row->review_by,

                    'hira_no' =>
                    $row->hira_no,

                    'activity_details' =>
                    $row->activity_details,

                    'hira_issue_no' =>
                    $row->hira_issue_no,

                    'hira_revision_no' =>
                    $row->hira_revision_no,

                    'hira_revision_date' =>
                    $row->hira_revision_date,

                    'hira_issue_date' =>
                    $row->hira_issue_date,

                    'hirarc_flow_status' =>
                    $row->hirarc_flow_status,

                    'status_text' =>
                    $row->status_text,

                    'created_at' =>
                    $row->created_at,

                    'updated_at' =>
                    $row->updated_at,

                ];
            });

            return response()->json([

                'status' => true,

                'message' => 'HIRA List',

                'total_records' =>
                $data['total_records'] ?? 0,

                'filter_records' =>
                $data['filter_records'] ?? 0,

                'count' =>
                count($formattedData),

                'data' =>
                $formattedData

            ], 200);
        } catch (\Exception $ex) {

            return response()->json([

                'status' => false,

                'message' => $ex->getMessage(),

                'line' => $ex->getLine(),

                'file' => $ex->getFile()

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

                    'message' => 'Unauthenticated'

                ], 401);
            }

            $id = decryptId($id);

            $hiraData = $this->hira->find($id);

            if (!$hiraData) {

                return response()->json([

                    'status' => false,

                    'message' => 'HIRA Data Not Found'

                ], 404);
            }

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

            $locationList = $this->location
                ->select('id', 'location_name')
                ->where('status', 1)
                ->get();

            $unitList = $this->unit
                ->select('id', 'unit_name')
                ->where('status', 1)
                ->get();

            $ProjectList = $this->project
                ->select('id', 'project_name')
                ->where('status', 1)
                ->get();

            $employeeList = $this->employee
                ->select('user_id', 'emp_name')
                ->where('status', 2)
                ->where('trash', 'NO')
                ->get();

            $severity = [

                '' => 'Select Severity',

                '1' => '1',

                '2' => '2',

                '3' => '3',

                '4' => '4',

                '5' => '5'
            ];

            $likelihood = [

                '' => 'Select Likelihood',

                '1' => '1',

                '2' => '2',

                '3' => '3',

                '4' => '4',

                '5' => '5'
            ];

            $RecoCntrlDatas = [

                '' => 'Select Recommendation (ATAR)',

                '1' => 'N/A',

                '2' => 'Yes'
            ];

            $statusDatas = [

                '' => 'Select Status',

                '1' => 'Low',

                '2' => 'Moderate',

                '3' => 'High'
            ];

            $atarStatus = [

                '' => 'Select Status',

                '1' => 'Open',

                '2' => 'Closed'
            ];

            $currentDateTime = Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');

            $data = [

                'hiraData' =>
                $hiraData,

                'risks' =>
                $risks,

                'companyList' =>
                $companyList,

                'locationList' =>
                $locationList,

                'unitList' =>
                $unitList,

                'ProjectList' =>
                $ProjectList,

                'employeeList' =>
                $employeeList,

                'severity' =>
                $severity,

                'likelihood' =>
                $likelihood,

                'statusDatas' =>
                $statusDatas,

                'RecoCntrlDatas' =>
                $RecoCntrlDatas,

                'atarStatus' =>
                $atarStatus,

                'currentDateTime' =>
                $currentDateTime,

                'user_id' =>
                $user->id,

                'username' =>
                getUsername($user->id),

                'Designation' =>
                getUserdesignation(
                    $user->designation_id
                ),

                'user' =>
                $user
            ];

            return response()->json([

                'status' => true,

                'message' =>
                'HIRA Edit Data',

                'data' =>
                $data

            ], 200);
        } catch (\Exception $ex) {

            return response()->json([

                'status' => false,

                'message' =>
                $ex->getMessage(),

                'line' =>
                $ex->getLine(),

                'file' =>
                $ex->getFile()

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

                    'message' => 'Unauthenticated'

                ], 401);
            }

            $mainId = $id;

            $hiraData = $this->hira->find($mainId);

            if (!$hiraData) {

                return response()->json([

                    'status' => false,

                    'message' => 'HIRA not found'

                ], 404);
            }

            $actionType = $request->action_type;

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

                'cont_company.required'  => 'Company is required.',
                'cont_location.required' => 'Location is required.',
                'cont_unit.required'     => 'Unit is required.',
                'cont_dept.required'     => 'Department is required.',
                'fk_project_id.required' => 'Project is required.',
                'report_datetime.required' => 'Reported Date Time is required.',
                'review_by.required' => 'Reviewer is required.',
            ];

            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages
            );

            if ($validator->fails()) {

                return response()->json([

                    'status' => false,

                    'message' => 'Validation Error',

                    'errors' => $validator->errors()

                ], 422);
            }

            $this->hira->updateHira($mainId);

            $this->Hira_main_log->log_store($mainId);

            $idData = $this->hira->find($mainId);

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

                $status = (int) ($row['status'] ?? 0);

                $hiddenRisk = $row['risk_id'] ?? null;

                $deptId = !empty($row['department'])
                    ? $row['department']
                    : null;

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

                    Hira_risk_flow::where('rp_auto_id', $hiddenRisk)
                        ->update($riskData);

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

                    'atar_company_id'         => $request->cont_company,

                    'atar_location_id'        => $request->cont_location,

                    'atar_unit_id'            => $request->cont_unit,

                    'atar_department_id'      => $deptId,

                    'atar_report_datetime'    => now(),

                    'atar_recommended'        => $recYesText,

                    'atar_app_status'         => 1,

                    'updated_at'              => now(),
                ];

                if ($status === 1) {

                    $atarBase['atar_status'] = '1';

                    $exists = Hira_atar_flow::where(
                        'atar_fk_risk_id',
                        $riskId
                    )
                        ->where('atar_status', '1')
                        ->first();

                    if ($exists) {

                        Hira_atar_flow::where(
                            'atar_fk_risk_id',
                            $riskId
                        )->update($atarBase);

                        $atar = Hira_atar_flow::where(
                            'atar_fk_risk_id',
                            $riskId
                        )
                            ->where('atar_status', '1')
                            ->first();
                    } else {

                        $locName = getLocationname(
                            $request->cont_location
                        );

                        $locFour = substr($locName, 0, 4);

                        $atarID = getAtarNumberHiratar(
                            'HIR',
                            $locFour,
                            $request->cont_location
                        );

                        $atarBase['atar_id'] = $atarID;

                        $atarBase['created_at'] = now();

                        $atar = Hira_atar_flow::create($atarBase);
                    }
                } else {

                    $atarBase['atar_status'] = '0';

                    Hira_atar_flow::where(
                        'atar_fk_risk_id',
                        $riskId
                    )->update($atarBase);
                }

                // Hazard Update

                $hazNames = $row['hazard_name'] ?? [];

                $hazIds = $row['haz_hidden_id'] ?? [];

                foreach ($hazNames as $h => $hazName) {

                    $hazName = trim((string)$hazName);

                    if ($hazName === '') continue;

                    $hazId = $hazIds[$h] ?? null;

                    if (!empty($hazId)) {

                        Hira_hazard_modal::where(
                            'haz_id',
                            $hazId
                        )->update([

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

                // Required Action Update

                $laNames = $row['required_action'] ?? [];

                $laIds = $row['required_action_id'] ?? [];

                foreach ($laNames as $l => $laName) {

                    $laName = trim((string)$laName);

                    if ($laName === '') continue;

                    $laId = $laIds[$l] ?? null;

                    if (!empty($laId)) {

                        Hira_ex_risk_modal::where(
                            'control_auto_id',
                            $laId
                        )->update([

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

                // Latest Action Update

                $raNames = $row['latest_action'] ?? [];

                $raIds = $row['latest_action_id'] ?? [];

                foreach ($raNames as $r => $raName) {

                    $raName = trim((string)$raName);

                    if ($raName === '') continue;

                    $raId = $raIds[$r] ?? null;

                    if (!empty($raId)) {

                        Hira_cause_modal::where(
                            'cause_auto_id',
                            $raId
                        )->update([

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

            $hiraMain = $this->hira->find($mainId);

            DB::commit();

            return response()->json([

                'status' => true,

                'message' => 'HIRA updated successfully',

                'data' => $hiraMain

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

                    'message' => 'Unauthenticated'

                ], 401);
            }

            if (empty($request->id)) {

                return response()->json([

                    'status' => false,

                    'message' => 'HIRA ID is required'

                ], 400);
            }

            $id = $request->id;

            $hira = $this->hira->find($id);

            if (!$hira) {

                return response()->json([

                    'status' => false,

                    'message' => 'HIRA not found'

                ], 404);
            }

            $delete = $this->hira->deleterecord($id);

            if ($delete) {

                return response()->json([

                    'status' => true,

                    'message' => 'HIRA deleted successfully'

                ], 200);
            }

            return response()->json([

                'status' => false,

                'message' => 'Delete failed'

            ], 500);
        } catch (\Exception $ex) {

            return response()->json([

                'status' => false,

                'message' => $ex->getMessage(),

                'line' => $ex->getLine(),

                'file' => $ex->getFile()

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

                    'message' => 'Unauthenticated'

                ], 401);
            }

            $hira_id = $id;

            $user_id = $user->id;

            $user_type = $user->role;

            $username = getUsername($user_id);

            $designation = getUserdesignation(
                $user->designation_id
            );

            $currentDateTime = Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');

            $hiraData = $this->hira
                ->find($hira_id);

            if (!$hiraData) {

                return response()->json([

                    'status' => false,

                    'message' => 'HIRA not found'

                ], 404);
            }

            $approvolData = $this->Hira_main_log
                ->approvaldata($hira_id);

            $finalapprovaldata = $this->Hira_main_log
                ->finalapprovaldata($hira_id);

            $hira_permission = PERMIS;

            $risks = $this->Hira_risk_flow
                ->where('fk_hirarc_main_id', $hira_id)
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

            $employeeList = $this->employee
                ->select('user_id', 'emp_name')
                ->where('status', 2)
                ->where('trash', 'NO')
                ->get();

            $severity = [
                '' => 'Select Severity',
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
                '5' => '5'
            ];

            $likelihood = [
                '' => 'Select Likelihood',
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
                '5' => '5'
            ];

            $RecoCntrlDatas = [
                '' => 'Select Recommendation (ATAR)',
                '1' => 'N/A',
                '2' => 'Yes'
            ];

            $statusDatas = [
                '' => 'Select Status',
                '1' => 'Low',
                '2' => 'Moderate',
                '3' => 'High'
            ];

            $atarStatus = [
                '' => 'Select Status',
                '1' => 'Open',
                '2' => 'Closed'
            ];

            return response()->json([

                'status' => true,

                'message' => 'HIRA View',

                'data' => [

                    'user' => $user,

                    'user_id' => $user_id,

                    'username' => $username,

                    'designation' => $designation,

                    'user_type' => $user_type,

                    'currentDateTime' => $currentDateTime,

                    'hiraData' => $hiraData,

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

                    'approvolData' => $approvolData,

                    'finalapprovaldata' => $finalapprovaldata,
                ]

            ], 200);
        } catch (\Exception $ex) {

            return response()->json([

                'status' => false,

                'message' => $ex->getMessage(),

                'line' => $ex->getLine(),

                'file' => $ex->getFile()

            ], 500);
        }
    }

    public function saveCADetails(Request $request)
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([

                    'status' => false,

                    'message' => 'Unauthenticated'

                ], 401);
            }

            $id = $request->atar_auto_id;

            if (empty($id)) {

                return response()->json([

                    'status' => false,

                    'message' => 'ATAR ID is required'

                ], 400);
            }

            $hiradata = $this->Hira_atar_flow->find($id);

            if (!$hiradata) {

                return response()->json([

                    'status' => false,

                    'message' => 'ATAR not found'

                ], 404);
            }

            $rules = [

                'atar_assigner_desc' => 'required',

            ];

            $messages = [

                'atar_assigner_desc.required' =>
                'Description is required.',

            ];

            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages
            );

            if ($validator->fails()) {

                return response()->json([

                    'status' => false,

                    'message' => 'Validation Error',

                    'errors' => $validator->errors()

                ], 422);
            }

            $data =
                $this->Hira_atar_flow
                ->hiraAction($id);

            $ca_log_id =
                $this->HiraAction_log
                ->HiraActionstatus($id);

            // Upload Images
            if ($request->hasFile('useeafterfix')) {

                $files = $request->file('useeafterfix');

                $destinationPath =
                    public_path(
                        'uploads/hira_atar_images/'
                    );

                if (!File::exists($destinationPath)) {

                    File::makeDirectory(
                        $destinationPath,
                        0777,
                        true,
                        true
                    );
                }

                if (is_array($files)) {

                    foreach ($files as $file) {

                        $fileName =
                            Str::uuid()->toString() .
                            '.' .
                            $file->getClientOriginalExtension();

                        $fileExt =
                            $file->getClientOriginalExtension();

                        $fileSize =
                            $file->getSize();

                        $fileType =
                            $file->getMimeType();

                        $file->move(
                            $destinationPath,
                            $fileName
                        );

                        $filePath =
                            'uploads/hira_atar_images/' .
                            $fileName;

                        $this->Hira_atar_images
                            ->store_action(
                                $id,
                                $ca_log_id,
                                $fileName,
                                $fileExt,
                                $fileSize,
                                $filePath,
                                $fileType
                            );
                    }
                }
            }

            $hiradata =
                $this->Hira_atar_flow
                ->find($id);

            $details = [

                'atar_id' =>
                $hiradata->atar_id,

                'atar_reporter_id' =>
                $hiradata->atar_reporter_id,

                'atar_reporter_desig_id' =>
                $hiradata->atar_reporter_desig_id,

                'atar_hsse_id' =>
                $hiradata->atar_hsse_id,

                'atar_report_datetime' =>
                $hiradata->atar_report_datetime,

                'atar_assign_unit_id' =>
                $hiradata->atar_assign_unit_id,

                'atar_hsse_desc' =>
                $hiradata->atar_hsse_desc,

                'atar_assign_target_date' =>
                $hiradata->atar_hsse_date,

                'atar_company_id' =>
                $hiradata->atar_company_id,

                'atar_location_id' =>
                $hiradata->atar_location_id,

                'atar_unit_id' =>
                $hiradata->atar_unit_id,

                'atar_department_id' =>
                $hiradata->atar_department_id,
            ];

            $notfid = $id;

            // Get Verifier Users
            $employeeId =
                $this->getHiraVerifier(
                    $details['atar_company_id']
                );

            $assignedUsers =
                is_array($employeeId)
                ? implode(
                    ',',
                    array_filter(
                        array_map(
                            'strval',
                            $employeeId
                        )
                    )
                )
                : (string) $employeeId;

            // Mail
            $officer_email =
                getUseremail($assignedUsers);

            if (!empty($officer_email)) {

                Mail::to($officer_email)
                    ->queue(
                        new AtarCaEmail($details)
                    );
            }

            // Notification
            $message =
                'Waiting for Verifier approve';

            $img =
                asset(
                    'assets/images/notifcation.png'
                );

            $mobileData = [

                'title' => $message,

                'message' =>
                getUsername(
                    $details['atar_hsse_id']
                ) .
                    ' has been assigned CA to ' .
                    getUsername(
                        $details['atar_assign_unit_id']
                    ) .
                    ' and Target Date to complete CA ' .
                    Displaydatetimeformat(
                        $details['atar_assign_target_date']
                    ) .
                    ' Verifier has been waiting to approve',

                'icon' => $img,

                'module' => 1,

                'style' =>
                'font-size: 1rem;'
            ];

            $notificationData = [

                'notification_type' => 1,

                'module_type' => 15,

                'notification_message' =>
                $message,

                'mobile_notification' =>
                json_encode($mobileData),

                'web_link' =>
                'hira_atar/view/' .
                    encryptId($notfid),

                'assigned_user' =>
                $assignedUsers,

                'updated_by' =>
                Auth::id(),

                'created_by' =>
                Auth::id(),
            ];

            notificationSave(
                $notificationData
            );

            // Push Notification
            if (!empty($employeeId)) {

                $userIds =
                    is_array($employeeId)
                    ? $employeeId
                    : explode(',', $employeeId);

                foreach ($userIds as $userId) {

                    mobilePushNotification(
                        $userId,
                        $mobileData
                    );
                }
            }

            return response()->json([

                'status' => true,

                'message' =>
                'CA Details updated successfully',

                'data' => [

                    'atar_auto_id' =>
                    $id,

                    'ca_log_id' =>
                    $ca_log_id,

                    'details' =>
                    $details
                ]

            ], 200);
        } catch (\Exception $ex) {

            return response()->json([

                'status' => false,

                'message' =>
                $ex->getMessage(),

                'line' =>
                $ex->getLine(),

                'file' =>
                $ex->getFile()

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

            return $Empautid
                ->pluck('user_id')
                ->toArray();
        }

        return [];
    }

    // master

    public function riskMatrixList(Request $request)
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([

                    'status' => false,

                    'message' => 'Unauthenticated'

                ], 401);
            }

            $request->merge([

                'start'  => $request->start ?? 0,

                'length' => $request->length ?? 1000

            ]);

            $data = $this->risk_master->list();

            $formattedData = collect($data['data'])->map(function ($row) {

                return [

                    'risk_rate_auto_id' =>
                    $row->risk_rate_auto_id,

                    'severity' =>
                    $row->severity,

                    'likelihood' =>
                    $row->likelihood,

                    'risk_value' =>
                    $row->risk_value ?? null,

                    'risk_status' =>
                    $row->risk_status ?? null,

                    'risk_color' =>
                    $row->risk_color ?? null,

                    'created_at' =>
                    !empty($row->created_at)
                        ? Displaydateformat(
                            $row->created_at
                        )
                        : null,

                    'updated_at' =>
                    $row->updated_at,

                ];
            });

            return response()->json([

                'status' => true,

                'message' => 'Risk Matrix List',

                'total_records' =>
                $data['total_records'] ?? 0,

                'filter_records' =>
                $data['total_records'] ?? 0,

                'count' =>
                count($formattedData),

                'data' =>
                $formattedData

            ], 200);
        } catch (\Exception $ex) {

            return response()->json([

                'status' => false,

                'message' => $ex->getMessage(),

                'line' => $ex->getLine(),

                'file' => $ex->getFile()

            ], 500);
        }
    }
}
