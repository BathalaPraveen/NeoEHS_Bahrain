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
use App\Mail\Admin\Observation\ObservationUpdateEmail;
use App\Models\Training_Management\HSEEmployee;
use App\Models\Training_Management\Master\Assessment;
use App\Models\Training_Management\Master\Feedback;
use App\Models\Training_Management\Master\InductionEmployee;
use App\Models\Training_Management\Training;
use App\Models\Training_Management\ToolEmployee;
use App\Models\Training_Management\ToolBox;
use App\Mail\ToolEmail;
class ToolController extends Controller
{
    private $company;
    private $location;
    private $unit;
    private $UserRole;
    private $Designation;
    private $induction_employee;
    private $visitor;
    private $visitor_details;
    private $tool;
    private $tool_employee;
    private $feedback_questions;
    private $emp_designation;
    private $employee;
    public function __construct()
    {
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->UserRole = new UserRole();
        $this->Designation = new Designation();
        $this->employee = new Employee();
        $this->tool = new ToolBox();
        $this->tool_employee = new ToolEmployee();
        $this->feedback_questions = new Feedback();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->tool->list($request);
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
                            $visitor_status = config('visitor_status');
                            $attendance = $row->img_attendance_submit_method;
                            $current_date = now()->toDateString();
                            $start_date   = $row->tr_start_date;
                            $end_date     = $row->tr_end_date;
                            $stat = $row->tr_app_status;
                            $is_edit = 1;
                            if ($stat == 0) {
                                $status = $visitor_status[0];
                            } elseif ($start_date > $current_date) {
                                $status = $visitor_status[1];
                            } elseif ($current_date >= $start_date && $current_date <= $end_date) {
                                $status = $visitor_status[4];
                            } elseif ($current_date > $end_date) {
                                $status = $visitor_status[3];
                                $is_edit = 0;
                            } else {
                                $status = $visitor_status[2];
                            }
                            return $status;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $visitor_status = config('visitor_status');
                            $attendance = $row->img_attendance_submit_method;
                            $current_date = now()->toDateString();
                            $start_date   = $row->tr_start_date;
                            $end_date     = $row->tr_end_date;
                            $stat = $row->tr_app_status;
                            $is_edit = 1;
                            if ($stat == 0) {
                                $status = $visitor_status[0];
                            } elseif ($start_date > $current_date) {
                                $status = $visitor_status[1];
                            } elseif ($current_date >= $start_date && $current_date <= $end_date) {
                                $status = $visitor_status[4];
                            } elseif ($current_date > $end_date) {
                                $status = $visitor_status[3];
                                $is_edit = 0;
                            } else {
                                $status = $visitor_status[2];
                            }
                            if (CheckUserPermission('view') && $stat != 0) {
                                $btn .= ' <a href="' . admin_url('trng/tool/view/' . encryptId($row->tr_auto_id)) . '" class="" title="' . __('common.view') . '">
                                    <i class="fa-solid fa-eye"></i>
                                    </a>';
                            }
                            if (CheckUserPermission('edit')  && ($is_edit == 1)) {
                                $btn .= '<a href="' . admin_url('trng/tool/edit/' . encryptId($row->tr_auto_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('export')) {
                                $btn .= ' <a href="' . admin_url('trng/tool/pdf/' . encryptId($row->tr_auto_id)) . '" class="" title="' . __('common.pdf') . '">
                                    <i class="fas fa-file-pdf text-info"></i>
                                    </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->tr_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            if ($stat != 0) {
                                $btn .= ' <a href="' . admin_url('trng/tool/assignview/' . encryptId($row->tr_auto_id)) . '" class="" title="' . __('training.assign_view') . '">
                                    <i class="fas fa-user text-info"></i>
                                    </a>';
                                $btn .= ' <a href="' . admin_url('trng/tool/otheremp/' . encryptId($row->tr_auto_id)) . '" class="" title="' . __('training.other_employee_assignview') . '">
                                    <i class="fas fa-users text-info"></i>
                                    </a>';;
                            }
                            if ($stat != 0 && $current_date >= $start_date) {
                                $btn .= ' <a href="' . admin_url('trng/tool/attendenceview/' . encryptId($row->tr_auto_id)) . '" class="" title="' . __('training.mark_attendance') . '">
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
            'delete_url' => admin_url('trng/tool/delete'),
        );
        return view('trng.tool.list', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->CompanyList();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $empList  = $this->employee->getEmployeesByRole();
            $empdesList  = $this->Designation->select('id', 'designation_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'unit' => $unitOptions,
                'empList' => $empList,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
            );
            return view('trng.tool.add', $data);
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
                    'tr_title'  => 'required',
                    'tr_venue_desc'    => 'required',
                    'tr_conducted_by'     => 'required',
                ];
                $messages = [
                    'cont_company.required'    => __('training.val_company_name_required'),
                    'cont_location.required'   => __('training.val_location_name_required'),
                    'cont_unit.required'       => __('training.val_unit_name_required'),
                    'cont_dept.required'       => __('training.val_department_name_required'),
                    'tr_title.required' =>      __('training.val_meeting_title_required'),
                    'tr_venue_desc.required'   => __('training.val_venue_required'),
                    'tr_conducted_by.required'    => __('training.val_faculty_name_required'),
                ];
            } else {
                $rules = [
                    'cont_company'  => 'required',
                    'cont_location' => 'required',
                    'cont_unit'     => 'required',
                    'cont_dept'     => 'required',
                ];
                $messages = [
                    'cont_company.required'  => __('training.val_company_name_required'),
                    'cont_location.required' => __('training.val_location_name_required'),
                    'cont_unit.required'     => __('training.val_unit_name_required'),
                    'cont_dept.required'     => __('training.val_department_name_required'),
                ];
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }
            $data = $this->tool->store();
            $this->tool_employee->store($data);
            $notfid = $data['tr_auto_id'];
            if ($request->action_type != 0) {
                $details = [
                    'tr_uni_id'            => $data->tr_uni_id,
                    'tr_reporter_id'       => $data->tr_reporter_id,
                    'tr_reporter_desg_id'  => $data->tr_reporter_desg_id,
                    'tr_report_datetime'   => $data->tr_report_datetime,
                    'tr_comp_id'           => $data->tr_comp_id,
                    'tr_area_id'           => $data->tr_area_id,
                    'tr_unit_id'           => $data->tr_unit_id,
                    'tr_dept_id'           => $data->tr_dept_id,
                    'created_at'           => $data->created_at,
                    'web_link'             => admin_url('trng/tool/view/' . encryptId($notfid)),
                ];
                $assignedUsers = [];
                $assignedUsers = [];
                if (!empty($request->employee) && is_array($request->employee)) {
                    foreach ($request->employee as $emp) {
                        if (!empty($emp)) {
                            $assignedUsers[] = decryptId($emp);
                        }
                    }
                    $assignedUsers = array_unique($assignedUsers);
                }
                if (!empty($assignedUsers)) {
                    $officer_email = getUseremail($assignedUsers);
                    Mail::to($officer_email)->queue(new ToolEmail($details));
                }
                if (!empty($assignedUsers)) {
                    $message = __('training.toolbox_updated_notification');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type'   => 1,
                        'module_type'         => 16,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title'   => $message,
                            'message' => getUsername($details['tr_reporter_id']) .
                                __('training.msg_has_created_training') . $data->tr_uni_id .
                                __('training.msg_on') . displaydateformat($details['created_at']) .
                                __('training.msg_and_reported_datetime') .
                                Displaydatetimeformat($details['tr_report_datetime']),
                            'icon'    => $img,
                            'module'  => 10,
                            'style'   => 'font-size: 1rem;'
                        ]),
                        'web_link'      => 'trng/tool/view/' . encryptId($notfid),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by'    => Auth::id(),
                    ];
                    notificationSave($notificationData);
                }
            }
            Session::flash('success', __('common.created_success_msg'));
            return redirect(admin_url('trng/tool/list'));
        } catch (\Exception $ex) {
            dd($ex);
            Session::flash('error', __('training.something_went_wrong_try_again'));
            return redirect(admin_url('trng/tool/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->tr_auto_id);
            $hseData = $this->tool->find($id);
            $companyList  = $this->company->CompanyList();
            $empList  = $this->employee->getEmployeesByRole();
            $internalEmployees = $this->tool_employee
                ->where([
                    'fk_tool_auto_id' => $id,
                    'employee_type'   => 1,
                    'status'    => 1
                ])
                ->get();
            $otherEmployees = $this->tool_employee
                ->where([
                    'fk_tool_auto_id' => $id,
                    'employee_type'   => 2,
                    'status'    => 1
                ])
                ->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];
            $data = array(
                'companyList' => $companyList,
                'internalEmployees' => $internalEmployees,
                'otherEmployees' => $otherEmployees,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'empList' => $empList,
                'unit' => $unitOptions,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'hseData' => $hseData,
            );
            return view('trng.tool.edit', $data);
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
                    'cont_company.required'    => __('training.val_company_name_required'),
                    'cont_location.required'   => __('training.val_location_name_required'),
                    'cont_unit.required'       => __('training.val_unit_name_required'),
                    'cont_dept.required'       => __('training.val_department_name_required'),
                    'tr_title.required' => __('training.val_meeting_required'),
                    'tr_venue_desc.required'   => __('training.val_venue_required'),
                    'tr_conducted_by.required'    => __('training.val_faculty_name_required'),
                ];
            } else {
                $rules = [
                    'cont_company'  => 'required',
                    'cont_location' => 'required',
                    'cont_unit'     => 'required',
                    'cont_dept'     => 'required',
                ];
                $messages = [
                    'cont_company.required'  => __('training.val_company_name_required'),
                    'cont_location.required' => __('training.val_location_name_required'),
                    'cont_unit.required'     => __('training.val_unit_name_required'),
                    'cont_dept.required'     => __('training.val_department_name_required'),
                ];
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->tool->updatetraining($id);
            $data = $this->tool->where('tr_auto_id', $id)->first();
            $this->tool_employee->updateTrainingEmployees($data);
            $notfid = $data['tr_auto_id'];
            if ($request->action_type != 0) {
                $details = [
                    'tr_uni_id'            => $data->tr_uni_id,
                    'tr_reporter_id'       => $data->tr_reporter_id,
                    'tr_reporter_desg_id'  => $data->tr_reporter_desg_id,
                    'tr_report_datetime'   => $data->tr_report_datetime,
                    'tr_comp_id'           => $data->tr_comp_id,
                    'tr_area_id'           => $data->tr_area_id,
                    'tr_unit_id'           => $data->tr_unit_id,
                    'tr_dept_id'           => $data->tr_dept_id,
                    'created_at'           => $data->created_at,
                    'web_link'             => admin_url('trng/tool/view/' . encryptId($notfid)),
                ];
                $assignedUsers = [];
                $assignedUsers = [];
                if (!empty($request->employee) && is_array($request->employee)) {
                    foreach ($request->employee as $emp) {
                        if (!empty($emp)) {
                            $assignedUsers[] = decryptId($emp);
                        }
                    }
                    $assignedUsers = array_unique($assignedUsers);
                }
                if (!empty($assignedUsers)) {
                    $officer_email = getUseremail($assignedUsers);
                    Mail::to($officer_email)->queue(new ToolEmail($details));
                }
                if (!empty($assignedUsers)) {
                    $message = __('training.toolbox_updated_notification');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type'   => 1,
                        'module_type'         => 16,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title'   => $message,
                            'message' => getUsername($details['tr_reporter_id']) .
                                __('training.msg_has_created_training') . $data->tr_uni_id .
                                __('training.msg_on') . displaydateformat($details['created_at']) .
                                __('training.msg_and_reported_datetime') .
                                Displaydatetimeformat($details['tr_report_datetime']),
                            'icon'    => $img,
                            'module'  => 10,
                            'style'   => 'font-size: 1rem;'
                        ]),
                        'web_link'      => 'trng/tool/view/' . encryptId($notfid),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by'    => Auth::id(),
                    ];
                    notificationSave($notificationData);
                }
            }
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('trng/tool/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('training.something_went_wrong_later'));
            return redirect(admin_url('trng/tool/list'));
        }
    }
    public function view(Request $request)
    {
        try {
            $id = decryptId($request->tr_auto_id);
            $hseData = $this->tool->find($id);
            $companyList  = $this->company->CompanyList();
            $empList  = $this->employee->getEmployeesByRole();
            $internalEmployees = $this->tool_employee
                ->where([
                    'fk_tool_auto_id' => $id,
                    'employee_type'   => 1,
                    'status'    => 1
                ])
                ->get();
            $otherEmployees = $this->tool_employee
                ->where([
                    'fk_tool_auto_id' => $id,
                    'employee_type'   => 2,
                    'status'    => 1
                ])
                ->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];
            $data = array(
                'companyList' => $companyList,
                'internalEmployees' => $internalEmployees,
                'otherEmployees' => $otherEmployees,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'empList' => $empList,
                'unit' => $unitOptions,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'hseData' => $hseData,
            );
            return view('trng/tool/view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $id = decryptId($request->tr_auto_id);
            $hseData = $this->tool->find($id);
            $companyList  = $this->company->CompanyList();
            $empList  = $this->employee->getEmployeesByRole();
            $internalEmployees = $this->tool_employee
                ->where([
                    'fk_tool_auto_id' => $id,
                    'employee_type'   => 1,
                    'status'    => 1
                ])
                ->get();
            $otherEmployees = $this->tool_employee
                ->where([
                    'fk_tool_auto_id' => $id,
                    'employee_type'   => 2,
                    'status'    => 1
                ])
                ->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];
            $data = array(
                'companyList' => $companyList,
                'internalEmployees' => $internalEmployees,
                'otherEmployees' => $otherEmployees,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'empList' => $empList,
                'unit' => $unitOptions,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'hseData' => $hseData,
                'pagetitle' => __('training.pdf_toolbox_title'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('trng.tool.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('training.toolbox_pdf_filename');
            $mpdf->Output($filename, 'I');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function Addattendence(Request $request)
    {
        try {
            $id = decryptId($request->tr_auto_id);
            $hseData = $this->tool->find($id);
            $emptrngData = $this->tool_employee->getAttendenceData($id);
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
                'empType1' => $emptrngData['type1'],
                'empType2' => $emptrngData['type2'],
                'attendanceMethod' => $attendanceMethod,
            );
            return view('trng/tool/attenceview', $data);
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
                $this->tool_employee->saveSystemAttendance();
            } else {
                $this->tool_employee->saveManualAttendance();
            }
            return redirect(admin_url('trng/tool/list'))
                ->with('success', __('training.attendance_submitted_success'));
        } catch (\Exception $e) {
            dd($e);
            return redirect(admin_url('trng/tool/list'))
                ->with('error', __('training.attendance_submit_failed_msg'));
        }
    }
    public function getempdetails(Request $request)
    {
        $employeeid = decryptId($request->employee);
        return (getEmployeedata($employeeid));
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->tool->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('training.toolbox_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->tool->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.induction_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.start_date"),
                __("common.end_date"),
                __('training.reported_date_time_short'),
                __('common.status')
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
            $writer = SimpleExcelWriter::streamDownload(__('training.toolbox_xlsx_filename'))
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
            $allData = $this->tool->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.induction_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.start_date"),
                __("common.end_date"),
                __('training.reported_date_time_short'),
                __('common.status')
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.toolbox_meeting_details_title'),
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
            $view = view('trng.tool.import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('training.toolbox_meeting_pdf_filename');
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
                $data = $this->tool_employee->assignee_list($did);
                return Datatables::of($data['data'])
                    ->addIndexColumn()
                    ->addColumn('created_at', function ($row) {
                        return Displaydateformat($row->created_at);
                    })
                    ->addColumn('signature_uploaded', function ($row) {
                        if ($row->signature_uploaded) {
                            $url = asset('storage/' . $row->signature_uploaded);
                            return '<a href="' . $url . '" target="_blank">' . __('training.view_signature') . '</a>';
                        }
                        return '-';
                    })
                    ->addColumn('attendence_status', function ($row) {
                        $attendance_method = $row->img_attendance_submit_method;
                        $attendance_status = $row->tr_attendence_status;
                        if ($attendance_method == 1) {
                            return ($attendance_status == 1) ? __('training.present') : __('training.absent');
                        }
                        return __('training.pending');
                    })
                    ->rawColumns(['attendence_status', 'signature_uploaded'])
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
        return view('trng.tool.uniquassign_list', [
            'tr_auto_id'  => $id,
            'companyList' => $companyList,
        ]);
    }
    public function UniqueAssignee_ExportExcel(Request $request)
    {
        try {
            $id = decryptId($request->training_auto_id);
            $allData = $this->tool_employee->uniqueassigneeexportdata($id);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.meeting_id'),
                __('common.emp_id'),
                __('common.emp_name'),
                __('training.signature_upload'),
                __('training.attendence_col'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $attendance_method = $data->img_attendance_submit_method;
                $attendance_status = $data->tr_attendence_status;
                $export = [];
                $export[] = $i;
                $export[] = $data->tr_uni_id;
                $export[] = $data->emp_id;
                $export[] = $data->emp_name;
                $export[] = !empty($data->signature_uploaded)
                    ? '=HYPERLINK("' . asset('storage/' . $data->signature_uploaded) . '", "' . __('training.view_image') . '")'
                    : '-';
                if ($attendance_method == 1) {
                    $export[] = ($attendance_status == 1) ? __('training.present') : __('training.absent');
                } else {
                    $export[] = __('training.pending');
                }
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('training.assignee_xlsx_filename'))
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
            $allData = $this->tool_employee->uniqueassigneeexportdata($id);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.meeting_id'),
                __('common.emp_id'),
                __('common.emp_name'),
                __('training.signature_upload'),
                __('training.attendence_col'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.toolbox_assignee_details_title'),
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
            $view = view('trng.tool.assignee_unique_import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('training.assignee_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function OtherAssignEmployeeList(Request $request, $id)
    {
        if ($request->ajax()) {
            try {
                $did = decryptId($id);
                $data = $this->tool_employee->otheremp_list($did);
                return Datatables::of($data['data'])
                    ->addIndexColumn()
                    ->addColumn('attendence_status', function ($row) {
                        $attendance_method = $row->img_attendance_submit_method;
                        $attendance_status = $row->tr_attendence_status;
                        if ($attendance_method == 1) {
                            return ($attendance_status == 1) ? __('training.present') : __('training.absent');
                        }
                        return __('training.pending');
                    })
                    ->rawColumns(['attendence_status',])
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
        return view('trng.tool.otheremp_list', [
            'tr_auto_id'  => $id,
            'companyList' => $companyList,
        ]);
    }
    public function OtherAssignee_ExportExcel(Request $request)
    {
        try {
            $id = decryptId($request->training_auto_id);
            $allData = $this->tool_employee->other_exportdata($id);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.meeting_id'),
                __('common.emp_name'),
                __('training.phone_number'),
                __('training.remarks'),
                __('training.attendence_col'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $attendance_method = $data->img_attendance_submit_method;
                $attendance_status = $data->tr_attendence_status;
                $export = [];
                $export[] = $i;
                $export[] = $data->tr_uni_id;
                $export[] = $data->other_employee_name;
                $export[] = $data->other_phone_number;
                $export[] = $data->other_remarks ? $data->other_remarks : "-";
                if ($attendance_method == 1) {
                    $export[] = ($attendance_status == 1) ? __('training.present') : __('training.absent');
                } else {
                    $export[] = __('training.pending');
                }
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('training.other_employee_details_xlsx'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
   public function OtherAssignee_ExportPdf(Request $request)
    {
        $id = decryptId($request->training_auto_id);
        try {
            $allData = $this->tool_employee->other_exportdata($id);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.meeting_id'),
                __('common.emp_name'),
                __('training.phone_number'),
                __('training.remarks'),
                __('training.attendence_col'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.toolbox_other_employee_details_title'),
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
            $view = view('trng.tool.assignee_other_import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('training.other_employee_details_pdf');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function AssignneList(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = $this->tool_employee->AssigneeList();
                return Datatables::of($data['data'])
                    ->addIndexColumn()
                    ->addColumn('created_at', function ($row) {
                        return Displaydateformat($row->created_at);
                    })
                    ->addColumn('signature_uploaded', function ($row) {
                        if ($row->signature_uploaded) {
                            $url = asset('storage/' . $row->signature_uploaded);
                            return '<a href="' . $url . '" target="_blank">' . __('training.view_signature') . '</a>';
                        }
                        return '-';
                    })
                    ->addColumn('attendence_status', function ($row) {
                        $attendance_method = $row->img_attendance_submit_method;
                        $attendance_status = $row->tr_attendence_status;
                        if ($attendance_method == 1) {
                            return ($attendance_status == 1) ? __('training.present') : __('training.absent');
                        }
                        return __('training.pending');
                    })
                    ->rawColumns(['signature_uploaded',  'attendence_status',])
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
        return view('trng.tool.assigneelist', [
            'companyList' => $companyList,
        ]);
    }
    public function Assignee_ExportExcel(Request $request)
    {
        try {
            $allData = $this->tool_employee->assigneeexportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.meeting_id'),
                __('common.emp_id'),
                __('common.emp_name'),
                __('training.signature_upload'),
                __('training.attendence_col'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $attendance_method = $data->img_attendance_submit_method;
                $attendance_status = $data->tr_attendence_status;
                $export = [];
                $export[] = $i;
                $export[] = $data->tr_uni_id;
                $export[] = $data->emp_id;
                $export[] = $data->emp_name;
                $export[] = !empty($data->signature_uploaded)
                    ? '=HYPERLINK("' . asset('storage/' . $data->signature_uploaded) . '", "' . __('training.view_image') . '")'
                    : '-';
                if ($attendance_method == 1) {
                    $export[] = ($attendance_status == 1) ? __('training.present') : __('training.absent');
                } else {
                    $export[] = __('training.pending');
                }
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('training.assignee_xlsx_filename'))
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
            $allData = $this->tool_employee->assigneeexportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.meeting_id'),
                __('common.emp_id'),
                __('common.emp_name'),
                __('training.signature_upload'),
                __('training.attendence_col'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.toolbox_assignee_details_title'),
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
            $view = view('trng.tool.assignee_import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('training.assignee_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
}
