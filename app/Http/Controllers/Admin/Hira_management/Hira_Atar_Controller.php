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
use App\Mail\Hira_management\AtarCaAssignEmail;
use App\Mail\Hira_management\AtarCaEmail;
use App\Mail\Hira_management\AtarApproval;
use App\Mail\Hira_management\CronHirAtarEmail;
use App\Mail\Hira_management\AtarStatusEmail;
use App\Mail\Hira_management\HiraAtarReviewerEmail;
use App\Mail\Hira_management\HiraAtarVerifierEmail;
use App\Mail\Hira_management\HiraAtarApproverEmail;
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
use App\Models\Admin\Hira_management\HiraEscalation_log;
use App\Models\Admin\Hira_management\HiraAction_log;
use App\Models\Admin\Hira_management\HiraApproval_log;
use App\Models\Admin\Hira_management\Hira_atar_images;
use App\Models\Admin\Hira_management\StatusMain;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
class Hira_Atar_Controller extends Controller
{
    private $hira;
    private $company;
    private $location;
    private $project;
    private $unit;
    private $UserRole;
    private $Designation;
    private $EmployeeType;
    // private $Obs_images;
    private $employee;
    private $HiraEscalation_log;
    private $HiraAction_log;
    private $HiraApproval_log;
    private $StatusMain;
    private $Hira_main_log;
    private $Hira_atar_flow;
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
        $this->Hira_atar_images = new Hira_atar_images();
        $this->employee = new Employee();
        $this->HiraEscalation_log = new HiraEscalation_log();
        $this->HiraAction_log = new HiraAction_log();
        $this->HiraApproval_log = new HiraApproval_log();
        $this->StatusMain = new StatusMain();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->Hira_atar_flow->list($request);
                    // dd($data);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('reported_datetime', function ($row) {
                            return Displaydatetimeformat($row->reported_datetime);
                        })
                        ->addColumn('atar_hsse_date', function ($row) {
                            return Displaydateformat($row->atar_hsse_date);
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
                                $btn .= ' <a href="' . admin_url('hira_atar/view/' . encryptId($row->atar_auto_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->atar_auto_id) . '" data-login_id="' . encryptId($row->atar_auto_id) . '" title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            if (CheckUserPermission('export')) {
                                $btn .= ' <a href="' . admin_url('hira_atar/pdf/' . encryptId($row->atar_auto_id)) . '" class="" title="' . __('common.pdf') . '">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'reported_datetime', 'status_text', 'atar_hsse_date', 'reviewed_by', 'review_datetime', 'verified_by', 'verifier_datetime', 'approved_by', 'approve_datetime'])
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
        $companyList  = $this->company->CompanyList();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $employeeList  = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->where('trash', 'NO')->get();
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
        $ProjectList  = $this->project->ProjectList();
        $Hira_atar_status  = Hira_atar_status;
        $main_status = [
            '0' => __('common.open'),
            '1' => __('common.closed'),
        ];
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'Hira_status' => $Hira_atar_status,
            'unitList' => $unitList,
            'ProjectList' => $ProjectList,
            'employeeList' => $employeeList,
            'reviewerEmployees' => $reviewerEmployees,
            'verifierEmployees' => $verifierEmployees,
            'approverEmployees' => $approverEmployees,
            'main_status' => $main_status,
            'month' => $request->get('month'),
            'atar_status' => $request->get('atar_status'),
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'fk_project_id' => $request->get('fk_project_id'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'delete_url' => admin_url('hira_atar/delete'),
        );
        return view('admin.hira_management.atar_list', $data);
    }
    public function view(Request $request)
    {
        try {
            $user = Auth::user();
            $user_id = Auth::id();
            $user_type = $user->role;
            $id = decryptId($request->atar_auto_id);
            $atarData = $this->Hira_atar_flow->find($id);
            // dd($id);
            $approvolData = $this->Hira_main_log->approvaldata($id);
            $finalapprovaldata = $this->Hira_main_log->finalapprovaldata($id);
            $image = $this->Hira_atar_images->view($id);
            $atarlogstatus = $this->HiraEscalation_log->selectOne($id);
            $hiracastatus = $this->HiraAction_log->selectOne($id);
            $actionimage = $this->Hira_atar_images->actionimg($id);
            $gethiraApproval = $this->HiraApproval_log->actionviewdata($id);
            $gethirafinalApproval = $this->HiraApproval_log->finalactionviewdata($id);
            $reviewerLog = $this->HiraApproval_log->reviewerlogdata($id);
            $verifierLog = $this->HiraApproval_log->verifierlogdata($id);
            $approverLog = $this->HiraApproval_log->approverlogdata($id);
            $hira_permission  = HIRA_PER;
            $userRoleId = getUserRoleId($user_id);
            $employeeList = $this->employee
                ->select('user_id', 'emp_name')
                ->where('status', 2)
                ->where('trash', 'NO')
                ->get();
            $data = array(
                'atarData' => $atarData,
                'user_id' => $user_id,
                'employeeList' => $employeeList,
                'hira_permission' => $hira_permission,
                'user_type' => $user_type,
                'userRoleId' => $userRoleId,
                'finalapprovaldata' => $finalapprovaldata,
                'approvolData' => $approvolData,
                'user' => $user,
                'image' => $image,
                'atarlogstatus' => $atarlogstatus,
                'actionimage' => $actionimage,
                'gethirafinalApproval' => $gethirafinalApproval,
                'hiracastatus' => $hiracastatus,
                'reviewerLog' => $reviewerLog,
                'verifierLog' => $verifierLog,
                'approverLog' => $approverLog,
            );
            // dd($risks);
            return view('admin.hira_management.atar_view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->Hira_atar_flow->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('common.deleted_success_msg')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->Hira_atar_flow->exportdata();
            // dd($allData);
            $Hira_atar_status = Hira_atar_status;
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('hira.hira_atar_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('common.res_person'),
                __('common.target_date'),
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
                $export[] =  $data->atar_id;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =  $data->responsibe_person_name;
                $export[] =  Displaydateformat($data->atar_assign_hod_date) ?? '-';
                $export[] =  Displaydatetimeformat($data->atar_report_datetime) ?? '-';
                $export[] =  $data->reviewed_by;
                $export[] =  $data->review_datetime;
                $export[] =  $data->verified_by;
                $export[] =  $data->verifier_datetime;
                $export[] =  $data->approved_by;
                $export[] =  $data->approve_datetime;
                $text = strip_tags($Hira_atar_status[$data->atar_app_status] ?? '');
                $export[] = substr($text, 0, 50);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('hira.atar_list') . '.xlsx')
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
            $allData = $this->Hira_atar_flow->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('hira.hira_atar_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('common.res_person'),
                __('common.target_date'),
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
                'pagetitle' => __('hira.hira_atar_details'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('admin.hira_management.atar_import_pdf', $data);
            $html = $view->render();
            // dd($html);
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('hira.hira_atar_pdf_filename');
            if (!str_ends_with(strtolower($filename), '.pdf')) {
                $filename .= '.pdf';
            }
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function saveStatus(Request $request)
    {
        $id = $request->atar_auto_id;
        try {
            $atarItem = $this->Hira_atar_flow->find($id);
            if (!$atarItem || !in_array((int) $atarItem->atar_app_status, [1, 8], true)) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect(admin_url('hira_atar/list'));
            }
            $rules = [
                'assigner_desc' => 'required|string|max:255',
            ];
            $messages = [
                'assigner_desc.required' => __('hira.val_remarks_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->Hira_atar_flow->hirastatus($id);
                $details = $this->HiraEscalation_log->hirastatus($id);
                $hiradata = $this->Hira_atar_flow->find($id);
                $details = [
                    'atar_id' => $hiradata->atar_id,
                    'atar_reporter_id' => $hiradata->atar_reporter_id,
                    'atar_reporter_desig_id' => $hiradata->atar_reporter_desig_id,
                    'atar_hsse_id' => $hiradata->atar_hsse_id,
                    'atar_report_datetime' => $hiradata->atar_report_datetime,
                    'atar_assign_unit_id' => $hiradata->atar_assign_unit_id,
                    'atar_hsse_desc' => $hiradata->atar_hsse_desc,
                    'atar_assign_target_date' => $hiradata->atar_hsse_date,
                    'atar_company_id' => $hiradata->atar_company_id,
                    'atar_location_id' => $hiradata->atar_location_id,
                    'atar_unit_id' => $hiradata->atar_unit_id,
                    'atar_department_id' => $hiradata->atar_department_id,
                    'atar_app_status' => $hiradata->atar_app_status,
                ];
                // Notification
                $notfid = $id;
                $appStatus = (int) ($details['atar_app_status'] ?? 0);
                if ($appStatus === 9) {
                    $message = __('common.closed');
                    $notifText = __('common.closed');
                    $verifier = $this->getHiraVerifier($details['atar_company_id']);
                    // $assignedUsers = array_unique(array_filter(array_merge([(int) ($details['atar_reporter_id'] ?? 0)],(array) $reviewer, (array) $verifier,[(int) ($assignedUserForNotification ?? 0)])));
                    // $reviewer = $details['review_by'];
                    $assignedUsers = array_unique(array_filter(array_merge((array) $details['atar_reporter_id'], (array) $verifier)));
                    $assignedUsers = implode(',', $assignedUsers);
                    $officer_email = getUseremail($assignedUsers);
                    Mail::to($officer_email)->queue(new AtarStatusEmail($details, 'Closed', $notifText));
                } elseif ($appStatus === 2) {
                    $message = __('hira.atar_marked_irrelevant');
                    $notifText = __('hira.atar_marked_irrelevant');
                    $verifier = $this->getHiraVerifier($details['atar_company_id']);
                    // $assignedUsers = array_unique(array_filter(array_merge([(int) ($details['atar_reporter_id'] ?? 0)],(array) $reviewer, (array) $verifier,[(int) ($assignedUserForNotification ?? 0)])));
                    // $reviewer = $details['review_by'];
                    $assignedUsers = array_unique(array_filter(array_merge((array) $details['atar_reporter_id'], (array) $verifier)));
                    $assignedUsers = implode(',', $assignedUsers);
                    $officer_email = getUseremail($assignedUsers);
                    Mail::to($officer_email)->queue(new AtarStatusEmail($details, 'Closed', $notifText));
                } else {
                    $message = __('hira.activity_ca_assigned');
                    $notifText = __('hira.activity_ca_assigned_message', [
                        'assigner' => getUsername($details['atar_hsse_id']),
                        'assignee' => getUsername($details['atar_assign_unit_id']),
                        'date' => Displaydatetimeformat($details['atar_assign_target_date']),
                    ]);
                    $assignedUsers = $details['atar_assign_unit_id'] ?? null;
                    $officer_email = getUseremail([$details['atar_reporter_id'], $details['atar_assign_unit_id']]);
                    Mail::to($officer_email)->queue(new AtarCaAssignEmail($details));
                }
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 15,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => $notifText,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('hira_atar/view/' . encryptId($notfid)),
                    'assigned_user' => $assignedUsers,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('hira.something_went_wrong_retry'));
            }
            return redirect(admin_url('hira_atar/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect(admin_url('hira_atar/list'));
        }
    }
    public function saveCADetails(Request $request)
    {
        $Permission = PERMIS;
        $id = $request->atar_auto_id;
        try {
            $atarItem = $this->Hira_atar_flow->find($id);
            if (!$atarItem || !in_array((int) $atarItem->atar_app_status, [4, 7], true)) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect(admin_url('hira_atar/list'));
            }
            $rules = [
                'atar_assigner_desc' => 'required',
            ];
            $messages = [
                'atar_assigner_desc.required' => __('hira.val_description_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $data = $this->Hira_atar_flow->hiraAction($id);
            $ca_log_id = $this->HiraAction_log->HiraActionstatus($id);
            $files = $request->file('useeafterfix');
            if (!empty($files)) {
                $destinationPath = public_path('uploads/hira_atar_images/');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true, true);
                }
                if (is_array($files)) {
                    foreach ($files as $file) {
                        $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                        $fileExt = $file->getClientOriginalExtension();
                        $fileSize = $file->getSize();
                        $fileType = $file->getMimeType();
                        $file->move($destinationPath, $fileName);
                        $filePath = 'uploads/hira_atar_images/' . $fileName;
                        $this->Hira_atar_images->store_action($id, $ca_log_id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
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
            $notfid = $id;
            $HiraPermission = HIRA_PER;
            $employeeId = getMulEmpIds($HiraPermission['review']);
            $assignedUsersArray = array_values(array_unique(array_filter(array_map('strval', (array) $employeeId))));
            $assignedUsers = implode(',', $assignedUsersArray);
            $officer_email = !empty($assignedUsersArray) ? getMultiUseremail($assignedUsersArray) : [];
            if (!empty($officer_email)) {
                Mail::to($officer_email)->queue(new AtarCaEmail($details));
            }
            // Notification
            $message = __('hira.waiting_for_reviewer_approval');
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 15,
                'notification_message' => $message,
                'mobile_notification' => json_encode(array(
                    'title' => $message,
                    'message' => __('hira.reviewer_waiting_message', [
                        'assigner' => getUsername($details['atar_hsse_id']),
                        'assignee' => getUsername($details['atar_assign_unit_id']),
                        'date' => Displaydatetimeformat($details['atar_assign_target_date']),
                    ]),
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('hira_atar/view/' . encryptId($notfid)),
                'assigned_user' => $assignedUsers,
                'updated_by' => Auth::id(),
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('hira_atar/list'));
        } catch (Exception $ex) {
            dd($ex);
            Log::error('Error in saveCADetails: ' . $ex->getMessage());
            Session::flash('error', __('hira.something_went_wrong_retry_later'));
            return redirect(admin_url('hira_atar/list'));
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
    public function saveApproveDetails(Request $request)
    {
        $Permission = PERMIS;
        $id = $request->atar_auto_id;
        try {
            $rules = [
                'atar_assign_hsse_desc' => 'required',
            ];
            $messages = [
                'atar_assign_hsse_desc.required' => __('hira.val_description_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->Hira_atar_flow->hirafinalapprove($id);
                $ca_log_id = $this->HiraApproval_log->atarfinalapprove($id);
                $hiradata = $this->Hira_atar_flow->find($id);
                $hiraMainData = $this->hira->find($hiradata->atar_main_hira_id);
                $details = [
                    'atar_id' => $hiradata->atar_id,
                    'atar_reporter_id' => $hiradata->atar_reporter_id,
                    'atar_reporter_desig_id' => $hiradata->atar_reporter_desig_id,
                    'atar_hsse_id' => $hiradata->atar_hsse_id,
                    'atar_report_datetime' => $hiradata->atar_report_datetime,
                    'atar_assign_unit_id' => $hiradata->atar_assign_unit_id,
                    'atar_hsse_desc' => $hiradata->atar_hsse_desc,
                    'atar_assign_target_date' => $hiradata->atar_hsse_date,
                    'atar_company_id' => $hiradata->atar_company_id,
                    'atar_location_id' => $hiradata->atar_location_id,
                    'atar_unit_id' => $hiradata->atar_unit_id,
                    'atar_department_id' => $hiradata->atar_department_id,
                    'atar_assign_hsse_desc' => $hiradata->atar_assign_hsse_desc,
                    'atar_app_status' => $hiradata->atar_app_status,
                    'review_by' => $hiraMainData->review_by,
                ];
                // Notification
                $approvaldata = $this->HiraApproval_log->find($ca_log_id);
                $notfid = $id;
                if ($details['atar_app_status'] == 3) {
                    // $reviewer = $this->getHiraReviewer($details['fk_company_id']);
                    $reviewer = $details['review_by'];
                    $assignedUsers = array_unique(array_filter(array_merge((array) $details['atar_reporter_id'], (array) $reviewer)));
                    $message = __('hira.approved_hira_completed');
                } else {
                    $assignedUsers = array($details['atar_assign_unit_id']);
                    $message = __('hira.reviewer_rejected_hira');
                }
                $img = asset('assets/images/notifcation.png');
                if ($details['atar_app_status'] == 3) {
                    $notificationMessage = __('hira.atar_approved_message', [
                        'user' => getUsername($approvaldata->fk_uh_login_id),
                        'date' => Displaydatetimeformat($approvaldata->created_at),
                    ]);
                } else {
                    $notificationMessage = __('hira.atar_rejected_message', [
                        'user' => getUsername($approvaldata->fk_uh_login_id),
                        'date' => Displaydatetimeformat($approvaldata->created_at),
                    ]);
                }
                $officer_email = getUseremail($assignedUsers);
                Mail::to($officer_email)->queue(new AtarApproval($details));
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 15,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('hira_atar/view/' . encryptId($notfid)),
                    'assigned_user' =>  implode(',', $assignedUsers),
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('hira.something_went_wrong_retry'));
            }
            return redirect(admin_url('hira_atar/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect(admin_url('hira_atar/list'));
        }
    }

    public function saveAtarReviewerApprove(Request $request)
    {
        $id = $request->atar_auto_id;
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
            $item = $this->Hira_atar_flow->find($id);
            if (!$item) {
                Session::flash('error', __('common.data_not_found'));
                return redirect()->back();
            }
            if (!in_array((int) $item->atar_app_status, [2, 5, 10], true)) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect(admin_url('hira_atar/list'));
            }
            $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
            $isReject  = strtolower((string)($request->reject ?? '')) === 'reject' || strtolower((string)($request->approve ?? '')) === 'reject';
            if (!$isApprove && !$isReject) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect()->back()->withInput();
            }
            $rules = [
                'atar_reviewer_res' => 'required',
            ];
            $messages = [
                'atar_reviewer_res.required' => __('common.reason_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $this->HiraApproval_log->atar_reviewerapproval($id);
            $this->Hira_atar_flow->hiraReviewerApprove($id);

            $item = $this->Hira_atar_flow->find($id);
            $isApprove = strtolower((string)$request->approve) === 'approve';
            $details = [
                'atar_id'                 => $item->atar_id,
                'atar_reporter_id'        => $item->atar_reporter_id,
                'atar_reporter_desig_id'  => $item->atar_reporter_desig_id,
                'atar_hsse_id'            => $item->atar_hsse_id,
                'atar_report_datetime'    => $item->atar_report_datetime,
                'atar_assign_unit_id'     => $item->atar_assign_unit_id,
                'atar_hsse_desc'          => $item->atar_hsse_desc,
                'atar_assign_target_date' => $item->atar_hsse_date,
                'atar_company_id'         => $item->atar_company_id,
                'atar_location_id'        => $item->atar_location_id,
                'atar_unit_id'            => $item->atar_unit_id,
                'atar_department_id'      => $item->atar_department_id,
                'atar_app_status'         => $item->atar_app_status,
                'atar_reviewer_remarks'   => $request->atar_reviewer_res,
                'web_link'                => admin_url('hira_atar/view/' . encryptId($id)),
            ];

            if ($isApprove) {
                $assignedUsers = getMulEmpIds($Permission['verify']);
                if (empty($assignedUsers)) {
                    $assignedUsers = [$item->atar_assign_unit_id];
                }
                $assignedUsers = array_unique(array_filter($assignedUsers));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraAtarReviewerEmail($details));
                }
                $notifMsg = __('hira.approved_waiting_verifier');
            } else {
                $assignedUsers = array_unique(array_filter([$item->atar_assign_unit_id]));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraAtarReviewerEmail($details));
                }
                $notifMsg = __('hira.reviewer_rejected_hira');
            }

            notificationSave([
                'notification_type'    => 1,
                'module_type'          => 15,
                'notification_message' => $notifMsg,
                'mobile_notification'  => json_encode([
                    'title'   => $notifMsg,
                    'message' => $notifMsg . ' - ' . ($item->atar_id ?? ''),
                    'icon'    => asset('assets/images/notifcation.png'),
                    'module'  => 1,
                ]),
                'web_link'      => admin_url('hira_atar/view/' . encryptId($id)),
                'assigned_user' => implode(',', $assignedUsers),
                'created_by'    => Auth::id(),
            ]);

            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('hira_atar/list'));
        } catch (Exception $ex) {
            Log::error('Error in saveAtarReviewerApprove: ' . $ex->getMessage());
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect()->back();
        }
    }

    public function saveAtarVerifierApprove(Request $request)
    {
        $id = $request->atar_auto_id;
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
            $item = $this->Hira_atar_flow->find($id);
            if (!$item) {
                Session::flash('error', __('common.data_not_found'));
                return redirect()->back();
            }
            if (!in_array((int) $item->atar_app_status, [6, 12], true)) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect(admin_url('hira_atar/list'));
            }
            $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
            $isReject  = strtolower((string)($request->reject ?? '')) === 'reject' || strtolower((string)($request->approve ?? '')) === 'reject';
            if (!$isApprove && !$isReject) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect()->back()->withInput();
            }
            $rules = [
                'atar_verifier_res' => 'required',
            ];
            $messages = [
                'atar_verifier_res.required' => __('common.reason_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $this->HiraApproval_log->atar_verifierapproval($id);
            $this->Hira_atar_flow->hiraVerifierApprove($id);

            $item = $this->Hira_atar_flow->find($id);
            $isApprove = strtolower((string)$request->approve) === 'approve';
            $details = [
                'atar_id'                 => $item->atar_id,
                'atar_reporter_id'        => $item->atar_reporter_id,
                'atar_reporter_desig_id'  => $item->atar_reporter_desig_id,
                'atar_hsse_id'            => $item->atar_hsse_id,
                'atar_report_datetime'    => $item->atar_report_datetime,
                'atar_assign_unit_id'     => $item->atar_assign_unit_id,
                'atar_hsse_desc'          => $item->atar_hsse_desc,
                'atar_assign_target_date' => $item->atar_hsse_date,
                'atar_company_id'         => $item->atar_company_id,
                'atar_location_id'        => $item->atar_location_id,
                'atar_unit_id'            => $item->atar_unit_id,
                'atar_department_id'      => $item->atar_department_id,
                'atar_app_status'         => $item->atar_app_status,
                'atar_verifier_remarks'   => $request->atar_verifier_res,
                'web_link'                => admin_url('hira_atar/view/' . encryptId($id)),
            ];

            if ($isApprove) {
                $assignedUsers = getMulEmpIds($Permission['approve']);
                if (empty($assignedUsers)) {
                    $assignedUsers = [$item->atar_assign_unit_id];
                }
                $assignedUsers = array_unique(array_filter($assignedUsers));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraAtarVerifierEmail($details));
                }
                $notifMsg = __('hira.waiting_approver_approval');
            } else {
                $assignedUsers = getMulEmpIds($Permission['review']);
                if (empty($assignedUsers)) {
                    $assignedUsers = [$item->atar_assign_unit_id];
                }
                $assignedUsers = array_unique(array_filter($assignedUsers));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraAtarVerifierEmail($details));
                }
                $notifMsg = __('hira.verifier_rejected_hira');
            }

            notificationSave([
                'notification_type'    => 1,
                'module_type'          => 15,
                'notification_message' => $notifMsg,
                'mobile_notification'  => json_encode([
                    'title'   => $notifMsg,
                    'message' => $notifMsg . ' - ' . ($item->atar_id ?? ''),
                    'icon'    => asset('assets/images/notifcation.png'),
                    'module'  => 1,
                ]),
                'web_link'      => admin_url('hira_atar/view/' . encryptId($id)),
                'assigned_user' => implode(',', $assignedUsers),
                'created_by'    => Auth::id(),
            ]);

            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('hira_atar/list'));
        } catch (Exception $ex) {
            Log::error('Error in saveAtarVerifierApprove: ' . $ex->getMessage());
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect()->back();
        }
    }

    public function saveAtarApproverApprove(Request $request)
    {
        $id = $request->atar_auto_id;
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
            $item = $this->Hira_atar_flow->find($id);
            if (!$item) {
                Session::flash('error', __('common.data_not_found'));
                return redirect()->back();
            }
            if ((int) $item->atar_app_status !== 11) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect(admin_url('hira_atar/list'));
            }
            $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
            $isReject  = strtolower((string)($request->reject ?? '')) === 'reject' || strtolower((string)($request->approve ?? '')) === 'reject';
            if (!$isApprove && !$isReject) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect()->back()->withInput();
            }
            $rules = [
                'atar_approver_res' => 'required',
            ];
            $messages = [
                'atar_approver_res.required' => __('common.reason_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $this->HiraApproval_log->atar_approverapproval($id);
            $this->Hira_atar_flow->hiraApproverApprove($id);

            $item = $this->Hira_atar_flow->find($id);
            $isApprove = strtolower((string)$request->approve) === 'approve';
            if ($isApprove) {
                $this->syncHiraAtarStatus($item->atar_main_hira_id);
            }

            $details = [
                'atar_id'                 => $item->atar_id,
                'atar_reporter_id'        => $item->atar_reporter_id,
                'atar_reporter_desig_id'  => $item->atar_reporter_desig_id,
                'atar_hsse_id'            => $item->atar_hsse_id,
                'atar_report_datetime'    => $item->atar_report_datetime,
                'atar_assign_unit_id'     => $item->atar_assign_unit_id,
                'atar_hsse_desc'          => $item->atar_hsse_desc,
                'atar_assign_target_date' => $item->atar_hsse_date,
                'atar_company_id'         => $item->atar_company_id,
                'atar_location_id'        => $item->atar_location_id,
                'atar_unit_id'            => $item->atar_unit_id,
                'atar_department_id'      => $item->atar_department_id,
                'atar_app_status'         => $item->atar_app_status,
                'atar_approver_remarks'   => $request->atar_approver_res,
                'web_link'                => admin_url('hira_atar/view/' . encryptId($id)),
            ];

            if ($isApprove) {
                $assignedUsers = array_unique(array_filter(array_merge(
                    [$item->atar_assign_unit_id, $item->atar_reporter_id],
                    getMulEmpIds($Permission['review']),
                    getMulEmpIds($Permission['verify'])
                )));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraAtarApproverEmail($details));
                }
                $notifMsg = __('hira.atar_approver_approved_closed');
            } else {
                $assignedUsers = getMulEmpIds($Permission['verify']);
                if (empty($assignedUsers)) {
                    $assignedUsers = [$item->atar_assign_unit_id];
                }
                $assignedUsers = array_unique(array_filter($assignedUsers));
                $emails = getMultiUseremail($assignedUsers);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new HiraAtarApproverEmail($details));
                }
                $notifMsg = __('hira.approver_rejected_hira');
            }

            notificationSave([
                'notification_type'    => 1,
                'module_type'          => 15,
                'notification_message' => $notifMsg,
                'mobile_notification'  => json_encode([
                    'title'   => $notifMsg,
                    'message' => $notifMsg . ' - ' . ($item->atar_id ?? ''),
                    'icon'    => asset('assets/images/notifcation.png'),
                    'module'  => 1,
                ]),
                'web_link'      => admin_url('hira_atar/view/' . encryptId($id)),
                'assigned_user' => implode(',', $assignedUsers),
                'created_by'    => Auth::id(),
            ]);

            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('hira_atar/list'));
        } catch (Exception $ex) {
            Log::error('Error in saveAtarApproverApprove: ' . $ex->getMessage());
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect()->back();
        }
    }

    public function syncHiraAtarStatus($hiraId)
    {
        if (empty($hiraId)) {
            return;
        }

        $atarItems = $this->Hira_atar_flow
            ->where('atar_main_hira_id', $hiraId)
            ->where('trash', 'NO')
            ->get();

        if ($atarItems->isEmpty()) {
            return;
        }

        $allClosed = true;
        foreach ($atarItems as $item) {
            if ((int)$item->is_closed !== 1 && (int)$item->atar_app_status !== 3) {
                $allClosed = false;
                break;
            }
        }

        if ($allClosed) {
            $mainHira = $this->hira->where('main_auto_id', $hiraId)->first();
            $update = [
                'is_closed'   => '1',
                'closed_date' => now(),
            ];
            if ($mainHira && in_array((int)$mainHira->hirarc_flow_status, [3, 4])) {
                $update['hirarc_flow_status'] = 4;
            }
            $this->hira->where('main_auto_id', $hiraId)->update($update);
        }
    }
     public function Pdf(Request $request)
    {
        try {
            $user = Auth::user();
            $user_id = Auth::id();
            $user_type = $user->role;
            $id = decryptId($request->atar_auto_id);
            $atarData = $this->Hira_atar_flow->find($id);
            // dd($id);
            $approvolData = $this->Hira_main_log->approvaldata($id);
            $finalapprovaldata = $this->Hira_main_log->finalapprovaldata($id);
            $image = $this->Hira_atar_images->view($id);
            $atarlogstatus = $this->HiraEscalation_log->selectOne($id);
            $hiracastatus = $this->HiraAction_log->selectOne($id);
            $actionimage = $this->Hira_atar_images->actionimg($id);
            $gethiraApproval = $this->HiraApproval_log->actionviewdata($id);
            $gethirafinalApproval = $this->HiraApproval_log->finalactionviewdata($id);
            $reviewerLog = $this->HiraApproval_log->reviewerlogdata($id);
            $verifierLog = $this->HiraApproval_log->verifierlogdata($id);
            $approverLog = $this->HiraApproval_log->approverlogdata($id);
            $hira_permission  = HIRA_PER;
            $employeeList = $this->employee
                ->select('user_id', 'emp_name')
                ->where('status', 2)
                ->where('trash', 'NO')
                ->get();
            $data = array(
                'pagetitle' => __('hira.hira_atar_details'),
                'atarData' => $atarData,
                'user_id' => $user_id,
                'employeeList' => $employeeList,
                'hira_permission' => $hira_permission,
                'user_type' => $user_type,
                'finalapprovaldata' => $finalapprovaldata,
                'approvolData' => $approvolData,
                'user' => $user,
                'image' => $image,
                'atarlogstatus' => $atarlogstatus,
                'actionimage' => $actionimage,
                'gethirafinalApproval' => $gethirafinalApproval,
                'hiracastatus' => $hiracastatus,
                'reviewerLog' => $reviewerLog,
                'verifierLog' => $verifierLog,
                'approverLog' => $approverLog,
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('admin.hira_management.atar_pdf', $data);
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
    public function task_overdue_status_update()
    {
        try {
            $currentDate = todayDbdate();
            $task_data = $this->Hira_atar_flow
                ->where('atar_hsse_date', '<',  $currentDate)
                ->whereIn('atar_app_status', [4, 7])
                ->where(function ($query) use ($currentDate) {
                    $query->whereNull('cron_sent_data')
                        ->orWhere('cron_sent_data', '!=', $currentDate);
                })
                ->get();
            // dd($task_data);
            if (!$task_data->isEmpty()) {
                foreach ($task_data as $task) {
                    $taskDetails = [
                        'atar_id' => $task->atar_id,
                        'atar_auto_id' => $task->atar_auto_id,
                        'atar_reporter_id' => $task->atar_reporter_id,
                        'atar_reporter_desig_id' => $task->atar_reporter_desig_id,
                        'atar_hsse_id' => $task->atar_hsse_id,
                        'atar_report_datetime' => $task->atar_report_datetime,
                        'atar_assign_unit_id' => $task->atar_assign_unit_id,
                        'atar_hsse_desc' => $task->atar_hsse_desc,
                        'atar_assign_target_date' => $task->atar_hsse_date,
                        'atar_company_id' => $task->atar_company_id,
                        'atar_location_id' => $task->atar_location_id,
                        'atar_unit_id' => $task->atar_unit_id,
                        'atar_department_id' => $task->atar_department_id,
                        'atar_assign_hsse_desc' => $task->atar_assign_hsse_desc,
                        'atar_app_status' => $task->atar_app_status,
                        'target_date' => $task->atar_final_tar_date_time,
                    ];
                    $reviewer = $this->getHiraReviewer($taskDetails['atar_company_id']);
                    $assignedUsers = array_unique(array_filter(array_merge((array) $taskDetails['atar_reporter_id'], (array) $reviewer)));
                    $officer_email = getUseremail($assignedUsers);
                    // Send email
                    Mail::to($officer_email)->queue(new CronHirAtarEmail($taskDetails));
                    // Send notification
                    $message = __('hira.hira_atar_overdue_notification');
                    $img = url('public/assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type' => 1,
                        'module_type' => 15,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title' => $message,
                            'message' => __('hira.hira_atar_overdue_notification', [
                                'reporter' => getUsername($task['atar_reporter_id']),
                                'assignee' => getUsername($task['atar_assign_unit_id']),
                                'date' => Displaydatetimeformat($task['target_date']),
                            ]),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        ]),
                        'web_link' => admin_url('hira_atar/view/' . encryptId($task->atar_auto_id)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    ];
                    notificationSave($notificationData);
                    $this->HiraEscalation_log->cronstore(
                        $taskDetails,
                        $officer_email,
                    );
                    $taskdataupdate = $this->Hira_atar_flow->cronstatus($taskDetails);
                }
            }
            Session::flash('success', __('hira.overdue_atar_processed'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('hira.something_went_wrong_try_again'));
        }
        return redirect(admin_url('hira_atar/list'));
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
