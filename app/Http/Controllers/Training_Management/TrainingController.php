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
use App\Models\Admin\Employee;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\TrainingEmail;
use App\Models\Training_Management\HSEEmployee;
use App\Models\Training_Management\Master\Feedback;
use App\Models\Training_Management\Master\InductionEmployee;
use App\Models\Training_Management\Training;
use App\Models\Training_Management\OtherEmployee;

class TrainingController extends Controller
{
    private $company;
    private $location;
    private $unit;
    private $UserRole;
    private $Designation;
    private $induction_employee;
    private $visitor;
    private $visitor_details;
    private $training;
    private $trng_employee;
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
        $this->training = new Training();
        $this->trng_employee = new OtherEmployee();
        $this->feedback_questions = new Feedback();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->training->list($request);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('tr_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->created_at);
                        })
                        ->addColumn('tr_start_date', function ($row) {
                            return Displaydateformat($row->tr_start_date);
                        })
                        ->addColumn('tr_end_date', function ($row) {
                            return Displaydateformat($row->tr_end_date);
                        })


                        ->addColumn('status', function ($row) {

                            $trng_status_label = config('trng_status_label');
                            $attendance = $row->img_attendance_submit_method;


                            $current_date = now()->toDateString();
                            $start_date   = $row->tr_start_date;
                            $end_date     = $row->tr_end_date;

                            $stat = $row->tr_app_status;

                            $is_edit = 1;

                            if ($stat == 0) {
                                $status = $trng_status_label[0];
                            } elseif ($start_date > $current_date) {
                                $status = $trng_status_label[1];
                            } elseif ($current_date >= $start_date && $current_date <= $end_date) {
                                $status = $trng_status_label[4];
                            } elseif ($current_date > $end_date && empty($attendance)) {
                                $status = $trng_status_label[8];
                            } elseif ($current_date > $end_date && !empty($attendance)) {
                                $status = $trng_status_label[3];
                                $is_edit = 0;
                            } else {
                                $status = $trng_status_label[2];
                            }

                            return $status;
                        })

                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $trng_status_label = config('trng_status_label');
                            $attendance = $row->img_attendance_submit_method;


                            $current_date = now()->toDateString();
                            $start_date   = $row->tr_start_date;
                            $end_date     = $row->tr_end_date;

                            $stat = $row->tr_app_status;

                            $is_edit = 1;

                            if ($stat == 0) {
                                $status = $trng_status_label[0];
                            } elseif ($start_date > $current_date) {
                                $status = $trng_status_label[1];
                            } elseif ($current_date >= $start_date && $current_date <= $end_date) {
                                $status = $trng_status_label[4];
                            } elseif ($current_date > $end_date && empty($attendance)) {
                                $status = $trng_status_label[8];
                            } elseif ($current_date > $end_date && !empty($attendance)) {
                                $status = $trng_status_label[3];
                                $is_edit = 0;
                            } else {
                                $status = $trng_status_label[2];
                            }


                            if (CheckUserPermission('view') && $stat != 0) {
                                $btn .= ' <a href="' . admin_url('trng/training/view/' . encryptId($row->tr_auto_id)) . '" class="" title="View">
                                    <i class="fa-solid fa-eye"></i>
                                    </a>';
                            }
                            if (CheckUserPermission('edit') && ($is_edit == 1)) {
                                $btn .= '<a href="' . admin_url('trng/training/edit/' . encryptId($row->tr_auto_id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->tr_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                        </a>';
                            }


                            if ($stat != 0) {
                                $btn .= ' <a href="' . admin_url('trng/training/assignview/' . encryptId($row->tr_auto_id)) . '" class="" title="assignview">
                                    <i class="fas fa-user text-info"></i>
                                    </a>';
                                $btn .= ' <a href="' . admin_url('trng/training/otheremp/' . encryptId($row->tr_auto_id)) . '" class="" title="otheremployee assignview">
                                    <i class="fas fa-users text-info"></i>
                                    </a>';
                                $btn .= ' <a href="' . admin_url('trng/training/pdf/' . encryptId($row->tr_auto_id)) . '" class="" title="PDF">
                                    <i class="fas fa-file-pdf text-info"></i>
                                    </a>';
                            }
                            if ($stat != 0 && $current_date >= $start_date) {
                                $btn .= ' <a href="' . admin_url('trng/training/attendenceview/' . encryptId($row->tr_auto_id)) . '" class="" title="Mark Attendance">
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
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $companyList  = $this->company->CompanyList();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();



        $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'employeeList' => $employeeList,
            'delete_url' => admin_url('trng/training/delete'),



        );
        return view('trng.training.list', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->CompanyList();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $empunitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $empdesList  = $this->Designation->select('id', 'designation_name')->where('status', '1')->get();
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
                $desOptions[$row->id] = $row->designation_name;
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

            return view('trng.training.add', $data);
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
                    'cont_company.required'    => 'Company Name is required.',
                    'cont_location.required'   => 'Location Name is required.',
                    'cont_unit.required'       => 'Unit Name is required.',
                    'cont_dept.required'       => 'Department Name is required.',
                    'tr_title.required' =>      'Training Title is required.',
                    'tr_venue_desc.required'   => 'Venue is required.',
                    'tr_conducted_by.required'    => 'Faculty Name is required.',
                ];
            } else {

                $rules = [
                    'cont_company'  => 'required',
                    'cont_location' => 'required',
                    'cont_unit'     => 'required',
                    'cont_dept'     => 'required',
                ];

                $messages = [
                    'cont_company.required'  => 'Company Name is required.',
                    'cont_location.required' => 'Location Name is required.',
                    'cont_unit.required'     => 'Unit Name is required.',
                    'cont_dept.required'     => 'Department Name is required.',
                ];
            }

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Store data
            $data = $this->training->store();
            $this->trng_employee->store($data);
            $notfid = $data['tr_auto_id'];
            // dd($notfid);    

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
                    'web_link'             => admin_url('trng/training/view/' . encryptId($notfid)),
                ];

                $assignedUsers = [];

                if (!empty($request->tr_emp_ids) && is_array($request->tr_emp_ids)) {
                    $assignedUsers = array_unique($request->tr_emp_ids);
                }

                if (!empty($assignedUsers)) {
                    $officer_email = getUseremail($assignedUsers);
                    Mail::to($officer_email)->queue(new TrainingEmail($details));
                }

                if (!empty($assignedUsers)) {

                    $message = 'New Training has been created';

                    $img = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type'   => 1,
                        'module_type'         => 18,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title'   => $message,
                            'message' => getUsername($details['tr_reporter_id']) .
                                ' has created Training ' . $data->tr_uni_id .
                                ' on ' . displaydateformat($details['created_at']) .
                                ' and Reported Date & Time ' .
                                Displaydatetimeformat($details['tr_report_datetime']),
                            'icon'    => $img,
                            'module'  => 10,
                            'style'   => 'font-size: 1rem;'
                        ]),
                        'web_link'      => 'trng/training/view/' . encryptId($notfid),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by'    => Auth::id(),
                    ];

                    notificationSave($notificationData);
                }
            }

            Session::flash('success', 'Your data has been created successfully!');
            return redirect(admin_url('trng/training/list'));
        } catch (\Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try again!');
            return redirect(admin_url('trng/training/list'));
        }
    }

    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->tr_auto_id);
            $hseData = $this->training->find($id);
            $companyList  = $this->company->CompanyList();
            $empunitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $empdesList  = $this->Designation->select('id', 'designation_name')->where('status', '1')->get();
            $otherList = $this->trng_employee
                ->select('*')
                ->where([
                    'fk_tr_main_auto_id' => $id,
                    'employee_type' => 2,
                    'tr_ev_status' => 1
                ])
                ->get();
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
                $desOptions[$row->id] = $row->designation_name;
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
                'otherList' => $otherList,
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
            return view('trng.training.edit', $data);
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
                    'cont_company.required'    => 'Company Name is required.',
                    'cont_location.required'   => 'Location Name is required.',
                    'cont_unit.required'       => 'Unit Name is required.',
                    'cont_dept.required'       => 'Department Name is required.',
                    'tr_conducted_by.required' => 'Faculty Name is required.',
                    'tr_venue_desc.required'   => 'Venue is required.',
                    'tr_title.required'    =>    'Title is required.',
                ];
            } else {

                $rules = [
                    'cont_company'  => 'required',
                    'cont_location' => 'required',
                    'cont_unit'     => 'required',
                    'cont_dept'     => 'required',
                ];

                $messages = [
                    'cont_company.required'  => 'Company Name is required.',
                    'cont_location.required' => 'Location Name is required.',
                    'cont_unit.required'     => 'Unit Name is required.',
                    'cont_dept.required'     => 'Department Name is required.',
                ];
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->training->updatetraining($id);


            $training = $this->training->where('tr_auto_id', $id)->first();
            $notfid = $training['tr_auto_id'];

            $this->trng_employee->updateTrainingEmployees($training);
            if ($request->action_type != 0) {

                $details = [
                    'tr_uni_id'            => $training->tr_uni_id,
                    'tr_reporter_id'       => $training->tr_reporter_id,
                    'tr_reporter_desg_id'  => $training->tr_reporter_desg_id,
                    'tr_report_datetime'   => $training->tr_report_datetime,
                    'tr_comp_id'           => $training->tr_comp_id,
                    'tr_area_id'           => $training->tr_area_id,
                    'tr_unit_id'           => $training->tr_unit_id,
                    'tr_dept_id'           => $training->tr_dept_id,
                    'created_at'           => $training->created_at,
                    'web_link'             => admin_url('trng/training/view/' . encryptId($notfid)),
                ];

                $assignedUsers = [];

                if (!empty($request->tr_emp_ids) && is_array($request->tr_emp_ids)) {
                    $assignedUsers = array_unique($request->tr_emp_ids);
                }

                if (!empty($assignedUsers)) {
                    $officer_email = getUseremail($assignedUsers);
                    Mail::to($officer_email)->queue(new TrainingEmail($details));
                }

                if (!empty($assignedUsers)) {

                    $message = 'New Training has been Updated';

                    $img = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type'   => 1,
                        'module_type'         => 18,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title'   => $message,
                            'message' => getUsername($details['tr_reporter_id']) .
                                ' has created Training ' . $training->tr_uni_id .
                                ' on ' . displaydateformat($details['created_at']) .
                                ' and Reported Date & Time ' .
                                Displaydatetimeformat($details['tr_report_datetime']),
                            'icon'    => $img,
                            'module'  => 10,
                            'style'   => 'font-size: 1rem;'
                        ]),
                        'web_link'      => 'trng/training/view/' . encryptId($notfid),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by'    => Auth::id(),
                    ];

                    notificationSave($notificationData);
                }
            }

            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('trng/training/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', 'Something went wrong. Please try again later.');
            return redirect(admin_url('trng/training/list'));
        }
    }
    public function view(Request $request)
    {
        try {
            $id = decryptId($request->tr_auto_id);
            $trData = $this->training->find($id);
            $companyList  = $this->company->CompanyList();
            $empunitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $empdesList  = $this->Designation->select('id', 'designation_name')->where('status', '1')->get();
            $otherList = $this->trng_employee
                ->select('*')
                ->where([
                    'fk_tr_main_auto_id' => $id,
                    'employee_type' => 2,
                    'tr_ev_status' => 1
                ])
                ->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];

            foreach ($empunitList as $row) {
                $unitOptions[$row->id] = $row->unit_name;
            }
            foreach ($empdesList as $row) {
                $desOptions[$row->id] = $row->designation_name;
            }

            $selectedEmpUnits = $trData->tr_emp_unit_id
                ? explode(',', $trData->tr_emp_unit_id)
                : [];

            $selectedEmpDesigs = $trData->tr_emp_desig_id
                ? explode(',', $trData->tr_emp_desig_id)
                : [];

            $selectedEmpIds = $trData->tr_emp_ids
                ? explode(',', $trData->tr_emp_ids)
                : [];


            $viewUnits = $this->unit
                ->whereIn('id', $selectedEmpUnits)
                ->pluck('unit_name')
                ->toArray();

            $viewDesignations = $this->Designation
                ->whereIn('id', $selectedEmpDesigs)
                ->pluck('designation_name')
                ->toArray();


            $viewEmployees = $this->employee
                ->whereIn('user_id', $selectedEmpIds)
                ->pluck('emp_name')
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
                'trData' => $trData,
                'viewUnits' => $viewUnits,
                'viewDesignations' => $viewDesignations,
                'viewEmployees' => $viewEmployees,
                'otherList' => $otherList,

            );
            return view('trng/training/view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

    public function Pdf(Request $request)
    {
        try {
            $id = decryptId($request->tr_auto_id);
            $trData = $this->training->find($id);
            $companyList  = $this->company->CompanyList();
            $empunitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $empdesList  = $this->Designation->select('id', 'designation_name')->where('status', '1')->get();
            $otherList = $this->trng_employee
                ->select('*')
                ->where([
                    'fk_tr_main_auto_id' => $id,
                    'employee_type' => 2,
                    'tr_ev_status' => 1
                ])
                ->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];

            foreach ($empunitList as $row) {
                $unitOptions[$row->id] = $row->unit_name;
            }
            foreach ($empdesList as $row) {
                $desOptions[$row->id] = $row->designation_name;
            }

            $selectedEmpUnits = $trData->tr_emp_unit_id
                ? explode(',', $trData->tr_emp_unit_id)
                : [];

            $selectedEmpDesigs = $trData->tr_emp_desig_id
                ? explode(',', $trData->tr_emp_desig_id)
                : [];

            $selectedEmpIds = $trData->tr_emp_ids
                ? explode(',', $trData->tr_emp_ids)
                : [];


            $viewUnits = $this->unit
                ->whereIn('id', $selectedEmpUnits)
                ->pluck('unit_name')
                ->toArray();

            $viewDesignations = $this->Designation
                ->whereIn('id', $selectedEmpDesigs)
                ->pluck('designation_name')
                ->toArray();

            $viewEmployees = $this->employee
                ->whereIn('user_id', $selectedEmpIds)
                ->pluck('emp_name')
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
                'trData' => $trData,
                'viewUnits' => $viewUnits,
                'viewDesignations' => $viewDesignations,
                'viewEmployees' => $viewEmployees,
                'otherList' => $otherList,
                'pagetitle' => 'HSE Training PDF',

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
            $view = view('trng.training.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "HSE Training.pdf";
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
            $hseData = $this->training->find($id);
            $emptrngData = $this->trng_employee->getAttendenceData($id);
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
            return view('trng/training/attenceview', $data);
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
                $this->trng_employee->saveSystemAttendance();
            } else {
                $this->trng_employee->saveManualAttendance();
            }

            return redirect(admin_url('trng/training/list'))
                ->with('success', 'Attendance Submitted Successfully');
        } catch (\Exception $e) {
            dd($e);
            return redirect(admin_url('trng/training/list'))
                ->with('error', 'Attendance cannot be Submitted');
        }
    }


    public function getempdetails(Request $request)
    {
        $designationIds = $request->designation;

        return (getdesiEmployee($designationIds));
    }


    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->training->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'HSE Training deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->training->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Induction ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.start_date"),
                __("common.end_date"),
                'Reported Date & Time',
                'Status'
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
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('HSE Induction.xlsx')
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
            $allData = $this->training->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Induction ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.start_date"),
                __("common.end_date"),
                'Reported Date & Time',
                'Status'
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "HSE Training Details",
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
            $view = view('trng.training.import_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "HSE Training.pdf";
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

                $data = $this->trng_employee->assignee_list($did);

                return Datatables::of($data['data'])
                    ->addIndexColumn()

                    ->addColumn('created_at', function ($row) {
                        return Displaydateformat($row->created_at);
                    })

                    ->addColumn('attendence_status', function ($row) {
                        $attendance_method = $row->img_attendance_submit_method;
                        $attendance_status = $row->tr_attendence_status;

                        if ($attendance_method == 1) {
                            return ($attendance_status == 1) ? 'Present' : 'Absent';
                        }

                        return 'Pending';
                    })


                    ->addColumn('action', function ($row) {

                        $btn = '';
                        $tr_attendence_status = $row->tr_attendence_status;
                        $attendance_method   = $row->img_attendance_submit_method;
                        $feedback_type = $row->feedback_type;
                        $employee_type = $row->employee_type;
                        $main_id  = encryptId($row->tr_auto_id);
                        $fk_tr_emp_id     = encryptId($row->fk_tr_emp_id);
                        $emp_trng_id = encryptId($row->tr_ev_auto_id);



                        if (empty($feedback_type)) {

                            $btn .= '<a href="' . admin_url('trng/training/add_feedback_image/' . $main_id . '/' . $emp_trng_id) . '" 
                                    title="Feedback Form">
                                    <i class="fas fa-comments text-info"></i>
                                </a>';

                            $btn .= '<a href="javascript:void(0);" 
                                    class="open-upload-modal" 
                                data-training="' . $main_id . '"
                                data-employee="' . $emp_trng_id . '">
                                    <i class="fas fa-image text-info"></i>
                                </a>';
                        } elseif ($feedback_type == 1) {

                            $btn .= '<a href="' . admin_url('trng/training/add_feedback_image/' . $main_id . '/' . $emp_trng_id) . '" 
                                    title="Feedback Form">
                                    <i class="fas fa-comments text-info"></i>
                                </a>';
                        } elseif ($feedback_type == 2) {
                            $btn .= '<a href="javascript:void(0);" 
                                    class="open-upload-modal" 
                                data-training="' . $main_id . '"
                                data-employee="' . $emp_trng_id . '">
                                    <i class="fas fa-image text-info"></i>
                                </a>';
                        }
                        $btn .= '<a href="javascript:void(0);"
                                    class="open-ass-modal"
                                    data-training="' . $main_id . '"
                                    data-employee="' . $emp_trng_id . '">
                                    <i class="fas fa-clipboard-check text-info"></i>
                                </a>';




                        //     if (!empty($as_file_path)) {
                        //         $btn .= ' <a href="' . admin_url('trng/certificate/download/' . $fk_employee_id . '/' . $main_id) . '" 
                        //             title="Certificate Download">
                        //             <i class="fas fa-certificate text-info"></i>
                        //         </a>';
                        //     }

                        return $btn;
                    })


                    ->rawColumns(['action', 'created_at', 'attendence_status', 'status'])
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

        return view('trng.training.uniquassign_list', [
            'tr_auto_id'  => $id,
            'companyList' => $companyList,
        ]);
    }

    public function UniqueAssignee_ExportExcel(Request $request)
    {
        try {
            $id = decryptId($request->training_auto_id);

            $allData = $this->trng_employee->exportdata($id);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Training ID',
                'Employee ID',
                'Employee Name',
                'Unit',
                'Designation',
                'Attendence',

            ];
            $i = 1;
            foreach ($allData as $data) {

                $attendance_method = $data->img_attendance_submit_method;
                $attendance_status = $data->tr_attendence_status;
                $employee_status_drop = config('employee_status_drop');
                $export = [];
                $export[] = $i;
                $export[] = $data->tr_uni_id;
                $export[] = $data->emp_id;
                $export[] = $data->emp_name;
                $export[] = $data->unit_name;
                $export[] = $data->design_name;
                if ($attendance_method == 1) {
                    $export[] = ($attendance_status == 1) ? 'Present' : 'Absent';
                } else {
                    $export[] = 'Pending';
                }

                $exportData[] = $export;
                $i++;
            }

            $writer = SimpleExcelWriter::streamDownload('HSE Training.xlsx')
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
            $allData = $this->trng_employee->exportdata($id);
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Training ID',
                'Employee ID',
                'Employee Name',
                'Unit',
                'Designation',
                'Attendence',

            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "HSE Employee Details",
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
            $view = view('trng.training.assignee_unique_import_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "HSE Training Employees.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }


    public function addAssessmentImage($training_id, $employee_id)
    {

        try {
            $training_id = decryptId($training_id);
            $employee_id = decryptId($employee_id);

            $employeeData = $this->trng_employee->addAssessmentImage($training_id, $employee_id);

            return view('trng.training.add_assessment_image', compact(
                'training_id',
                'employee_id',
                'employeeData'
            ));
        } catch (\Exception $ex) {
            report($ex);
            return response("Error loading modal", 500);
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

            $employee = OtherEmployee::where('fk_tr_main_auto_id', $request->training_id)
                ->where('tr_ev_auto_id', $request->employee_id)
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
                $path = $file->storeAs('hsetraining/assessment_image', $fileName, 'public');

                $imageData = [
                    'filename'  => $fileName,
                    'filetype'  => $fileType,
                    'file_ext'  => $fileExt,
                    'file_size' => $fileSize,
                    'file_path' => $path,
                ];
            }

            (new OtherEmployee())->SaveAssessmentImage(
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
                'message' => 'Assessment data saved successfully'
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status'  => false,
                'message' => 'Assessment data cannot be saved',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function addFeedbackImage($training_id, $employee_id)
    {
        try {
            $training_id = decryptId($training_id);
            $employee_id = decryptId($employee_id);
            $employeeData = $this->trng_employee->addFeedbackImage($training_id, $employee_id);
            return view('trng.training.add_feedback_image', compact(
                'training_id',
                'employee_id',
                'employeeData'
            ));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function SaveFeedbackImgae(Request $request)
    {
        try {

            $request->validate([
                'training_id'    => 'required',
                'employee_id'    => 'required',
                'feedback_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $training_id = $request->training_id;
            $employeeId = $request->employee_id;

            $employee = OtherEmployee::where('fk_tr_main_auto_id', $training_id)
                ->where('tr_ev_auto_id', $employeeId)
                ->first();

            $imageData = [];

            if ($request->hasFile('feedback_image')) {

                $file = $request->file('feedback_image');

                $fileExt  = $file->getClientOriginalExtension();
                $fileSize = $file->getSize();
                $fileType = $file->getClientMimeType();

                if ($employee && $employee->as_file_path) {
                    if (Storage::disk('public')->exists($employee->as_file_path)) {
                        Storage::disk('public')->delete($employee->as_file_path);
                    }
                }

                $fileName = Str::uuid() . '.' . $fileExt;
                $path = $file->storeAs('feedback_image', $fileName, 'public');

                $imageData = [
                    'filename'  => $fileName,
                    'filetype'  => $fileType,
                    'file_ext'  => $fileExt,
                    'file_size' => $fileSize,
                    'file_path' => $path,
                ];
            }

            (new OtherEmployee())->SaveFeedbackImage([
                'training_id' => $training_id,
                'employee_id' => $employeeId,
            ] + $imageData);

            return response()->json([
                'status'  => true,
                'message' => 'Feedback data saved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Feedback data cannot be saved',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function AddFeedback($training_id, $employee_id)
    {
        try {
            $training_id = decryptId($training_id);
            $emp_trng_id = decryptId($employee_id);
            $hseData = $this->training->find($training_id);
            $emptrngData = $this->trng_employee->find($emp_trng_id);
            $feedbackquestions  = $this->feedback_questions->select('id', 'question')->where('question_status', '1')->get();
            $feedbackformdata = DB::table('trng_feedback_form')
                ->where('status', '1')
                ->where('fk_tr_ev_id', $emp_trng_id)
                ->get();
            $feedbackMap = [];

            foreach ($feedbackformdata as $row) {
                $feedbackMap[$row->question_id] = $row->qual_check;
            }

            $user_id = Auth::id();
            $user = Auth::user();
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $unitOptions = [];
            $data = array(
                'feedbackMap' => $feedbackMap,
                'feedbackformdata' => $feedbackformdata,
                'feedbackquestions' => $feedbackquestions,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'unit' => $unitOptions,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'hseData' => $hseData,
                'emptrngData' => $emptrngData,


            );
            return view('trng/training/feedbackfrom', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

    public function saveFeedbackForm()
    {
        try {
            $request = request();

            DB::beginTransaction();

            $this->trng_employee->saveFeedback(
                $request->fk_tr_ev_id,
                $request->fk_tr_main_id,
                $request->feedback,
                $request->tr_overall_rating,
                $request->tr_learnings_desc,
                $request->other_comments,
                $request->performed_by
            );

            DB::commit();

            return redirect(admin_url('trng/training/list'))
                ->with('success', 'Feedback Submitted Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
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
            ];
            $property = [
                'tempDir' => 'public/pdf/temp/',
                'mode' => 'c',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('trng.induction.assessmentpdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "HSE Induction.pdf";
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

                                return $hours . ' hour(s) ' . $mins . ' minute(s)';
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
                                $btn .= ' <a href="' . admin_url('trng/hse/view/' . encryptId($row->tr_auto_id)) . '" class="" title="View">
                                    <i class="fa-solid fa-eye"></i>
                                    </a>';
                            }
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('trng/hse/edit/' . encryptId($row->tr_auto_id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete" data-id="' . encryptId($row->tr_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                        </a>';
                            }

                            $btn .= ' <a href="' . admin_url('trng/hse/pdf/' . encryptId($row->tr_auto_id)) . '" class="" title="PDF">
                                    <i class="fas fa-file-pdf text-info"></i>
                                    </a>';
                            if ($stat != 0) {
                                $btn .= ' <a href="' . admin_url('trng/hse/assignview/' . encryptId($row->tr_auto_id)) . '" class="" title="assignview">
                                    <i class="fas fa-user text-info"></i>
                                    </a>';
                            }
                            if ($stat != 0 && $current_date >= $start_date) {
                                $btn .= ' <a href="' . admin_url('trng/hse/attendenceview/' . encryptId($row->tr_auto_id)) . '" class="" title="Mark Attendance">
                                    <i class="fas fa-id-card text-info"></i>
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
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $companyList  = $this->company->CompanyList();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();



        $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'employeeList' => $employeeList,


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
                            return ($attendance_status == 1) ? 'Present' : 'Absent';
                        }

                        return 'Pending';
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
    public function OtherAssignEmployeeList(Request $request, $id)
    {
        if ($request->ajax()) {
            try {
                $did = decryptId($id);

                $data = $this->trng_employee->otheremp_list($did);

                return Datatables::of($data['data'])
                    ->addIndexColumn()


                    ->addColumn('attendence_status', function ($row) {
                        $attendance_method = $row->img_attendance_submit_method;
                        $attendance_status = $row->tr_attendence_status;

                        if ($attendance_method == 1) {
                            return ($attendance_status == 1) ? 'Present' : 'Absent';
                        }

                        return 'Pending';
                    })


                    ->addColumn('action', function ($row) {

                        $btn = '';
                        $tr_attendence_status = $row->tr_attendence_status;
                        $attendance_method   = $row->img_attendance_submit_method;
                        $feedback_type = $row->feedback_type;
                        $employee_type = $row->employee_type;
                        $main_id  = encryptId($row->tr_auto_id);
                        $fk_tr_emp_id     = encryptId($row->fk_tr_emp_id);
                        $emp_trng_id = encryptId($row->tr_ev_auto_id);



                        if (empty($feedback_type)) {

                            $btn .= '<a href="' . admin_url('trng/training/add_feedback_image/' . $main_id . '/' . $emp_trng_id) . '" 
                                    title="Feedback Form">
                                    <i class="fas fa-comments text-info"></i>
                                </a>';

                            $btn .= '<a href="javascript:void(0);" 
                                    class="open-upload-modal" 
                                data-training="' . $main_id . '"
                                data-employee="' . $emp_trng_id . '">
                                    <i class="fas fa-image text-info"></i>
                                </a>';
                        } elseif ($feedback_type == 1) {

                            $btn .= '<a href="' . admin_url('trng/training/add_feedback_image/' . $main_id . '/' . $emp_trng_id) . '" 
                                    title="Feedback Form">
                                    <i class="fas fa-comments text-info"></i>
                                </a>';
                        } elseif ($feedback_type == 2) {
                            $btn .= '<a href="javascript:void(0);" 
                                    class="open-upload-modal" 
                                data-training="' . $main_id . '"
                                data-employee="' . $emp_trng_id . '">
                                    <i class="fas fa-image text-info"></i>
                                </a>';
                        }
                        $btn .= '<a href="javascript:void(0);"
                                    class="open-ass-modal"
                                    data-training="' . $main_id . '"
                                    data-employee="' . $emp_trng_id . '">
                                    <i class="fas fa-clipboard-check text-info"></i>
                                </a>';




                        //     if (!empty($as_file_path)) {
                        //         $btn .= ' <a href="' . admin_url('trng/certificate/download/' . $fk_employee_id . '/' . $main_id) . '" 
                        //             title="Certificate Download">
                        //             <i class="fas fa-certificate text-info"></i>
                        //         </a>';
                        //     }

                        return $btn;
                    })


                    ->rawColumns(['action',  'attendence_status',])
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

        return view('trng.training.otheremp_list', [
            'tr_auto_id'  => $id,
            'companyList' => $companyList,
        ]);
    }

    public function OtherAssignee_ExportExcel(Request $request)
    {
        try {
            $id = decryptId($request->training_auto_id);

            $allData = $this->trng_employee->other_exportdata($id);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Training ID',
                'Employee Name',
                'Phone Number',
                'Remarks',
                'Attendence',
            ];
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
                    $export[] = ($attendance_status == 1) ? 'Present' : 'Absent';
                } else {
                    $export[] = 'Pending';
                }
                $exportData[] = $export;
                $i++;
            }

            $writer = SimpleExcelWriter::streamDownload('HSE Training Other Employee Details.xlsx')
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
            $allData = $this->trng_employee->other_exportdata($id);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Training ID',
                'Employee Name',
                'Phone Number',
                'Remarks',
                'Attendence',
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "HSE Training Other Employee Details",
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
            $view = view('trng.training.assignee_other_import_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "HSE Training Employees.pdf";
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

                $data = $this->trng_employee->AssigneeList();

                return Datatables::of($data['data'])
                    ->addIndexColumn()

                    ->addColumn('created_at', function ($row) {
                        return Displaydateformat($row->created_at);
                    })
                    ->addColumn('attendence_status', function ($row) {
                        $attendance_method = $row->img_attendance_submit_method;
                        $attendance_status = $row->tr_attendence_status;

                        if ($attendance_method == 1) {
                            return ($attendance_status == 1) ? 'Present' : 'Absent';
                        }

                        return 'Pending';
                    })

                    ->rawColumns(['created_at',  'attendence_status',])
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

        return view('trng.training.assigneelist', [
            'companyList' => $companyList,
        ]);
    }

    public function Assignee_ExportExcel(Request $request)
    {
        try {

            $allData = $this->trng_employee->Assigneeexportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Training ID',
                'Employee ID',
                'Employee Name',
                'Unit',
                'Designation',
                'Attendence',

            ];
            $i = 1;
            foreach ($allData as $data) {

                $attendance_method = $data->img_attendance_submit_method;
                $attendance_status = $data->tr_attendence_status;
                $employee_status_drop = config('employee_status_drop');
                $export = [];
                $export[] = $i;
                $export[] = $data->tr_uni_id;
                $export[] = $data->emp_id;
                $export[] = $data->emp_name;
                $export[] = $data->unit_name;
                $export[] = $data->design_name;
                if ($attendance_method == 1) {
                    $export[] = ($attendance_status == 1) ? 'Present' : 'Absent';
                } else {
                    $export[] = 'Pending';
                }

                $exportData[] = $export;
                $i++;
            }

            $writer = SimpleExcelWriter::streamDownload('HSE Training.xlsx')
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
            $allData = $this->trng_employee->Assigneeexportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Training ID',
                'Employee ID',
                'Employee Name',
                'Unit',
                'Designation',
                'Attendence',

            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "HSE Employee Details",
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
            $view = view('trng.training.assignee_import_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "HSE Training Employees.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
}
