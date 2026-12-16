<?php
namespace App\Http\Controllers\Document_management;
use Illuminate\Support\Facades\Session;
use DateTime;
use Response;
use Exception;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\UserRole;
use App\Models\Contractor\Competency;
use App\Models\Document_management\Doc_images;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Document_management\Document_Manage_Model;
use App\Models\Document_management\Document_Manage_App_Model;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Document_management\Document_Type_Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Document_management\StatusMain;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\Document_Management\ManageDocumentEmail;
use App\Mail\Document_Management\ManagedocApprovemail;
use App\Mail\Document_Management\ManageDocumentReviewerEmail;
use App\Mail\Document_Management\ManageDocumentVerifierEmail;
use App\Mail\Document_Management\ManageDocumentApproverEmail;
use App\Mail\Document_Management\ManageDocumentRejectEmail;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Designation;
class Document_Manage_Controller extends Controller
{
    private $manage_document;
    private $manage_document_app;
    private $company;
    private $location;
    private $unit;
    private $contractor;
    private $competency;
    private $UserRole;
    private $Designation;
    private $EmployeeType;
    private $document_type;
    private $Doc_images;
    private $employee;
    private $StatusMain;
    public function __construct()
    {
        $this->manage_document = new Document_Manage_Model();
        $this->manage_document_app = new Document_Manage_App_Model();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->competency = new Competency();
        $this->UserRole = new UserRole();
        $this->Designation = new Designation();
        $this->EmployeeType = new EmployeeType();
        $this->document_type = new Document_Type_Model();
        $this->Doc_images = new Doc_images();
        $this->employee = new Employee();
        $this->StatusMain = new StatusMain();
        $this->company = new Company();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->manage_document->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('document_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->document_report_datetime);
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) {
                            $userRoleIds = getUserRoleId(Auth::id());
                            $permission = DOCPERM;
                            $isSupOrAd = !empty(array_intersect($userRoleIds, array_merge($permission['view_supadmin'] ?? [], $permission['view_ad'] ?? [])));
                            $isCreator = ((int) $row->document_reporter_id === (int) Auth::id());
                            $status = (int) $row->document_appr_status;
                            $btn = '';
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('manage_document/view/' . encryptId($row->document_auto_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('edit') && ($isSupOrAd || $isCreator) && in_array($status, [DOC_STATUS['DRAFT'], DOC_STATUS['REVIEWER_REJECTED']], true)) {
                                $btn .= '<a href="' . admin_url('manage_document/edit/' . encryptId($row->document_auto_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i></a> ';
                            }
                            if (CheckUserPermission('delete') && $isSupOrAd) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->document_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            // if (CheckUserPermission('pdf')) {
                                $btn .= ' <a href="' . admin_url('manage_document/pdf/' . encryptId($row->document_auto_id)) . '" class="" title="' . __('common.pdf') . '">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'document_report_datetime', 'document_appr_status', 'status_text'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    report($ex);
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $document_type  = $this->document_type->select('doc_document_id', 'doc_document_type')->where('doc_document_status', '1')->get();
        $DocumentStatus  = $this->StatusMain
            ->select('status_id', 'status_text')
            ->where('status', '1')
            ->orderBy('status_id')
            ->get()
            ->map(function ($item) {
                $item->status_text = strip_tags($item->status_text);
                return $item;
            });
        $data = array(
            'companyList' => $companyList,
            'unitList' => $unitList,
            'DocumentStatus' => $DocumentStatus,
            'StatusMain' => $DocumentStatus,
            'document_type' => $document_type,
            'reviewerEmployees' => $this->stageEmployees('reviewer'),
            'verifierEmployees' => $this->stageEmployees('verifier'),
            'approverEmployees' => $this->stageEmployees('approver'),
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'month' => $request->get('month'),
            'opertional_status' => $request->get('opertional_status'),
            'delete_url' => admin_url('manage_document/delete')
        );
        return view('document_management.manage_document.list', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $document_type  = $this->document_type->select('doc_document_id', 'doc_document_type')->where('doc_document_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'employeetype' => $employeetype,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'document_type' => $document_type,
            );
            return view('document_management.manage_document.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        $Permission = DOCPERM;
        try {
            $rules = [
                'cont_company' => 'required',
                'cont_location' => 'required',
                'cont_unit' => 'required',
                'cont_dept' => 'required',
            ];
            $messages = [
                'cont_company.required' => __('administration.compname_req'),
                'cont_location.required' => __('administration.location_name_req'),
                'cont_unit.required' => __('administration.unitname_req'),
                'cont_dept.required' => __('administration.department_name_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $id = $this->manage_document->store();
                $files = $request->file('useeafterfix');
                if (!empty($files)) {
                    $destinationPath = storage_path('app/public/manage_document/');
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
                            $filePath = 'storage/manage_document/' . $fileName;
                            $this->Doc_images->store_image((int) $id->document_auto_id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                        }
                    }
                    if (!$files) {
                        throw new Exception(__('common.image_upload_required'));
                    }
                }
                $document_type = $this->document_type->find($id->document_doc_type);
                if ((int) $request->action_type !== DOC_STATUS['DRAFT']) {
                    $documentRecord = $this->manage_document->find($id->document_auto_id);
                    $details = $this->buildStageMailDetails($documentRecord, 'reviewer', '', $document_type);
                    $webLink = admin_url('manage_document/view/' . encryptId($id->document_auto_id));
                    $body = getUsername($id->document_reporter_id)
                        . __('document.has_created_new_document')
                        . displaydateformat($document_type->created_at ?? $id->created_at ?? now())
                        . __('document.and_reported_date_time')
                        . Displaydatetimeformat($id->document_report_datetime);
                    $this->sendDocumentNotification(
                        $this->stageRecipients('reviewer'),
                        new ManageDocumentReviewerEmail($details),
                        __('document.notif_waiting_reviewer_approval'),
                        $body,
                        $webLink
                    );
                }
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('manage_document/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('manage_document/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->document_auto_id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $document_type  = $this->document_type->select('doc_document_id', 'doc_document_type')->where('doc_document_status', '1')->get();
            $documentData = $this->manage_document->find($id);
            $Documentimage  = $this->Doc_images
                ->where('fk_document_main_id', $id)
                ->get(['document_att_id', 'document_file_path']);
            $user_id = Auth::id();
            $user = Auth::user();
            $Designation = getUserdesignation($user->designation_id);
            $data = array(
                'documentData' => $documentData,
                'companyList' => $companyList,
                'unitList' => $unitList,
                'Designation' => $Designation,
                'document_type' => $document_type,
                'Documentimage' => $Documentimage,
                'user' => $user,
                'user_id' => $user_id,
            );
            return view('document_management.manage_document.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        $Permission = DOCPERM;
        try {
            $id = decryptId($request->id);
            $rules = [
                'cont_company' => 'required',
                'cont_location' => 'required',
                'cont_unit' => 'required',
                'cont_dept' => 'required',
            ];
            $messages = [
                'cont_company.required' => __('administration.compname_req'),
                'cont_location.required' => __('administration.location_name_req'),
                'cont_unit.required' => __('administration.unitname_req'),
                'cont_dept.required' => __('administration.department_name_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $userdataUpdate =  $this->manage_document->updateoDocument($id);
            $files = $request->file('useeafterfix') ?? [];
            $destinationPath = storage_path('app/public/manage_document/');
            $doc_att_ids = $request->document_att_id  ? array_map('decryptId', $request->document_att_id ) : [];
            $doc_file_paths = $request->doc_file_paths ?? [];
            foreach ($files as $index => $file) {
                if ($file) {
                    $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $fileExt = $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $fileType = $file->getMimeType();
                    $file->move($destinationPath, $fileName);
                    $filePath = 'storage/manage_document/' . $fileName;
                    if (!empty($doc_file_paths[$index])) {
                        $doc_att_ids = $doc_file_paths[$index];
                        $this->Doc_images->updates($id, $doc_att_ids,  $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    } else {
                        $this->Doc_images->store_image($id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
            }
            $observationdata = $this->manage_document->find($id);
            $document_type = $observationdata ? $this->document_type->find($observationdata->document_doc_type) : null;
            if ((int) $request->action_type !== DOC_STATUS['DRAFT'] && $observationdata) {
                $details = $this->buildStageMailDetails($observationdata, 'reviewer', '', $document_type);
                $webLink = admin_url('manage_document/view/' . encryptId($id));
                $body = getUsername($observationdata->document_reporter_id)
                    . __('document.has_created_new_document')
                    . displaydateformat($observationdata->updated_at ?? now())
                    . __('document.and_reported_date_time')
                    . Displaydatetimeformat($observationdata->document_report_datetime);
                $this->sendDocumentNotification(
                    $this->stageRecipients('reviewer'),
                    new ManageDocumentReviewerEmail($details),
                    __('document.notif_waiting_reviewer_approval'),
                    $body,
                    $webLink
                );
            }
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('manage_document/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('manage_document/list'));
        }
    }
    public function view(Request $request)
    {
        try {
            $doc_auto_id = decryptId($request->document_auto_id);
            $documentData = $this->manage_document->find($doc_auto_id);
            if (!$documentData) {
                Session::flash('error', __('common.data_not_found'));
                return redirect(admin_url('manage_document/list'));
            }
            $document_type = $this->document_type->find($documentData->document_doc_type);
            $approvels = $this->manage_document_app->Documentapproval_data($doc_auto_id);
            [$reviewerLogs, $verifierLogs, $approverLogs] = $this->splitStageLogs($approvels);
            $image = $this->Doc_images->view($doc_auto_id);
            $actionimage = $this->Doc_images->actionimg($doc_auto_id);
            $data = array(
                'documentData' => $documentData,
                'approvels' => $approvels,
                'reviewerLogs' => $reviewerLogs,
                'verifierLogs' => $verifierLogs,
                'approverLogs' => $approverLogs,
                'stageAccess' => $this->stageAccess($documentData->document_appr_status),
                'document_type' => $document_type,
                'image' => $image,
                'actionimage' => $actionimage,
            );
            return view('document_management.manage_document.view', $data);
        } catch (Exception $error) {
            report($error);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('manage_document/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->manage_document->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('document.document_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->manage_document->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = $this->exportHeaders();
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [
                    $i,
                    $data->document_id,
                    $data->doc_document_type,
                    $data->document_doc_name,
                    $data->emp_name,
                    Displaydatetimeformat($data->document_report_datetime),
                    $data->reviewed_by,
                    $data->review_datetime,
                    $data->verified_by,
                    $data->verifier_datetime,
                    $data->approved_by,
                    $data->approve_datetime,
                    strip_tags(getDocStatus($data->document_appr_status)),
                    Displaydateformat($data->created_at),
                ];
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('document.manage_document') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->manage_document->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = $this->exportHeaders();
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('document.manage_document_details'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $view = view('document_management.manage_document.pdf', $data);
            $html = $view->render();
             if (app()->getLocale() != 'ar') {
                $mpdf->autoScriptToLang = true;
                $mpdf->autoLangToFont = true;
            }
            $mpdf->WriteHTML($html);
            $filename = __('document.manage_document') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function saveReviewerApprove(Request $request)
    {
        return $this->handleStageApproval($request, 'reviewer');
    }

    public function saveVerifierApprove(Request $request)
    {
        return $this->handleStageApproval($request, 'verifier');
    }

    public function saveApproverApprove(Request $request)
    {
        return $this->handleStageApproval($request, 'approver');
    }

    public function saveApproveStatus(Request $request)
    {
        $doc = $this->manage_document->find($request->document_auto_id);
        $stage = 'approver';
        if ($doc) {
            foreach (DOC_FLOW as $key => $cfg) {
                if (in_array((int) $doc->document_appr_status, $cfg['statuses'], true)) {
                    $stage = $key;
                    break;
                }
            }
        }
        if ($request->has('document_appr_status') && !$request->has('approve')) {
            $request->merge(['approve' => $request->document_appr_status]);
        }
        return $this->handleStageApproval($request, $stage);
    }

    public function Pdf(Request $request)
    {
        try {
            $doc_auto_id = decryptId($request->document_auto_id);
            $documentData = $this->manage_document->find($doc_auto_id);
            if (!$documentData) {
                Session::flash('error', __('common.data_not_found'));
                return redirect(admin_url('manage_document/list'));
            }
            $document_type = $this->document_type->find($documentData->document_doc_type);
            $approvels = $this->manage_document_app->Documentapproval_data($doc_auto_id);
            [$reviewerLogs, $verifierLogs, $approverLogs] = $this->splitStageLogs($approvels);
            $image = $this->Doc_images->view($doc_auto_id);
            $actionimage = $this->Doc_images->actionimg($doc_auto_id);
            $data = array(
                'documentData' => $documentData,
                'approvels' => $approvels,
                'reviewerLogs' => $reviewerLogs,
                'verifierLogs' => $verifierLogs,
                'approverLogs' => $approverLogs,
                'document_type' => $document_type,
                'image' => $image,
                'actionimage' => $actionimage,
                'pagetitle' => __('document.document_report'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('document_management.manage_document.docmanage_pdf', $data);
            $html = $view->render();
            if (app()->getLocale() != 'ar') {
                $mpdf->autoScriptToLang = true;
                $mpdf->autoLangToFont = true;
            }
            $mpdf->WriteHTML($html);
            $filename = __('document.manage_document') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('manage_document/list'));
        }
    }

    /**
     * Shared export columns for Excel and PDF list exports.
     */
    private function exportHeaders()
    {
        return [
            __("common.sno"),
            __('document.manage_document_id'),
            __('document.document_type'),
            __('document.document_name'),
            __('document.reporter_name'),
            __('common.reported_date_time'),
            __('common.reviewer'),
            __('document.reviewed_date_time'),
            __('common.verifier'),
            __('document.verified_date_time'),
            __('common.approver'),
            __('document.approved_date_time'),
            __('document.document_status'),
            __("common.created_date"),
        ];
    }

    /**
     * Splits chronological approval logs into Reviewer, Verifier, and Approver stage buckets.
     */
    private function splitStageLogs($logs)
    {
        $type = DOC_LOG_TYPE;
        $groups = [
            [$type['REVIEWER_APPROVED'], $type['REVIEWER_REJECTED']],
            [$type['VERIFIER_APPROVED'], $type['VERIFIER_REJECTED']],
            [$type['APPROVER_APPROVED'], $type['APPROVER_REJECTED']],
        ];
        return array_map(function ($types) use ($logs) {
            return $logs->filter(fn ($log) => in_array((int) $log->approval_type_id, $types, true))->values();
        }, $groups);
    }

    /**
     * Stage => whether the logged in user can act on the document right now.
     */
    private function stageAccess($status)
    {
        $access = [];
        foreach (array_keys(DOC_FLOW) as $stage) {
            $access[$stage] = Document_Manage_Model::canActOnStage($stage, $status);
        }
        return $access;
    }

    /**
     * Active employees holding a stage role in DOCPERM for the list filter dropdowns.
     */
    private function stageEmployees($stage)
    {
        $roles = (array) (DOCPERM[DOC_STAGE[$stage]['role']] ?? []);
        return $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get()
            ->filter(function ($emp) use ($roles) {
                return !empty(array_intersect(array_map('trim', explode(',', (string) $emp->user_role)), $roles));
            })->values();
    }

    /**
     * Active employee user IDs holding a stage role in DOCPERM.
     */
    private function stageRecipients($stage)
    {
        return getMulEmpIds((array) (DOCPERM[DOC_STAGE[$stage]['role']] ?? []));
    }

    /**
     * Queues stage/decision email and saves web/mobile notifications.
     */
    private function sendDocumentNotification(array $userIds, $mailable, $message, $body, $webLink)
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
            'module_type' => 4,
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
     * Builds consistent payload details for all Document email templates.
     */
    private function buildStageMailDetails($docdata, $stage, $remarks = '', $documentType = null)
    {
        $documentType = $documentType ?: $this->document_type->find($docdata->document_doc_type);
        return [
            'document_id' => $docdata->document_id ?? '',
            'document_name' => $docdata->document_doc_name ?? '-',
            'document_reporter_id' => $docdata->document_reporter_id ?? null,
            'document_reporter_desg_id' => $docdata->document_reporter_desg_id ?? null,
            'document_report_datetime' => $docdata->document_report_datetime ?? null,
            'document_comp_id' => $docdata->document_comp_id ?? null,
            'document_plant_id' => $docdata->document_plant_id ?? null,
            'document_spec_loc_id' => $docdata->document_spec_loc_id ?? null,
            'document_dept_id' => $docdata->document_dept_id ?? null,
            'document_doc_type' => $documentType->doc_document_type ?? '-',
            'document_type_name' => $documentType->doc_document_type ?? '-',
            'document_appr_status' => $docdata->document_appr_status ?? DOC_STATUS['WAITING_REVIEWER'],
            'status_label' => strip_tags(getDocStatus($docdata->document_appr_status ?? null)),
            'stage_label' => __('common.' . $stage),
            'action_by' => Auth::id(),
            'approver_log_id' => Auth::id(),
            'action_datetime' => now(),
            'remarks' => $remarks,
            'doc_appr_desc' => $remarks,
            'created_at' => $documentType->created_at ?? ($docdata->created_at ?? now()),
            'updated_at' => $docdata->updated_at ?? now(),
        ];
    }

    /**
     * Unified 3-level stage approval & one-stage rollback handler.
     */
    private function handleStageApproval(Request $request, $stage)
    {
        $redirect = admin_url('manage_document/list');
        try {
            $id = $request->document_auto_id;
            $docdata = $this->manage_document->find($id);
            if (!$docdata) {
                Session::flash('error', __('common.data_not_found'));
                return redirect($redirect);
            }
            if (!Document_Manage_Model::canActOnStage($stage, $docdata->document_appr_status)) {
                Session::flash('error', __('master.unauthorized'));
                return redirect($redirect);
            }

            $remarksField = $request->has('doc_' . $stage . '_res') ? ('doc_' . $stage . '_res') : 'doc_appr_desc';
            $actionValue = strtolower((string) $request->approve);
            if ($actionValue === '' && strtolower((string) $request->reject) === DOC_ACTION['REJECT']) {
                $actionValue = DOC_ACTION['REJECT'];
            }
            $request->merge(['approve' => $actionValue]);

            $validator = Validator::make(
                $request->all(),
                [
                    'approve' => 'required|in:' . DOC_ACTION['APPROVE'] . ',' . DOC_ACTION['REJECT'],
                    $remarksField => 'required|string|min:3|max:255',
                ],
                [
                    'approve.required' => __('common.status_req'),
                    $remarksField . '.required' => __('administration.description_req'),
                ]
            );
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $isApproved = ($actionValue === DOC_ACTION['APPROVE']);
            $remarks = $request->input($remarksField);
            $logTypeId = DOC_FLOW[$stage][$isApproved ? 'approve_log' : 'reject_log'];

            DB::transaction(function () use ($id, $stage, $logTypeId, $remarks, $isApproved) {
                $this->manage_document_app->addStageLog($id, $logTypeId, $remarks);
                $this->manage_document->applyApprovalAction($id, $stage, $isApproved, $remarks);
            });

            $this->notifyStageDecision($this->manage_document->find($id), $stage, $isApproved, $remarks, $logTypeId);
            Session::flash('success', __('common.updated_success_msg'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
        }
        return redirect($redirect);
    }

    /**
     * Dispatches next-stage approval email, final approved email, or rollback rejection email.
     */
    private function notifyStageDecision($docdata, $stage, $isApproved, $remarks, $logTypeId)
    {
        $next = DOC_STAGE[$stage]['next'];
        $prev = DOC_STAGE[$stage]['prev'];
        $details = $this->buildStageMailDetails($docdata, $stage, $remarks);
        $details['approval_type_id'] = $logTypeId;
        $viewLink = admin_url('manage_document/view/' . encryptId($docdata->document_auto_id));
        $editLink = admin_url('manage_document/edit/' . encryptId($docdata->document_auto_id));
        $statusText = strip_tags(getDocStatus($docdata->document_appr_status));
        $body = ($docdata->document_id ?? '') . ' - ' . $statusText . ' (' . getUsername(Auth::id()) . ')';

        if ($isApproved && $next) {
            $mailable = $next === 'verifier'
                ? new ManageDocumentVerifierEmail($details)
                : new ManageDocumentApproverEmail($details);
            $this->sendDocumentNotification(
                $this->stageRecipients($next),
                $mailable,
                __('document.notif_waiting_' . $next . '_approval'),
                $body,
                $viewLink
            );
            return;
        }

        if ($isApproved) {
            $this->sendDocumentNotification(
                [$docdata->document_reporter_id],
                new ManagedocApprovemail($details),
                __('document.document_approved_closed'),
                $body,
                $viewLink
            );
            return;
        }

        $recipients = $prev ? $this->stageRecipients($prev) : [$docdata->document_reporter_id];
        $targetLink = $prev ? $viewLink : $editLink;
        $this->sendDocumentNotification(
            $recipients,
            new ManageDocumentRejectEmail($details),
            __('document.notif_' . $stage . '_rejected'),
            $body,
            $targetLink
        );
    }
}