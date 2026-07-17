<?php
namespace App\Http\Controllers\Document_management;
use Illuminate\Support\Facades\Session;
use DateTime;
use Response;
use Exception;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Company;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Document_management\Document_Manage_Model;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Document_management\Document_Type_Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Document_management\AssignStatus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\Document_Management\AssignDocumentEmail;
use App\Models\Document_management\Document_Assign_Model;
use App\Mail\Document_Management\AssignDocUpdateEmail;
class Document_Assign_Controller extends Controller
{
    private $manage_document;
    private $assign_document;
    private $location;
    private $unit;
    private $company;
    private $EmployeeType;
    private $document_type;
    private $employee;
    private $AssignStatus;
    public function __construct()
    {
        $this->manage_document = new Document_Manage_Model();
        $this->assign_document = new Document_Assign_Model();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->EmployeeType = new EmployeeType();
        $this->document_type = new Document_Type_Model();
        $this->employee = new Employee();
        $this->AssignStatus = new AssignStatus();
        $this->company = new Company();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->assign_document->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('doc_assign_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->doc_assign_report_datetime);
                        })
                        ->editColumn('status_text', function ($row) {
                            $today = date('Y-m-d');
                            $stat  = $row->doc_assign_app_status;
                            if (!empty($row->doc_assign_end_date) && strtotime($row->doc_assign_end_date) < strtotime($today) && $stat == '1') {
                                return "<label class='btn btn-xs btn-danger'>" . __('document.expired') . "</label>";
                            } else {
                                return $row->status_text;
                            }
                        })
                        ->addColumn('action', function ($row) {
                            $user = Auth::user();
                            $user_id = Auth::id();
                            $empId = $user->id;
                            $role = $user->role;
                            $btn = '';
                            if (CheckUserPermission('view')) {
                            $btn .= ' <a href="' . admin_url('assign_document/view/' . encryptId($row->doc_assign_auto_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('edit') && ($role == ROLE_SUPERADMIN || $role == ROLE_ADMIN)){
                            $btn .= '<a href="' . admin_url('assign_document/edit/' . encryptId($row->doc_assign_auto_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete') && ($role == ROLE_SUPERADMIN || $role == ROLE_ADMIN)){
                            $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->doc_assign_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            // if (CheckUserPermission('pdf') ) {
                            $btn .= ' <a href="' . admin_url('assign_document/pdf/' . encryptId($row->doc_assign_auto_id)) . '" class="" title="' . __('common.pdf') . '">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'doc_assign_report_datetime', 'status_text'])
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
        // global $ass_status_drop_doc;
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $document_type  = $this->document_type->select('doc_document_id', 'doc_document_type')->where('doc_document_status', '1')->get();
        $AssignDocStatus  = $this->AssignStatus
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
            'AssignStatus' => $AssignDocStatus,
            'document_type' => $document_type,
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'month' => $request->get('month'),
            'opertional_status' => $request->get('opertional_status'),
            'delete_url' =>  admin_url('assign_document/delete')
        );
        return view('document_management.assign_document.list', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $employee  =  $this->employee->getEmployeesByRole();
            $document_type  = $this->document_type->select('doc_document_id', 'doc_document_type')->where('doc_document_status', '1')->get();
            $manage_document  = $this->manage_document->select('document_auto_id', 'document_doc_name')->where('document_appr_status', '2')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'employeetype' => $employeetype,
                'employee' => $employee,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'document_type' => $document_type,
                'manage_document' => $manage_document,
            );
            return view('document_management.assign_document.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function getEmployee(Request $request)
    {
        $deptId = $request->empId;
        $employeeList = $this->employee
            ->select('user_id', 'emp_name')
            ->where('department', decryptId($deptId))
            ->where('trash', 'NO')
            ->get();
        return response()->json($employeeList);
    }
    public function Store(Request $request)
    {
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
                $id = $this->assign_document->store();
                $document_type = $this->document_type->find($id->doc_assign_doctype_id);
                $manage_document = $this->manage_document->find($id->doc_assign_docname_id);
                // $employee = $this->employee->find($id->doc_assign_emp_id);
                if ($request->action_type != 0) {
                    $details = [
                        'doc_assign_id' => $id->doc_assign_id,
                        'doc_assign_comp_id' => $id->doc_assign_comp_id,
                        'doc_assign_plant_id' => $id->doc_assign_plant_id,
                        'doc_assign_spec_loc_id' => $id->doc_assign_spec_loc_id,
                        'doc_assign_dept_id' => $id->doc_assign_dept_id,
                        'doc_assign_reporter_desg_id' => $id->doc_assign_reporter_desg_id,
                        'doc_assign_start_date' => $id->doc_assign_start_date,
                        'doc_assign_end_date' => $id->doc_assign_end_date,
                        'doc_assign_emp_id' => $id->doc_assign_emp_id,
                        'doc_assign_reporter_id' => $id->doc_assign_reporter_id,
                        'doc_assign_app_status' => $id->doc_assign_app_status,
                    ];
                    $officer_email = getUseremail([$details['doc_assign_reporter_id'], $details['doc_assign_emp_id']]);
                    Mail::to($officer_email)->queue(new AssignDocumentEmail($details));
                    $notfid = $id['doc_assign_docname_id'];
                    $message = __('document.document_has_been_assigned');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 4,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(array(
                            'title' => $message,
                            'message' => getUsername($details['doc_assign_reporter_id']) . __('document.has_been_assigned_document_to') . getUsername($details['doc_assign_emp_id']) . __('document.start_date') . Displaydateformat($details['doc_assign_start_date']) . __('document.to_end_date') . Displaydateformat($details['doc_assign_end_date']),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('manage_document/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', [ $details['doc_assign_emp_id']]),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('assign_document/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('assign_document/list'));
        }
    }
    public function Edit(Request $request)
    {
        $user_id = Auth::id();
        $user = Auth::user();
        $Designation = getUserdesignation($user_id);
        try {
            $id = decryptId($request->doc_assign_auto_id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $docassignData = $this->assign_document->find($id);
            $selectedEmployee = explode(',', $docassignData->doc_assign_emp_id);
            $unitName = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $document_type  = $this->document_type->select('doc_document_id', 'doc_document_type')->where('doc_document_status', '1')->get();
            $manage_document  = $this->manage_document->select('document_auto_id', 'document_doc_name')->where('document_appr_status', '2')->get();
            $employee  =  $this->employee->getEmployeesByRole();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $user_id = Auth::id();
            $user = Auth::user();
            $Designation = getUserdesignation($user_id);
            $data = array(
                'docassignData' => $docassignData,
                'companyList' => $companyList,
                'document_type' => $document_type,
                'unitList' => $unitName,
                'Designation' => $Designation,
                'user_id' => $user_id,
                'user' => $user,
                'manage_document' => $manage_document,
                'currentDateTime' => $currentDateTime,
                'employee' => $employee,
                'selectedEmployee' => $selectedEmployee,
            );
            return view('document_management.assign_document.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $employees = $request->employee ?? [];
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
            $userdataUpdate =  $this->assign_document->updateAssigndoc($id);
            $asigndata = $this->assign_document->find($id);
            if ($request->action_type == 1) {
                $document_type = $this->document_type->find($asigndata->doc_assign_doctype_id);
                $manage_document = $this->manage_document->find($asigndata->doc_assign_docname_id);
                $details = [
                    'doc_assign_id' => $asigndata->doc_assign_id,
                    'doc_assign_reporter_id' => $asigndata->doc_assign_reporter_id,
                    'doc_assign_reporter_desg_id' => $asigndata->doc_assign_reporter_desg_id,
                    'doc_assign_report_datetime' => $asigndata->doc_assign_report_datetime,
                    'doc_assign_plant_id' => $asigndata->doc_assign_plant_id,
                    'doc_assign_spec_loc_id' => $asigndata->doc_assign_spec_loc_id,
                    'doc_assign_dept_id' => $asigndata->doc_assign_dept_id,
                    'doc_assign_doctype_id' => $document_type->doc_document_type ?? '',
                    'doc_assign_docname_id' => $manage_document->document_doc_name ?? '',
                    'updated_at' => $document_type->updated_at ?? '',
                ];
                $officer_email = getMultiUseremail( $employees);
                Mail::to($officer_email)->queue(new AssignDocUpdateEmail($details));
                // Notification
                $notfid = $id;
                $message = __('document.assign_document_has_been_updated');
                $img = asset('assets/images/notifcation.png');
                foreach ($employees as $empId) {
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 4,
                        'notification_message' => __('document.assign_document_has_been_updated'),
                        'mobile_notification' => json_encode([
                            'title' => __('document.assign_document_updated'),
                            'message' => getUsername(Auth::id()) . __('document.has_updated_document_on') 
                                . displaydateformat($details['updated_at']) .
                                __('document.reported_date_time') .
                                Displaydatetimeformat($details['doc_assign_report_datetime']),
                            'icon' => asset('assets/images/notifcation.png'),
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        ]),
                        'web_link' => admin_url('manage_document/list/'),
                        'assigned_user' =>implode(',', $employees),
                        'updated_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
            }
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('assign_document/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('assign_document/list'));
        }
    }
    public function view(Request $request)
    {
        try {
            $doc_auto_id = decryptId($request->doc_assign_auto_id);
            $asigndocdata = $this->assign_document->find($doc_auto_id);
            $document_type = $this->document_type->find($asigndocdata->doc_assign_doctype_id);
            $document_name = $this->manage_document->find($asigndocdata->doc_assign_docname_id);
            $employee_ids = explode(',', $asigndocdata->doc_assign_emp_id);
            $employees = $this->employee->whereIn('user_id', $employee_ids)->get();
            $data = array(
                'asigndocdata' => $asigndocdata,
                'document_type' => $document_type ? $document_type->doc_document_type : null,
                'document_name' => $document_name?->document_doc_name,
                'employees' => $employees,
            );
            return view('document_management.assign_document.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->assign_document->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('document.assign_document_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->assign_document->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('document.document_assign_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('document.reporter_name'),
                __('common.reported_date_time'),
                __('document.document_status'),
                __("common.created_date"),
            ];
            $i = 1;
            $today = date('Y-m-d');
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->doc_assign_id;
                $export[] =  getCompanyname($data->doc_assign_comp_id);
                $export[] =  getLocationname($data->doc_assign_spec_loc_id);
                $export[] =  getUnitname($data->doc_assign_plant_id);
                $export[] =  getDepartment($data->doc_assign_dept_id);
                $export[] =  $data->emp_name;
                $export[] =  Displaydatetimeformat($data->doc_assign_report_datetime);
                if (strtotime($data->doc_assign_end_date) < strtotime($today) && $data->doc_assign_app_status == '1') {
                    $export[] = __("document.expired");
                } else {
                    $export[] = strip_tags(getAssStatus($data->doc_assign_app_status));
                }
                $export[] =  Displaydateformat($data->created_at);
                 if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('document.document_assign') . '.xlsx')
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
            $allData = $this->assign_document->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('document.document_assign_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('document.reporter_name'),
                __('common.reported_date_time'),
                __('document.document_status'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('document.assign_document_details'),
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
            $view = view('document_management.assign_document.pdf', $data);
            $html = $view->render();
             if (app()->getLocale() != 'ar') {
                $mpdf->autoScriptToLang = true;
                $mpdf->autoLangToFont = true;
            }
            $mpdf->WriteHTML($html);
            $filename = __('document.document_assign') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $doc_auto_id = decryptId($request->doc_assign_auto_id);
            $asigndocdata = $this->assign_document->find($doc_auto_id);
            $document_type = $this->document_type->find($asigndocdata->doc_assign_doctype_id);
            $document_name = $this->manage_document->find($asigndocdata->doc_assign_docname_id);
            $employee_ids = explode(',', $asigndocdata->doc_assign_emp_id);
            $employees = $this->employee->whereIn('id', $employee_ids)->get();
            $data = array(
                'asigndocdata' => $asigndocdata,
                'document_type' => $document_type->doc_document_type ?? '',
                'document_name' => $document_name->document_doc_name ?? '',
                'employees' => $employees,
                'pagetitle' => __('document.assign_document_report'),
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
            $view = view('document_management.assign_document.assigndoc_pdf', $data);
            $html = $view->render();
             if (app()->getLocale() != 'ar') {
                $mpdf->autoScriptToLang = true;
                $mpdf->autoLangToFont = true;
            }
            $mpdf->WriteHTML($html);
            $filename = __('document.document_assign') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
}