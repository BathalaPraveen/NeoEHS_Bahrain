<?php

namespace App\Http\Controllers\Admin\Incident;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Incident\Atar\Atar_Incident_Model;
use App\Models\Admin\Incident\Atar\Atar_Incident_Status;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Incident\Atar\Atar_Incident_Esc_Log;
use App\Models\Admin\Incident\Atar\Atar_Inc_Ca_Act_Log;
use App\Models\Admin\Incident\Atar\Atar_Inc_Img_Upl;
use App\Models\Admin\Incident\Atar\Atar_Incident_App_Esc_Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\Incident\IncidentAtarStsemail;
use App\Models\Admin\Incident\Notification\Incident_Notification;
use App\Models\Admin\Incident\Incident_Investigation;
use App\Models\Admin\Incident\Incident_Action_Plan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Spatie\SimpleExcel\SimpleExcelWriter;
use DataTables;
use Exception;
use Carbon\Carbon;
use App\Mail\Incident\CronIncidentTaskEmail;
use App\Mail\Incident\ATARAssignEmail;
use App\Mail\Incident\ATARCaEmail;
use App\Mail\Incident\ATARApprovalEmail;

class Atar_Incident extends Controller
{
    private $atar_incident;
    private $Atar_Inc_Status;
    private $location;
    private $unit;
    private $employee;
    private $atar_inc_esc_log;
    private $atar_inc_act_log;
    private $atar_inc_caimg;
    private $atar_inc_approval_log;
    private $inc_notif;
    private $investigation;
    private $ins_act_pla;
    private $company;

    public function __construct()
    {
        $this->atar_incident = new Atar_Incident_Model();
        $this->Atar_Inc_Status = new Atar_Incident_Status();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->employee = new Employee();
        $this->company = new Company();
        $this->atar_inc_esc_log = new Atar_Incident_Esc_Log();
        $this->atar_inc_act_log = new Atar_Inc_Ca_Act_Log();
        $this->atar_inc_caimg = new Atar_Inc_Img_Upl();
        $this->atar_inc_approval_log = new Atar_Incident_App_Esc_Log();
        $this->inc_notif = new Incident_Notification();
        $this->investigation = new Incident_Investigation();
        $this->ins_act_pla = new Incident_Action_Plan();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->atar_incident->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                         ->addColumn('atar_hsse_date', function ($row) {
                            return Displaydateformat($row->atar_hsse_date);
                        })
                        ->addColumn('atar_report_datetime', function ($row) {
                            return Displaydateformat($row->atar_report_datetime);
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('incident/atar/view/' . encryptId($row->atar_auto_id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->atar_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            // if (CheckUserPermission('pdf')) {
                                $btn .= ' <a href="' . admin_url('incident/atar/pdf/' . encryptId($row->atar_auto_id)) . '" class="" title="PDF">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }

                            return $btn;
                        })
                        ->rawColumns(['action', 'status_text', 'atar_report_datetime','atar_hsse_date'])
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
        $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();
        $AtarStatus  = $this->Atar_Inc_Status
            ->select('status_id', 'status_text')
            ->where('status', '1')
            ->get()
            ->map(function ($item) {
                $item->status_text = strip_tags($item->status_text);
                return $item;
            });
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'AtarStatus' => $AtarStatus,
            'employeeList' => $employeeList,
            'month' => $request->get('month'),
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'selectedStatus' => $request->get('atar_status'),
            'delete_url' => admin_url('incident/atar/delete'),
        );

        return view('admin.incident.atar.list', $data);
    }
    public function view(Request $request)
    {
        try {
            $atar_auto_id = decryptId($request->atar_auto_id);
            $AtarIncdata = $this->atar_incident->find($atar_auto_id);
            $esc_log_data = $this->atar_inc_esc_log->Stausget($atar_auto_id);
            $actiontaken_log_data = $this->atar_inc_act_log->CaActionget($atar_auto_id);
            $image = $this->atar_inc_caimg->imageget($atar_auto_id);
            $approval_log_data = $this->atar_inc_approval_log->AppLogget($atar_auto_id);
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->role;
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $Empdepthead  = $this->employee->emp_depthead();
            // dd(  $Empdepthead);
            $details['activePlanAllDetails'] = $this->ins_act_pla->getiactdetails($atar_auto_id);

            $employee  = $this->employee->emp_with_des();
            $data = array(
                'AtarIncdata' => $AtarIncdata,
                'esc_log_data' => $esc_log_data,
                'approval_log_data' => $approval_log_data,
                'user_id' => $user_id,
                'user' => $user,
                'username' => $username,
                'Designation' => $Designation,
                'user_type' => $user_type,
                'Empdepthead' => $Empdepthead,
                'actiontaken_log_data' => $actiontaken_log_data,
                'image' => $image,
                'details' => $details,
                'employee' => $employee,

            );


            return view('admin.incident.atar.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $atar_auto_id = decryptId($request->atar_auto_id);
            $AtarIncdata = $this->atar_incident->find($atar_auto_id);
            $esc_log_data = $this->atar_inc_esc_log->Stausget($atar_auto_id);
            $actiontaken_log_data = $this->atar_inc_act_log->CaActionget($atar_auto_id);
            $image = $this->atar_inc_caimg->imageget($atar_auto_id);
            $approval_log_data = $this->atar_inc_approval_log->AppLogget($atar_auto_id);
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->role;
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();
            $data = array(
                'AtarIncdata' => $AtarIncdata,
                'esc_log_data' => $esc_log_data,
                'approval_log_data' => $approval_log_data,
                'user_id' => $user_id,
                'user' => $user,
                'username' => $username,
                'Designation' => $Designation,
                'user_type' => $user_type,
                'employeeList' => $employeeList,
                'actiontaken_log_data' => $actiontaken_log_data,
                'image' => $image,
                'pagetitle' => __('incident.inc_atar_report'),

            );
        $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $view = view('admin.incident.atar.inc_atar_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
           $filename = __('incident.atar') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function saveStatus(Request $request)
    {
        $id = $request->atar_auto_id;
        try {
            $rules = [
                    'atar_hsse_descr' => 'required|string|max:255',
                ];
                $messages = [
                    'atar_hsse_descr.required' => __('incident.remarks_required'),
                ];
                $validator = Validator::make($request->all(), $rules, $messages);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
                $data = $this->atar_incident->AtarStatus($id);
                $log_data = $this->atar_inc_esc_log->AtarEscLogstatus($id);
                $AtarIncdata = $this->atar_incident->find($id);

                $assign_unit_id = decryptId($request->atar_assign_unit_id);
                $details = [
                    'atar_id' => $AtarIncdata->atar_id,
                    'atar_assign_unit_id' => $assign_unit_id,
                    'atar_reporter_id' => $AtarIncdata->atar_reporter_id,
                    'atar_reporter_desig_id' => $AtarIncdata->atar_reporter_desig_id,
                    'atar_report_datetime' => $AtarIncdata->atar_report_datetime,
                    'atar_loc_id' => $AtarIncdata->atar_loc_id,
                    'atar_spec_loc_id' => $AtarIncdata->atar_spec_loc_id,
                    'atar_dept_id' => $AtarIncdata->atar_dept_id,
                    'atar_final_tar_date_time' => $AtarIncdata->atar_final_tar_date_time,
                    'atar_hsse_descr' => $AtarIncdata->atar_hsse_descr,
                    'atar_com_id' => $AtarIncdata->atar_com_id,

                ];
                // dd([$details['atar_reporter_id']]);
                $officer_email = getUseremail([$details['atar_reporter_id'],  $assign_unit_id]);
                Mail::to($officer_email)->queue(new ATARAssignEmail($details));
                $message = __('incident.atar_dept_head_assigned');
                $img = asset('assets/images/notifcation.png');
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 8,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => __('incident.atar_dept_head_assigned_notification', ['reporter' => getUsername($details['atar_reporter_id']), 'assignee' => getUsername($assign_unit_id), 'date' => Displaydatetimeformat($details['atar_final_tar_date_time'])]),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('incident/atar/view/' . encryptId($id)),
                    'assigned_user' => implode(',', [$details['atar_reporter_id'], $assign_unit_id]),
                    'created_by' => Auth::id(),
                ];
                notificationSave($notificationData);
            Session::flash('success', __('incident.updated_success'));
            return redirect(admin_url('incident/atar/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('incident.something_wrong'));
        return redirect(admin_url('incident/atar/list'));

        }
    }
    public function saveCADetails(Request $request)
    {
        $id = $request->atar_auto_id;
        $Permission = PERMIS;
        try {
            $rules = [
                'assigner_desc' => 'required',
            ];
            $messages = [
                'assigner_desc.required' => __('incident.description_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $data = $this->atar_inc_act_log->CaActionSave($id);
            $this->atar_incident->actstatusupdate($id);

            $files = $request->file('useeafterfix');
            if (!empty($files)) {
                $destinationPath = storage_path('app/public/atar_incident');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true, true);
                }
                if ($files && is_array($files)) {
                    foreach ($files as $file) {
                        $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                        $fileExt = $file->getClientOriginalExtension();
                        $fileSize = $file->getSize();
                        $fileType = $file->getMimeType();
                        $file->move($destinationPath, $fileName);
                        $filePath = 'storage/atar_incident/' . $fileName;
                        $this->atar_inc_caimg->store_image((int) $request->atar_auto_id,(int) $data, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
                if (!$files) {
                    throw new Exception("No images uploaded.");
                }
            }
              $atar_data=$this->atar_incident->find($id);
              $employee_Ids = getMulEmpIds($Permission['approve']);
            $details = [
                'atar_id' => $atar_data->atar_id,
                'atar_com_id' => $atar_data->atar_com_id,
                'atar_spec_loc_id' => $atar_data->atar_spec_loc_id,
                'atar_loc_id' => $atar_data->atar_loc_id,
                'atar_dept_id' => $atar_data->atar_dept_id,
                'atar_assign_hod_id' => $atar_data->atar_assign_hod_id,
                'atar_final_tar_date_time' => $atar_data->atar_final_tar_date_time,
                'atar_reporter_id' => $atar_data->atar_reporter_id,
                'atar_reporter_desig_id' => $atar_data->atar_reporter_desig_id,
            ];
            $officer_email = getMultiUseremail($employee_Ids);
            Mail::to($officer_email)->queue(new ATARCaEmail($details));
              $message = __('incident.atar_waiting_approver_approval');
              $assigned_user = implode(',', $employee_Ids);
                $img = asset('assets/images/notifcation.png');
              $notificationMessage = __('incident.atar_waiting_approver_approval_notification', ['id' => $atar_data->atar_id]);
              $notificationData = [
                  'notification_type' => 1,
                  'module_type' => 8,
                  'notification_message' => $message,
                  'mobile_notification' => json_encode([
                      'title' => $message,
                      'message' => $notificationMessage,
                      'icon' => $img,
                      'module' => 1,
                      'style' => 'font-size: 1rem;',
                  ]),
                  'web_link' => admin_url('incident/atar/view/' . encryptId($id)),
                  'assigned_user' => $assigned_user,
                  'created_by' => Auth::id(),
              ];
              notificationSave($notificationData);
            Session::flash('success', __('incident.updated_success'));
            return redirect(admin_url('incident/atar/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('incident.something_wrong_later'));
            return redirect(admin_url('incident/atar/list'));
        }
    }
    public function saveApproveDetails(Request $request)
    {
        $id = $request->atar_auto_id;
        try {
            $rules = [
                'atar_approve_res' => 'required|string',
            ];
            $messages = [
                'atar_approve_res.required' => __('incident.reason_required'),
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
            $dataReport = $this->atar_incident->DeptHeadappr_rejstatus($id);
            $data = $this->atar_inc_approval_log->DeptHeadapproval($id);
            $atar_data = $this->atar_incident->find($id);
            $details = [
                'fk_uh_login_id' => $data->fk_uh_login_id,
                'fk_uh_app_desc' => $data->fk_uh_app_desc,
                'fk_uh_datetime' => $data->fk_uh_datetime,
                'atar_com_id' => $atar_data->atar_com_id,
                'atar_spec_loc_id' => $atar_data->atar_spec_loc_id,
                'atar_loc_id' => $atar_data->atar_loc_id,
                'atar_dept_id' => $atar_data->atar_dept_id,
                'approval_type_id' => $data->approval_type_id,


            ];
            if ($request->approve == "Approve") {
                $message = __('incident.atar_ca_closed');
                $assignedUsers = array($atar_data['atar_reporter_id']);
                $notificationMessage = __('incident.atar_ca_closed_notification', ['id' => $atar_data->atar_id, 'user' => getUsername($request->user_id)]);
            } else {
                $message = __('incident.atar_ca_rejected');
                $assignedUsers = (array) $request->dept_head;
                $notificationMessage = __('incident.atar_ca_rejected_notification', ['id' => $atar_data->atar_id, 'user' => getUsername($request->user_id)]);
            }
            $img = asset('assets/images/notifcation.png');
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 8,
                'notification_message' => $message,
                'mobile_notification' => json_encode([
                    'title' => $message,
                    'message' => $notificationMessage,
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;',
                ]),
                'web_link' => admin_url('incident/atar/view/' . encryptId($id)),
                'assigned_user' =>  implode(',', $assignedUsers),
                'created_by' => Auth::id(),
            ];
            $officer_email = getUseremail( $assignedUsers);
            Mail::to($officer_email)->queue(new ATARApprovalEmail($details));
            notificationSave($notificationData);
                Session::flash('success', __('incident.updated_success'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('incident.something_wrong'));
            }
            return redirect(admin_url('incident/atar/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('incident.something_wrong'));
            return redirect(admin_url('incident/atar/list'));
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->atar_incident->exportdata();

            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('incident.no_data_found'));
            }
            $header = [
            __("common.sno"),
            __("incident.atar_id_incident"),
            __("incident.incident_id"),
            __("common.company_name"),
            __("common.loc_name"),
            __("common.unit_name"),
            __("common.dept_name"),
            __("incident.responsible_person_name"),
            __("incident.target_date"),
            __("incident.reported_date_time"),
            __("common.status"),
        ];
           if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->atar_id;
                $export[] =  $data->inc_uni_id;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =  getEmployeename($data->atar_assign_hod_id);
                $export[] =  Displaydateformat($data->atar_final_tar_date_time);
                $export[] =  Displaydatetimeformat($data->atar_report_datetime);
                $export[] =  strip_tags(getAtarIncStatus($data->atar_app_status));
                 if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload( __('incident.atar_report') . '.xlsx')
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
            $allData = $this->atar_incident->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('incident.no_data_found'));
            }
             $header = [
            __("common.sno"),
            __("incident.atar_id_incident"),
            __("incident.incident_id"),
            __("common.company_name"),
            __("common.loc_name"),
            __("common.unit_name"),
            __("common.dept_name"),
            __("incident.responsible_person_name"),
            __("incident.target_date"),
            __("incident.reported_date_time"),
            __("common.status"),
        ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('incident.atar_details'),
            );
           $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('admin.incident.atar.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('incident.atar') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->atar_incident->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('incident.atar_deleted')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('incident.try_after_some_time')], 406);
        }
    }


public function task_overdue_status_update()
{
    try {
        $currentDate = todayDbdate();
        $task_data = $this->atar_incident
            ->where('atar_hsse_date', '<',  $currentDate)
            ->whereIn('atar_app_status', [4, 7])
            ->where(function ($query) use ($currentDate) {
                $query->whereNull('cron_sent_data')
                      ->orWhere('cron_sent_data', '!=', $currentDate);
            })
            ->get();
        if (!$task_data->isEmpty()) {
            foreach ($task_data as $task) {
                $taskDetails = [
                    'atar_auto_id' => $task->atar_auto_id,
                    'atar_id' => $task->atar_id,
                    'atar_com_id' => $task->atar_com_id,
                    'atar_spec_loc_id' => $task->atar_spec_loc_id,
                    'atar_loc_id' => $task->atar_loc_id,
                    'atar_dept_id' => $task->atar_dept_id,
                    'atar_reporter_id' => $task->atar_reporter_id,
                    'atar_hsse_date' => $task->atar_hsse_date,
                    'atar_assign_hod_id' => $task->atar_assign_hod_id,
                ];
                $officer_email = getsingleUseremail($taskDetails['atar_reporter_id']);
                // Send email
                Mail::to($officer_email)->queue(new CronIncidentTaskEmail($taskDetails));
                // Send notification
                $message = __('incident.atar_overdue');
               $img = asset('assets/images/notifcation.png');
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 8,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => __('incident.atar_overdue_notification', ['reporter' => getUsername($task['atar_reporter_id']), 'assignee' => getUsername($task['atar_assign_hod_id']), 'date' => Displaydatetimeformat($task['atar_hsse_date'])]),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    ]),
                    'web_link' => admin_url('incident/atar/view/' . encryptId($task->atar_auto_id)),
                    'assigned_user' => $task['atar_reporter_id'],
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                $this->atar_inc_esc_log->cronstore(
                    $taskDetails,
                    $officer_email,
                );
                $taskdataupdate = $this->atar_incident->cronststus($taskDetails);
            }
        }
        Session::flash('success', __('incident.overdue_atar_processed'));
    } catch (Exception $ex) {
        report($ex);
        Session::flash('error', __('incident.something_wrong_try_again'));
    }
    return redirect(admin_url('incident/atar/list'));
}

}
