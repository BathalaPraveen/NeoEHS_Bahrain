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
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Mail\Audit\AuditAtarReviewerEmail;
use App\Mail\Audit\AuditAtarVerifierEmail;
use App\Mail\Audit\AuditAtarApproverEmail;
use App\Mail\Audit\AuditAtarApprovalEmail;
use App\Mail\Audit\AuditAtarRejectEmail;
use Illuminate\Support\Facades\DB;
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
            'reviewerEmployees' => $this->stageEmployees('reviewer'),
            'verifierEmployees' => $this->stageEmployees('verifier'),
            'approverEmployees' => $this->stageEmployees('approver'),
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
                __('common.reviewer'),
                __('audit.reviewer_date_time'),
                __('common.verifier'),
                __('audit.verifier_date_time'),
                __('common.approver'),
                __('audit.approver_date_time'),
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
                $export[] = $data->reviewed_by;
                $export[] = $data->review_datetime;
                $export[] = $data->verified_by;
                $export[] = $data->verifier_datetime;
                $export[] = $data->approved_by;
                $export[] = $data->approve_datetime;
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
                __('common.reviewer'),
                __('audit.reviewer_date_time'),
                __('common.verifier'),
                __('audit.verifier_date_time'),
                __('common.approver'),
                __('audit.approver_date_time'),
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('audit.atar_pdf_pagetitle'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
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
            $stageLogs = $this->splitStageLogs($this->auditca_log->getApprovalLogs($ca_id));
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
                'stageLogs' => $stageLogs,
                'pagetitle' => __('audit.ca_report_pagetitle'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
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
            $employee  = $this->employee->getEmployeesByRole();
            $atarStatus = $AatarCaData->audit_app_status;
            $stageLogs = $this->splitStageLogs($this->auditca_log->getApprovalLogs($ca_id));
            $stageAccess = $this->stageAccess($atarStatus);
            $pendingStage = $this->pendingStage($atarStatus);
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
                'stageLogs' => $stageLogs,
                'stageAccess' => $stageAccess,
                'pendingStage' => $pendingStage,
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
            // Action can be taken while the CA is pending or after the Reviewer sent it back.
            // Same rule as the view: the assignee, admins or super admins.
            $caItem = $this->atar->find($request->ca_id);
            $actor = Auth::user();
            $canTakeAction = $caItem && (
                (int) $caItem->action_by === (int) $actor->id
                || in_array((int) $actor->role, AUDITPERM['view_ad'])
                || in_array((int) $actor->role, AUDITPERM['view_supadmin'])
            );
            if (!$canTakeAction || !in_array((int) $caItem->audit_app_status, [AUDIT_ATAR_STATUS['CA_PENDING'], AUDIT_ATAR_STATUS['REVIEWER_REJECTED']], true)) {
                Session::flash('error', __('audit.stage_not_allowed'));
                return redirect(admin_url('audit/atar/list'));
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
            $this->notifyAtarReviewers($request->ca_id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('audit/atar/list'));
        } catch (Exception $ex) {
            dd($ex);
            Log::error('Error in saveCADetails: ' . $ex->getMessage());
            Session::flash('error', __('audit.something_went_wrong_retry'));
            return redirect(admin_url('audit/atar/list'));
        }
    }
    public function saveReviewerApprove(Request $request)
    {
        return $this->handleAtarApproval($request, 'reviewer');
    }
    public function saveVerifierApprove(Request $request)
    {
        return $this->handleAtarApproval($request, 'verifier');
    }
    public function saveApproverApprove(Request $request)
    {
        return $this->handleAtarApproval($request, 'approver');
    }
    /**
     * Reviewer -> Verifier -> Approver decision on an ATAR item.
     * Only the stage the item waits on can act, and only holders of that stage role (or super admin).
     */
    private function handleAtarApproval(Request $request, string $stage)
    {
        $id = (int) $request->ca_id;
        $ca = $this->atar->find($id);
        if (!$ca || !Audit_CA_Model::canActOnStage($stage, $ca->audit_app_status)) {
            Session::flash('error', __('audit.stage_not_allowed'));
            return redirect(admin_url('audit/atar/list'));
        }
        $decision = $this->validateStageDecision($request, 'atar_' . $stage . '_res');
        if (!is_array($decision)) {
            return $decision;
        }
        [$isApproved, $remarks] = $decision;
        $config = AUDIT_FLOW['atar'][$stage];
        try {
            DB::transaction(function () use ($ca, $id, $stage, $config, $isApproved, $remarks) {
                $this->auditca_log->addStageLog($ca, $isApproved ? $config['approve_log'] : $config['reject_log'], $remarks, $isApproved);
                $this->atar->applyApprovalAction($id, $stage, $isApproved, $remarks);
            });
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('audit/atar/list'));
        }
        try {
            $this->notifyAtarDecision($id, $stage, $isApproved, $remarks);
        } catch (Exception $ex) {
            // The decision is saved; a mail / notification failure must not undo it.
            report($ex);
        }
        $params = ['record' => __('audit.record_atar')];
        Session::flash('success', $isApproved ? __('audit.stage_approved_success', $params) : __('audit.stage_rejected_success', $params));
        return redirect(admin_url('audit/atar/list'));
    }

    /**
     * The stage the ATAR item waits on (reviewer | verifier | approver), or null.
     */
    private function pendingStage($status)
    {
        foreach (AUDIT_FLOW['atar'] as $stage => $config) {
            if (in_array((int) $status, $config['statuses'], true)) {
                return $stage;
            }
        }
        return null;
    }

    /**
     * Stage => whether the logged in user can act on it now, for the approval forms.
     */
    private function stageAccess($status)
    {
        $access = [];
        foreach (array_keys(AUDIT_STAGE) as $stage) {
            $access[$stage] = Audit_CA_Model::canActOnStage($stage, $status);
        }
        return $access;
    }

    /**
     * Active employees holding the stage role (PERMIS), for the list filters.
     */
    private function stageEmployees($stage)
    {
        $roles = array_map('strval', (array) (PERMIS[AUDIT_STAGE[$stage]['role']] ?? []));
        return $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->orderBy('emp_name')->get()
            ->filter(function ($emp) use ($roles) {
                return !empty(array_intersect(array_map('trim', explode(',', (string) $emp->user_role)), $roles));
            })->values();
    }

    /**
     * Validates the stage decision form. Returns [isApproved, remarks] or a redirect.
     */
    private function validateStageDecision(Request $request, $remarksField)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'approve' => 'required|in:' . AUDIT_ACTION['APPROVE'] . ',' . AUDIT_ACTION['REJECT'],
                $remarksField => 'required|string|max:1000',
            ],
            [
                'approve.required' => __('audit.stage_decision_required'),
                'approve.in' => __('audit.stage_decision_required'),
                $remarksField . '.required' => __('common.reason_req'),
            ]
        );
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $isApproved = strtolower((string) $request->approve) === AUDIT_ACTION['APPROVE'];
        return [$isApproved, trim((string) $request->input($remarksField))];
    }

    /**
     * Approval logs grouped by stage: ['reviewer' => [...], 'verifier' => [...], 'approver' => [...]],
     * each entry {approved, by, datetime, remarks, assignee}.
     */
    private function splitStageLogs($logs)
    {
        $groups = ['reviewer' => collect(), 'verifier' => collect(), 'approver' => collect()];
        foreach ($logs as $log) {
            $typeId = (int) $log->approval_type_id;
            foreach (AUDIT_FLOW['atar'] as $stage => $config) {
                if ($typeId !== $config['approve_log'] && $typeId !== $config['reject_log']) {
                    continue;
                }
                $groups[$stage]->push((object) [
                    'approved' => $typeId === $config['approve_log'],
                    'by' => $log->fk_uh_login_id,
                    'datetime' => $log->fk_uh_datetime ?: $log->created_at,
                    'remarks' => $log->fk_uh_app_desc ?: $log->fk_uh_rej_desc,
                    'assignee' => $log->fk_assigner_login_id,
                ]);
            }
        }
        return $groups;
    }

    /**
     * Employees to notify for a stage: every active holder of the stage role in PERMIS.
     */
    private function stageRecipients($stage)
    {
        return getMulEmpIds((array) (PERMIS[AUDIT_STAGE[$stage]['role']] ?? []));
    }

    /**
     * Queues the mail and saves the web/mobile notification for the given employees only.
     */
    private function sendAuditNotification(array $userIds, $mailable, $message, $body, $webLink)
    {
        $userIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));
        if (empty($userIds)) {
            return;
        }
        $emails = array_values(array_unique(array_filter(getMultiUseremail($userIds))));
        if (!empty($emails) && $mailable) {
            Mail::to($emails)->queue($mailable);
        }
        notificationSave([
            'notification_type' => 1,
            'module_type' => 6,
            'notification_message' => $message,
            'mobile_notification' => json_encode([
                'title' => $message,
                'message' => $body,
                'icon' => asset('assets/images/notifcation.png'),
                'module' => 1,
                'style' => 'font-size: 1rem;',
            ]),
            'web_link' => $webLink,
            'assigned_user' => implode(',', $userIds),
            'created_by' => Auth::id(),
        ]);
    }

    /**
     * ATAR item details for the stage mails, with its audit (company / unit / location).
     */
    private function atarMailDetails($caId)
    {
        $row = DB::table(AUD_CA)
            ->leftJoin(AUD_MAIN_FLOW, AUD_CA . '.audit_plan_id', '=', AUD_MAIN_FLOW . '.audit_auto_id')
            ->where(AUD_CA . '.nc_id', $caId)
            ->select(
                AUD_CA . '.nc_id',
                AUD_CA . '.audit_app_status',
                AUD_CA . '.ca_reference_no',
                AUD_CA . '.nc_description',
                AUD_CA . '.target_date',
                AUD_CA . '.dept_id',
                AUD_CA . '.action_by',
                AUD_CA . '.nc_created_by',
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
            'ca_id' => $row->nc_id,
            'ref_no' => $row->ca_reference_no,
            'audit_id' => $row->audit_id,
            'comp_id' => $row->audit_com_id,
            'unit_id' => $row->audit_loc_id,
            'loc_id' => $row->audit_spec_loc_id,
            'dept_id' => $row->dept_id,
            'nc_description' => $row->nc_description,
            'action_by_id' => $row->action_by,
            'created_by_id' => $row->nc_created_by,
            'target_date' => $row->target_date,
            'status_label' => strip_tags((string) getAuditAtarStatus($row->audit_app_status)),
        ];
    }

    /**
     * Notifies the Reviewer role holders (PERMIS) when the action taken is submitted for approval.
     */
    private function notifyAtarReviewers($caId)
    {
        try {
            $details = $this->atarMailDetails($caId);
            if (!$details) {
                return;
            }
            $message = __('audit.stage_waiting_notif_msg', ['record' => __('audit.record_atar'), 'stage' => __('common.reviewer')]);
            $this->sendAuditNotification(
                $this->stageRecipients('reviewer'),
                new AuditAtarReviewerEmail($details),
                $message,
                $details['ref_no'] . ' - ' . $message,
                admin_url('audit/atar/report/' . encryptId($caId))
            );
        } catch (Exception $ex) {
            // The action taken is saved; a mail / notification failure must not undo it.
            report($ex);
        }
    }

    /**
     * After a stage decision: approval notifies the next stage (or, after the Approver, the
     * ATAR creator and the action-by employee); rejection returns the item to the previous stage
     * and notifies it (the action-by employee for a Reviewer rejection).
     */
    private function notifyAtarDecision($caId, $stage, $isApproved, $remarks)
    {
        $details = $this->atarMailDetails($caId);
        if (!$details) {
            return;
        }
        $details += [
            'stage_label' => __('common.' . $stage),
            'action_by' => Auth::id(),
            'action_datetime' => now()->format('Y-m-d H:i:s'),
            'remarks' => $remarks,
        ];
        $next = AUDIT_STAGE[$stage]['next'];
        $prev = AUDIT_STAGE[$stage]['prev'];
        $record = __('audit.record_atar');
        $webLink = admin_url('audit/atar/report/' . encryptId($caId));

        if ($isApproved && $next) {
            $recipients = $this->stageRecipients($next);
            $mailable = $next === 'verifier' ? new AuditAtarVerifierEmail($details) : new AuditAtarApproverEmail($details);
            $message = __('audit.stage_waiting_notif_msg', ['record' => $record, 'stage' => __('common.' . $next)]);
        } elseif ($isApproved) {
            $recipients = [$details['created_by_id'], $details['action_by_id']];
            $mailable = new AuditAtarApprovalEmail($details);
            $message = __('audit.stage_completed_notif_msg', ['record' => $record]);
        } else {
            $recipients = $prev ? $this->stageRecipients($prev) : [$details['action_by_id']];
            $mailable = new AuditAtarRejectEmail($details);
            $message = __('audit.stage_rejected_notif_msg', ['record' => $record, 'stage' => __('common.' . $stage)]);
        }
        $this->sendAuditNotification($recipients, $mailable, $message, $details['ref_no'] . ' - ' . $message, $webLink);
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
