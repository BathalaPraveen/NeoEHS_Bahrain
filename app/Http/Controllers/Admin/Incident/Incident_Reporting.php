<?php

namespace App\Http\Controllers\Admin\Incident;

use Exception;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Unit;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\Incident\IncReportEmail;
use App\Models\Admin\Master\Location;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Mail\Incident\IncReportUpdateEmail;
use App\Mail\Incident\InvrequireEmail;
use App\Mail\Incident\CriticalIncidentReviewerEmail;
use App\Mail\Incident\CriticalIncidentReviewResultEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Incident\Incident_Emp_Details;
use App\Models\Admin\Incident\Incident_Body_Parts;
use App\Models\Admin\Incident\Incident_Contractor_Details;
use App\Models\Admin\Incident\Incident_Investigation;
use App\Models\Admin\Incident\Incident_Investigation_Team;
use App\Models\Admin\Incident\Masters\Incident_Event_Type;
use App\Models\Admin\Incident\Masters\Incident_Event_Relate;
use App\Models\Admin\Incident\Notification\Incident_Notif_Person;
use App\Models\Admin\Incident\Notification\Incident_Notification;


use App\Models\Admin\Incident\Notification\Incident_Notif_Attachment;
use App\Models\Admin\Incident\Notification\Incident_Notif_Contractor;
use App\Models\Admin\Incident\Notification\Incident_Notification_Status_Master;
use App\Models\Admin\Incident\Notification\Incident_Reviewer_Log;

class Incident_Reporting extends Controller
{

    private $inc_notif;
    private $company;
    private $location;
    private $unit;
    private $employee;
    private $event_type;
    private $event_related;
    private $inc_status;
    private $inc_notf_person;
    private $inc_notf_contr;
    private $inc_notf_attach;
    private $inc_emp_details;
    private $inc_body_parts;
    private $inc_inv_team;
    private $inc_investigation;
    private $inc_cont_details;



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
        $this->inc_status = new Incident_Notification_Status_Master();
        $this->inc_notf_attach = new Incident_Notif_Attachment();
        $this->inc_emp_details = new Incident_Emp_Details();
        $this->inc_body_parts = new Incident_Body_Parts();
        $this->inc_inv_team = new Incident_Investigation_Team();
        $this->inc_investigation = new Incident_Investigation();
        $this->inc_cont_details = new Incident_Contractor_Details();


    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->inc_notif->list();
                    // dd($data);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('event_datetime', function ($row) {
                            if (isset($row->event_date) && isset($row->event_time)) {
                                $datetime = $row->event_date . ' ' . $row->event_time;
                                return Displaydatetimeformat($datetime);
                            }
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit') && in_array((int)$row->ins_app_status, [1, 15])) {
                                $btn .= '<a href="' . admin_url('incident/reporting/edit/' . encryptId($row->incident_id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            // if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('incident/reporting/view/' . encryptId($row->incident_id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            // }
                            // if (CheckUserPermission('pdf')) {
                                $btn .= ' <a href="' . admin_url('incident/reporting/pdf/' . encryptId($row->incident_id)) . '" class="" title="PDF">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }
                            $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->incident_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';

                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date','status_text','event_datetime'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => __('incident.try_after_some_time')], 406);
                }
            }
        }
        $companyList  = $this->company->CompanyList();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $incidenttype  = $this->event_type->select('event_type_id', 'event_type_name')->where('event_type_status', '1')->get();
        $incidentStatus  = $this->inc_status
        ->select('inc_notify_status_id', 'inc_form_status_name')
        ->where('status', '1')
        ->get()
        ->map(function ($item) {
            $item->inc_form_status_name = strip_tags($item->inc_form_status_name);
            return $item;
        });
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'incidenttype' => $incidenttype,
            'incidentStatus' => $incidentStatus,
            'month' => $request->get('dashboard_month'),
            'company' => $request->get('company'),
            'unit' => $request->get('unit'),
            'location' => $request->get('location'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'dashboard_status' => $request->get('dashboard_status'),
            'event_type' => $request->get('event_type'),
            'delete_url' => admin_url('incident/reporting/delete'),
        );
        return view('admin.incident.reporting.list',$data);
    }
    public function add(Request $request)
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $Desig_id = $user->designation_id;
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $event_related = $this->event_related->select('incident_event_id', 'incident_event_name')->where('incident_event_status', '1')->get();
            $event_type = $this->event_type->select('event_type_id', 'event_type_name')->where('event_type_status', '1')->get();
            $employee  = $this->employee->emp_with_des();
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'Desig_id' => $Desig_id,
                'event_related' => $event_related,
                'event_type' => $event_type,
                'employee' => $employee,
            );
            return view('admin.incident.reporting.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }

    }
     public function getEmployees()
{
    // get logged-in user's company
    $company_id = Auth::user()->company_id;

    // fetch employees of that company
    $employees = $this->employee->emp_with_des($company_id);

    $data = [];

    foreach ($employees as $emp) {
        $data[] = [
            'user_id' => $emp->user_id,
            'emp_name' => $emp->emp_name,
            'emp_id' => $emp->emp_id,
            'designation_id' => $emp->designation_id,
            'designation_name' => $emp->designation_name,
            'mobile_no' => $emp->mobile_no
        ];
    }

    return response()->json($data);
}
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'eventDate' => 'required',
            'eventTime' => 'required',
            'cont_company' => 'required',
            'cont_unit' => 'required',
            'cont_location' => 'required',
            'cont_dept' => 'required',
            'eventType' => 'required|array|min:1',
            'eventRelatedTo' => 'required|array|min:1',
            'description' => 'required|string|max:255',
        ], [
            'eventDate.required' => __('incident.event_date_required'),
            'eventTime.required' => __('incident.event_time_required'),
            'cont_company.required' => __('incident.company_required'),
            'cont_unit.required' => __('incident.unit_required'),
            'cont_location.required' => __('incident.location_required'),
            'cont_dept.required' => __('incident.department_required'),
            'eventType.required' => __('incident.event_type_required'),
            'eventRelatedTo.required' => __('incident.event_related_to_required'),
            'description.required' => __('incident.description_required'),
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            $incdata = $this->inc_notif->store($request);
            $employee = $this->inc_notf_person->store($request,$incdata);
            $contractor = $this->inc_notf_contr->storeContractorData($request,$incdata);
            $photos = $this->inc_notf_attach->storeIncidentPhotos($request,$incdata);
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
                $message = __('incident.new_incident_reporting_created');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 8,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => __('incident.new_incident_report_notification', ['user' => getUsername($details['event_reported_by'])]),
                        'icon' => $img,
                        'module' => 8,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('incident/reporting/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', $head_ids),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
            }
            Session::flash('success', __('incident.investigation_team_created'));
            return redirect(admin_url('incident/reporting/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('incident.something_wrong_later'));
            return redirect(admin_url('incident/reporting/list'));
        }

    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->inc_notif->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('incident.incident_reporting_deleted')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('incident.try_after_some_time')], 406);
        }
    }
    public function edit(Request $request)
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $Desig_id = $user->designation_id;
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $event_related = $this->event_related->select('incident_event_id', 'incident_event_name')->where('incident_event_status', '1')->get();
            $event_type = $this->event_type->select('event_type_id', 'event_type_name')->where('event_type_status', '1')->get();
            $employee  = $this->employee->emp_with_des();

            $incident_id = decryptId($request->incident_id);
            $inc_nodif_data = $this->inc_notif->find($incident_id);
            $IncidentPhotos = $this->inc_notf_attach->getIncidentPhotos($incident_id);
            $Incidentemployee = $this->inc_notf_person->getpersondetails($incident_id);
            $Incidentcontractor = $this->inc_notf_contr->getcontdetails($incident_id);
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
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
                'inc_nodif_data' => $inc_nodif_data,
                'IncidentPhotos' => $IncidentPhotos,
                'Incidentemployee' => $Incidentemployee,
                'Incidentcontractor' => $Incidentcontractor,
            );
            return view('admin.incident.reporting.edit', $data);
        } catch (Exception $ex) {
            report($ex);
        }

    }
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'eventDate' => 'required',
            'eventTime' => 'required',
            'cont_company' => 'required',
            'cont_unit' => 'required',
            'cont_location' => 'required',
            'cont_dept' => 'required',
            'eventType' => 'required|array|min:1',
            'eventRelatedTo' => 'required|array|min:1',
            'description' => 'required|string|max:255',
        ], [
            'eventDate.required' => __('incident.event_date_required'),
            'eventTime.required' => __('incident.event_time_required'),
            'cont_company.required' => __('incident.company_required'),
            'cont_unit.required' => __('incident.unit_required'),
            'cont_location.required' => __('incident.location_required'),
            'cont_dept.required' => __('incident.department_required'),
            'eventType.required' => __('incident.event_type_required'),
            'eventRelatedTo.required' => __('incident.event_related_to_required'),
            'description.required' => __('incident.description_required'),
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            $incdata = $this->inc_notif->ins_rep_update($request);
            $employee = $this->inc_notf_person->inc_emp_update($request,$incdata);
            $contractor = $this->inc_notf_contr->UpdateContractorData($request,$incdata);
            $photos = $this->inc_notf_attach->updateIncidentPhotos($request,$incdata);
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
                $message = __('incident.incident_reporting_updated');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 8,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => __('incident.incident_report_updated_notification', ['user' => getUsername($details['event_reported_by'])]),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('incident/reporting/edit/' . encryptId($notfid)),
                    'assigned_user' => implode(',', $head_ids),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
            }
            Session::flash('success', __('incident.incident_report_updated_success'));
            return redirect(admin_url('incident/reporting/list'));
        } catch (Exception $ex) {
            dd($ex);
            Log::error('Error in IncidentReport: ' . $ex->getMessage());
            Session::flash('error', __('incident.something_wrong_later'));
            return redirect(admin_url('incident/reporting/list'));
        }

    }
    public function view(Request $request)
    {
        try {
            $user = Auth::user();
            $user_type = $user->role;
            $userRoles = getUserRoleId($user->id);
            $DeptHeadRole=ROLE_DEPT_HEAD;
            $IncidentPermission = INCPERM;
            $notif_main_id = decryptId($request->incident_id);
            $NotificationDetails = $this->inc_notif->find($notif_main_id);
            $EmployeeDetails = $this->inc_notf_person->getpersondetails($notif_main_id);
            $ContractorDetails = $this->inc_notf_contr->getcontdetails($notif_main_id);
            $Attachments=$this->inc_notf_attach->getattachments($notif_main_id);
            $employee  = $this->employee->emp_with_des($NotificationDetails->company_id);
            $Empdepthead  = $this->employee->emp_depthead();
            $Empdetailswithdept = $this->employee->emp_with_dept();
            $NotReqEmpDetails = $this->inc_emp_details->getempdetails($notif_main_id);
            $DeptHead = getDeptHead($NotificationDetails->dept_id, $DeptHeadRole);
            $DeptHeadIds = array_column($DeptHead, 'user_id');
            $ReviewerLogs = Incident_Reviewer_Log::where('incident_id', $notif_main_id)
                ->where('trash', 'NO')
                ->orderBy('id', 'desc')
                ->get();

            $data = array(
                'NotificationDetails' => $NotificationDetails,
                'EmployeeDetails' => $EmployeeDetails,
                'ContractorDetails' => $ContractorDetails,
                'Attachments' => $Attachments,
                'employee' => $employee,
                'Empdepthead' => $Empdepthead,
                'Empdetailswithdept' => $Empdetailswithdept,
                'NotReqEmpDetails' => $NotReqEmpDetails,
                'user_type' => $user_type,
                'userRoles' => $userRoles,
                'DeptHeadIds' => $DeptHeadIds,
                'ReviewerLogs' => $ReviewerLogs,
                'IncidentPermission' => $IncidentPermission,
                'user' => $user,
            );
            // dd($data);
            return view('admin.incident.reporting.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function getEmpdetails(Request $request)
    {
        try {
            $getEmpdetails = $this->inc_body_parts->getEmpdetails();
            return $getEmpdetails;
        } catch (Exception $ex) {
            dd( $ex);
            return response()->json(['status' => 'error', 'msg' => __('incident.try_after_some_time')], 406);
        }
    }
    public function addInjury(Request $request)
    {
        try {
            $addInjury = $this->inc_body_parts->addInjury();
            return $addInjury;
        } catch (Exception $ex) {
            dd( $ex);
            return response()->json(['status' => 'error', 'msg' => __('incident.try_after_some_time')], 406);
        }
    }
    public function empwithtoe(Request $request)
    {

        try {
            if ($request->detail_investigation == 'required') {
                $incdata = $this->inc_inv_team->store($request);
                $mainstatus=$this->inc_notif->reqstatus_update($request);
                $investigation=$this->inc_investigation->invstore($request);
                $getinvestigation=$this->inc_notif->getinvdetails( $investigation['incident_notify_id']);
                $getinvestigation = $getinvestigation->first();
                $details = [
                    'incident_id' => $getinvestigation->incident_id,
                    'incident_notify_id' => $getinvestigation->incident_notify_id, //NOI-2025001
                    'location_id' => $getinvestigation->location_id,
                    'specific_location_id' => $getinvestigation->specific_location_id,
                    'dept_id' => $getinvestigation->dept_id,
                    'event_reported_by' => $getinvestigation->event_reported_by,
                    'lead_investigator_id' => $getinvestigation->lead_investigator_id,
                ];
                // dd($details);
                $officer_email = getsingleUseremail($details['lead_investigator_id']);
                Mail::to($officer_email)->queue(new InvrequireEmail($details));
                // Notification
                $notfid = $investigation['incident_investigation_id'];
                $message = __('incident.incident_report_requested_investigation');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 8,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => __('incident.incident_report_requested_investigation_notification', ['id' => $details['incident_notify_id']]),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('incident/investigation/investigate/' . encryptId($notfid)),
                    'assigned_user' =>$details['lead_investigator_id'],
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
            }
            if ($request->detail_investigation == 'not_required') {
                $employee = $this->inc_emp_details->store();
                $contractor = $this->inc_cont_details->store();
                $notreqstatus=$this->inc_notif->notreqstatus_update( $request);
            }
            Session::flash('success', __('incident.incident_report_created_success'));
            return redirect(admin_url('incident/investigation/list'));
        } catch (Exception $ex) {
            dd($ex);
            Log::error('Error in IncidentReport: ' . $ex->getMessage());
            Session::flash('error', __('incident.something_wrong_later'));
            return redirect(admin_url('incident/reporting/list'));
        }

    }
    public function Pdf(Request $request)
    {
        try {
            $notif_main_id = decryptId($request->incident_id);
            $NotificationDetails = $this->inc_notif->find($notif_main_id);
            $EmployeeDetails = $this->inc_notf_person->getpersondetails($notif_main_id);
            $ContractorDetails = $this->inc_notf_contr->getcontdetails($notif_main_id);
            $Attachments=$this->inc_notf_attach->getattachments($notif_main_id);
            $ReviewerLogs = Incident_Reviewer_Log::where('incident_id', $notif_main_id)
                ->where('trash', 'NO')
                ->orderBy('id', 'desc')
                ->get();
            $data = array(
                'NotificationDetails' => $NotificationDetails,
                'EmployeeDetails' => $EmployeeDetails,
                'ContractorDetails' => $ContractorDetails,
                'Attachments' => $Attachments,
                'ReviewerLogs' => $ReviewerLogs,
                'pagetitle' => __('incident.incident_report'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('admin.incident.reporting.exportpdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
           $filename = __('incident.incident_report') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->inc_notif->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('incident.no_data_found'));
            }
           $header = [
                __("common.sno"),
                 __("incident.incident_id"),
               __('common.company_name'),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("incident.inc_type"),
                __("incident.inc_date_time"),
                __("incident.reported_by"),
                __("common.status"),
            ];
               if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $eventDateTime = $data->event_date . ' ' . $data->event_time;
                $export[] =  $i;
                $export[] =  $data->incident_notify_id;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =  $data->event_type_names;
                $export[] =  Displaydatetimeformat($eventDateTime);
                $export[] =  $data->event_report_name;
                $export[] = strip_tags(getIncRepStatus($data->ins_app_status));
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__("incident.inc_reporting_details") . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->inc_notif->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('incident.no_data_found'));
            }
            $header = [
                __("common.sno"),
                 __("incident.incident_id"),
               __('common.company_name'),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("incident.inc_type"),
                __("incident.inc_date_time"),
                __("incident.reported_by"),
                __("common.status"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' =>  __("incident.inc_reporting_details"),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('admin.incident.reporting.pdf', $data);
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __("incident.inc_reporting_details") . ".pdf";
            $mpdf->Output($filename, 'I');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    /**
     * Handle Critical or Non-Critical incident type selection by Dept Head or Superadmin.
     */
    public function identifyIncidentType(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'incident_id' => 'required',
            'identify_incident_type' => 'required|in:critical,non_critical',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {

            $incidentId = decryptId($request->incident_id);
            $incident = $this->inc_notif->find($incidentId);
            if (!$incident || (int) $incident->ins_app_status !== 1) {
                Session::flash('error', __('incident.something_wrong_later'));
                return redirect(admin_url('incident/reporting/list'));
            }

            $IncidentPermission = INCPERM;
            $user = Auth::user();
            $userRoles = getUserRoleId($user->id);
            $deptHeadIds = [];
            foreach ($IncidentPermission['dept_head'] ?? [] as $deptHeadRole) {
                $deptHeadIds = array_merge(
                    $deptHeadIds,
                    array_map('intval', array_column(getDeptHead($incident->dept_id, $deptHeadRole), 'user_id'))
                );
            }
            $isAuthorized = in_array((int) $user->id, $deptHeadIds) || !empty(array_intersect($userRoles, $IncidentPermission['view_supadmin'] ?? []));
            if (!$isAuthorized) {
                Session::flash('error', __('incident.something_wrong_later'));
                return redirect(admin_url('incident/reporting/list'));
            }

            if ($request->identify_incident_type === 'non_critical') {
                $incident->update([
                    'incident_type' => 'non_critical',
                    'incident_type_selected_by' => Auth::id(),
                    'incident_type_selected_at' => now(),
                    'ins_app_status' => 17,
                    'updated_by' => Auth::id(),
                ]);

                Session::flash('success', __('incident.non_critical_incident_saved'));
                return redirect(admin_url('incident/reporting/list'));
            }

            $incident->update([
                'incident_type' => 'critical',
                'incident_type_selected_by' => Auth::id(),
                'incident_type_selected_at' => now(),
                'ins_app_status' => 14,
                'updated_by' => Auth::id(),
            ]);

            $reviewers = [];
            foreach ($IncidentPermission['reviewer'] ?? [] as $reviewerRole) {
                $reviewers = array_merge($reviewers, getReviewers($reviewerRole));
            }
            $reviewerIds = [];
            $reviewerEmails = [];
            foreach ($reviewers as $rev) {
                if (!empty($rev->user_id)) {
                    $reviewerIds[] = (int) $rev->user_id;
                }
                if (!empty($rev->email)) {
                    $reviewerEmails[] = trim($rev->email);
                }
            }
            $reviewerIds = array_values(array_unique($reviewerIds));
            $reviewerEmails = array_values(array_unique($reviewerEmails));

            $details = [
                'incident_id' => $incident->incident_id,
                'incident_notify_id' => $incident->incident_notify_id,
                'location_id' => $incident->location_id,
                'specific_location_id' => $incident->specific_location_id,
                'dept_id' => $incident->dept_id,
                'event_reported_by' => $incident->event_reported_by,
                'selected_by' => Auth::id(),
            ];

            if (!empty($reviewerEmails)) {
                Mail::to($reviewerEmails)->queue(new CriticalIncidentReviewerEmail($details));
            }
            if (!empty($reviewerIds)) {
                $message = __('incident.critical_incident_reviewer_notification', ['id' => $incident->incident_notify_id]);
                notificationSave([
                    'notification_type' => 1,
                    'module_type' => 8,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => __('incident.critical_incident_pending_review'),
                        'message' => $message,
                        'icon' => asset('assets/images/notifcation.png'),
                        'module' => 8,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('incident/reporting/view/' . encryptId($incident->incident_id)),
                    'assigned_user' => implode(',', $reviewerIds),
                    'created_by' => Auth::id(),
                ]);
            }

            Session::flash('success', __('incident.critical_incident_sent_to_reviewer'));
            return redirect(admin_url('incident/reporting/list'));
        } catch (Exception $ex) {
            Log::error('Error in identifyIncidentType: ' . $ex->getMessage());
            Session::flash('error', __('incident.something_wrong_later'));
            return redirect(admin_url('incident/reporting/list'));
        }
    }

    /**
     * Handle Reviewer / Superadmin Approve or Reject for a Critical incident.
     */
    public function reviewerAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'incident_id' => 'required',
            'reviewer_action' => 'required|in:approve,reject',
            'reviewer_remarks' => 'required|string',
        ], [
            'reviewer_remarks.required' => __('incident.reviewer_remarks_required'),
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {

            $incidentId = decryptId($request->incident_id);
            $incident = $this->inc_notif->find($incidentId);
            if (!$incident || (int) $incident->ins_app_status !== 14 || $incident->incident_type !== 'critical') {
                Session::flash('error', __('incident.something_wrong_later'));
                return redirect(admin_url('incident/reporting/list'));
            }

            $IncidentPermission = INCPERM;
            $user = Auth::user();
            $userRoles = getUserRoleId($user->id);
            $allowedReviewerRoles = array_merge($IncidentPermission['reviewer'] ?? [], $IncidentPermission['view_supadmin'] ?? []);
            if (empty(array_intersect($userRoles, $allowedReviewerRoles))) {
                Session::flash('error', __('incident.something_wrong_later'));
                return redirect(admin_url('incident/reporting/list'));
            }

            $isApproved = $request->reviewer_action === 'approve';
            $reviewerStatus = $isApproved ? 1 : 2;
            $newAppStatus = $isApproved ? 16 : 15;

            $incident->update([
                'reviewer_status' => $reviewerStatus,
                'reviewer_id' => Auth::id(),
                'reviewer_remarks' => $request->reviewer_remarks,
                'reviewed_at' => now(),
                'ins_app_status' => $newAppStatus,
                'updated_by' => Auth::id(),
            ]);

            Incident_Reviewer_Log::create([
                'incident_id' => $incident->incident_id,
                'incident_notify_id' => $incident->incident_notify_id,
                'incident_type' => $incident->incident_type,
                'reviewer_status' => $reviewerStatus,
                'reviewer_id' => Auth::id(),
                'reviewer_role_id' => (string) $user->role,
                'reviewer_remarks' => $request->reviewer_remarks,
                'reviewed_at' => now(),
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            $details = [
                'incident_id' => $incident->incident_id,
                'incident_notify_id' => $incident->incident_notify_id,
                'location_id' => $incident->location_id,
                'specific_location_id' => $incident->specific_location_id,
                'dept_id' => $incident->dept_id,
                'event_reported_by' => $incident->event_reported_by,
                'reviewer_status' => $reviewerStatus,
                'reviewer_id' => Auth::id(),
                'reviewer_remarks' => $request->reviewer_remarks,
            ];

            if ($isApproved) {
                $combined = [];
                foreach ($IncidentPermission['dept_head'] ?? [] as $deptHeadRole) {
                    $combined = array_merge($combined, getDeptHead($incident->dept_id, $deptHeadRole));
                }
                foreach ($IncidentPermission['view_supadmin'] ?? [] as $superAdminRole) {
                    $combined = array_merge($combined, getReviewers($superAdminRole));
                }
                $ids = [];
                $emails = [];
                foreach ($combined as $u) {
                    if (!empty($u->user_id)) {
                        $ids[] = (int) $u->user_id;
                    }
                    if (!empty($u->email)) {
                        $emails[] = trim($u->email);
                    }
                }
                $ids = array_values(array_unique($ids));
                $emails = array_values(array_unique($emails));

                if (!empty($emails)) {
                    Mail::to($emails)->queue(new CriticalIncidentReviewResultEmail($details));
                }
                if (!empty($ids)) {
                    $message = __('incident.critical_incident_approved_notification', ['id' => $incident->incident_notify_id]);
                    notificationSave([
                        'notification_type' => 1,
                        'module_type' => 8,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title' => __('incident.critical_incident_approved'),
                            'message' => $message,
                            'icon' => asset('assets/images/notifcation.png'),
                            'module' => 8,
                            'style' => 'font-size: 1rem;',
                        ]),
                        'web_link' => admin_url('incident/reporting/view/' . encryptId($incident->incident_id)),
                        'assigned_user' => implode(',', $ids),
                        'created_by' => Auth::id(),
                    ]);
                }
                Session::flash('success', __('incident.critical_incident_approved_success'));
            } else {
                $applicantId = $incident->event_reported_by ?: $incident->created_by;
                $applicantEmail = !empty($applicantId) ? getsingleUseremail($applicantId) : null;
                if (!empty($applicantEmail)) {
                    Mail::to($applicantEmail)->queue(new CriticalIncidentReviewResultEmail($details));
                }
                if (!empty($applicantId)) {
                    $message = __('incident.critical_incident_rejected_notification', ['id' => $incident->incident_notify_id]);
                    notificationSave([
                        'notification_type' => 1,
                        'module_type' => 8,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title' => __('incident.critical_incident_rejected'),
                            'message' => $message,
                            'icon' => asset('assets/images/notifcation.png'),
                            'module' => 8,
                            'style' => 'font-size: 1rem;',
                        ]),
                        'web_link' => admin_url('incident/reporting/edit/' . encryptId($incident->incident_id)),
                        'assigned_user' => (string) $applicantId,
                        'created_by' => Auth::id(),
                    ]);
                }
                Session::flash('success', __('incident.critical_incident_rejected_success'));
            }

            return redirect(admin_url('incident/reporting/list'));
        } catch (Exception $ex) {
            Log::error('Error in reviewerAction: ' . $ex->getMessage());
            Session::flash('error', __('incident.something_wrong_later'));
            return redirect(admin_url('incident/reporting/list'));
        }
    }

}
