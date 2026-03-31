<?php

namespace App\Http\Controllers\Legal_Compliance;

use App\Http\Controllers\Controller;
use App\Mail\Legal\CronLegalEmail;
use App\Mail\Legal\LegalCaAssignEmail;
use App\Mail\Legal\LegalCaEmail;
use App\Mail\Legal\LegalComplianceApproval;
use App\Mail\Legal\LegalComplianceEmail;
use App\Mail\Legal\LegalComplianceUpdateEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Legal_Compliance\Legal_compliance_images;
use App\Models\Legal_Compliance\Legal_Compliance_Master_Model;
use App\Models\Legal_Compliance\Legal_Compliance_Model;
use App\Models\Legal_Compliance\LegalAction_log;
use App\Models\Legal_Compliance\LegalApproval_log;
use App\Models\Legal_Compliance\LegalEscalation_log;
use App\Models\Legal_Compliance\StatusMain;
use DataTables;
use Exception;
use Illuminate\Http\Request;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Spatie\SimpleExcel\SimpleExcelWriter;


class   LegalCompliance_Controller extends Controller
{
    private $legal_compliance;
    private $company;
    private $location;
    private $unit;
    private $EmployeeType;
    private $typeof_compliance;
    private $Legal_compliance_images;
    private $employee;
    private $LegalEscalation_log;
    private $LegalAction_log;
    private $LegalApproval_log;
    private $StatusMain;

    public function __construct()
    {

        $this->legal_compliance = new Legal_Compliance_Model();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();

        $this->typeof_compliance = new Legal_Compliance_Master_Model();
        $this->EmployeeType = new EmployeeType();
        $this->Legal_compliance_images = new Legal_compliance_images();
        $this->employee = new Employee();

        $this->LegalEscalation_log = new LegalEscalation_log();
        $this->LegalAction_log = new LegalAction_log();
        $this->LegalApproval_log = new LegalApproval_log();
        $this->StatusMain = new StatusMain();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->legal_compliance->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('atar_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->atar_report_datetime);
                        })
                        ->editColumn('atar_hsse_date', function ($row) {
                            return $row->atar_hsse_date ? Displaydateformat($row->atar_hsse_date) : '-';
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('legal_compliance/view/' . encryptId($row->atar_auto_id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('edit') && ($row->atar_app_status == 1 || $row->atar_app_status == 0)) {
                                $btn .= '<a href="' . admin_url('legal_compliance/edit/' . encryptId($row->atar_auto_id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->atar_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            // if (CheckUserPermission('pdf')) {
                                $btn .= ' <a href="' . admin_url('legal_compliance/pdf/' . encryptId($row->atar_auto_id)) . '" class="" title="PDF">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'atar_report_datetime', 'atar_imp_id', 'status_text', 'atar_assign_target_date'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $employeeList  =  $this->employee->getEmployeesByRole();
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'employeeList' => $employeeList,
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'month' => $request->get('month'),
            'opertional_status' => $request->get('opertional_status'),
            'delete_url' => admin_url('legal_compliance/delete')
        );
        return view('legal_compliance.list', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
           $Designation = getUserdesignation($user->designation_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $complianceType  = $this->typeof_compliance->select('haz_type_auto_id', 'haz_type_name')->where('haz_type_status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'employeetype' => $employeetype,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'type_legal_compliance' => $complianceType,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'frequency' => FREQUENCY,
            );
            return view('legal_compliance.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        $Permission = PERMIS;
        try {
            if($request->action_type == "1"){
            $rules = [
                'legal_comp_title' => 'required|string|max:25',
                'atar_desc' => 'required|string|max:255',
            ];
            $messages = [
                'legal_comp_title.required' => 'Legal Compliance title is required.',
                'atar_desc.required' => 'Legal Description is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
        }
            try {
                $id = $this->legal_compliance->store();
                $files = $request->file('useeafterfix');
                if (!empty($files)) {
                    $destinationPath = storage_path('app/public/legal_compliance/');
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
                            $filePath = 'storage/legal_compliance/' . $fileName;
                            $this->Legal_compliance_images->store_image((int) $id->atar_auto_id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                        }
                    }
                    if (!$files) {
                        throw new Exception("No images uploaded.");
                    }
                }
                $details = [
                    'atar_id' => $id->atar_id,
                    'atar_comp_id' => $id->atar_comp_id,
                    'atar_spec_loc_id' => $id->atar_spec_loc_id,
                    'atar_loc_id' => $id->atar_loc_id,
                    'atar_dept_id' => $id->atar_dept_id,
                    'atar_reporter_id' => $id->atar_reporter_id,
                    'atar_reporter_desg_id' => $id->atar_reporter_desg_id,
                    'atar_report_datetime' => $id->atar_report_datetime,
                    'created_at' => $id->created_at,
                ];
                if ($request->action_type == "1") {
                    // Notification
                    $superAdmins = getMulEmpIds($Permission['view_supadmin']);
                    $ads = getMulEmpIds($Permission['view_ad']);
                    $allUsers = array_unique(array_merge(
                        is_array($superAdmins) ? $superAdmins : [$superAdmins],
                        is_array($ads) ? $ads : [$ads]
                    ));
                    $assignedUser = implode(',', $allUsers);
                    $officer_email = getUseremail($allUsers);
                    // dd( $officer_email);
                    Mail::to($officer_email)->queue(new LegalComplianceEmail($details));
                    $notfid = $id['atar_auto_id'];
                    $message = 'New Legal Compliance has been created';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 3,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => getUsername($details['atar_reporter_id']) . ' has created a New Legal Compliance on ' . displaydateformat($details['created_at']) . ' and
                            Reported Date & Time ' .
                                Displaydatetimeformat($details['atar_report_datetime']),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('legal_compliance/view/' . encryptId($notfid)),
                        'assigned_user' => $assignedUser,
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('legal_compliance/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal_compliance/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->atar_auto_id);
            $complianceData = $this->legal_compliance->find($id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $complianceType  = $this->typeof_compliance->select('haz_type_auto_id', 'haz_type_name')->where('haz_type_status', '1')->get();
            $Legal_compliance_images = $this->Legal_compliance_images
                ->select('atar_att_id', 'atar_file_path')
                ->where('fk_atar_main_id', $id)
                ->where('trash', 'NO')
                ->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $data = array(
                'complianceData' => $complianceData,
                'companyList' => $companyList,
                'unitList' => $unitList,
                'employeetype' => $employeetype,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'type_legal_compliance' => $complianceType,
                'frequency' => FREQUENCY,
                'Legal_compliance_images' => $Legal_compliance_images,
            );
            return view('legal_compliance.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        $Permission = PERMIS;
        try {
            $id = decryptId($request->id);
            $complianceData = $this->legal_compliance->find($id);
            $user = Auth::user();
            $user_id = Auth::id();
            $desg_id = $user->designation_id;
            $rules = [
                'legal_comp_title' => 'required|string|max:25',
                'atar_desc' => 'required|string|max:255',
            ];
            $messages = [
                'legal_comp_title.required' => 'Legal Compliance title is required.',
                'atar_desc.required' => 'Legal Description is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $userdataUpdate =  $this->legal_compliance->updatelegalcompliance($id);
            $files = $request->file('useeafterfix') ?? [];
            $destinationPath = storage_path('app/public/legal_compliance/');
            $atar_att_ids = $request->atar_att_id ? array_map('decryptId', $request->atar_att_id) : [];
            $atar_file_paths = $request->atar_file_paths ?? [];
            foreach ($files as $index => $file) {
                if ($file) {
                    $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $fileExt = $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $fileType = $file->getMimeType();
                    $file->move($destinationPath, $fileName);
                    $filePath = 'storage/legal_compliance/' . $fileName;
                    if (!empty($atar_file_paths[$index])) {
                        $atar_att_ids = $atar_file_paths[$index];
                        $this->Legal_compliance_images->updates($id, $atar_att_ids,   $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    } else {
                        $this->Legal_compliance_images->store_image($id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
            }
            $details = [
                'atar_id' => $complianceData->atar_id,
                'atar_reporter_id' => $complianceData->atar_reporter_id,
                'atar_reporter_desg_id' => $complianceData->atar_reporter_desg_id,
                'atar_report_datetime' => $complianceData->atar_report_datetime,
                'atar_dept_id' => $complianceData->atar_dept_id,
                'atar_project_id' => $complianceData->atar_project_id,
                'updated_at' => $complianceData->updated_at,
            ];
            if ($request->action_type == "1") {
                // Notification
                $notfid = $id;
                $superAdmins = getMulEmpIds($Permission['view_supadmin']);
                    $ads = getMulEmpIds($Permission['view_ad']);
                    $allUsers = array_unique(array_merge(
                        is_array($superAdmins) ? $superAdmins : [$superAdmins],
                        is_array($ads) ? $ads : [$ads]
                    ));
                $assignedUser = implode(',', $allUsers);
                $officer_email = getUseremail($allUsers);
                Mail::to($officer_email)->queue(new LegalComplianceUpdateEmail($details));
                $message = 'Legal Compliance has been updated';
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 3,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => getUsername($details['atar_reporter_id']) . ' has updated a Legal Compliance on ' . displaydateformat($details['updated_at']) . ' and
                    Reported Date & Time' .
                            Displaydatetimeformat($details['atar_report_datetime']),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('legal_compliance/view/' . encryptId($notfid)),
                    'assigned_user' => $assignedUser,
                    'updated_by' => Auth::id(),
                );
                notificationSave($notificationData);
            }
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('legal_compliance/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', 'Something went wrong. Please try again later.');
            return redirect(admin_url('legal_compliance/list'));
        }
    }
    public function view(Request $request)
    {
        try {
            $atar_auto_id = decryptId($request->atar_auto_id);
            $LegalComplianceData = $this->legal_compliance->find($atar_auto_id);
            $selectedDepartment = !empty($LegalComplianceData->mul_dep)
                ? explode(',', $LegalComplianceData->mul_dep)
                : [];
            $decryptedDepartments = array_map('encryptId', $selectedDepartment);
            $image = $this->Legal_compliance_images->view($atar_auto_id);
            $employeeList  =  $this->employee->getEmployeesByRole();
            $atarlogstatus = $this->LegalEscalation_log->selectOne($atar_auto_id);
            $Legalcastatus = $this->LegalAction_log->selectOne($atar_auto_id);
            $actionimage = $this->Legal_compliance_images->actionimg($atar_auto_id);
            $getLegalApproval = $this->LegalApproval_log->actionviewdata($atar_auto_id);
            $getLegalfinalApproval = $this->LegalApproval_log->finalactionviewdata($atar_auto_id);
            $user_id = Auth::id();
            $user = Auth::user();
            $userrole=  $user->role;
            $Designation = getUserdesignation($user->designation_id);
            $data = array(
                'LegalComplianceData' => $LegalComplianceData,
                'selectedDepartment' => $decryptedDepartments,
                'user_id' => $user_id,
                'userrole' => $userrole,
                'Designation' => $Designation,
                'user' => $user,
                'image' => $image,
                'employeeList' => $employeeList,
                'atarlogstatus' => $atarlogstatus,
                'actionimage' => $actionimage,
                'getLegalApproval' => $getLegalApproval,
                'atarcastatus' => $Legalcastatus,
                'getLegalfinalApproval' => $getLegalfinalApproval,
            );
            return view('legal_compliance.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->legal_compliance->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => ' Legal Compliance deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->legal_compliance->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Legal Compliance ID',
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                "Legal Compliance Type",
                "Compliance Details",
                "Responsible Person Name",
                "Target Date",
                "Reported Date & Time ",
                __('common.status'),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->atar_id;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =  $data->legal_compliance_typename;
                $export[] =  $data->atar_proj_name;
                $export[] =  $data->reported_person_name;
                $export[] =  Displaydateformat ($data->atar_hsse_date);
                $export[] =  Displaydatetimeformat($data->atar_report_datetime);
                $export[] =  strip_tags($data->status_text);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Legal_Compliance.xlsx')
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
            $allData = $this->legal_compliance->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Legal Compliance ID',
               __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                "Legal Compliance Type",
                "Compliance Details",
                "Responsible Person Name",
                "Target Date",
                "Reported Date & Time",
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Legal Compliance Report",
            );
            $property = [
                'tempDir' => 'public/pdf/temp/',
                'mode' => 'c',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('legal_compliance.exportpdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Legal Compliance.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }


    public function saveStatus(Request $request)
    {
        $id = $request->atar_auto_id;
        $Permission = PERMIS;
        try {
            $rules = [
                'assigner_desc' => 'required|string|max:255',
            ];
            $messages = [
                'assigner_desc.required' => 'Remarks is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->legal_compliance->legalstatus($id);
                $details = $this->LegalEscalation_log->legalstatus($id);
                $legalcompliancedata = $this->legal_compliance->find($id);

                $details = [
                    'atar_id' => $legalcompliancedata->atar_id,
                    'atar_reporter_id' => $legalcompliancedata->atar_reporter_id,
                    'atar_reporter_desg_id' => $legalcompliancedata->atar_reporter_desg_id,
                    'atar_report_datetime' => $legalcompliancedata->atar_report_datetime,
                    'atar_assign_unit_id' => $legalcompliancedata->atar_assign_unit_id,
                    'atar_hsse_desc' => $legalcompliancedata->atar_hsse_desc,
                    'atar_assign_target_date' => $legalcompliancedata->atar_hsse_date,
                    'atar_comp_id' => $legalcompliancedata->atar_comp_id,
                    'atar_spec_loc_id' => $legalcompliancedata->atar_spec_loc_id,
                    'atar_loc_id' => $legalcompliancedata->atar_loc_id,
                    'atar_dept_id' => $legalcompliancedata->atar_dept_id,
                ];
                if ($request->atar_app_statusS == 5) {
                    $approver_role = $Permission['approve'];
                    $approver = getApprovers($approver_role);
                    $notyids = array_map(function ($item) {
                        return $item->user_id;
                    }, $approver);
                    $officer_email = getUseremail($notyids);
                    $message = 'Legal Compliance has been Assigned To Employees';
                    $messageline = 'Legal Compliance has been Assigned To Employees and Renewel Date has been given as ' .Displaydateformat($legalcompliancedata->atar_hsse_date);
                    $details['APPorREJ'] = '1';
                } else {
                    $notyids = $details['atar_reporter_id'];
                    $officer_email = getUseremail([$details['atar_reporter_id']]);
                    $message = 'Legal Compliance has been Rejected';
                    $messageline = 'Legal Compliance has been "Rejected" Please Edit';
                    $details['APPorREJ'] = '2';
                }
                Mail::to($officer_email)->queue(new LegalCaAssignEmail($details));
                // Notification
                $notfid = $id;
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 3,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => $messageline,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('legal_compliance/view/' . encryptId($notfid)),
                    'assigned_user' => is_array($notyids) ? implode(',', $notyids) : $notyids,
                    'updated_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success', 'Your data has been Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('legal_compliance/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal_compliance/list'));
        }
    }

    public function saveCADetails(Request $request)
    {
        $Permission = PERMIS;
        $id = $request->atar_auto_id;
        try {
            $rules = [
                'atar_assigner_desc' => 'required',
            ];
            $messages = [
                'atar_assigner_desc.required' => 'Description is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $data = $this->legal_compliance->legalaction($id);
            $ca_log_id = $this->LegalAction_log->legalstatus($id);
            $files = $request->file('useeafterfix');
            if (!empty($files)) {
                $destinationPath = storage_path('app/public/legal_compliance/');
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
                        $filePath = 'storage/legal_compliance/' . $fileName;
                        $this->Legal_compliance_images->store_action($id, $ca_log_id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
            }
            $legalcompliancedata = $this->legal_compliance->find($id);
            $details = [
                'atar_id' => $legalcompliancedata->atar_id,
                'atar_reporter_id' => $legalcompliancedata->atar_reporter_id,
                'atar_loc_id' => $legalcompliancedata->atar_loc_id,
                'atar_comp_id' => $legalcompliancedata->atar_comp_id,
                'atar_spec_loc_id' => $legalcompliancedata->atar_spec_loc_id,
                'atar_final_tar_date_time'  => $legalcompliancedata->atar_final_tar_date_time,
                'atar_reporter_desg_id' => $legalcompliancedata->atar_reporter_desg_id,
                'atar_report_datetime' => $legalcompliancedata->atar_report_datetime,
                'atar_dept_id' => $legalcompliancedata->atar_dept_id,
                'atar_assign_hod_desc'=> $legalcompliancedata->atar_assign_hod_desc,
                'atar_assigner_id' => $legalcompliancedata->atar_assign_hod_id,
                'atar_assigner_desc' => $legalcompliancedata->atar_assigner_desc,
            ];
            $planthead = getMulEmpIds($Permission['approve']);
            $sup_admin = getMulEmpIds($Permission['view_supadmin']);
            $admin = getMulEmpIds($Permission['view_ad']);
            $assignedUsers = array_unique(
                array_merge($planthead,$sup_admin,$admin)
            );
            $officer_email = getUseremail($assignedUsers);
            Mail::to($officer_email)->queue(new LegalCaEmail($details));
            $notfid = $id;
            $message = 'Approval has been Pending';
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 3,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => getUsername($details['atar_reporter_id']) . ' has been assigned CA to ' . getUsername($details['atar_assigner_id']) . ' and
                        Target Date to complete CA' .
                        Displaydatetimeformat($details['atar_final_tar_date_time']) . 'Waiting for approve',
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('legal_compliance/view/' . encryptId($notfid)),
                'assigned_user' => implode(',',$assignedUsers),
                'updated_by' => Auth::id(),
            );
            notificationSave($notificationData);
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('legal_compliance/list'));
        } catch (Exception $ex) {
            Log::error('Error in saveCADetails: ' . $ex->getMessage());
            Session::flash('error', 'Something went wrong, Please try again later!');
            return redirect(admin_url('legal_compliance/list'));
        }
    }


    public function saveFinalApproveDetails(Request $request)
    {
        $id = $request->atar_auto_id;
        $Permission = PERMIS;
        try {
            $rules = [
                'atar_assign_hsse_desc' => 'required',
            ];
            $messages = [
                'atar_assign_hsse_desc.required' => 'Description is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->legal_compliance->legalcompliancefinalapprove($id);
                $ca_log_id = $this->LegalApproval_log->legalcompliancefinalapprove($id);
                $legalcompliancedata = $this->legal_compliance->find($id);
                // dd($legalcompliancedata);
                $details = [
                    'atar_id' => $legalcompliancedata->atar_id,
                    'atar_reporter_id' => $legalcompliancedata->atar_reporter_id,
                    'atar_reporter_desg_id' => $legalcompliancedata->atar_reporter_desg_id,
                    'atar_report_datetime' => $legalcompliancedata->atar_report_datetime,
                    'atar_final_tar_date_time' => $legalcompliancedata->atar_final_tar_date_time,
                    'atar_assigner_id' => $legalcompliancedata->atar_assigner_id,
                    'atar_comp_id' => $legalcompliancedata->atar_comp_id,
                    'atar_loc_id' => $legalcompliancedata->atar_loc_id,
                    'atar_spec_loc_id' => $legalcompliancedata->atar_spec_loc_id,
                    'atar_dept_id' => $legalcompliancedata->atar_dept_id,
                    'atar_app_status' => $legalcompliancedata->atar_app_status,
                    'atar_assign_hsse_desc' => $legalcompliancedata->atar_assign_hsse_desc,
                ];
                // Notification
                $approvaldata = $this->LegalApproval_log->find($ca_log_id);
                $notfid = $id;

                if ($details['atar_app_status'] == 3) {

                    // APPROVED  send to Employees
                    $mulEmp = $legalcompliancedata->mul_emp ?? '';
                    $assignedUsers = !empty($mulEmp) ? explode(',', $mulEmp) : [];

                    $message = 'Legal Compliance has been "Approved"';

                } else {
                    //rejected send to Admin,Superadmin
                    $superAdmins = getMulEmpIds($Permission['view_supadmin']);
                    $ads = getMulEmpIds($Permission['view_ad']);

                    $assignedUsers = array_unique(array_merge(
                        is_array($superAdmins) ? $superAdmins : [$superAdmins],
                        is_array($ads) ? $ads : [$ads]
                    ));

                    $message = 'Legal Compliance has been "Rejected"';
                }
                $img = asset('assets/images/notifcation.png');
                if ($details['atar_app_status'] == 3) {
                    $notificationMessage = getUsername($approvaldata->fk_uh_login_id) .
                        ' has Approved Legal Compliance on ' .
                        Displaydatetimeformat($approvaldata->created_at) .
                        ' | Renewal Date: ' .
                        Displaydateformat($legalcompliancedata->atar_hsse_date);

                } else {
                    $notificationMessage = getUsername($approvaldata->fk_uh_login_id) .
                        ' has Rejected Legal Compliance on ' .
                        Displaydatetimeformat($approvaldata->created_at) .
                        ' | Renewal Date: ' .
                        Displaydateformat($legalcompliancedata->atar_hsse_date);
                }
                $officer_email = getUseremail($assignedUsers);
                Mail::to($officer_email)->queue(new LegalComplianceApproval($details));
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 3,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('legal_compliance/view/' . encryptId($notfid)),
                    'assigned_user' =>  implode(',', $assignedUsers),
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', 'Your data has been Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('legal_compliance/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal_compliance/list'));
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $atar_auto_id = decryptId($request->atar_auto_id);
            $legalcomplianceData = $this->legal_compliance->find($atar_auto_id);
            $image = $this->Legal_compliance_images->view($atar_auto_id);
            $atarlogstatus = $this->LegalEscalation_log->selectOne($atar_auto_id);
            $atarcastatus = $this->LegalAction_log->selectOne($atar_auto_id);
            $actionimage = $this->Legal_compliance_images->actionimg($atar_auto_id);
            $getatarfinalApproval = $this->LegalApproval_log->finalactionviewdata($atar_auto_id);
            $data = array(
                'LegalComplianceData' => $legalcomplianceData,
                'image' => $image,
                'atarlogstatus' => $atarlogstatus,
                'actionimage' => $actionimage,
                'atarcastatus' => $atarcastatus,
                'getLegalfinalApproval' => $getatarfinalApproval,
                'pagetitle' => "Legal Compliance Report",
            );
            $property = [
                'tempDir' => 'public/pdf/temp/',
                'mode' => 'c',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('legal_compliance.action_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "legal_compliance.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

public function task_overdue_status_update()
{
    try {
        $Permission = PERMIS;
        $currentDate = todayDbdate();
        $task_data = $this->legal_compliance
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
                    'atar_id' => $task->atar_id,//LEG001
                    'atar_comp_id' => $task->atar_comp_id,
                    'atar_spec_loc_id' => $task->atar_spec_loc_id,
                    'atar_loc_id' => $task->atar_loc_id,
                    'atar_dept_id' => $task->atar_dept_id,
                    'atar_hsse_id' => $task->atar_hsse_id,//formsubmited user id
                    'atar_hsse_date' => $task->atar_hsse_date,
                    'atar_assign_hod_id' => $task->atar_assign_hod_id,//assign
                ];
                $superAdmins = getMulEmpIds($Permission['view_supadmin']);
                $ads = getMulEmpIds($Permission['view_ad']);
                $allUsers = array_unique(array_merge(
                    is_array($superAdmins) ? $superAdmins : [$superAdmins],
                    is_array($ads) ? $ads : [$ads]
                ));
                $assignedUser = implode(',', $allUsers);
                $officer_email = getUseremail($allUsers);

                // Send email
                Mail::to($officer_email)->queue(new CronLegalEmail($taskDetails));
                // Send notification
                $message = 'The Legal Compliance is overdue. Please update the Renewel date.';
                $img = asset('assets/images/notifcation.png');
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 3,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => 'An overdue Legal Compliance reported by ' . getUsername($task['atar_hsse_id']) . ' was assigned to ' . getUsername($task['atar_assign_hod_id']) . '. The previous Renewel date was ' . Displaydatetimeformat($task['atar_hsse_date']) . '. Please update the Renewel date or Reassign the Employees.',
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    ]),
                    'web_link' => admin_url('legal_compliance/view/' . encryptId($task->atar_auto_id)),
                    'assigned_user' => $assignedUser,
                    'created_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                $this->LegalEscalation_log->cronstore(
                    $taskDetails,
                    $officer_email,
                );
                $taskdataupdate = $this->legal_compliance->cronststus($taskDetails);
            }
        }
        Session::flash('success', 'Overdue Legal Compliance processed successfully!');
    } catch (Exception $ex) {
        report($ex);
        Session::flash('error', 'Something went wrong. Please try again.');
    }
    return redirect(admin_url('legal_compliance/view'));
}
}
