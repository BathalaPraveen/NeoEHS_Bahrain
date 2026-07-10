<?php
namespace App\Http\Controllers\Training_Management;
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
use App\Models\Training_Management\Master\ppe;
use App\Models\Training_Management\Master\InductionDesignation;
use App\Models\Admin\Master\Project;
use App\Models\UserRole;
use App\Models\Training_Management\HSEInduction;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin\Master\Designation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Admin\EmployeeManagement\Employee;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\Training_Management\HSEEmployee;
use App\Models\Training_Management\Master\InductionEmployee;
class HSEInductionController extends Controller
{
    private $company;
    private $location;
    private $unit;
    private $UserRole;
    private $Designation;
    private $induction_employee;
    private $visitor;
    private $visitor_details;
    private $hse_induction;
    private $hse_employee;
    private $emp_designation;
    private $employee;
    public function __construct()
    {
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->UserRole = new UserRole();
        $this->Designation = new Designation();
        $this->emp_designation = new InductionDesignation();
        $this->induction_employee = new InductionEmployee();
        $this->employee = new Employee();
        $this->hse_induction = new HSEInduction();
        $this->hse_employee = new HSEEmployee();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->hse_induction->list($request);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('tr_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->tr_report_datetime);
                        })
                        ->addColumn('tr_start_date', function ($row) {
                            return Displaydateformat($row->tr_start_date);
                        })
                        ->addColumn('tr_end_date', function ($row) {
                            return Displaydateformat($row->tr_end_date);
                        })
                        ->addColumn('status', function ($row) {
                            $trng_status_label = config('trng_status_label');
                            $current_date = now()->toDateString();
                            $start_date   = $row->tr_start_date;
                            $end_date     = $row->tr_end_date;
                            $stat = $row->tr_app_status;
                            $is_edit = 1;
                            if ($stat == 0) {
                                $status = $trng_status_label[0]; // Drafted
                            } elseif ($start_date && $start_date > $current_date) {
                                $status = $trng_status_label[1]; // Scheduled
                            } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                                $status = $trng_status_label[4]; // In Progress
                            } elseif ($end_date && $current_date > $end_date) {
                                $status = $trng_status_label[3];
                                $is_edit = 0;
                                // Completed
                            } else {
                                $status = $trng_status_label[2]; // Irrelevant
                            }
                            return $status;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $trng_status_label = config('trng_status_label');
                            $current_date = now()->toDateString();
                            $start_date   = $row->tr_start_date;
                            $end_date     = $row->tr_end_date;
                            $stat = $row->tr_app_status;
                            $is_edit = 1;
                            if ($stat == 0) {
                                $status = $trng_status_label[0]; // Drafted
                            } elseif ($start_date && $start_date > $current_date) {
                                $status = $trng_status_label[1]; // Scheduled
                            } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                                $status = $trng_status_label[4]; // In Progress
                            } elseif ($end_date && $current_date > $end_date) {
                                $status = $trng_status_label[3];
                                $is_edit = 0;
                                // Completed
                            } else {
                                $status = $trng_status_label[2]; // Irrelevant
                            }
                            if (CheckUserPermission('view') && $stat != 0) {
                                $btn .= ' <a href="' . admin_url('trng/hse/view/' . encryptId($row->tr_auto_id)) . '" class="" title="' . __('common.view') . '">
                                    <i class="fa-solid fa-eye"></i>
                                    </a>';
                            }
                            if (CheckUserPermission('edit') && ($is_edit == 1)) {
                                $btn .= '<a href="' . admin_url('trng/hse/edit/' . encryptId($row->tr_auto_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->tr_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                        </a>';
                            }
                            $btn .= ' <a href="' . admin_url('trng/hse/pdf/' . encryptId($row->tr_auto_id)) . '" class="" title="' . __('common.pdf') . '">
                                    <i class="fas fa-file-pdf text-info"></i>
                                    </a>';
                            if ($stat != 0) {
                                $btn .= ' <a href="' . admin_url('trng/hse/assignview/' . encryptId($row->tr_auto_id)) . '" class="" title="' . __('training.assignee_list') . '">
                                    <i class="fas fa-user text-info"></i>
                                    </a>';
                            }
                            if ($stat != 0 && $current_date >= $start_date) {
                                $btn .= ' <a href="' . admin_url('trng/hse/attendenceview/' . encryptId($row->tr_auto_id)) . '" class="" title="' . __('training.view_attendance') . '">
                                    <i class="fas fa-id-card text-info"></i>
                                    </a>';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'tr_report_datetime', 'status', 'tr_start_date', 'tr_end_date'])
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
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'delete_url' => admin_url('trng/hse/delete'),
        );
        return view('trng.induction.list', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->CompanyList();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $empunitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $empdesList  = $this->emp_designation->select('id', 'designation')->where('designation_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];
            $desOptions = [];
            foreach ($empunitList as $row) {
                $unitOptions[$row->id] = $row->unit_name;
            }
            foreach ($empdesList as $row) {
                $desOptions[$row->id] = $row->designation;
            }
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'unit' => $unitOptions,
                'designation' => $desOptions,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
            );
            return view('trng.induction.add', $data);
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            if ($request->action_type != 0) {
                $rules = [
                    'cont_company'     => 'required',
                    'cont_location'    => 'required',
                    'cont_unit'        => 'required',
                    'cont_dept'        => 'required',
                    'tr_conducted_by'  => 'required',
                    'tr_venue_desc'    => 'required',
                ];
                $messages = [
                    'cont_company.required'    => __('administration.compname_req'),
                    'cont_location.required'   => __('administration.location_name_req'),
                    'cont_unit.required'       => __('administration.unitname_req'),
                    'cont_dept.required'       => __('administration.department_name_req'),
                    'tr_conducted_by.required' => __('training.val_enter_faculty_name'),
                    'tr_venue_desc.required'   => __('training.val_enter_venue'),
                ];
            } else {
                $rules = [
                    'cont_company'  => 'required',
                    'cont_location' => 'required',
                    'cont_unit'     => 'required',
                    'cont_dept'     => 'required',
                ];
                $messages = [
                    'cont_company.required'  => __('administration.compname_req'),
                    'cont_location.required' => __('administration.location_name_req'),
                    'cont_unit.required'     => __('administration.unitname_req'),
                    'cont_dept.required'     => __('administration.department_name_req'),
                ];
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                // dd($validator->errors()->all());
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }
            // Store data
            $data = $this->hse_induction->store();
            $this->hse_employee->store($data);
            Session::flash('success', __('common.created_success_msg'));
            return redirect(admin_url('trng/hse/list'));
        } catch (\Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('trng/hse/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->tr_auto_id);
            $hseData = $this->hse_induction->find($id);
            $companyList  = $this->company->CompanyList();
            $empunitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $empdesList  = $this->emp_designation->select('id', 'designation')->where('designation_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];
            foreach ($empunitList as $row) {
                $unitOptions[$row->id] = $row->unit_name;
            }
            foreach ($empdesList as $row) {
                $desOptions[$row->id] = $row->designation;
            }
            $selectedEmpUnits = $hseData->tr_emp_unit_id
                ? explode(',', $hseData->tr_emp_unit_id)
                : [];
            $selectedEmpDesigs = $hseData->tr_emp_desig_id
                ? explode(',', $hseData->tr_emp_desig_id)
                : [];
            $selectedEmpIds = $hseData->tr_emp_ids
                ? explode(',', $hseData->tr_emp_ids)
                : [];
            $data = array(
                'companyList' => $companyList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'unit' => $unitOptions,
                'designation' => $desOptions,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'hseData' => $hseData,
                'selectedEmpUnits' => $selectedEmpUnits,
                'selectedEmpDesigs' => $selectedEmpDesigs,
                'selectedEmpIds' => $selectedEmpIds,
            );
            return view('trng.induction.edit', $data);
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
            if ($request->action_type != 0) {
                $rules = [
                    'cont_company'     => 'required',
                    'cont_location'    => 'required',
                    'cont_unit'        => 'required',
                    'cont_dept'        => 'required',
                    'tr_conducted_by'  => 'required',
                    'tr_venue_desc'    => 'required',
                    'tr_title'     => 'required',
                ];
                $messages = [
                    'cont_company.required'    => __('administration.compname_req'),
                    'cont_location.required'   => __('administration.location_name_req'),
                    'cont_unit.required'       => __('administration.unitname_req'),
                    'cont_dept.required'       => __('administration.department_name_req'),
                    'tr_conducted_by.required' => __('training.val_enter_faculty_name'),
                    'tr_venue_desc.required'   => __('training.val_enter_venue'),
                    'tr_title.required'        => __('training.val_enter_induction_title'),
                ];
            } else {
                $rules = [
                    'cont_company'  => 'required',
                    'cont_location' => 'required',
                    'cont_unit'     => 'required',
                    'cont_dept'     => 'required',
                ];
                $messages = [
                    'cont_company.required'  => __('administration.compname_req'),
                    'cont_location.required' => __('administration.location_name_req'),
                    'cont_unit.required'     => __('administration.unitname_req'),
                    'cont_dept.required'     => __('administration.department_name_req'),
                ];
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->hse_induction->updateEmployee($id);
            $this->hse_employee->updateDetails($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('trng/hse/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('trng/hse/list'));
        }
    }
    public function view(Request $request)
    {
        try {
            $id = decryptId($request->tr_auto_id);
            $hseData = $this->hse_induction->find($id);
            $companyList  = $this->company->CompanyList();
            $empunitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $empdesList  = $this->emp_designation->select('id', 'designation')->where('designation_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];
            foreach ($empunitList as $row) {
                $unitOptions[$row->id] = $row->unit_name;
            }
            foreach ($empdesList as $row) {
                $desOptions[$row->id] = $row->designation;
            }
            $selectedEmpUnits = $hseData->tr_emp_unit_id
                ? explode(',', $hseData->tr_emp_unit_id)
                : [];
            $selectedEmpDesigs = $hseData->tr_emp_desig_id
                ? explode(',', $hseData->tr_emp_desig_id)
                : [];
            $selectedEmpIds = $hseData->tr_emp_ids
                ? explode(',', $hseData->tr_emp_ids)
                : [];
            $viewUnits = $this->unit
                ->whereIn('id', $selectedEmpUnits)
                ->pluck('unit_name')
                ->toArray();
            $viewDesignations = $this->emp_designation
                ->whereIn('id', $selectedEmpDesigs)
                ->pluck('designation')
                ->toArray();
            $viewEmployees = $this->induction_employee
                ->whereIn('id', $selectedEmpIds)
                ->pluck('employee_name')
                ->toArray();
            $data = array(
                'companyList' => $companyList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'unit' => $unitOptions,
                'designation' => $desOptions,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'hseData' => $hseData,
                'viewUnits' => $viewUnits,
                'viewDesignations' => $viewDesignations,
                'viewEmployees' => $viewEmployees,
            );
            return view('trng/induction/view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Addattendence(Request $request)
    {
        try {
            $id = decryptId($request->tr_auto_id);
            $hseData = $this->hse_induction->find($id);
            $empindData = $this->hse_employee->getAttendenceData($id);
            $companyList  = $this->company->CompanyList();
            $user_id = Auth::id();
            $attendanceMethod = $hseData->img_attendance_submit_method ?? 1;
            $user = Auth::user();
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];
            $data = array(
                'companyList' => $companyList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'unit' => $unitOptions,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'hseData' => $hseData,
                'empindData' => $empindData,
                'attendanceMethod' => $attendanceMethod,
            );
            return view('trng/induction/attenceview', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function saveAttendence()
    {
        try {
            $request = request();
            $attendanceMethod = $request->attendance_method;
            if ($attendanceMethod == 1) {
                $this->hse_employee->saveSystemAttendance();
            } else {
                $this->hse_employee->saveManualAttendance();
            }
            return redirect(admin_url('trng/hse/list'))
                ->with('success', __('training.attendance_submitted'));
        } catch (\Exception $e) {
            dd($e);
            return redirect(admin_url('trng/hse/list'))
                ->with('error', __('training.attendance_submit_failed'));
        }
    }
    public function getempdetails(Request $request)
    {
        $designationIds = $request->designation;
        return (getinductionempdetails($designationIds));
    }
    public function Pdf(Request $request)
    {
        try {
            $id = decryptId($request->tr_auto_id);
            $hseData = $this->hse_induction->find($id);
            $companyList  = $this->company->CompanyList();
            $empunitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $empdesList  = $this->emp_designation->select('id', 'designation')->where('designation_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];
            foreach ($empunitList as $row) {
                $unitOptions[$row->id] = $row->unit_name;
            }
            foreach ($empdesList as $row) {
                $desOptions[$row->id] = $row->designation;
            }
            $selectedEmpUnits = $hseData->tr_emp_unit_id
                ? explode(',', $hseData->tr_emp_unit_id)
                : [];
            $selectedEmpDesigs = $hseData->tr_emp_desig_id
                ? explode(',', $hseData->tr_emp_desig_id)
                : [];
            $selectedEmpIds = $hseData->tr_emp_ids
                ? explode(',', $hseData->tr_emp_ids)
                : [];
            $viewUnits = $this->unit
                ->whereIn('id', $selectedEmpUnits)
                ->pluck('unit_name')
                ->toArray();
            $viewDesignations = $this->emp_designation
                ->whereIn('id', $selectedEmpDesigs)
                ->pluck('designation')
                ->toArray();
            $viewEmployees = $this->induction_employee
                ->whereIn('id', $selectedEmpIds)
                ->pluck('employee_name')
                ->toArray();
            $data = array(
                'companyList' => $companyList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'unit' => $unitOptions,
                'designation' => $desOptions,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'hseData' => $hseData,
                'viewUnits' => $viewUnits,
                'viewDesignations' => $viewDesignations,
                'viewEmployees' => $viewEmployees,
                'pagetitle' => __('training.pdf_hse_induction'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('trng.induction.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('training.pdf_hse_induction') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->hse_induction->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('training.swal_delete_success_text')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->hse_induction->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __('common.sno'),
                __('training.induction_id'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('common.start_date'),
                __('common.end_date'),
                __('training.reported_date_time_short'),
                __('common.status'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $trng_status_label = config('trng_status_label');
                $current_date = now()->toDateString();
                $start_date   = $data->tr_start_date;
                $end_date     = $data->tr_end_date;
                $stat = $data->tr_app_status;
                if ($stat == 0) {
                    $status = $trng_status_label[0]; // Drafted
                } elseif ($start_date && $start_date > $current_date) {
                    $status = $trng_status_label[1]; // Scheduled
                } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                    $status = $trng_status_label[4]; // In Progress
                } elseif ($end_date && $current_date > $end_date) {
                    $status = $trng_status_label[3]; // Completed
                } else {
                    $status = $trng_status_label[2]; // Irrelevant
                }
                $export = [];
                $export[] =  $i;
                $export[] =  $data->tr_uni_id;
                $export[] =  getCompanyname($data->tr_comp_id);
                $export[] =  getLocationname($data->tr_area_id);
                $export[] =  getUnitname($data->tr_unit_id);
                $export[] =  getDepartment($data->tr_dept_id);
                $export[] =  Displaydateformat($data->tr_start_date);
                $export[] =  Displaydateformat($data->tr_end_date);
                $export[] =  Displaydatetimeformat($data->tr_report_datetime);
                $export[] = strip_tags($status);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('training.pdf_hse_induction') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportPdf(Request $request)
    {
        try {
            $allData = $this->hse_induction->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __('common.sno'),
                __('training.induction_id'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('common.start_date'),
                __('common.end_date'),
                __('training.reported_date_time_short'),
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.pdf_hse_induction'),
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
            $view = view('trng.induction.import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('training.pdf_hse_induction') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function assignview(Request $request, $id)
    {
        if ($request->ajax()) {
            try {
                $did = decryptId($id);
                $data = $this->hse_employee->assignee_list($did);
                return Datatables::of($data['data'])
                    ->addIndexColumn()
                    ->addColumn('created_at', function ($row) {
                        return Displaydateformat($row->created_at);
                    })
                    ->addColumn('attendence_status', function ($row) {
                        $attendance_method = $row->img_attendance_submit_method;
                        $attendance_status = $row->tr_attendence_status;
                        if ($attendance_method == 1) {
                            return ($attendance_status == 1) ? __('training.present') : __('training.absent');
                        }
                        return __('training.pending');
                    })
                    ->addColumn('status', function ($row) {
                        $employee_status_drop = config('employee_status_drop');
                        return $employee_status_drop[$row->main_status] ?? '-';
                    })
                    ->addColumn('action', function ($row) {
                        $btn = '';
                        $tr_attendence_status = $row->tr_attendence_status;
                        $attendance_method   = $row->img_attendance_submit_method;
                        $assessment_method   = $row->img_assessment_submit_method;
                        $as_file_path        = $row->as_file_path;
                        $main_id  = encryptId($row->tr_auto_id);
                        $fk_employee_id     = encryptId($row->fk_employee_id);
                        $emp_ind_id = encryptId($row->id);
                        $url = admin_url('trng/login/training/' . $fk_employee_id . '/' . $main_id);
                        if (empty($assessment_method)) {
                            $btn .= ' <a href="javascript:void(0);"
                                    class="copy-link"
                                    title="' . __('training.swal_copied_title') . '"
                                    data-url="' . $url . '">
                                    <i class="fas fa-copy text-info"></i>
                                </a>';
                            $btn .= '<a href="javascript:void(0);"
                            class="open-upload-modal"
                            data-employee="' . $row->fk_employee_id . '"
                            data-training="' . $row->tr_auto_id . '">
                            <i class="fas fa-clipboard-check text-info"></i>
                            </a>';
                        } elseif ($assessment_method == 1) {
                            $btn .= ' <a href="javascript:void(0);"
                                    class="copy-link"
                                    title="' . __('training.swal_copied_title') . '"
                                    data-url="' . $url . '">
                                    <i class="fas fa-copy text-info"></i>
                                </a>';
                        } elseif ($assessment_method == 2) {
                            $btn .= '<a href="javascript:void(0);"
                            class="open-upload-modal"
                            data-employee="' . $row->fk_employee_id . '"
                            data-training="' . $row->tr_auto_id . '">
                            <i class="fas fa-clipboard-check text-info"></i>
                            </a>';
                        }
                        if ($row->main_status == 3) {
                            $btn .= ' <a href="' . admin_url('trng/hse/assessment_pdf/' . $fk_employee_id . '/' . $main_id) . '"
                                title="' . __('training.pdf_assessment') . '">
                                <i class="fas fa-file-pdf text-info"></i>
                            </a>';
                        }
                        if (!empty($as_file_path)) {
                            $btn .= ' <a href="' . admin_url('trng/certificate/download/' . $fk_employee_id . '/' . $main_id) . '"
                                title="' . __('training.download_certificate') . '">
                                <i class="fas fa-certificate text-info"></i>
                            </a>';
                        }
                        return $btn;
                    })
                    ->rawColumns(['action', 'created_at', 'attendence_status', 'status'])
                    ->setFilteredRecords($data['total_records'])
                    ->setTotalRecords($data['total_records'])
                    ->skipPaging()
                    ->make(true);
                return $datatables;
            } catch (\Exception $e) {
                dd($e);
                return response()->json([
                    'error' => true,
                    'msg'   => $e->getMessage()
                ], 500);
            }
        }
        $companyList = $this->company->CompanyList();
        return view('trng.induction.uniquassign_list', [
            'tr_auto_id'  => $id,
            'companyList' => $companyList,
        ]);
    }
    public function addAssessmentImage($employee_id, $training_id)
    {
        try {
            $training_id = decryptId($training_id);
            $employee_id = decryptId($employee_id);
            $employeeData = $this->hse_employee->addAssessmentImage($employee_id, $training_id);
            return view('trng.induction.add_assessment_image', compact(
                'training_id',
                'employee_id',
                'employeeData'
            ));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function SaveAssessmentImgae(Request $request)
    {
        try {
            $request->validate([
                'training_id' => 'required',
                'employee_id' => 'required',
                'assessment_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);
            $employee = HseEmployee::where('fk_training_id', $request->training_id)
                ->where('fk_employee_id', $request->employee_id)
                ->first();
            $imageData = null;
            if ($request->hasFile('assessment_image')) {
                $file = $request->file('assessment_image');
                $fileExt  = $file->getClientOriginalExtension();
                $fileSize = $file->getSize();
                $fileType = $file->getClientMimeType();
                if ($employee && $employee->as_file_path) {
                    if (Storage::disk('public')->exists($employee->as_file_path)) {
                        Storage::disk('public')->delete($employee->as_file_path);
                    }
                }
                $fileName = Str::uuid() . '.' . $fileExt;
                $path = $file->storeAs('assessment_image', $fileName, 'public');
                $imageData = [
                    'filename'  => $fileName,
                    'filetype'  => $fileType,
                    'file_ext'  => $fileExt,
                    'file_size' => $fileSize,
                    'file_path' => $path,
                ];
            }
            (new HseEmployee())->SaveAssessmentImage(
                array_merge(
                    [
                        'training_id' => $request->training_id,
                        'employee_id' => $request->employee_id,
                    ],
                    $imageData ?? []
                )
            );
            return response()->json([
                'status'  => true,
                'message' => __('training.swal_img_upload_success'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => __('training.swal_img_upload_fail'),
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function AssessmentPdf($employee_id, $training_id)
    {
        try {
            $employee_id = decryptId($employee_id);
            $training_id = decryptId($training_id);
            $finalData = $this->induction_employee->AssessmentPdf($employee_id, $training_id);
            // dd($finalData);
            $data = [
                'testData'   => $finalData['testData'],
                'getdata' => $finalData['getdata'],
                'score'      => $finalData['score'],
                'pagetitle' => __('training.pdf_assessment'),
            ];
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('trng.induction.assessmentpdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('training.pdf_assessment') . ".pdf";
            $mpdf->Output($filename, 'I');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function Report(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->hse_induction->list($request);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('tr_start_datetime', function ($row) {
                            $startDate = $row->tr_start_date ? Displaydateformat($row->tr_start_date) : '';
                            $startTime = $row->tr_start_time ?? '';
                            return $startDate . ' & ' . $startTime;
                        })
                        ->addColumn('tr_end_datetime', function ($row) {
                            $endDate = $row->tr_end_date ? Displaydateformat($row->tr_end_date) : '';
                            $endTime = $row->tr_end_time ?? '';
                            return $endDate . ' & ' . $endTime;
                        })
                        ->addColumn('total_hours', function ($row) {
                            try {
                                if (
                                    empty($row->tr_start_date) || empty($row->tr_start_time) ||
                                    empty($row->tr_end_date)   || empty($row->tr_end_time)
                                ) {
                                    return '-';
                                }
                                // combine date + time
                                $startRaw = $row->tr_start_date . ' ' . $row->tr_start_time;
                                $endRaw   = $row->tr_end_date . ' ' . $row->tr_end_time;
                                // use Carbon for calculation
                                $start = \Carbon\Carbon::parse($startRaw);
                                $end   = \Carbon\Carbon::parse($endRaw);
                                if ($end->lt($start)) return '-';
                                // total minutes difference
                                $minutes = $start->diffInMinutes($end);
                                $hours = intdiv($minutes, 60);
                                $mins  = $minutes % 60;
                                return $hours . ' ' . __('training.pdf_hour') . ' ' . $mins . ' ' . __('training.pdf_minute');
                            } catch (\Exception $e) {
                                return '-';
                            }
                        })
                        ->addColumn('status', function ($row) {
                            $trng_status_label = config('trng_status_label');
                            $current_date = now()->toDateString();
                            $start_date   = $row->tr_start_date;
                            $end_date     = $row->tr_end_date;
                            $stat = $row->tr_app_status;
                            if ($stat == 0) {
                                $status = $trng_status_label[0]; // Drafted
                            } elseif ($start_date && $start_date > $current_date) {
                                $status = $trng_status_label[1]; // Scheduled
                            } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                                $status = $trng_status_label[4]; // In Progress
                            } elseif ($end_date && $current_date > $end_date) {
                                $status = $trng_status_label[3]; // Completed
                            } else {
                                $status = $trng_status_label[2]; // Irrelevant
                            }
                            return $status;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $stat = $row->tr_app_status;
                            $current_date = now()->toDateString();
                            $start_date   = $row->tr_start_date;
                            $end_date     = $row->tr_end_date;
                            if (CheckUserPermission('view') && $stat != 0) {
                                $btn .= ' <a href="' . admin_url('trng/hse/view/' . encryptId($row->tr_auto_id)) . '" class="" title="' . __('common.view') . '">
                                    <i class="fa-solid fa-eye"></i>
                                    </a>';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'tr_report_datetime', 'status', 'tr_start_datetime', 'tr_end_datetime', 'total_hours'])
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
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
        );
        return view('trng.induction.report', $data);
    }
    public function visitor_list(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = $this->hse_employee->induction_list();
                return Datatables::of($data['data'])
                    ->addIndexColumn()
                    ->addColumn('created_at', function ($row) {
                        return Displaydateformat($row->created_at);
                    })
                    ->addColumn('attendence_status', function ($row) {
                        $attendance_method = $row->img_attendance_submit_method;
                        $attendance_status = $row->tr_attendence_status;
                        if ($attendance_method == 1) {
                            return ($attendance_status == 1) ? __('training.present') : __('training.absent');
                        }
                        return __('training.pending');
                    })
                    ->addColumn('status', function ($row) {
                        $employee_status_drop = config('employee_status_drop');
                        return $employee_status_drop[$row->main_status] ?? '-';
                    })
                    ->rawColumns(['created_at', 'attendence_status', 'status'])
                    ->setFilteredRecords($data['total_records'])
                    ->setTotalRecords($data['total_records'])
                    ->skipPaging()
                    ->make(true);
                return $datatables;
            } catch (\Exception $e) {
                return response()->json([
                    'error' => true,
                    'msg'   => $e->getMessage()
                ], 500);
            }
        }
        $companyList = $this->company->CompanyList();
        return view('trng.induction.assignee_list', [
            'companyList' => $companyList,
        ]);
    }
    public function UniqueAssignee_ExportExcel(Request $request)
    {
        try {
            $id = decryptId($request->training_auto_id);
            $allData = $this->hse_employee->exportdata($id);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __('common.sno'),
                __('training.induction_id'),
                __('training.employee_name'),
                __('training.unit'),
                __('training.designation'),
                __('training.attendance'),
                __('common.status'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $attendance_method = $data->img_attendance_submit_method;
                $attendance_status = $data->tr_attendence_status;
                $employee_status_drop = config('employee_status_drop');
                $export = [];
                $export[] = $i;
                $export[] = $data->tr_uni_id;
                $export[] = $data->employee_name;
                $export[] = $data->unit_name;
                $export[] = $data->design_name;
                if ($attendance_method == 1) {
                    $export[] = ($attendance_status == 1) ? __('training.present') : __('training.absent');
                } else {
                    $export[] = __('training.pending');
                }
                $export[] = strip_tags($employee_status_drop[$data->main_status] ?? '-');
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('training.assignee_list') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
   public function UniqueAssignee_ExportPdf(Request $request)
    {
        $id = decryptId($request->training_auto_id);
        try {
            $allData = $this->hse_employee->exportdata($id);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __('common.sno'),
                __('training.induction_id'),
                __('training.employee_name'),
                __('training.unit'),
                __('training.designation'),
                __('training.attendance'),
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.pdf_assignee'),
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
            $view = view('trng.induction.assignee_unique_import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('training.assignee_list') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function Assignee_ExportExcel(Request $request)
    {
        try {
            $allData = $this->hse_employee->assignee_exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __('common.sno'),
                __('training.induction_id'),
                __('training.employee_name'),
                __('training.unit'),
                __('training.designation'),
                __('training.attendance'),
                __('common.status'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $attendance_method = $data->img_attendance_submit_method;
                $attendance_status = $data->tr_attendence_status;
                $employee_status_drop = config('employee_status_drop');
                $export = [];
                $export[] = $i;
                $export[] = $data->tr_uni_id;
                $export[] = $data->employee_name;
                $export[] = $data->unit_name;
                $export[] = $data->design_name;
                if ($attendance_method == 1) {
                    $export[] = ($attendance_status == 1) ? __('training.present') : __('training.absent');
                } else {
                    $export[] = __('training.pending');
                }
                $export[] = strip_tags($employee_status_drop[$data->main_status] ?? '-');
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('training.assignee_list') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Assignee_ExportPdf(Request $request)
    {
        try {
            $allData = $this->hse_employee->assignee_exportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __('common.sno'),
                __('training.induction_id'),
                __('training.employee_name'),
                __('training.unit'),
                __('training.designation'),
                __('training.attendance'),
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.pdf_assignee'),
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
            $view = view('trng.induction.assignee_import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('training.assignee_list') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function report_exportExcel(Request $request)
    {
        try {
            $allData = $this->hse_induction->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __('common.sno'),
                __('training.induction_id'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('training.start_date_time'),
                __('training.end_date_time'),
                __('training.total_hours'),
                __('common.status'),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $trng_status_label = config('trng_status_label');
                $current_date = now()->toDateString();
                $start_date   = $data->tr_start_date;
                $end_date     = $data->tr_end_date;
                $stat = $data->tr_app_status;
                if ($stat == 0) {
                    $status = $trng_status_label[0]; // Drafted
                } elseif ($start_date && $start_date > $current_date) {
                    $status = $trng_status_label[1]; // Scheduled
                } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                    $status = $trng_status_label[4]; // In Progress
                } elseif ($end_date && $current_date > $end_date) {
                    $status = $trng_status_label[3]; // Completed
                } else {
                    $status = $trng_status_label[2]; // Irrelevant
                }
                $export = [];
                $export[] = $i;
                $export[] = $data->tr_uni_id;
                $export[] = getCompanyname($data->tr_comp_id);
                $export[] = getLocationname($data->tr_area_id);
                $export[] = getUnitname($data->tr_unit_id);
                $export[] = getDepartment($data->tr_dept_id);
                // ✅ Start Date & Time
                $startDate = $data->tr_start_date ? Displaydateformat($data->tr_start_date) : '';
                $startTime = $data->tr_start_time ?? '';
                $export[] = $startDate . ' & ' . $startTime;
                // ✅ End Date & Time
                $endDate = $data->tr_end_date ? Displaydateformat($data->tr_end_date) : '';
                $endTime = $data->tr_end_time ?? '';
                $export[] = $endDate . ' & ' . $endTime;
                try {
                    if (
                        empty($data->tr_start_date) || empty($data->tr_start_time) ||
                        empty($data->tr_end_date)   || empty($data->tr_end_time)
                    ) {
                        $totalHours = '-';
                    } else {
                        $startRaw = $data->tr_start_date . ' ' . $data->tr_start_time;
                        $endRaw   = $data->tr_end_date . ' ' . $data->tr_end_time;
                        $start = \Carbon\Carbon::parse($startRaw);
                        $end   = \Carbon\Carbon::parse($endRaw);
                        if ($end->lt($start)) {
                            $totalHours = '-';
                        } else {
                            $minutes = $start->diffInMinutes($end);
                            $hours = intdiv($minutes, 60);
                            $mins  = $minutes % 60;
                            $totalHours = $hours . ' ' . __('training.pdf_hour') . ' ' . $mins . ' ' . __('training.pdf_minute');
                        }
                    }
                } catch (\Exception $e) {
                    $totalHours = '-';
                }
                $export[] = $totalHours;
                // ✅ Status
                $export[] = strip_tags($status);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('training.pdf_hse_report') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
     public function report_exportPdf(Request $request)
    {
        try {
            $allData = $this->hse_induction->exportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __('common.sno'),
                __('training.induction_id'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('training.start_date_time'),
                __('training.end_date_time'),
                __('training.total_hours'),
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.pdf_hse_report'),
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
            $view = view('trng.induction.report_import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('training.pdf_hse_report') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
}
