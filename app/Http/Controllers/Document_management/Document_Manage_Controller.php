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
use Illuminate\Support\Facades\Mail;
use App\Mail\Document_Management\ManageDocumentEmail;
use App\Mail\Document_Management\ManagedocApprovemail;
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
                            $user = Auth::user();
                            $user_id = Auth::id();
                            $empId = $user->id;
                            $role = $user->role;
                            $btn = '';
                            if (CheckUserPermission('view') && $row->document_appr_status !=3) {
                                $btn .= ' <a href="' . admin_url('manage_document/view/' . encryptId($row->document_auto_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('edit') && ($role == ROLE_SUPERADMIN || $role == ROLE_ADMIN) && $row->document_appr_status !=2 && $row->document_appr_status !=1) {
                                $btn .= '<a href="' . admin_url('manage_document/edit/' . encryptId($row->document_auto_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete') && ($role == ROLE_SUPERADMIN || $role == ROLE_ADMIN)){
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
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $DocumentStatus  = $this->StatusMain
            ->select('status_id', 'status_text')
            ->where('status', '1')
            ->get()
            ->map(function ($item) {
                $item->status_text = strip_tags($item->status_text);
                return $item;
            });
        $document_type  = $this->document_type->select('doc_document_id', 'doc_document_type')->where('doc_document_status', '1')->get();
        $DocumentStatus  = $this->StatusMain
        ->select('status_id', 'status_text')
        ->where('status', '1')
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
                if ($request->action_type != 0) {
                    $details = [
                        'document_id' => $id->document_id,
                        'document_reporter_id' => $id->document_reporter_id,
                        'document_reporter_desg_id' => $id->document_reporter_desg_id,
                        'document_report_datetime' => $id->document_report_datetime,
                        'document_plant_id' => $id->document_plant_id,
                        'document_comp_id' => $id->document_comp_id,
                        'document_spec_loc_id' => $id->document_spec_loc_id,
                        'document_dept_id' => $id->document_dept_id,
                        'document_doc_type' => $document_type->doc_document_type,
                        'created_at' => $document_type->created_at,
                    ];
                    $approver = getMulEmpIds($Permission['approve']);
                    $assignedUser = is_array($approver) ? implode(',', $approver) : $approver;
                    $officer_email = getUseremail( $approver);
                    Mail::to($officer_email)->queue(new ManageDocumentEmail($details));
                    // Notification
                    $notfid = $id['document_auto_id'];
                    $message = __('document.new_document_created');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 4,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => getUsername($details['document_reporter_id']) . __('document.has_created_new_document') . displaydateformat($details['created_at']) . __('document.and_reported_date_time') . Displaydatetimeformat($details['document_report_datetime']),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('manage_document/view/' . encryptId($notfid)),
                        'assigned_user' => $assignedUser,
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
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
            $document_type = $this->document_type->find($observationdata->document_doc_type);
            if ($request->action_type != 0) {
                $details = [
                    'document_id' => $observationdata->document_id,
                    'document_reporter_id' => $observationdata->document_reporter_id,
                    'document_reporter_desg_id' => $observationdata->document_reporter_desg_id,
                    'document_report_datetime' => $observationdata->document_report_datetime,
                    'document_plant_id' => $observationdata->document_plant_id,
                    'document_spec_loc_id' => $observationdata->document_spec_loc_id,
                    'document_dept_id' => $observationdata->document_dept_id,
                    'document_doc_type' => $document_type->doc_document_type,
                    'updated_at' => $observationdata->updated_at,
                ];
                $approver = getMulEmpIds($Permission['approve']);
                $assignedUser = is_array($approver) ? implode(',', $approver) : $approver;
                $officer_email = getUseremail( $approver);
                // dd($officer_email);
                Mail::to($officer_email)->queue(new ManageDocumentEmail($details));
                $notfid = $id;
                $message = __('document.document_has_been_updated');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 4,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => getUsername($details['document_reporter_id']) . __('document.has_created_new_document') . displaydateformat($details['updated_at']) . __('document.and_reported_date_time') . Displaydatetimeformat($details['document_report_datetime']),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('manage_document/view/' . encryptId($notfid)),
                    'assigned_user' =>  $assignedUser,
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
            }
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('manage_document/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('manage_document/list'));
        }
    }
    public function view(Request $request)
    {
        try {
            $doc_auto_id = decryptId($request->document_auto_id);
            $documentData = $this->manage_document->find($doc_auto_id);
            $document_type = $this->document_type->find($documentData->document_doc_type);
            $approvels = $this->manage_document_app->Documentapproval_data($doc_auto_id);
            $image = $this->Doc_images->view($doc_auto_id);
            $actionimage = $this->Doc_images->actionimg($doc_auto_id);
            $data = array(
                'documentData' => $documentData,
                'approvels' => $approvels,
                'document_type' => $document_type,
                'image' => $image,
                'actionimage' => $actionimage,
            );
            return view('document_management.manage_document.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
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
            $header = [
                __("common.sno"),
                __('document.manage_document_id'),
                __('document.document_type'),
                __('document.document_name'),
                __('document.reporter_name'),
                __('common.reported_date_time'),
                __('document.document_status'),
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->document_id;
                $export[] =  $data->doc_document_type;
                $export[] =  $data->document_doc_name;
                $export[] =  $data->emp_name;
                $export[] =  Displaydatetimeformat($data->document_report_datetime);
                $export[] =  strip_tags(getDocStatus($data->document_appr_status));
                $export[] =  Displaydateformat($data->created_at);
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
            $header = [
                __("common.sno"),
                __('document.manage_document_id'),
                __('document.document_type'),
                __('document.document_name'),
                __('document.reporter_name'),
                __('common.reported_date_time'),
                __('document.document_status'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('document.manage_document_details'),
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
    public function saveApproveStatus(Request $request)
    {
        $Permission = DOCPERM;
        $id = $request->document_auto_id;
        try {
            $rules = [
                'doc_appr_desc' => 'required',
                'document_appr_status' => 'required',
            ];
            $messages = [
                'doc_appr_desc.required' => __('administration.description_req'),
                'document_appr_status.required' => __('common.status_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $Approvaldata=$this->manage_document_app->ManageDocumentapproval($id);
                $data = $this->manage_document->ManageDocumentstatus($id);
                $docdata = $this->manage_document->find($id);
                $details = [
                    'document_id' => $docdata->document_id,
                    'document_reporter_id' => $docdata->document_reporter_id,
                    'document_reporter_desg_id' => $docdata->document_reporter_desg_id,
                    'document_report_datetime' => $docdata->document_report_datetime,
                    'document_comp_id' => $docdata->document_comp_id,
                    'document_plant_id' => $docdata->document_plant_id,
                    'document_spec_loc_id' => $docdata->document_spec_loc_id,
                    'document_dept_id' => $docdata->document_dept_id,
                    'document_appr_status' => $docdata->document_appr_status,
                    'approver_log_id' => $Approvaldata->approver_log_id,
                    'doc_appr_desc' => $Approvaldata->doc_appr_desc,
                    'approval_type_id' => $Approvaldata->approval_type_id,
                ];
                // $planthead = getMulEmpIds($Permission['plant_head']);
                // $assignedPlanthead = array_unique(
                //     array_merge($planthead)
                // );
                // Notification
                $notfid = $id;
                if ($details['document_appr_status'] == 2) {
                       $assignedUsers = array($details['document_reporter_id']);
                    $message = __('document.document_approved_closed');
                       $webLink = admin_url('manage_document/view/' . encryptId($notfid));
                } else {
                     $assignedUsers = array($details['document_reporter_id']);
                    $message = __('document.document_rejected');
                      $webLink = admin_url('manage_document/edit/' . encryptId($notfid));
                }
                $officer_email = getUseremail($assignedUsers);
                Mail::to($officer_email)->queue(new ManagedocApprovemail($details));
                $img = asset('assets/images/notifcation.png');
                $notificationMessage = $message;
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 4,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => $webLink,
                    'assigned_user' =>implode(',',$assignedUsers),
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('manage_document/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('manage_document/list'));
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $doc_auto_id = decryptId($request->document_auto_id);
            $documentData = $this->manage_document->find($doc_auto_id);
            $document_type = $this->document_type->find($documentData->document_doc_type);
            $approvels = $this->manage_document_app->Documentapproval_data($doc_auto_id);
            $image = $this->Doc_images->view($doc_auto_id);
            $actionimage = $this->Doc_images->actionimg($doc_auto_id);
            $data = array(
                'documentData' => $documentData,
                'approvels' => $approvels,
                'document_type' => $document_type,
                'image' => $image,
                'actionimage' => $actionimage,
                'pagetitle' => __('document.document_report'),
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
            dd($ex);
        }
    }
}