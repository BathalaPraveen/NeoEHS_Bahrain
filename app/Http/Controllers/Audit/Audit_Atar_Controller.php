<?php

namespace App\Http\Controllers\Audit;

use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Illuminate\Http\Request;
use App\Models\Audit\Audit_Plan_Model;
use App\Models\Audit\Audit_report\Audit_Report_Model;
use App\Models\Audit\Audit_Atar_Status;
use App\Models\Audit\Audit_report\Audit_Ca_Log;
use App\Models\Audit\Audit_Img_Upl;
use App\Models\Audit\Audit_report\Atar_Ca_Act_Log;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\Audit\Audit_type_model;
use App\Models\Audit\Audit_CA_Model;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Audit\Audit_report\Audit_Report_Escalation_log;
use App\Mail\Audit\CronAtarEmail;
use App\Mail\Audit\ATARCAEmail;
use App\Mail\Audit\ATARApprovalEmail;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;

class Audit_Atar_Controller extends Controller
{
    private $audit_plan;
    private $audit_report;
    private $auditca_log;
    private $atar_img;
    private $atar_act_log;
    private $location;
    private $unit;
    private $audit_type;
    private $StatusMain;
    private $atar;
    private $company;
    private $employee;
    private $auditescalation_log;
    public function __construct()
    {
        $this->audit_plan = new Audit_Plan_Model();
        $this->audit_report = new Audit_Report_Model();
        $this->atar = new Audit_CA_Model();
        $this->auditca_log = new Audit_Ca_Log();
        $this->atar_img = new Audit_Img_Upl();
        $this->atar_act_log = new Atar_Ca_Act_Log();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->audit_type = new Audit_type_model();
        $this->StatusMain = new Audit_Atar_Status();
        $this->company = new Company();
        $this->employee = new Employee();
        $this->auditescalation_log = new Audit_Report_Escalation_log();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                // dd($request);
                try {
                    $data =  $this->atar->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydatetimeformat($row->created_at);
                        })
                        ->addColumn('target_date', function ($row) {
                            return Displaydateformat($row->target_date);
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action_by', function ($row) {
                            return getUsername($row->action_by);
                        })
                        ->addColumn('nc_type', function ($row) {
                            $text = '';
                            if ($row->nc_type == 0) {
                                $text = "<span data-id='" . encryptId($row->nc_id) . "' data-type='1'>" . __('audit.critical') . "</span>";
                            } else if ($row->nc_type == 1) {
                                $text = "<span data-id='" . encryptId($row->nc_id) . "' data-type='0'>" . __('audit.major') . "</span>";
                            } else if ($row->nc_type == 2) {
                                $text = "<span data-id='" . encryptId($row->nc_id) . "' data-type='0'>" . __('audit.minor') . "</span>";
                            }
                            return $text;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('audit/atar/report/' . encryptId($row->nc_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            // if (CheckUserPermission('pdf')) {
                            $btn .= ' <a href="' . admin_url('audit/atar/pdf/' . encryptId($row->nc_id)) . '" class="" title="' . __('audit.pdf_title') . '">
                                    <i class="fas fa-file-pdf"></i>
                                    </a>';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_at', 'status_text', 'nc_type', 'target_date'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $AuditStatus  = $this->StatusMain
            ->select('status_id', 'status_text')
            ->where('status', '1')
            ->get()
            ->map(function ($item) {
                $item->status_text = strip_tags($item->status_text);
                return $item;
            });
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $auditList  = $this->audit_type->select('audit_id', 'audit_type')->where('audit_type_status', '1')->get();
        $conformity_type = [
            '0' => __('audit.critical'),
            '1' => __('audit.major'),
            '2' => __('audit.minor'),
        ];
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'auditList' => $auditList,
            'AuditPlanStatus' => $AuditStatus,
            'unitList' => $unitList,
            'conformity_type' => $conformity_type,
            'month' => $request->get('month'),
            'audit_plan_app_status' => $request->get('audit_app_status'),
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
        );
        return view('audit_management.atar.list', $data);
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->atar->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('common.ca_no'),
                __('common.audit_no'),
                __('common.action_by'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __('common.type'),
                __('common.target_date'),
                __('audit.reported_date_time'),
                __('common.status'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                if ($data->nc_type == 0) {
                    $text = "<span data-id='" . encryptId($data->nc_id) . "' data-type='1'>" . __('audit.critical') . "</span>";
                } else if ($data->nc_type == 1) {
                    $text = "<span data-id='" . encryptId($data->nc_id) . "' data-type='0'>" . __('audit.major') . "</span>";
                } else if ($data->nc_type == 2) {
                    $text = "<span data-id='" . encryptId($data->nc_id) . "' data-type='0'>" . __('audit.minor') . "</span>";
                }
                $export = [];
                $export[] =  $i;
                $export[] =  $data->ca_reference_no;
                $export[] =   $data->audit_id;
                $export[] =   getUsername($data->action_by);
                $export[] =   $data->company_name;
                $export[] =   $data->location_name;
                $export[] =   $data->unit_name;
                $export[] =   strip_tags($text);
                $export[] =   Displaydateformat($data->target_date);
                $export[] =   Displaydatetimeformat($data->created_at);
                $export[] =  strip_tags(getAuditAtarStatus($data->audit_app_status));
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            SimpleExcelWriter::streamDownload(__('audit.atar_xlsx_filename'))
                ->addHeader($header)
                ->addRows($exportData);
        } catch (Exception $ex) {
            report($ex);
            return redirect()->back()->with('error', __('audit.report_generation_error'));
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->atar->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('common.ca_no'),
                __('common.audit_no'),
                __('common.action_by'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __('common.type'),
                __('common.target_date'),
                __('audit.reported_date_time'),
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('audit.atar_pdf_pagetitle'),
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
            $mpdf->showWatermarkText = true;
            $view = view('audit_management.atar.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('audit.atar_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $ca_id = decryptId($request->nc_id);
            $AatarCaData = $this->atar->find($ca_id);
            $Auditfkid = $AatarCaData->audit_plan_id;
            $AuditMainData = $this->audit_plan->getplandata($Auditfkid);
            $AuditMainid = $AatarCaData->audit_plan_loc_id;
            $AuditReportData = $this->audit_report->find($AuditMainid);
            $log_data = $this->atar_act_log->CaActionget($ca_id);
            $image = $this->atar_img->imageget($ca_id);
            $PlantApprovalDetails = $this->auditca_log->getCAapprovaldata($ca_id);
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $data = array(
                'AuditMainData' => $AuditMainData,
                'AuditReportData' => $AuditReportData,
                'AatarCaData' => $AatarCaData,
                'user_id' => $user_id,
                'user' => $user,
                'username' => $username,
                'Designation' => $Designation,
                'log_data' => $log_data,
                'image' => $image,
                'PlantApprovalDetails' => $PlantApprovalDetails,
                'pagetitle' => __('audit.ca_report_pagetitle'),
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
            $view = view('audit_management.atar.atar_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('audit.atar_pdf_download_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function AtarApprovals(Request $request)
    {
        try {
            $ca_id = decryptId($request->nc_id);
            $Permission = PERMIS;
            $AatarCaData = $this->atar->find($ca_id);
            $Auditfkid = $AatarCaData->audit_plan_id;
            $AuditMainData = $this->audit_plan->getplandata($Auditfkid);
            $AuditMainid = $AatarCaData->audit_plan_loc_id;
            $AuditReportData = $this->audit_report->find($AuditMainid);
            $log_data = $this->atar_act_log->CaActionget($ca_id);
            $image = $this->atar_img->imageget($ca_id);
            $PlantApprovalDetails = $this->auditca_log->getCAapprovaldata($ca_id);
            $employee  = $this->employee->getEmployeesByRole();
            $approverrole = $Permission['approve'];
            $approvers = getApprovers($approverrole);
            $approver_ids = array_map(function ($approvers) {
                return $approvers->user_id;
            }, $approvers);
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->role;
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $data = array(
                'AuditMainData' => $AuditMainData,
                'AuditReportData' => $AuditReportData,
                'AatarCaData' => $AatarCaData,
                'user_id' => $user_id,
                'employee' => $employee,
                'user' => $user,
                'username' => $username,
                'Designation' => $Designation,
                'log_data' => $log_data,
                'image' => $image,
                'user_type' => $user_type,
                'approver_ids' => $approver_ids,
                'PlantApprovalDetails' => $PlantApprovalDetails,
            );
            return view('audit_management.atar.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function saveCADetails(Request $request)
    {
        try {
            $rules = [
                'assigner_desc' => 'required',
            ];
            $messages = [
                'assigner_desc.required' => __('common.des_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $data = $this->atar_act_log->CaActionSave();
            $ca_statusupd = $this->atar->actstatusupdate();
            $files = $request->file('useeafterfix');
            if (!empty($files)) {
                $destinationPath = storage_path('app/public/atar');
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
                        $filePath = 'storage/atar/' . $fileName;
                        $this->atar_img->store_image((int) $data['ca_log_id'], (int) $data['fk_audit_auto_main_id'], $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
                if (!$files) {
                    throw new Exception(__('audit.no_images_uploaded'));
                }
            }
            $notifyto = $this->audit_plan->find($request->main_id);
            $approver_role = ROLE_APPROVAL;
            $approver = getApprovers($approver_role);
            $ids = array_map(function ($item) {
                return $item->user_id;
            }, $approver);
            $notid = $request['ca_id'];
            $message = __('audit.atar_waiting_plant_head_mail_msg');
            $assigned_user = implode(',', $ids);
            $details = [
                'fk_audit_assigner_login_id' => $data['fk_audit_assigner_login_id'],
                'fk_audit_assigner_des_id' => $data['fk_audit_assigner_des_id'],
                'fk_audit_ca_desc' => $data['fk_audit_ca_desc'],
                'fk_audit_ca_datetime' => $data['fk_audit_ca_datetime'],
            ];
            $officer_email = getUseremail([$assigned_user]);
            Mail::to($officer_email)->queue(new ATARCAEmail($details));
            $img = asset('assets/images/notifcation.png');
            $notificationMessage = __('audit.atar_waiting_plant_head_notif_msg');
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 6,
                'notification_message' => $message,
                'mobile_notification' => json_encode([
                    'title' => $message,
                    'message' => $notificationMessage,
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;',
                ]),
                'web_link' => admin_url('audit/atar/report/' . encryptId($notid)),
                'assigned_user' => $assigned_user,
                'created_by' => Auth::id(),
            ];
            notificationSave($notificationData);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('audit/atar/list'));
        } catch (Exception $ex) {
            dd($ex);
            Log::error('Error in saveCADetails: ' . $ex->getMessage());
            Session::flash('error', __('audit.something_went_wrong_retry'));
            return redirect(admin_url('audit/atar/list'));
        }
    }
    public function savePlantHeadApprove(Request $request)
    {
        $id = $request->ca_id;
        try {
            $rules = [
                'atar_plant_hd_approve_res' => 'required|string|max:255',
            ];
            $messages = [
                'atar_plant_hd_approve_res.required' => __('audit.remarks_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->auditca_log->plantheadapproval($id);
                $dataReport = $this->atar->plantheadappr_rejstatus($id);
                // Notification
                $getCaData = $this->atar->find($id);
                $notid = $id;
                if ($request->approve == "Approve") {
                    $message = __('audit.approver_approved_closed_mail_msg');
                    $assigned_user = $getCaData['nc_created_by'];
                } else {
                    $message = __('audit.approver_rejected_mail_msg');
                    $assigned_user = $getCaData['action_by'];
                }
                $details = [
                    'approval_type_id' => $data['approval_type_id'],
                    'fk_uh_login_id' => $data['fk_uh_login_id'], //aprovaldoneby
                    'fk_uh_datetime' => $data['fk_uh_datetime'],
                    'fk_uh_app_desc' => $data['fk_uh_app_desc'],
                    'fk_assigner_login_id' => $data['fk_assigner_login_id'], //Actiontakendoneby
                ];
                $officer_email = getUseremail([$assigned_user]);
                Mail::to($officer_email)->queue(new ATARApprovalEmail($details));
                $img = asset('assets/images/notifcation.png');
                $notificationMessage = getUsername($request['user_id']) . ' ' . __('audit.notif_was') . ' ';
                if ($request->approve == "Approve") {
                    $notificationMessage .= __('audit.notif_closed_ca');
                } else {
                    $notificationMessage .= __('audit.notif_rejected_ca_details');
                }
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 6,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('audit/atar/report/' . encryptId($notid)),
                    'assigned_user' => $assigned_user,
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('audit/atar/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('audit/atar/list'));
        }
    }
    public function overdue_update(Request $request)
    {
        try {
            $ca_id = $request->nc_id;
            $action_by = decryptId($request->action_by);
            $this->atar->overdue_update($request);
            $img = asset('assets/images/notifcation.png');
            $targetDate = Displaydateformat($request->target_date);
            $message = __('audit.atar_assigned_notif_title');
            $notificationMessage = getUsername(Auth::id()) . ' ' . __('audit.atar_assigned_with_target_date') . ' ' . $targetDate;
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 6,
                'notification_message' => $message,
                'mobile_notification' => json_encode([
                    'title' => $message,
                    'message' => $notificationMessage,
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;',
                ]),
                'web_link' => admin_url('audit/atar/report/' . encryptId($ca_id)),
                'assigned_user' => $action_by,
                'updated_by' => Auth::id(),
            ];
            notificationSave($notificationData);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('audit/atar/list'));
        } catch (Exception $error) {
            dd($error);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('audit/atar/list'));
        }
    }
    public function task_overdue_status_update()
    {
        try {
            $currentDate = todayDbdate();
            $task_data = $this->atar
                ->where('target_date', '<',  $currentDate)
                ->whereIn('audit_app_status', [1, 4])
                ->where(function ($query) use ($currentDate) {
                    $query->whereNull('cron_sent_data')
                        ->orWhere('cron_sent_data', '!=', $currentDate);
                })
                ->get();
            if (!$task_data->isEmpty()) {
                foreach ($task_data as $task) {
                    $taskDetails = [
                        'nc_id' => $task->nc_id,
                        'ca_reference_no' => $task->ca_reference_no,
                        'nc_description' => $task->nc_description,
                        'nc_created_by' => $task->nc_created_by,
                        'target_date' => $task->target_date,
                        'action_by' => $task->action_by,
                    ];
                    $officer_email = getsingleUseremail($taskDetails['nc_created_by']);
                    // Send email
                    Mail::to($officer_email)->queue(new CronAtarEmail($taskDetails));
                    // Send notification
                    $message = __('audit.atar_overdue_message');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type' => 1,
                        'module_type' => 6,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title' => $message,
                            'message' => __('audit.overdue_reported_by') . ' ' . getUsername($task['nc_created_by']) . ' ' . __('audit.overdue_assigned_to') . ' ' . getUsername($task['action_by']) . '. ' . __('audit.overdue_previous_target_date') . ' ' . Displaydatetimeformat($task['target_date']) . '. ' . __('audit.overdue_reassign_note'),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        ]),
                        'web_link' => admin_url('audit/atar/report/' . encryptId($task->nc_id)),
                        'assigned_user' => $task['nc_created_by'],
                        'created_by' => Auth::id(),
                    ];
                    notificationSave($notificationData);
                    $this->auditescalation_log->cronstore(
                        $taskDetails,
                        $officer_email,
                    );
                    $taskdataupdate = $this->atar->cronststus($taskDetails);
                }
            }
            Session::flash('success', __('audit.atar_overdue_processed_success'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('audit.something_went_wrong_generic'));
        }
        return redirect(admin_url('audit/atar/report'));
    }
}
