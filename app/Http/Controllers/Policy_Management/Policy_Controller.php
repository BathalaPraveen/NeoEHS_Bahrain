<?php
namespace App\Http\Controllers\Policy_Management;
use Illuminate\Support\Carbon;
use App\Models\Policy_Management\Masters\Policy_Category_Master;
use App\Models\Policy_Management\Masters\Policy_Type_Master;
use App\Models\Policy_Management\Masters\Policy_Version_Master;
use App\Models\Policy_Management\Policy\Policy_Main_Model;
use App\Models\Policy_Management\Policy\Poli_Ref_Upl;
use App\Models\Policy_Management\Policy\Poli_Vers_Upl;
use App\Models\Policy_Management\Policy\Poli_Schedule_Approval_Log;
use App\Models\Admin\Master\Company;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Response;
use App\Mail\Policy\PolicyStoreAndUpdateEmail;
use App\Mail\Policy\PolicyApprovalEmail;
use Illuminate\Support\Facades\Mail;
class Policy_Controller extends Controller
{
    private $poli_cat;
    private $poli_type;
    private $version;
    private $company;
    private $policymain;
    private $policyrefupl;
    private $polyverupl;
    private $polyapplog;
    public function __construct()
    {
        $this->poli_cat = new Policy_Category_Master;
        $this->poli_type = new Policy_Type_Master;
        $this->company = new Company();
        $this->version = new Policy_Version_Master();
        $this->policymain = new Policy_Main_Model();
        $this->policyrefupl = new Poli_Ref_Upl();
        $this->polyverupl = new Poli_Vers_Upl();
        $this->polyapplog = new Poli_Schedule_Approval_Log();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->policymain->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) {
                            $Permission = PERMIS;
                            $user_id = Auth::id();
                            $user_type = Auth::user()->role;
                            $isOwner = ($row->reported_by == $user_id);
                            $isSuperAdmin = in_array($user_type, $Permission['view_supadmin']);
                            $btn = '';
                            if (
                                CheckUserPermission('edit') &&
                                $row->operational_status == 3 &&
                                ($isOwner || $isSuperAdmin)
                            ) {
                                $btn .= '<a href="' . admin_url('policy/policylist/edit/' . encryptId($row->id)) . '"
                                    title="Edit">
                                    <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('policy/policylist/view/' . encryptId($row->id)) . '" class=" " title="View"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'status_text'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => __('policy.try_after_some_time')], 406);
                }
            }
        }
        $companyList  = $this->company->CompanyList();
        $data = array(
            'companyList' => $companyList,
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'month' => $request->get('month'),
            'opertional_status' => $request->get('opertional_status'),
            'delete_url' =>  admin_url('policy/policylist/delete')
        );
        return view('policy_management.policy.list', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $PolicyList  = $this->poli_type->select('id', 'policy_type')->where('status', '1')->get();
            $PolicyCat  = $this->poli_cat->select('id', 'category')->where('status', '1')->get();
            $Version  = $this->version->select('id', 'version')->where('status', '1')->get();
            $machineuniq = getsequence('policy');
            $user_id = Auth::id();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $username = getUsername($user_id);
            $data = array(
                'companyList' => $companyList,
                'machineuniq' => $machineuniq,
                'user_id' => $user_id,
                'currentDateTime' => $currentDateTime,
                'username' => $username,
                'PolicyList' => $PolicyList,
                'PolicyCat' => $PolicyCat,
                'Version' => $Version,
            );
            return view('policy_management.policy.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $policy_type = $request->policy_type;
            $category = decryptId($request->category);
            $id = $request->id;
            if ($id == '') {
                $record = $this->poli_type->uniqueCheck($policy_type, $category);
            } else {
                $id = decryptId($id);
                $record = $this->poli_type->ExistuniqueCheck($policy_type, $category, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'cont_company' => 'required',
                'cont_location' => 'required',
                'cont_unit' => 'required',
                'cont_dept' => 'required',
                'policy_name' => 'required',
                'category' => 'required',
                'policy_date' => 'required',
            ];
            $messages = [
                'cont_company.required' => 'Company Name is required.',
                'cont_location.required' => 'Location Name is required.',
                'cont_unit.required' => 'Unit Name is required.',
                'cont_dept.required' => 'Department Name is required.',
                'category.required' => 'Policy Category is required.',
                'policy_date.required' => 'Policy Date is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $id = $this->policymain->store();
                $files = $request->file('useeafterfix');
                if (!empty($files)) {
                    $destinationPath = public_path('storage/policy/reference');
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
                            $filePath = 'storage/policy/reference/' . $fileName;
                            $this->policyrefupl->store_image((int) $id->id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                        }
                    }
                    if (!$files) {
                        throw new Exception("No images uploaded.");
                    }
                }
                $versionFiles = $request->file('version_file');
                if (!empty($versionFiles)) {
                    $destinationPath = public_path('storage/policy/version');
                    if (!File::exists($destinationPath)) {
                        File::makeDirectory($destinationPath, 0777, true, true);
                    }
                    foreach ($versionFiles as $key => $file) {
                        if (!$file) {
                            continue;
                        }
                        $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                        $fileExt  = $file->getClientOriginalExtension();
                        $fileSize = $file->getSize();
                        $fileType = $file->getMimeType();
                        $file->move($destinationPath, $fileName);
                        $filePath = 'storage/policy/version/' . $fileName;
                        $this->polyverupl->store_version_image(
                            (int) $id->id,
                            $request->version_id[$key] ?? null,
                            $request->version_desc[$key] ?? null,
                            $fileName,
                            $fileExt,
                            $fileSize,
                            $filePath,
                            $fileType
                        );
                    }
                }
                $Approver = PERMIS;
                $details = [
                    'id' => $id->id,
                    'unique_id' =>  $id->unique_id,
                    'company_id' =>  $id->company_id,
                    'location_id' =>  $id->location_id,
                    'unit_id' =>  $id->unit_id,
                    'department_id' =>  $id->department_id,
                    'policy_name' =>  $id->policy_name,
                    'policy_date' =>  $id->policy_date,
                    'reported_by' =>  $id->reported_by,
                    'UpdateorCreate' => 1,
                ];
                $notfid = $id->id;
                $officer = getemailbyrole($Approver['approve']);
                $officer_email = array_values($officer);
                $assigned_user = implode(',', array_keys($officer));
                Mail::to($officer_email)->queue(new PolicyStoreAndUpdateEmail($details));
                // // // Notification
                $message = __('policy.created_waiting_approval');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 12,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => __('policy.created_by_waiting', ['user' => getUsername($details['reported_by'])]),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => ('policy/policylist/view/' . encryptId($notfid)),
                    'assigned_user' =>   $assigned_user,
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success',__('policy.create_success'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error',  __('policy.something_wrong'));
            }
            return redirect(admin_url('policy/policylist'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error',  __('policy.something_wrong'));
            return redirect(admin_url('policy/policylist'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->policymain->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' =>__('policy.delete_success_policy')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('policy.try_after_some_time')], 406);
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $PolicyData  = $this->policymain->select('*')->where('status', '1')
                ->where('id', $id)
                ->first();
            $Version  = $this->version->select('id', 'version')->where('status', '1')->get();
            $PolicyCat  = $this->poli_cat->select('id', 'category')->where('status', '1')->get();
            $referenceimage = $this->policyrefupl->view($id);
            $VersionData = $this->polyverupl->view($id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $username = getUsername($user_id);
            $data = array(
                'PolicyData' => $PolicyData,
                'PolicyCat' => $PolicyCat,
                'referenceimage' => $referenceimage,
                'companyList' => $companyList,
                'VersionData' => $VersionData,
                'Version' => $Version,
                'user_id' => $user_id,
                'currentDateTime' => $currentDateTime,
                'username' => $username,
            );
            return view('policy_management.policy.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->policymainid);
            $rules = [
                'cont_company' => 'required',
                'cont_location' => 'required',
                'cont_unit' => 'required',
                'cont_dept' => 'required',
                'policy_name' => 'required',
                'category' => 'required',
                'policy_date' => 'required',
            ];
            $messages = [
                'cont_company.required'  => __('policy.company_required'),
                'cont_location.required' => __('policy.location_required'),
                'cont_unit.required'     => __('policy.unit_required'),
                'cont_dept.required'     => __('policy.department_required'),
                'category.required'      => __('policy.policy_category_required'),
                'policy_date.required'   => __('policy.policy_date_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->policymain->updates($id);
            $files = $request->file('useeafterfix') ?? [];
            $destinationPath = public_path('storage/policy/reference');
            $policy_ref_att_ids = $request->policy_ref_att_id ? array_map('decryptId', $request->policy_ref_att_id) : [];
            $policy_ref_file_paths = $request->policy_ref_file_paths ?? [];
            foreach ($files as $index => $file) {
                if ($file) {
                    $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $fileExt = $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $fileType = $file->getMimeType();
                    $file->move($destinationPath, $fileName);
                    $filePath = 'storage/policy/reference/' . $fileName;
                    if (!empty($policy_ref_file_paths[$index])) {
                        $policy_ref_att_ids = $policy_ref_file_paths[$index];
                        $this->policyrefupl->updates($id, $policy_ref_att_ids,   $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    } else {
                        $this->policyrefupl->store_image($id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
            }
            $dbVersionIds = $this->polyverupl
                ->where('fk_policy_versi_main_id', $id)
                ->where('policy_versi_attach_status', 1)
                ->pluck('policy_versi_att_id')
                ->toArray();
            $reqVersionIds = $request->version_ref_id
                ? array_map('decryptId', $request->version_ref_id)
                : [];
            $deletedIds = array_diff($dbVersionIds, $reqVersionIds);
            if (!empty($deletedIds)) {
                $this->polyverupl
                    ->whereIn('policy_versi_att_id', $deletedIds)
                    ->update([
                        'policy_versi_attach_status' => '0',
                        'updated_by' => Auth::id(),
                        'updated_at' => now(),
                    ]);
            }
            $versionFiles = $request->file('version_file') ?? [];
            $oldPaths     = $request->policy_versi_file_paths ?? [];
            foreach ($request->version_id as $key => $version) {
                $versionDesc = $request->version_desc[$key] ?? null;
                if (!empty($reqVersionIds[$key])) {
                    $this->polyverupl
                        ->where('policy_versi_file_path', $oldPaths[$key])
                        ->where('fk_policy_versi_main_id', $id)
                        ->update([
                            'version'      => $version,
                            'version_desc' => $versionDesc,
                            'updated_by'   => Auth::id(),
                            'updated_at'   => now(),
                        ]);
                    if (!empty($versionFiles[$key])) {
                        $file = $versionFiles[$key];
                        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                        $fileExt  = $file->getClientOriginalExtension();
                        $fileSize = $file->getSize();
                        $fileType = $file->getMimeType();
                        $file->move(public_path('storage/policy/version'), $fileName);
                        $filePath = 'storage/policy/version/' . $fileName;
                        $this->polyverupl->updates(
                            $id,
                            $oldPaths[$key],
                            $versionDesc,
                            $version,
                            $fileName,
                            $fileExt,
                            $fileSize,
                            $filePath,
                            $fileType
                        );
                    }
                }
                // NEW VERSION
                else {
                    if (!empty($versionFiles[$key])) {
                        $file = $versionFiles[$key];
                        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                        $fileExt  = $file->getClientOriginalExtension();
                        $fileSize = $file->getSize();
                        $fileType = $file->getMimeType();
                        $file->move(public_path('storage/policy/version'), $fileName);
                        $filePath = 'storage/policy/version/' . $fileName;
                        $this->polyverupl->store_version_image(
                            (int) $id,
                            $version,
                            $versionDesc,
                            $fileName,
                            $fileExt,
                            $fileSize,
                            $filePath,
                            $fileType
                        );
                    }
                }
            }
            $Approver = PERMIS;
            $details = [
                'policymainid' => $request->policymainid,
                'unique_id' =>  $request->unique_id,
                'company_id' => decryptId($request->cont_company),
                'location_id' =>  decryptId($request->cont_location),
                'unit_id' =>  decryptId($request->cont_unit),
                'department_id' =>  decryptId($request->cont_dept),
                'policy_name' =>  $request->policy_name,
                'policy_date' =>  $request->policy_date,
                'reported_by' =>  $request->reported_by,
                'UpdateorCreate' => 2,
            ];
            $notfid = $request->policymainid;
            $officer = getemailbyrole($Approver['approve']);
            $officer_email = array_values($officer);
            $assigned_user = implode(',', array_keys($officer));
            Mail::to($officer_email)->queue(new PolicyStoreAndUpdateEmail($details));
            // // // Notification
            $message = __('policy.updated_waiting_approval');
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 12,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => __('policy.updated_by_waiting', ['user' => getUsername($details['reported_by'])]),
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => ('policy/policylist/view/' . encryptId($notfid)),
                'assigned_user' =>   $assigned_user,
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            Session::flash('success',  __('policy.update_success'));
            return redirect(admin_url('policy/policylist'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error',  __('policy.something_wrong'));
            return redirect(admin_url('policy/policylist'));
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->policymain->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('policy.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('policy.policy_id'),
                __('policy.policy_name'),
                __('policy.policy_type'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('common.status'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' =>   __('policy.policy_details'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('policy_management.policy.export_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
           $filename = __('policy.policy') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->policymain->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('policy.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('policy.policy_id'),
                __('policy.policy_name'),
                __('policy.policy_type'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('common.status'),
                __("common.created_date"),
            ];
              if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->unique_id;
                $export[] =  $data->policy_name;
                $export[] =  $data->policy_type;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =  strip_tags($data->status_text);
                $export[] =  Displaydateformat($data->created_at);
                 if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload( __('policy.policy') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function view(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $PolicyData  = $this->policymain->select('*')->where('status', '1')
                ->where('id', $id)
                ->first();
            $referenceimage = $this->policyrefupl->view($id);
            $VersionData = $this->polyverupl->view($id);
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->role;
            $approvelog=$this->polyapplog->finalactionviewdata( $id);
            $data = array(
                'PolicyData' => $PolicyData,
                'referenceimage' => $referenceimage,
                'VersionData' => $VersionData,
                'user_id' => $user_id,
                'user_type' => $user_type,
                'user' => $user,
                'approvelog' => $approvelog,
            );
            return view('policy_management.policy.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Approval(Request $request)
    {
        try {
            $rules = [
                'approve_des' => 'required|string|max:255',
            ];
            $messages = [
                'approve_des.required' =>   __('common.des_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $id = $this->policymain->statusupdate();
                $this->polyapplog->approve();
                // Notification
                $notid = $request->mainid;
                if ($request->approve == "Approve") {
                    $message = __('policy.approved_closed');
                    $assigned_user = $request->reported_by;
                } else {
                    $message = __('policy.rejected_details');
                    $assigned_user = $request->scheduled_by;
                }
                $details = [
                    'id' => $request->mainid,
                    'reported_by' =>  $request->reported_by,
                    'desg_name' =>  $request->desg_name,
                    'role' =>  $request->role,
                    'approve_des' => $request->approve_des,
                    'approve' =>  $request->approve,
                ];
                $officer_email = getUseremail($assigned_user);
                Mail::to($officer_email)->queue(new PolicyApprovalEmail($details));
                $img = asset('assets/images/notifcation.png');
                $notificationMessage = getUsername($request->reported_by) . ' Is ';
                if ($request->approve == "Approve") {
                    $notificationMessage .= __('policy.approved');
                } else {
                    $notificationMessage .= __('policy.rejected_details');
                }
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 12,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('policy/policylist/view/' . encryptId($notid)),
                    'assigned_user' => $assigned_user,
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success',__('policy.create_success'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error',  __('policy.something_wrong'));
            }
            return redirect(admin_url('policy/policylist'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error',  __('policy.something_wrong'));
            return redirect(admin_url('policy/policylist'));
        }
    }
}
