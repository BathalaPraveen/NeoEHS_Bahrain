<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use DataTables;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Unit;
use Illuminate\Support\Facades\Log;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\Incident\IncReportEmail;
use App\Models\Admin\Master\Location;
use Illuminate\Support\Facades\Session;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Mail\Incident\IncReportUpdateEmail;
use App\Mail\Incident\InvrequireEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Incident\Incident_Emp_Details;
use App\Models\Admin\Incident\Masters\Incident_Event_Type;
use App\Models\Admin\Incident\Masters\Incident_Event_Relate;
use App\Models\Admin\Incident\Notification\Incident_Notif_Person;
use App\Models\Admin\Incident\Notification\Incident_Notification;
use App\Models\Admin\Incident\Notification\Incident_Notif_Attachment;
use App\Models\Admin\Incident\Notification\Incident_Notif_Contractor;
class IncidentApiController extends Controller
{
    private $inc_notif;
    private $company;
    private $location;
    private $unit;
    private $employee;
    private $event_type;
    private $event_related;
    private $inc_notf_person;
    private $inc_notf_contr;
    private $inc_notf_attach;
    private $inc_emp_details;
    public function __construct()
    {
        $this->inc_notif = new Incident_Notification();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->event_type = new Incident_Event_Type();
        $this->employee = new Employee();
        $this->inc_notf_person = new Incident_Notif_Person();
        $this->event_related = new Incident_Event_Relate();
        $this->inc_notf_contr = new Incident_Notif_Contractor();
        $this->inc_notf_attach = new Incident_Notif_Attachment();
        $this->inc_emp_details = new Incident_Emp_Details();
    }
   public function addIncident()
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
        $unitList = $this->unit->select('id', 'unit_name')->where('status', '1') ->get();
        $user_id = $user->id;
        $username =getUsername($user_id);
        $Designation =getUserdesignation($user->designation_id);
        $Desig_id =$user->designation_id;
        $currentDateTime =Displaydatetimeformat(Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'));
        $event_related =$this->event_related->select( 'incident_event_id','incident_event_name')->where('incident_event_status','1')->get();
        $event_type = $this->event_type->select('event_type_id','event_type_name')->where('event_type_status','1')->get();
        $employee =$this->employee->emp_with_des();
        return response()->json([
            'status' => true,
            'message' =>'Incident Add Data',
            'data' => [
                'companyList' =>$companyList,
                'locationList' =>$locationList,
                'unitList' =>$unitList,
                'username' =>$username,
                'user_id' =>$user_id,
                'user' =>$user,
                'currentDateTime' => $currentDateTime,
                'Designation' =>$Designation,
                'Desig_id' =>$Desig_id,
                'event_related' =>$event_related,
                'event_type' => $event_type,
                'employee' =>$employee,
            ]
        ], 200);
    } catch (\Exception $ex) {
        return response()->json([
            'status' => false,
            'message' => $ex->getMessage(),
            'line' =>$ex->getLine()
        ], 500);
    }
}
public function storeIncident(Request $request)
{
    try {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        $incdata = $this->inc_notif ->store($request);
        $employee = $this->inc_notf_person->store($request, $incdata);
        $contractor =$this->inc_notf_contr->storeContractorData( $request,$incdata);
        $photos =$this->inc_notf_attach ->storeIncidentPhotos($request,$incdata);
        if ($request->action_type != 0) {
            $details = [
                'incident_id' => $incdata->incident_id,
                'incident_notify_id' => $incdata->incident_notify_id, //NOI-2025001
                'location_id' => $incdata->location_id,
                'specific_location_id' => $incdata->specific_location_id,
                'dept_id' => $incdata->dept_id,
                'event_reported_by' => $incdata->event_reported_by,
            ];
            $dept_head_role = ROLE_DEPT_HEAD;
            $dept_heads = [];
            $dept_id = $details['dept_id'];
            $heads = getDeptHead($dept_id, $dept_head_role);
            // dd($heads);
            $head_ids = array_map(function ($head) {
                return is_object($head) ? $head->user_id : $head;
            }, $heads);
            $head_emails = array_map(function ($head) {
                return is_object($head) ? $head->email : $head;
            }, $heads);
            $dept_heads = array_merge($dept_heads, $head_ids);
            $head_emails = array_merge( $head_emails);
            Mail::to($head_emails)->queue(new IncReportEmail($details));
            // Notification
            $notfid = $details['incident_id'];
            $message = 'New Incident Reporting has been created';
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 8,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => getUsername($details['event_reported_by']) . ' has created a New Incident Report ' ,
                    'icon' => $img,
                    'module' => 8,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('incident/reporting/view/' . encryptId($notfid)),
                'assigned_user' => implode(',', $head_ids),
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            $mobileData = [
                'title' => $message,
                'message' =>
                    getUsername($details['event_reported_by']) .
                    ' has created a New Incident Report ',
                'icon' => $img,
                'module' => 8,
                'style' => 'font-size: 1rem;'
            ];
            foreach ($head_ids as $userId) {
                mobilePushNotification(
                    $userId,
                    $mobileData
                );
            }
        }
        return response()->json([
            'status' => true,
            'message' => 'Incident created successfully',
            'incident_id' =>$incdata->incident_id,
            'incident_notify_id' => $incdata->incident_notify_id
        ], 200);
    } catch (\Exception $ex) {
        return response()->json([
            'status' => false,
            'message' => $ex->getMessage(),
            'line' => $ex->getLine()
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
                    'message' => 'Unauthenticated'
                ], 401);
            }
            $IncidentList = $this->inc_notif->apilist();
            return response()->json([
                'status' => true,
                'message' => 'Incident List',
                'count' => count($IncidentList),
                'data' => $IncidentList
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
    public function incidentView($id)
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
        $DeptHeadRole = ROLE_DEPT_HEAD;
        $IncidentPermission = INCPERM;
        $notif_main_id = $id;
        $NotificationDetails =$this->inc_notif->find($notif_main_id);
        if (!$NotificationDetails) {
            return response()->json([
                'status' => false,
                'message' => 'Incident not found'
            ], 404);
        }
        $EmployeeDetails = $this->inc_notf_person->getpersondetails($notif_main_id);
        $ContractorDetails =$this->inc_notf_contr->getcontdetails($notif_main_id);
        $Attachments = $this->inc_notf_attach ->getattachments($notif_main_id);
        $employee =$this->employee ->emp_with_des( $NotificationDetails->company_id);
        $Empdepthead =$this->employee->emp_depthead();
        $Empdetailswithdept =$this->employee->emp_with_dept();
        $NotReqEmpDetails =$this->inc_emp_details ->getempdetails($notif_main_id);
        $DeptHead =getDeptHead( $NotificationDetails->dept_id, $DeptHeadRole);
        $DeptHeadIds =array_column($DeptHead,'user_id' );
        return response()->json([
            'status' => true,
            'message' =>'Incident View Details',
            'data' => [
                'NotificationDetails' =>$NotificationDetails,
                'EmployeeDetails' =>$EmployeeDetails,
                'ContractorDetails' => $ContractorDetails,
                'Attachments' => $Attachments,
                'employee' =>$employee,
                'Empdepthead' =>$Empdepthead,
                'Empdetailswithdept' =>$Empdetailswithdept,
                'NotReqEmpDetails' => $NotReqEmpDetails,
                'user_type' =>$user_type,
                'DeptHeadIds' => $DeptHeadIds,
                'IncidentPermission' => $IncidentPermission,
                'user' => $user,
            ]
        ], 200);
    } catch (\Exception $error) {
        return response()->json([
            'status' => false,
            'message' => $error->getMessage(),
            'line' =>$error->getLine()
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
                    'message' => 'Unauthenticated'
                ], 401);
            }
            if (empty($request->id)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Incident ID is required'
                ], 400);
            }
            $id = $request->id;
            $delete =  $this->inc_notif->deleterecord($id);
            if ($delete) {
                return response()->json([
                    'status' => true,
                    'message' => 'Incident deleted successfully'
                ], 200);
            }
            return response()->json([
                'status' => false,
                'message' => 'Incident not found'
            ], 404);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine()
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
                'message' => 'Unauthenticated'
            ], 401);
        }
        $companyList =$this->company->select('id', 'company_name')->where('status', '1')->get();
        $locationList = $this->location ->select('id', 'location_name')->where('status', '1') ->get();
        $unitList = $this->unit ->select('id', 'unit_name')->where('status', '1') ->get();
        $user_id = $user->id;
        $username = getUsername($user_id);
        $Designation =getUserdesignation($user->designation_id);
        $Desig_id =$user->designation_id;
        $currentDateTime = Carbon::now() ->setTimezone('Asia/Kolkata') ->format('Y-m-d H:i:s');
        $event_related =$this->event_related ->select('incident_event_id','incident_event_name' ) ->where('incident_event_status', '1' ) ->get();
        $event_type = $this->event_type->select( 'event_type_id','event_type_name')->where(  'event_type_status', '1') ->get();
        $employee =$this->employee->emp_with_des();
        $incident_id = $id;
        $inc_nodif_data = $this->inc_notif ->find($incident_id);
        if (!$inc_nodif_data) {
            return response()->json([
                'status' => false,
                'message' => 'Incident not found'
            ], 404);
        }
        $IncidentPhotos =$this->inc_notf_attach ->getIncidentPhotos( $incident_id);
        $Incidentemployee = $this->inc_notf_person ->getpersondetails( $incident_id );
        $Incidentcontractor =$this->inc_notf_contr->getcontdetails($incident_id );
        return response()->json([
            'status' => true,
            'message' =>'Incident Edit Data',
            'data' => [
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' =>$unitList,
                'username' => $username,
                'user_id' =>$user_id,
                'user' =>$user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'Desig_id' =>$Desig_id,
                'event_related' =>$event_related,
                'event_type' => $event_type,
                'employee' =>$employee,
                'incident_id' =>$incident_id,
                'inc_nodif_data' => $inc_nodif_data,
                'IncidentPhotos' => $IncidentPhotos,
                'Incidentemployee' => $Incidentemployee,
                'Incidentcontractor' =>$Incidentcontractor,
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
public function updateIncident(Request $request, $id)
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
            'incident_id' => $id
        ]);
        $incdata = $this->inc_notif->ins_rep_update($request);
        $employee = $this->inc_notf_person ->inc_emp_update( $request,$incdata);
        $contractor = $this->inc_notf_contr->UpdateContractorData( $request,$incdata);
        $photos = $this->inc_notf_attach ->updateIncidentPhotos( $request,$incdata);
        if ($request->action_type != 0) {
            $details = [
                'incident_id' => $incdata['incId'],
                'incident_notify_id' => $incdata['record']['incident_notify_id'], //NOI-2025001
                'location_id' => $incdata['record']['location_id'],
                'specific_location_id' => $incdata['record']['specific_location_id'],
                'dept_id' => $incdata['record']['dept_id'],
                'event_reported_by' => $incdata['record']['event_reported_by'],
            ];
            $dept_head_role = ROLE_DEPT_HEAD;
            $dept_heads = [];
            $dept_id = $details['dept_id'];
            $heads = getDeptHead($dept_id, $dept_head_role);
            $head_ids = array_map(function ($head) {
                return is_object($head) ? $head->user_id : $head;
            }, $heads);
            $head_emails = array_map(function ($head) {
                return is_object($head) ? $head->email : $head;
            }, $heads);
            $dept_heads = array_merge($dept_heads, $head_ids);
            $head_emails = array_merge( $head_emails);
            Mail::to($head_emails)->queue(new IncReportUpdateEmail($details));
            $notfid = $details['incident_id'];
            $message = 'Incident Reporting has been updated';
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 8,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => getUsername($details['event_reported_by']) . ' has updated a Incident Report ' ,
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('incident/reporting/edit/' . encryptId($notfid)),
                'assigned_user' => implode(',', $head_ids),
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            $mobileData = [
                'title' => $message,
                'message' =>
                    getUsername($details['event_reported_by']) .
                    ' has updated a Incident Report ',
                'icon' => $img,
                'module' => 1,
                'style' => 'font-size: 1rem;'
            ];
            foreach ($head_ids as $userId) {
                mobilePushNotification(
                    $userId,
                    $mobileData
                );
            }
        }
        return response()->json([
            'status' => true,
            'message' =>'Incident Report updated successfully',
            'incident_id' => $incdata['incId']
        ], 200);
    } catch (\Exception $ex) {
        Log::error(
            'Error in IncidentReport: '
            . $ex->getMessage()
        );
        return response()->json([
            'status' => false,
            'message' =>$ex->getMessage(),
            'line' => $ex->getLine()
        ], 500);
    }
}
}
