<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use App\Models\Audit\Audit_Plan_Model;
use App\Models\Audit\Audit_type_model;
use App\Models\Audit\Audit_report\Audit_Report_Model;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Models\Audit\Audit_Status;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Mail;
use App\Mail\Audit\AuditPlanStoreEmail;
use App\Mail\Audit\AuditPlanUpdateEmail;
use App\Mail\Audit\AuditAtarEmail;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Audit\Audit_CA_Model;
use App\Models\Audit\Audit_report\Audit_Other_Details;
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
    }
   public function addAudit()
{
    try {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        $companyList = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $locationList =$this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $employeetype =$this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
        $employee =$this->employee ->getEmployeesByRole();
        $audit_types =$this->audit_type->select('audit_id','audit_type')->where('audit_type_status', '1') ->get();
        $user_id = $user->id;
        $username =getUsername($user_id);
        $Designation = getUserdesignation($user->designation_id);
        $currentDateTime =Carbon::now()->setTimezone('Asia/Kolkata')->format('d-m-Y H:i:s');
        return response()->json([
            'status' => true,
            'message' =>'Audit Add Data',
            'data' => [
                'companyList' => $companyList,
                'locationList' =>$locationList,
                'unitList' => $unitList,
                'employeetype' =>$employeetype,
                'username' => $username,
                'user_id' =>$user_id,
                'user' =>$user,
                'currentDateTime' =>$currentDateTime,
                'Designation' =>$Designation,
                'audit_types' =>$audit_types,
                'employee' => $employee,
            ]
        ], 200);
    } catch (\Exception $ex) {
        return response()->json([
            'status' => false,
            'message' =>$ex->getMessage(),
            'line' => $ex->getLine()
        ], 500);
    }
}
public function storeAudit(Request $request)
{
    try {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        // Validation Rules
        $rules = [
            'cont_company' => 'required',
            'cont_unit' => 'required',
            'cont_location' => 'required',
        ];
        $messages = [
            'cont_company.required' =>'Company is required.',
            'cont_unit.required' =>'Select Unit.',
            'cont_location.required' => 'Select Location.',
        ];
        if ($request->input('action_type') != 0) {
            $rules = array_merge($rules, [
                'audit_type' => 'required',
                'standards' => 'required',
                'auditplans.0.department' =>'required',
                'auditplans.0.start_date' =>'required|date',
                'auditplans.0.end_date' => ['required','date','after:auditplans.0.start_date'],
                'auditplans.0.auditor' =>'required|array|min:1',
                'auditplans.0.lead_auditor' => 'required',
                'auditplans.0.auditee' =>'required|array|min:1',
                'auditplans.0.lead_auditee' =>'required',
            ]);
        }
        $validator = Validator::make(
            $request->all(),
            $rules,
            $messages
        );
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' =>$validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }
        $data = $this->audit_plan->store();
        $audit_report = $this->audit_report->store($data);
        // Notification
        if ($audit_report->audit_plan_app_status != 0) {
            $auditreportdata = $this->audit_report->auditopedata($data);
            // dd($data);
            $details = [];
            foreach ($auditreportdata as $report) {
                $details[] = [
                    'audit_plan_id' => $report->audit_plan_id,
                    'audit_fk_id' => $report->audit_fk_id,
                    'audit_plan_auto_id' => $report->audit_plan_auto_id,
                    'audit_dept_id' => $report->audit_dept_id,
                    'start_date' => $report->start_date,
                    'end_date' => $report->end_date,
                    'time' => $report->time,
                    'audit_com_id' => $data['audit_com_id'],
                    'audit_spec_loc_id' => $data['audit_spec_loc_id'],
                    'audit_loc_id' => $data['audit_loc_id'],
                    'audit_reporter_id' => $data['audit_reporter_id'],
                    'audit_reporter_desg_id' => $data['audit_reporter_desg_id'],
                ];
            }
            $dept_head_role = ROLE_DEPT_HEAD;
            $dept_heads = [];
            foreach ($details as $item) {
                $dept_id = $item['audit_dept_id']; // just one department per item
                $heads = getDeptHead($dept_id, $dept_head_role); // returns array of objects or IDs
                $head_ids = array_map(function ($head) {
                    return is_object($head) ? $head->user_id : $head;
                }, $heads);
                $officer_email = getUseremail($head_ids);
                Mail::to($officer_email)->queue(new AuditPlanStoreEmail($item));
                // Merge into main array
                $dept_heads = array_merge($dept_heads, $head_ids);
                $message = 'Waiting For Audit Plan Approval';
                $img = asset('assets/images/notifcation.png');
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 5,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $item['audit_plan_id'] . ' Audit has been Created From the Department ' .
                            getDepartment($item['audit_dept_id']) . ' and Start Date ' .
                            Displaydateformat($item['start_date']) . ' To End Date ' . Displaydateformat($item['end_date']),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('audit/report/' . encryptId($item['audit_plan_auto_id'])),
                    'assigned_user' => implode(',', $head_ids), // now safe!
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                $mobileData = [
                    'title' => $message,
                    'message' => $item['audit_plan_id'] .
                        ' Audit has been Created From the Department ' .
                        getDepartment($item['audit_dept_id']) .
                        ' and Start Date ' .
                        Displaydateformat($item['start_date']) .
                        ' To End Date ' .
                        Displaydateformat($item['end_date']),
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;',
                ];
                foreach ($head_ids as $userId) {
                    mobilePushNotification(
                        $userId,
                        $mobileData
                    );
                }
            }
        }
        return response()->json([
            'status' => true,
            'message' =>'Audit Plan created successfully',
            'data' => $data
        ], 200);
    } catch (\Exception $ex) {
        return response()->json([
            'status' => false,
            'message' =>$ex->getMessage(),
            'line' => $ex->getLine()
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
                    'message' => 'Unauthenticated'
                ], 401);
            }
            $AuditList =
                $this->audit_plan->apilist();
            return response()->json([
                'status' => true,
                'message' => 'Audit List',
                'count' => count($AuditList),
                'data' => $AuditList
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
     public function deleteAudit(Request $request)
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
                    'message' => 'Audit ID is required'
                ], 400);
            }
            $id = $request->id;
            $delete =$this->audit_plan->deleterecord($id);
            $this->audit_report->deleterecord($id);
            if ($delete) {
                return response()->json([
                    'status' => true,
                    'message' => 'Audit deleted successfully'
                ], 200);
            }
            return response()->json([
                'status' => false,
                'message' => 'Audit not found'
            ], 404);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine()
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
                'message' => 'Unauthenticated'
            ], 401);
        }
        $audit_auto_id = $id;
        $AuditPlanData =$this->audit_plan->find($audit_auto_id);
        if (!$AuditPlanData) {
            return response()->json([
                'status' => false,
                'message' => 'Audit not found'
            ], 404);
        }
        $AuditOpertionalData = $this->audit_report ->auditopedata($audit_auto_id);
        return response()->json([
            'status' => true,
            'message' =>'Audit View Details',
            'data' => [
                'AuditPlanData' =>$AuditPlanData,
                'AuditOpertionalData' =>$AuditOpertionalData,
            ]
        ], 200);
    } catch (\Exception $error) {
        return response()->json([
            'status' => false,
            'message' => $error->getMessage(),
            'line' => $error->getLine()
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
                'message' => 'Unauthenticated'
            ], 401);
        }
        $companyList = $this->company ->select('id', 'company_name')->where('status', '1') ->get();
        $locationList = $this->location->select('id', 'location_name')->where('status', '1') ->get();
        $departments = $this->department ->select('id', 'department_name')->where('status', '1')->get();
        $unitList = $this->unit ->select('id', 'unit_name')->where('status', '1') ->get();
        $employeetype = $this->EmployeeType ->select('id', 'employee_type')->where('status', '1') ->get();
        $employee = $this->employee->getEmployeesByRole();
        $audit_types = $this->audit_type ->select('audit_id', 'audit_type')->where('audit_type_status', '1') ->get();
        $user_id = $user->id;
        $username = getUsername($user_id);
        $Designation = getUserdesignation( $user->designation_id);
        $currentDateTime = Carbon::now() ->setTimezone('Asia/Kolkata')->format('d-m-Y H:i:s');
        $audit_plan_data = $this->audit_plan->find($id);
        if (!$audit_plan_data) {
            return response()->json([
                'status' => false,
                'message' => 'Audit not found'
            ], 404);
        }
        $audit_report_data = $this->audit_report->get_audit_report($id);
        return response()->json([
            'status' => true,
            'message' =>'Audit Edit Details',
            'data' => [
                'companyList' => $companyList,
                'locationList' =>$locationList,
                'departments' =>$departments,
                'unitList' => $unitList,
                'employeetype' => $employeetype,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' =>$currentDateTime,
                'Designation' => $Designation,
                'audit_types' => $audit_types,
                'employee' =>$employee,
                'audit_plan_data' =>$audit_plan_data,
                'audit_report_data' => $audit_report_data,
            ]
        ], 200);
    } catch (\Exception $error) {
        return response()->json([
            'status' => false,
            'message' =>$error->getMessage(),
            'line' => $error->getLine()
        ], 500);
    }
}
public function updateAudit(Request $request, $id)
{
    try {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        $rules = [
            'cont_unit' => 'required',
            'cont_location' => 'required',
        ];
        $messages = [
            'cont_unit.required' =>'Select Unit.',
            'cont_location.required' => 'Select Location.',
        ];
        if ($request->input('action_type') != 0) {
            $rules = array_merge($rules, [
                'audit_type' => 'required',
                'standards' => 'required',
            ]);
            $messages = array_merge($messages, [
                'audit_type.required' => 'Please select an audit type.',
                'standards.required' => 'Please enter standards.',
            ]);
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
        $request->merge([
            'audit_auto_id' => $id
        ]);
        $audit_data =  $this->audit_plan ->audit_update($id);
        $audit_report = $this->audit_report ->plan_update($id, $audit_data);
        // Notification
        if ($request->action_type != 0) {
            $auditreportdata = $this->audit_report->auditopedata($id);
            $details = [];
            foreach ($auditreportdata as $report) {
                $details[] = [
                    'audit_plan_id' => $report->audit_plan_id,
                    'audit_fk_id' => $report->audit_fk_id,
                    'audit_plan_auto_id' => $report->audit_plan_auto_id,
                    'audit_dept_id' => $report->audit_dept_id,
                    'start_date' => $report->start_date,
                    'end_date' => $report->end_date,
                    'time' => $report->time,
                ];
            }
            $dept_head_role = ROLE_DEPT_HEAD;
            $dept_heads = [];
            foreach ($details as $item) {
                $dept_id = $item['audit_dept_id'];
                $heads = getDeptHead($dept_id, $dept_head_role);
                $head_ids = array_map(function ($head) {
                    return is_object($head) ? $head->user_id : $head;
                }, $heads);
                $officer_email = getUseremail($head_ids);
                Mail::to($officer_email)->queue(new AuditPlanUpdateEmail($item));
                // Merge into main array
                $dept_heads = array_merge($dept_heads, $head_ids);
                $message = 'Waiting For Audit Plan Approval';
                $img = asset('assets/images/notifcation.png');
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 5,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $item['audit_plan_id'] . ' Audit has been Updated From the Department ' .
                            getDepartment($item['audit_dept_id']) . ' and Start Date ' .
                            Displaydateformat($item['start_date']) . ' To End Date ' . Displaydateformat($item['end_date']),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('audit/report/' . encryptId($item['audit_plan_auto_id'])),
                    'assigned_user' => implode(',', $head_ids), // now safe!
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                $mobileData = [
                    'title' => $message,
                    'message' => $item['audit_plan_id'] .
                        ' Audit has been Updated From the Department ' .
                        getDepartment($item['audit_dept_id']) .
                        ' and Start Date ' .
                        Displaydateformat($item['start_date']) .
                        ' To End Date ' .
                        Displaydateformat($item['end_date']),
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;',
                ];
                foreach ($head_ids as $userId) {
                    mobilePushNotification(
                        $userId,
                        $mobileData
                    );
                }
            }
        }
        return response()->json([
            'status' => true,
            'message' =>'Audit updated successfully',
            'audit_id' => $id
        ], 200);
    } catch (\Exception $ex) {
        return response()->json([
            'status' => false,
            'message' =>$ex->getMessage(),
            'line' => $ex->getLine()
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
                'message' => 'Unauthenticated'
            ], 401);
        }
        $audit_plan_auto_id = $id;
        $AuditReportData = $this->audit_report->find($audit_plan_auto_id);
        if (!$AuditReportData) {
            return response()->json([
                'status' => false,
                'message' => 'Audit Report not found'
            ], 404);
        }
        $Auditfkid = $AuditReportData->audit_fk_id;
        $AuditPlanData = $this->audit_plan ->find($Auditfkid);
        $employee =$this->employee ->getEmployeesByRole();
        $user_id = $user->id;
        $Designation = getUserdesignation($user_id);
        return response()->json([
            'status' => true,
            'message' =>'Audit CA Report Details',
            'data' => [
                'AuditPlanData' => $AuditPlanData,
                'audit_plan_auto_id' =>$audit_plan_auto_id,
                'auditfkid' =>$Auditfkid,
                'Designation' =>$Designation,
                'employee' => $employee,
                'AuditReportData' =>$AuditReportData,
            ]
        ], 200);
    } catch (\Exception $error) {
        return response()->json([
            'status' => false,
            'message' =>$error->getMessage(),
            'line' => $error->getLine()
        ], 500);
    }
}
public function storereport(Request $request)
{
    try {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        $user_id = $user->id;
        $Permission = PERMIS;
        $user_role = $user->role_id;
        $req_ca = $request->input('checkaccOptin', '2');
        $planId = $request->input('audit_plan_auto_id');
        // Update Request CA
        $this->audit_report ->find($planId)->update(['req_ca' => $req_ca]);
        if ($req_ca == 1) {
            $ca_ids = $this->atar ->corrective_preventive($request);
        }
        $this->atar_other ->store($request);
        $destinationPath = storage_path('app/public/audit/capa');
        $uploadedFiles = $request->file('imgUpload_inj');
        $uploadedPaths = [];
        if (!File::exists($destinationPath)) {
            File::makeDirectory(
                $destinationPath,
                0777,
                true
            );
        }
        if (is_array($uploadedFiles)) {
            foreach ($uploadedFiles as $file) {
                if ($file) {
                    $fileName = Str::uuid() ->toString()
                        . '.'
                        . $file->getClientOriginalExtension();
                    $file->move(
                        $destinationPath,
                        $fileName
                    );
                    $uploadedPaths[] =
                        'storage/app/public/audit/capa/'
                        . $fileName;
                }
            }
        }
        $imgpath = implode(',', $uploadedPaths);
        $auditOverl = [
            'nc_overall_cmd' => $request->input('overall.desc'),
            'nc_overall_image_upload' => $imgpath,
        ];
        $this->audit_report ->find($planId)->update($auditOverl);
        $actionItems = $request->input('corrective_preventive',[] );
        foreach ($actionItems as $key => $item) {
            if (!empty($item['action_by'])) {
                $actionItems[$key]['action_by'] =$item['action_by'];
            }
        }
        $request->merge([
            'corrective_preventive' =>$actionItems
        ]);
        if ($request->action_type == '2') {
            $auditNcFormUpdateData = [
                'audit_plan_app_status' => 8,
                'report_form_submited_by' => $user_id,
                'report_form_submited_role' => $user_role,
                'updated_by' => $user_id,
            ];
            $verifierrole =$Permission['verifier'];
            $verifiers = getVerifiers($verifierrole);
            $verifier_ids = array_map(
                function ($verifier) {
                    return is_object($verifier)
                        ? $verifier->user_id
                        : $verifier;
                },
                $verifiers
            );
            $assignedUsers = getUseremail($verifier_ids);
            $officer_email =array_unique((array)$assignedUsers );
            if (!empty($officer_email)) {
                Mail::to($officer_email)
                    ->queue(
                        new AuditAtarEmail($item)
                    );
            }
            $message = 'Waiting for Verifier Approval';
            $img = asset(
                'assets/images/notifcation.png'
            );
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 6,
                'notification_message' => $message,
                'mobile_notification' =>
                    json_encode([
                        'title' =>$message,
                        'message' =>'Waiting for Verifier Approval and Audit Form Submitted',
                        'icon' => $img,
                        'module' => 1,
                        'style' =>'font-size: 1rem;',
                    ]),
                'assigned_user' =>implode(',', $verifier_ids),
                'created_by' => $user_id,
            ];
            notificationSave($notificationData);
            // Action By Notification
            foreach ($actionItems as $key => $item) {
                $actiontakenby =
                    $item['action_by'] ?? null;
                $target_date =
                    $item['target_date'] ?? null;
                $nc_id =
                    $ca_ids[$key] ?? null;
                if (
                    !$actiontakenby
                    || !$target_date
                ) {
                    continue;
                }
                $assignedUsers = getUseremail([$actiontakenby]);
                $officer_email =array_unique( (array)$assignedUsers );
                if (!empty($officer_email)) {
                    Mail::to($officer_email)
                        ->queue(
                            new AuditAtarEmail($item)
                        );
                }
                $message ='CA has been Created';
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 6,
                    'notification_message' => $message,
                    'mobile_notification' =>
                        json_encode([
                            'title' => $message,
                            'message' =>
                                'CA has been Created. '
                                . Displaydateformat(
                                    $target_date
                                )
                                . ' is the Target Date.',
                            'icon' => $img,
                            'module' => 1,
                            'style' =>'font-size: 1rem;',
                        ]),
                    'assigned_user' => $actiontakenby,
                    'created_by' =>$user_id,
                ];
                notificationSave($notificationData);
                $mobileData = [
                    'title' => $message,
                    'message' =>
                        'Audit CA has been Created. ' .
                        Displaydateformat($target_date) .
                        ' is the Target Date.',
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;',
                ];
                mobilePushNotification(
                    $actiontakenby,
                    $mobileData
                );
            }
            $this->audit_report->find($planId) ->update($auditNcFormUpdateData);
            return response()->json([
                'status' => true,
                'message' => 'Audit Plan CA Created Successfully'
            ], 200);
        }
        // Draft
        else if ($request->action_type == '1') {
            $auditNcFormUpdateData = [
                'audit_plan_app_status' => 7,
                'report_form_submited_by' => $user_id,
                'report_form_submited_role' => $user_role,
                'updated_by' =>  $user_id,
            ];
            $this->audit_report ->find($planId) ->update($auditNcFormUpdateData);
            return response()->json([
                'status' => true,
                'message' => 'Audit Plan CA Drafted Successfully'
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' =>'Audit Report CA Not Created'
        ], 400);
    } catch (\Exception $error) {
        return response()->json([
            'status' => false,
            'message' =>$error->getMessage(),
            'line' => $error->getLine()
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
                'message' => 'Unauthenticated'
            ], 401);
        }
        $user_type = $user->role;
        $audit_plan_auto_id = $id;
        $AuditReportData = $this->audit_report ->find($audit_plan_auto_id);
        if (!$AuditReportData) {
            return response()->json([
                'status' => false,
                'message' => 'Audit Report not found'
            ], 404);
        }
        $Permission = PERMIS;
        // Verifier
        $verifierrole = $Permission['verifier'];
        $verifiers = getVerifiers($verifierrole);
        $verifier_ids = array_map(
            function ($verifier) {
                return is_object($verifier)
                    ? $verifier->user_id
                    : $verifier;
            },
            $verifiers
        );
        // Department Head
        $dept_head_role = ROLE_DEPT_HEAD;
        $dept_id = $AuditReportData->audit_dept_id;
        $heads = getDeptHead($dept_id, $dept_head_role );
        $Department_head_ids = array_map(
            function ($head) {
                return is_object($head)
                    ? $head->user_id
                    : $head;
            },
            $heads
        );
        $Auditfkid = $AuditReportData->audit_fk_id;
        $AuditPlanData = $this->audit_plan ->find($Auditfkid);
        $approverrole = $Permission['approve'];
        $approvers = getApprovers($approverrole);
        $approver_ids = array_map(
            function ($approver) {
                return $approver->user_id;
            },
            $approvers
        );
        // Approval Details
        $Aupprovar_type_id =
            $AuditPlanData->audit_reporter_type_id
            ?? '';
        $audit_ca =
            $this->atar
            ->getdata(
                $audit_plan_auto_id
            );
        $audit_other_recom_rep = $this->atar_other ->recom_rep_getdata( $audit_plan_auto_id);
        $audit_other_folow_rep = $this->atar_other->folow_rep_getdata( $audit_plan_auto_id);
        // User Details
        $user_id = $user->id;
        $username = getUserRoleName($user_id);
        $Designation = getUserdesignation($user_id);
        $lead_auditor = $AuditReportData->lead_auditor;
        $lead_auditee = $AuditReportData->lead_auditee;
        return response()->json([
            'status' => true,
            'message' =>'Audit Report Approval Details',
            'data' => [
                'AuditPlanData' => $AuditPlanData,
                'AuditReportData' => $AuditReportData,
                'Aupprovar_type_id' => $Aupprovar_type_id,
                'user_id' => $user_id,
                'user' => $user,
                'username' =>$username,
                'Designation' =>$Designation,
                'audit_ca' =>$audit_ca,
                'audit_other_recom_rep' => $audit_other_recom_rep,
                'audit_other_folow_rep' => $audit_other_folow_rep,
                'user_type' => $user_type,
                'lead_auditor' => $lead_auditor,
                'lead_auditee' => $lead_auditee,
                'verifier_ids' =>  $verifier_ids,
                'approver_ids' =>$approver_ids,
                'Department_head_ids' => $Department_head_ids,
            ]
        ], 200);
    } catch (\Exception $error) {
        return response()->json([
            'status' => false,
            'message' =>$error->getMessage(),
            'line' =>$error->getLine()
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
                'message' => 'Unauthenticated'
            ], 401);
        }
        if (empty($request->id)) {
            return response()->json([
                'status' => false,
                'message' => 'Audit Report ID is required'
            ], 400);
        }
        $id = $request->id;
        $delete =
            $this->audit_report
            ->deletereport($id);
        if ($delete) {
            return response()->json([
                'status' => true,
                'message' =>
                    'Audit Report deleted successfully'
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' => 'Audit Report not found'
        ], 404);
    } catch (\Exception $ex) {
        return response()->json([
            'status' => false,
            'message' =>
                $ex->getMessage(),
            'line' =>
                $ex->getLine()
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
                'message' => 'Unauthenticated'
            ], 401);
        }
        // Normal ID (No decrypt)
        $audit_plan_auto_id = $id;
        // Audit Report Data
        $AuditReportData =
            $this->audit_report
            ->find($audit_plan_auto_id);
        if (!$AuditReportData) {
            return response()->json([
                'status' => false,
                'message' => 'Audit Report not found'
            ], 404);
        }
        // Audit FK ID
        $Auditfkid =
            $AuditReportData->audit_fk_id;
        // Audit Plan Data
        $AuditPlanData =
            $this->audit_plan
            ->find($Auditfkid);
        // Employee List
        $employee =
            $this->employee
            ->getEmployeesByRole();
        // CA Data
        $audit_ca =
            $this->atar
            ->getdata($audit_plan_auto_id);
        // Recommendation Data
        $audit_other_recom_rep =
            $this->atar_other
            ->recom_rep_getdata($audit_plan_auto_id);
        // Followup Data
        $audit_other_folow_rep =
            $this->atar_other
            ->folow_rep_getdata($audit_plan_auto_id);
        // User Details
        $user_id = $user->id;
        $Designation =
            getUserdesignation($user_id);
        return response()->json([
            'status' => true,
            'message' =>
                'Audit CA Edit Details',
            'data' => [
                'AuditPlanData' =>
                    $AuditPlanData,
                'AuditReportData' =>
                    $AuditReportData,
                'audit_plan_auto_id' =>
                    $audit_plan_auto_id,
                'auditfkid' =>
                    $Auditfkid,
                'Designation' =>
                    $Designation,
                'employee' =>
                    $employee,
                'audit_ca' =>
                    $audit_ca,
                'audit_other_recom_rep' =>
                    $audit_other_recom_rep,
                'audit_other_folow_rep' =>
                    $audit_other_folow_rep,
            ]
        ], 200);
    } catch (\Exception $error) {
        return response()->json([
            'status' => false,
            'message' =>
                $error->getMessage(),
            'line' =>
                $error->getLine()
        ], 500);
    }
}
public function auditReportUpdate(Request $request)
{
    try {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        $req_ca =
            $request->input('checkaccOptin', '2');
        $planId =
            $request->input('audit_plan_auto_id');
        $Permission = PERMIS;
        // Update Req CA
        $this->audit_report
            ->find($planId)
            ->update([
                'req_ca' => $req_ca
            ]);
        // Update CA Details
        $nc_ids =
            $this->atar
            ->corrective_preventive_update($request);
        // Update Other Details
        $this->atar_other
            ->details_update($request);
        // Upload Images
        $destinationPath =
            storage_path('app/public/audit/capa');
        $uploadedFiles =
            $request->file('imgUpload_inj');
        $uploadedPaths = [];
        if (!File::exists($destinationPath)) {
            File::makeDirectory(
                $destinationPath,
                0777,
                true
            );
        }
        if (is_array($uploadedFiles)) {
            foreach ($uploadedFiles as $file) {
                if ($file) {
                    $fileName =
                        Str::uuid()
                        ->toString()
                        . '.'
                        . $file->getClientOriginalExtension();
                    $file->move(
                        $destinationPath,
                        $fileName
                    );
                    $uploadedPaths[] =
                        'storage/audit/capa/'
                        . $fileName;
                }
            }
        }
        // Existing Images
        $existingImgPaths =
            $request->input('imgup_inj', []);
        $allImgPaths =
            array_merge(
                (array)$existingImgPaths,
                $uploadedPaths
            );
        $imgpath =
            implode(',', $allImgPaths);
        // Overall Update
        $auditOverl = [
            'nc_overall_cmd' =>
                $request->input('overall.desc'),
            'nc_overall_image_upload' =>
                $imgpath,
        ];
        $this->audit_report
            ->find($planId)
            ->update($auditOverl);
        $user_id = $user->id;
        $user_role = $user->role_id;
        // Action Items
        $actionItems =
            $request->input(
                'corrective_preventive',
                []
            );
        foreach ($actionItems as $key => $item) {
            if (!empty($item['action_by'])) {
                $actionItems[$key]['action_by'] =
                    $item['action_by'];
            }
        }
        $request->merge([
            'corrective_preventive' =>
                $actionItems
        ]);
        // Submit
        if ($request->action_type == '2') {
            $auditNcFormUpdateData = [
                'audit_plan_app_status' => 8,
                'report_form_submited_by' =>
                    $user_id,
                'report_form_submited_role' =>
                    $user_role,
            ];
            $verifierrole =
                $Permission['verifier'];
            $verifiers =
                getVerifiers($verifierrole);
            $verifier_ids = array_map(
                function ($verifier) {
                    return is_object($verifier)
                        ? $verifier->user_id
                        : $verifier;
                },
                $verifiers
            );
            $assignedUsers =
                getUseremail(
                    array_merge(
                        (array)$verifier_ids
                    )
                );
            $officer_email =
                array_unique(
                    (array)$assignedUsers
                );
            if (!empty($officer_email)) {
                Mail::to($officer_email)
                    ->queue(
                        new AuditAtarEmail($item)
                    );
            }
            // Notification
            $message =
                'Audit - Waiting for Approval';
            $img =
                asset(
                    'assets/images/notifcation.png'
                );
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 6,
                'notification_message' =>
                    $message,
                'mobile_notification' =>
                    json_encode([
                        'title' =>
                            $message,
                        'message' =>
                            'Waiting for Approval and Audit Form Updated',
                        'icon' =>
                            $img,
                        'module' => 1,
                        'style' =>
                            'font-size: 1rem;',
                    ]),
                'assigned_user' =>
                    implode(',', $verifier_ids),
                'created_by' =>
                    $user_id,
            ];
            notificationSave($notificationData);
            $mobileData = [
                'title' => $message,
                'message' =>
                    'Waiting for Approval and Audit Form Updated',
                'icon' => $img,
                'module' => 1,
                'style' => 'font-size: 1rem;',
            ];
            foreach ($verifier_ids as $userId) {
                mobilePushNotification(
                    $userId,
                    $mobileData
                );
            }
            $this->audit_report
                ->find($planId)
                ->update($auditNcFormUpdateData);
            return response()->json([
                'status' => true,
                'message' =>
                    'Audit Report Updated Successfully'
            ], 200);
        }
        // Draft
        if ($request->action_type == '1') {
            $auditNcFormUpdateData = [
                'audit_plan_app_status' => 7,
                'report_form_submited_by' =>
                    $user_id,
                'report_form_submited_role' =>
                    $user_role,
            ];
            $this->audit_report
                ->find($planId)
                ->update($auditNcFormUpdateData);
            return response()->json([
                'status' => true,
                'message' =>
                    'Audit Report Draft Updated Successfully'
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' =>
                'Something went wrong'
        ], 400);
    } catch (\Exception $error) {
        return response()->json([
            'status' => false,
            'message' =>
                $error->getMessage(),
            'line' =>
                $error->getLine()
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
                    'message' => 'Unauthenticated'
                ], 401);
            }
            $AuditReportList = $this->audit_report->apilist();
            return response()->json([
                'status' => true,
                'message' => 'Incident List',
                'count' => count($AuditReportList),
                'data' => $AuditReportList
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
