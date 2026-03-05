<?php

namespace App\Http\Controllers\safety_meeting;
use Illuminate\Support\Facades\Session;
use DataTables;
use App\Models\Admin\Master\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Location;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Department;
use App\Models\safety_meeting\Meeting_Employee_Model;
use App\Models\safety_meeting\Meeting_Model;
use App\Models\safety_meeting\Meeting_Task_Model;
use App\Models\safety_meeting\Meeting_Event_Model;
use App\Models\safety_meeting\Task_Image_Model;
use App\Models\safety_meeting\Task_log_Model;
use App\Models\safety_meeting\Task_Status_Model;
use App\Models\safety_meeting\Meeting_Status_Model;
use App\Models\safety_meeting\Task_Ca_Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\Safety_Meeting\SafetyMeetingStoreAndUpdateEmail;
use App\Mail\Safety_Meeting\MeetingTaskAssEmail;
use App\Mail\Safety_Meeting\MeetingTaskCaEmail;
use App\Mail\Safety_Meeting\MeetingAppEmail;

use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Mail\Safety_Meeting\CronTaskEmail;

class Meeting_Controller extends Controller
{
    private $meeting;
    private $location;
    private $unit;
    private $department;
    private $employee;
    private $meet_employee;
    private $task_meeting;
    private $event_meeting;
    private $task_image;
    private $log_details;
    private $task_status;
    private $meet_status;
    private $company;
    private $task_ca_log;

    public function __construct()
    {
        $this->meeting = new Meeting_Model();
        $this->task_meeting = new Meeting_Task_Model();
        $this->event_meeting = new Meeting_Event_Model();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->location = new Location();
        $this->employee = new Employee();
        $this->meet_employee = new Meeting_Employee_Model();
        $this->task_image = new Task_Image_Model();
        $this->log_details = new Task_log_Model();
        $this->task_status = new Task_Status_Model();
        $this->meet_status = new Meeting_Status_Model();
        $this->company = new Company();
        $this->task_ca_log = new Task_Ca_Log();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $user = Auth::user();
                    $data = $this->meeting->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('sdate', function ($row) {
                            return Displaydateformat($row->sdate);
                        })
                        ->addColumn('edate', function ($row) {
                            return Displaydateformat($row->edate);
                        })
                        ->addColumn('action', function ($row) use ($user) {
                            $btn = '';
                            $currentDateandTime = now();
                            $theoryStart = $row->theorystartdttime;
                            $theoryEnd = $row->theoryenddttime;
                            $attendanceStatus = $row->attendance_status ?? null;
                            $empListArray = explode(',', $row->emplist);
                            $user = Auth::user();
                            $user_id = Auth::id();
                            $empId = $user->id;
                            $user_type = $user->role;
                            if (
                                CheckUserPermission('edit') && ($user_type == ROLE_SUPERADMIN || $user_type == ROLE_ADMIN)&&
                                !(($theoryStart < $currentDateandTime && $theoryEnd < $currentDateandTime) && $attendanceStatus === null)
                            ) {
                                $btn .= '<a href="' . admin_url('meeting/edit/' . encryptId($row->meeting_id)) . '?action=edit" title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i></a>';
                            }

                            // Re-assign Button
                            if (
                                $user_type == isAdmin() && ($user_type == ROLE_SUPERADMIN || $user_type == ROLE_ADMIN) &&
                                ($theoryStart < $currentDateandTime && $theoryEnd < $currentDateandTime) &&
                                $attendanceStatus === null
                            ) {
                                $btn .= '<a href="' . admin_url('meeting/edit/' . encryptId($row->meeting_id)) . '?action=reassign"  title="Re-assign"><i class="fa fa-exchange-alt"></i></a>';
                            }

                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('meeting/view/' . encryptId($row->meeting_id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }

                            if (
                                in_array($empId, $empListArray) &&
                                !(($theoryStart < $currentDateandTime && $theoryEnd < $currentDateandTime) && $attendanceStatus === null)
                            ) {
                                $btn .= ' <a href="' . admin_url('meeting/acknowledgeForm/' . encryptId($row->meeting_id)) . '" title="Acknowledge"><i class="fa-solid fa-check"></i></a>';
                            }
                            if (CheckUserPermission('pdf')) {
                                $btn .= '<a href="' . admin_url('meeting/pdf/' . encryptId($row->meeting_id)) . '" title="PDF"><i class="fas fa-file-pdf text-info"></i> ';
                            }

                            if (CheckUserPermission('delete') && ($user_type == ROLE_SUPERADMIN || $user_type == ROLE_ADMIN)){
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->meeting_id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }

                            if (
                               ($user_type == ROLE_SUPERADMIN || $user_type == ROLE_ADMIN) &&
                                $attendanceStatus != "1" &&
                                !(($theoryStart < $currentDateandTime && $theoryEnd < $currentDateandTime) && $attendanceStatus === null)
                            ) {
                                $btn .= ' <a href="' . admin_url('meeting/addAttendance/' . encryptId($row->meeting_id)) . '" title="Mark Attendance"><i class="fas fa-id-card"></i></a>';
                            }

                            if (
                               ($user_type == ROLE_SUPERADMIN || $user_type == ROLE_ADMIN) &&
                                !(($theoryStart < $currentDateandTime && $theoryEnd < $currentDateandTime) && $attendanceStatus === null)
                            ) {
                                $btn .= ' <a href="' . admin_url('meeting/assigntask/' . encryptId($row->meeting_id)) . '" title="Assign Task"><i class="fas fa-tasks"></i></a>';
                            }

                            return $btn;
                        })
                        ->addColumn('titileStat1', function ($row) {
                            date_default_timezone_set('Asia/Kolkata');
                            $currentDateandTime = date("Y-m-d H:i:s");
                            $TRA_TH_START_DATE_TIME = $row->theorystartdttime;
                            $TRA_TH_END_DATE_TIME = $row->theoryenddttime;
                            $attendance_status = $row->attendance_status ?? null;
                            if (($currentDateandTime >= $TRA_TH_START_DATE_TIME) && ($currentDateandTime <= $TRA_TH_END_DATE_TIME)) {
                                return '<label class="btn btn-xs btn-warning">In Progress</label>';
                            } else if ($TRA_TH_START_DATE_TIME > $currentDateandTime) {
                                return '<label class="btn btn-xs btn-warning">Scheduled</label>';
                            } else if ($TRA_TH_END_DATE_TIME < $currentDateandTime && $attendance_status == NULL) {
                                return '<label class="btn btn-xs btn-warning">Over Due</label>';
                            } else if ($TRA_TH_START_DATE_TIME < $currentDateandTime && $TRA_TH_END_DATE_TIME < $currentDateandTime && $attendance_status != NULL) {
                                return '<label class="btn btn-xs btn-success">Completed</label>';
                            }
                            return '';
                        })
                        ->rawColumns(['action', 'sdate', 'edate', 'titileStat1'])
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
            $user_id = Auth::id();
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $ListSatus  = $this->meet_status->select('status_id', 'status_text')->where('flag', '1')->get();
            $data = array(
                'user_id' => $user_id,
                'companyList' => $companyList,
                'unitList' => $unitList,
                'ListSatus' => $ListSatus,
                'company' => $request->get('company'),
                'unit' => $request->get('unit'),
                'location' => $request->get('location'),
                'department' => $request->get('department'),
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date'),
                'month' => $request->get('month'),
                'app_status' => $request->get('app_status'),
                'calendar_date' => $request->get('calendar_date'),
                'delete_url' => admin_url('meeting/delete'),
            );

            return view('safety_meeting.list', $data);
        }
    }

    public function Add_Meetig()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->designation_id;
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_type);
            $data = array(
                'companyList' => $companyList,
                'unitList' => $unitList,
                'username' => $username,
                'user' => $user,
                'user_id' => $user_id,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
            );
            return view('safety_meeting.add', $data);
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

 public function getMultEmp(Request $request)
    {
        $encryptedIds = $request->empIds;
        $result = getEmployees($encryptedIds);
        return response()->json([
            'result' => $result
        ]);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'cont_company' => 'required',
                'cont_unit' => 'required',
                'cont_location' => 'required',
                'cont_dept' => 'required',
                'meeting_title' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'start_time' => 'required',
                'end_time' => 'required',
            ];

            $messages = [
                'cont_company.required' => 'Company is required.',
                'cont_unit.required' => 'unit is required.',
                'cont_location.required' => 'location is required.',
                'cont_dept.required' => 'department is required.',
                'start_date.required' => 'Start date is required.',
                'end_date.required' => 'End date is required.',
                'start_time.required' => 'Start time is required.',
                'end_time.required' => 'End time is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $meeitng_data = $this->meeting->store();
                $employeeRows = $this->meet_employee->insert($meeitng_data['empdata']);

                $details = [
                        'meeting_id' => $meeitng_data['meetingdata']['meeting_id'],
                        'meeting_unique_id' => $meeitng_data['meetingdata']['meeting_unique_id'],
                        'reporter_id' => $meeitng_data['meetingdata']['reporter_id'],
                        'designation' => $meeitng_data['meetingdata']['designation'],
                        'created_date_time' => $meeitng_data['meetingdata']['created_date_time'],
                        'company_id' => $meeitng_data['meetingdata']['company_id'],
                        'plant_id' => $meeitng_data['meetingdata']['plant_id'],
                        'location_id' => $meeitng_data['meetingdata']['location_id'],
                        'department' => $meeitng_data['meetingdata']['department'],
                        'meeting_title' => $meeitng_data['meetingdata']['meeting_title'],
                        'sdate' => $meeitng_data['meetingdata']['sdate'],
                        'edate' => $meeitng_data['meetingdata']['edate'],
                        'meetingstarttime' => $meeitng_data['meetingdata']['meetingstarttime'],
                        'meetingendtime' => $meeitng_data['meetingdata']['meetingendtime'],
                        'department_group' => $meeitng_data['meetingdata']['department_group'],
                        'emplist' => $meeitng_data['meetingdata']['emplist'],
                        'UpdateorCreate' => 1,
                    ];
                $reporter = (array) $meeitng_data['meetingdata']['reporter_id'];
                $emplist  = is_array($meeitng_data['meetingdata']['emplist'])
                            ? $meeitng_data['meetingdata']['emplist']
                            : explode(',', $meeitng_data['meetingdata']['emplist']);

                $assignedUsers = array_unique(array_merge($reporter, $emplist));
                $officer_email = getUseremail($assignedUsers);
                Mail::to($officer_email)->queue(new SafetyMeetingStoreAndUpdateEmail($details));

                $notfid = $meeitng_data['meetingdata']['meeting_id'];
                $message = 'New Safety Meeting has been created';
                $img = url('public/assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 9,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => (getUsername($meeitng_data['meetingdata']['reporter_name'])) . ' has created a New Safety Meeting on ' . displaydateformat($meeitng_data['meetingdata']['created_at']) . ' and Reported Date & Time' . Displaydatetimeformat($meeitng_data['meetingdata']['created_date_time']),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('meeting/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', [$meeitng_data['meetingdata']['reporter_id'], $meeitng_data['meetingdata']['emplist']]),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('meeting/list'));
        } catch (Exception $ex) {
            // dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('meeting/list'));
        }
    }

    public function edit(Request $request, $meeting_id)
    {
        try {
            $action = $request->query('action');
            $id = decryptId($meeting_id);
            $MeetingData = $this->meeting->find($id);
            $selecteddepartment = $MeetingData->department;
            $selectedEmployee = explode(',', $MeetingData->emplist);
            $selectedDepartment = explode(',', $MeetingData->department_group);
            $decryptedDepartments = array_map('encryptId', $selectedDepartment);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $data = [
                'companyList' => $companyList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'MeetingData' => $MeetingData,
                'Designation' => $Designation,
                'selecteddepartment' => $selecteddepartment,
                'selectedEmployee' => $selectedEmployee,
                'decryptedDepartments' => $decryptedDepartments,
                'action' => $action,
            ];

            return view('safety_meeting.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

     public function update(Request $request)
    {
        try {
            $rules = [
                'cont_company' => 'required',
                'cont_unit' => 'required',
                'cont_location' => 'required',
                'cont_dept' => 'required',
                'meeting_title' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'start_time' => 'required',
                'end_time' => 'required',
            ];

            $messages = [
                'cont_company.required' => 'Company is required.',
                'cont_unit.required' => 'unit is required.',
                'cont_location.required' => 'location is required.',
                'cont_dept.required' => 'department is required.',
                'start_date.required' => 'Start date is required.',
                'end_date.required' => 'End date is required.',
                'start_time.required' => 'Start time is required.',
                'end_time.required' => 'End time is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $meeitng_data = $this->meeting->updates();
                $this->meet_employee->where('fk_meeting_id', $meeitng_data['meetingdata']->meeting_id)->delete();
                $this->meet_employee->insert($meeitng_data['empdata']);

                $notfid = $meeitng_data['meetingdata']['meeting_id'];
                $message = 'Safety Meeting has been updated';
                $img = url('public/assets/images/notifcation.png');
                $details = [
                        'meeting_id' => $meeitng_data['meetingdata']['meeting_id'],
                        'meeting_unique_id' => $meeitng_data['meetingdata']['meeting_unique_id'],
                        'reporter_id' => $meeitng_data['meetingdata']['reporter_id'],
                        'designation' => $meeitng_data['meetingdata']['designation'],
                        'created_date_time' => $meeitng_data['meetingdata']['created_date_time'],
                        'company_id' => $meeitng_data['meetingdata']['company_id'],
                        'plant_id' => $meeitng_data['meetingdata']['plant_id'],
                        'location_id' => $meeitng_data['meetingdata']['location_id'],
                        'department' => $meeitng_data['meetingdata']['department'],
                        'meeting_title' => $meeitng_data['meetingdata']['meeting_title'],
                        'sdate' => $meeitng_data['meetingdata']['sdate'],
                        'edate' => $meeitng_data['meetingdata']['edate'],
                        'meetingstarttime' => $meeitng_data['meetingdata']['meetingstarttime'],
                        'meetingendtime' => $meeitng_data['meetingdata']['meetingendtime'],
                        'department_group' => $meeitng_data['meetingdata']['department_group'],
                        'emplist' => $meeitng_data['meetingdata']['emplist'],
                        'UpdateorCreate' => 2,
                    ];
                $reporter = (array) $meeitng_data['meetingdata']['reporter_id'];
                $emplist  = is_array($meeitng_data['meetingdata']['emplist'])
                            ? $meeitng_data['meetingdata']['emplist']
                            : explode(',', $meeitng_data['meetingdata']['emplist']); // convert string to array if CSV

                $assignedUsers = array_unique(array_merge($reporter, $emplist));
                $officer_email = getUseremail($assignedUsers);
                Mail::to($officer_email)->queue(new SafetyMeetingStoreAndUpdateEmail($details));
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 9,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => (getUsername($meeitng_data['meetingdata']['reporter_name'])) . ' has updated a Safety Meeting on ' . displaydateformat($meeitng_data['meetingdata']['created_at']) . ' and Reported Date & Time' . Displaydatetimeformat($meeitng_data['meetingdata']['created_date_time']),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('meeting/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', [$meeitng_data['meetingdata']['reporter_id'], $meeitng_data['meetingdata']['emplist']]),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success', 'Your data has been updated successfully!');
                return redirect(admin_url('meeting/list'));
            } catch (Exception $ex) {
                report($ex);
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try again later!');
                return redirect(admin_url('meeting/list'));
            }
        } catch (Exception $ex) {
            // dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('meeting/list'));
        }
    }
    public function view(Request $request)
    {
        $id = decryptId($request->meeting_id);
        $MeetingData = $this->meeting->find($id);
        $attendanceData = $this->meet_employee->getAcknowldge_details($id);
        $data = [
            'MeetingData' => $MeetingData,
            'attendanceData' => $attendanceData,
        ];
        return view('safety_meeting.view', $data);
    }

    public function acknowldge(Request $request)
    {
        $id = decryptId($request->meeting_id);
        $empId = Auth::id();
        $MeetingData = $this->meeting->find($id);
        $selectedEmployee = explode(',', $MeetingData->emplist);
        $employeelist = $this->employee
            ->select('id', 'emp_name')
            ->where('status', 2)
            ->whereIn('id', $selectedEmployee)
            ->get();
        $acknowldegeData = $this->meet_employee->getAcknowldge_details($id);
        $data = [
            'employeelist'=> $employeelist,
            'empId'=>$empId,
            'MeetingData' => $MeetingData,
            'acknowldegeData' => $acknowldegeData,
        ];
        return view('safety_meeting.acknowldge', $data);
    }

    public function attendance(Request $request)
    {
        $id = decryptId($request->meeting_id);
        $MeetingData = $this->meeting->find($id);
        $attendanceData = $this->meet_employee->getAcknowldge_details($id);
        $selectedEmployee = explode(',', $MeetingData->emplist);
        $ATTENDANCE_OPTIONS = [
                'P' => 'Select Attendance',
                'Y' => 'Present',
                'N' => 'Absent',
        ];
        $employeelist = $this->employee->select('user_id', 'emp_name')->where('status', 2)->whereIn('id', $selectedEmployee)->get();
           $data = [
            'employeelist'=>$employeelist,
            'MeetingData' => $MeetingData,
            'attendanceData' => $attendanceData,
            'ATTENDANCE_OPTIONS' => $ATTENDANCE_OPTIONS,

        ];
        return view('safety_meeting.attendance', $data);
    }
    public function ack_store(Request $request)
    {
        try {
            $this->meet_employee->store();
            return response()->json([
                'status' => 'success',
                'message' => 'Acknowledgement has been updated successfully!',
            ]);
        } catch (Exception $ex) {
            report($ex);

            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong, please try again later!',
                'error' => $ex->getMessage()
            ], 500);
        }
    }

    public function att_store(Request $request)
    {
        try {
            $this->meeting->att_store();
            $this->meet_employee->att_store();
            Session::flash('success', 'Attendence has been Updated successfully!');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
        }
        return redirect(admin_url('meeting/list'));
    }

    public function pdf(Request $request)
    {
        try {
            $id = decryptId($request->meeting_id);
            $MeetingData = $this->meeting->find($id);
            $attendanceData = $this->meet_employee->getAcknowldge_details($id);
            $data = [
            'MeetingData' => $MeetingData,
            'attendanceData' => $attendanceData,
            'pagetitle' => 'Safety Meeting'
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
            $view = view('safety_meeting.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Safety Meeting .pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    public function getEmployee(Request $request)
    {
        $plantId = $request->companyId;
        $employeeList = $this->employee
            ->select('emp_id', 'emp_name')
            ->where('unit', decryptId($plantId))
            ->where('trash', 'NO')
            ->get();
        return response()->json($employeeList);
    }

    public function meeting_exportPdf(Request $request)
    {
        try {
            $allData = $this->meeting->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }

            $header = [
                'SL.No.',
                'Meeting ID',
                __('common.company_name'),
                __("common.unit_name"),
                __("common.loc_name"),
                __("common.dept_name"),
                'Meeting Title',
                'Start Date',
                'End Date',
                'Status',
            ];

            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Safety Meeting",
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
            $view = view('safety_meeting.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Safety Meeting.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }

    public function meeting_ExportExcel(Request $request)
    {
        try {
            $allData = $this->meeting->exportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }

            $header = [
                'SL.No.',
                'Meeting ID',
                __('common.company_name'),
                __("common.unit_name"),
                __("common.loc_name"),
                __("common.dept_name"),
                'Meeting Title',
                'Start Date',
                'End Date',
                'Status',
            ];
            $i = 1;
            foreach ($allData as $data) {
                $currentDateandTime = date("d-m-Y H:i:s");
                $TRA_TH_START_DATE_TIME = Displaydatetimeformat($data->theorystartdttime);
                $TRA_TH_END_DATE_TIME = Displaydatetimeformat($data->theoryenddttime);

                $attendance_status = $data->attendance_status ?? null;

                if (
                    $currentDateandTime >= $TRA_TH_START_DATE_TIME &&
                    $currentDateandTime <= $TRA_TH_END_DATE_TIME
                ) {
                    $titileStat1 = 'In Progress';
                } elseif ($TRA_TH_START_DATE_TIME > $currentDateandTime) {
                    $titileStat1 = 'Scheduled';
                } elseif ($TRA_TH_END_DATE_TIME < $currentDateandTime && $attendance_status === null) {
                    $titileStat1 = 'Over Due';
                } elseif (
                    $TRA_TH_START_DATE_TIME < $currentDateandTime &&
                    $TRA_TH_END_DATE_TIME < $currentDateandTime &&
                    $attendance_status !== null
                ) {
                    $titileStat1 = 'Completed';
                } else {
                    $titileStat1 = 'Unknown';
                }
                // dd($titileStat1);
                $export = [];
                $export[] =  $i;
                $export[] =  $data->meeting_unique_id;
                $export[] =  $data->company_name?: '-';
                $export[] =  $data->location_name ?: '-';
                $export[] =  $data->unit_name ?: '-';
                $export[] =  $data->department_name ?: '-';
                $export[] =  $data->meeting_title ?: '-';
                $export[] =  $data->sdate ? Displaydateformat($data->sdate) : '-';
                $export[] =  $data->edate ? Displaydateformat($data->edate) : '-';
                $export[] =  $titileStat1;
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Safety Meeting.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }

    public function meeting_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->meeting->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Safety Meeting deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    // task details
    public function assigntask(Request $request)
    {
        try {
            $id = decryptId($request->meeting_id);
            $MeetingData = $this->meeting->find($id);
            $attendanceData = $this->meet_employee->getAcknowldge_details($id);
            $allemployee = $this->employee->select('user_id', 'emp_name')->whereIn('user_id', explode(',', $MeetingData->emplist))->where('status', 2)->get();
            // dd($allemployee);
            $mom = $MeetingData->minutes_of_meeting;
            $taskData = $this->task_meeting->select('*')->where('status', '1')
                ->where('fk_meeting_id', $id)
                ->get();
            $eventData = $this->event_meeting->select('*')->where('status', '1')
                ->where('fk_meeting_id', $id)
                ->get();
            $data = [
                'MeetingData' => $MeetingData,
                'attendanceData' => $attendanceData,
                'allemployee' => $allemployee,
                'taskData' => $taskData,
                'eventData' => $eventData,
                'mom' => $mom,
            ];
            return view('safety_meeting.task', $data);
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }




    public function task_store(Request $request)
    {
        try {
            $task_data = $this->task_meeting->store();
            foreach ($task_data as $task) {
                    $task_find   = $this->task_meeting->find($task['task_id']);
                    $details = [
                        'task_id' => $task['task_id'],
                        'task_unique_id' => $task_find->task_unique_id,
                        'task_reporter_id' => $task['task_reporter_id'],
                        'task_reporter_desg_id' => $task['task_reporter_desg_id'],
                        'task_reporter_datetime' => $task['task_reporter_datetime'],
                        'company_id' => $task['task_comp_id'],
                        'plant_id' => $task['task_loc_id'],
                        'location_id' => $task['task_spec_loc_id'],
                        'department' => $task['task_dept_id'],
                        'task_title' => $task['task_title'],
                        'task_description' => $task['task_description'],
                        'target_date' => $task['target_date'],
                        'assigned_to' => $task['assigned_to'],
                    ];
                $reporter = (array) $task['task_reporter_id'];
                $emplist  = is_array($task['assigned_to'])
                            ? $task['assigned_to']
                            : explode(',', $task['assigned_to']);

                $assignedUsers = array_unique(array_merge($reporter, $emplist));
                $officer_email = getUseremail($assignedUsers);
                if (!is_array($officer_email)) {
                    $officer_email = explode(',', $officer_email);
                }
                $officer_email = array_unique(array_map('trim', $officer_email));
                Mail::to($officer_email)->queue(
                    new MeetingTaskAssEmail($details)
                );
                $notfid = $task['task_id'];
                $message = 'Activity of the CA has been assigned';
                $img = url('public/assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 9,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => getUsername($task['task_reporter_id']) . ' has been assigned CA to ' . getUsername($task['assigned_to']) . ' and Target Date to complete CA' .
                            Displaydatetimeformat($task['target_date']),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('meeting/task_view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', [$task['task_reporter_id'], $task['assigned_to']]),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
            }
            $this->event_meeting->store();
            $this->meeting->momUpdate();
            Session::flash('success', 'Your data has been created successfully!');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
        }
        return redirect(admin_url('meeting/list'));
    }


    public function task_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $user = Auth::user();
                    $data = $this->task_meeting->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('target_date', function ($row) {
                            return Displaydateformat($row->target_date);
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) use ($user) {
                            $btn = '';
                            $empListArray = explode(',', $row->emplist);
                            $user_id = Auth::id();
                             if (CheckUserPermission('view')) {
                                if ($row->task_status != 8) {
                                    $btn .= ' <a href="' . admin_url('meeting/task_view/' . encryptId($row->task_id)) . '" class="" title="View">
                                    <i class="fa-solid fa-eye"></i>
                                    </a>';
                                }
                            }
                            if ($row->task_status == 3) {
                                $btn .= '<a href="' . admin_url('meeting/task_pdf/' . encryptId($row->task_id)) . '" class=" " title="PDF"><i class="fas fa-file-pdf text-info"></i> ';
                            }
                             if (CheckUserPermission('delete') && ($user_id == ROLE_SUPERADMIN || $user_id == ROLE_ADMIN)){
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->task_id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            if (CheckUserPermission('view')) {
                                    if ($row->task_status == 8) {
                                        if (($user_id == ROLE_SUPERADMIN || $user_id == ROLE_ADMIN) || in_array($user_id, $empListArray)) {
                                            $btn .= '<a href="' . admin_url('meeting/task_view/' . encryptId($row->task_id)) . '" class=" " title="Reassign"><i class="fa fa-exchange-alt"></i>';
                                        }
                                    }
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'target_date', 'status_text'])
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
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $ListSatus  = $this->task_status->select('status_id', 'status_text')->get();
            $employeeList  = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
            $data = array(
                'companyList' => $companyList,
                'unitList' => $unitList,
                'ListSatus' => $ListSatus,
                'employeeList' => $employeeList,
                'company' => $request->get('company'),
                'unit' => $request->get('unit'),
                'location' => $request->get('location'),
                'department' => $request->get('department'),
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date'),
                'month' => $request->get('month'),
                'app_status' => $request->get('app_status'),
                'delete_url' => admin_url('meeting/task/delete'),
            );
        }

        return view('meeting_task.list', $data);
    }
   public function task_view(Request $request)
    {
        $id = decryptId($request->task_id);
        $atarPermission = PERMIS;
        $taskData = $this->task_meeting->find($id);
        $fk_meeting_id = $taskData->fk_meeting_id;
        $MeetingData = $this->meeting->find($fk_meeting_id);
        $attendanceData = $this->meet_employee->getAcknowldge_details($fk_meeting_id);
        $user_id = $taskData->task_reporter_id;
        $user_type = $taskData->task_reporter_desg_id;
        $actiontaken_log_data = $this->task_ca_log->CaActionget($id);
        $image = $this->task_image->imageget($id);
        $approval_log_data = $this->log_details->AppLogget($id);
        $user = Auth::user();
        $employeeId = Auth::id();;
        $Designation = getUserdesignation($user_type);
        $Designation = getUserdesignation($user_id);
        $taskEditData = $this->task_meeting->select('*')->where('status', '1')->where('task_id', $id)->get();
        $allemployee = $this->employee->select('user_id', 'emp_name')->where('status', 2)->get();
        $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
        $data = [
            'taskData' => $taskData,
            'taskEditData' => $taskEditData,
            'allemployee' => $allemployee,
            'actiontaken_log_data' => $actiontaken_log_data,
            'image' => $image,
            'approval_log_data' => $approval_log_data,
            'user_id' => $user_id,
            'user' => $user,
            'Designation' => $Designation,
            'employeeId' => $employeeId,
            'MeetingData' => $MeetingData,
            'attendanceData' => $attendanceData,
            'currentDateTime' => $currentDateTime,
            'atarPermission' => $atarPermission,
        ];

        return view('meeting_task.view', $data);
    }
  public function actionTaken(Request $request)
    {
        $id = $request->task_id;
        try {
            $data = $this->task_ca_log->CaActionSave($id);
            $this->task_meeting->actstatusupdate($id);
            $files = $request->file('useeafterfix');
            if (!empty($files)) {
                $destinationPath = storage_path('app/public/meeting_task');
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
                        $filePath = 'storage/meeting_task/' . $fileName;
                        $this->task_image->store_image((int) $request->task_id, (int) $data, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
                if (!$files) {
                    throw new Exception("No images uploaded.");
                }
            }
            $taskCaData = $this->task_meeting->find($id);
            $details = [
                        'task_id' => $taskCaData['task_id'],
                        'task_unique_id' => $taskCaData['task_unique_id'],
                        'task_reporter_id' => $taskCaData['task_reporter_id'],
                        'task_reporter_desg_id' => $taskCaData['task_reporter_desg_id'],
                        'task_reporter_datetime' => $taskCaData['task_reporter_datetime'],
                        'company_id' => $taskCaData['task_comp_id'],
                        'plant_id' => $taskCaData['task_loc_id'],
                        'location_id' => $taskCaData['task_spec_loc_id'],
                        'department' => $taskCaData['task_dept_id'],
                        'task_title' => $taskCaData['task_title'],
                        'task_description' => $taskCaData['task_description'],
                        'target_date' => $taskCaData['target_date'],
                        'assigned_to' => $taskCaData['assigned_to'],
            ];
            $plant_id= $taskCaData->task_loc_id;
            $plant_head_role=ROLE_PLANTHEAD;
            $plantheads = getPlantHead($plant_id, $plant_head_role);
            $ids = array_map(function ($item) {
                return $item->user_id;
            }, $plantheads);
            $notfid = $taskCaData['task_id'];
            $assigned_user = implode(',', $ids);
            $message = 'Waiting for Meeting Plant Head Approval, details are as follows :';
            $img = url('public/assets/images/notifcation.png');
            $assignedUsers = array_unique(array_merge($ids));
            $officer_email = getUseremail($assignedUsers);
            if (!is_array($officer_email)) {
                $officer_email = explode(',', $officer_email);
            }
            $officer_email = array_unique(array_map('trim', $officer_email));
            Mail::to($officer_email)->queue(
                new MeetingTaskCaEmail($details)
            );
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 9,
                'notification_message' => $message,
                'mobile_notification' => json_encode(array(
                    'title' => $message,
                    'message' => getUsername($taskCaData['task_reporter_id']) . ' has been assigned CA to ' . getEmpUsername($taskCaData['assigned_to']) . ' and Target Date to complete CA ' .
                        Displaydatetimeformat($taskCaData['target_date']) . ' Waiting for Plant Head Approval',
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('meeting/task_view/' . encryptId($notfid)),
                'assigned_user' => $assigned_user,
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            Session::flash('success', 'Your data has been Added successfully!');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
        }
        return redirect(admin_url('meeting/task_list'));
    }
  public function saveApproveDetails(Request $request)
    {
        $id = $request->task_id;
        try {
            $taskApproveData = $this->task_meeting->TaskAppRejStatus($id);
            $AppLog = $this->log_details->AppRejLog($id);
            $taskDatas = $this->task_meeting->find($id);
            $MeetingData = $this->meeting->find($taskDatas['fk_meeting_id']);
            $notfid = $id;
            if ($taskDatas['task_status'] == 3) {
                $message = 'CA Closed, details are as follows';
            } else {
                $message = 'CA rejected. Details are as follows:';
            }
            $img = url('public/assets/images/notifcation.png');
            $notificationMessage = getUsername($taskDatas['task_reporter_id']) . ' has ';
            if ($taskDatas['task_status'] == 3) {
                $notificationMessage .= 'Closed CA';
                $assigned_user = $taskDatas['assigned_to'] . ',' . $MeetingData['reporter_id'];
                $assigned_user_email = [
                    $taskDatas['assigned_to'],
                    $MeetingData['reporter_id']
                ];
            } else {
                $notificationMessage .= 'Rejected CA. Details are as follows:';
                $assigned_user = $taskDatas['assigned_to'];
                $assigned_user_email = [
                    $taskDatas['assigned_to']
                ];
            }
            $details = [
                        'task_id' => $taskDatas['task_id'],
                        'task_unique_id' => $taskDatas['task_unique_id'],
                        'task_reporter_id' => $taskDatas['task_reporter_id'],
                        'task_reporter_desg_id' => $taskDatas['task_reporter_desg_id'],
                        'task_reporter_datetime' => $taskDatas['task_reporter_datetime'],
                        'company_id' => $taskDatas['task_comp_id'],
                        'plant_id' => $taskDatas['task_loc_id'],
                        'location_id' => $taskDatas['task_spec_loc_id'],
                        'department' => $taskDatas['task_dept_id'],
                        'task_title' => $taskDatas['task_title'],
                        'task_description' => $taskDatas['task_description'],
                        'target_date' => $taskDatas['target_date'],
                        'assigned_to' => $taskDatas['assigned_to'],
                        'status' => $taskDatas['task_status'],
                        ];
            $assignedUsers = array_unique($assigned_user_email);
            $officer_email = getUseremail($assignedUsers);
            if (!is_array($officer_email)) {
                $officer_email = explode(',', $officer_email);
            }
            $officer_email = array_unique(array_map('trim', $officer_email));
            Mail::to($officer_email)->queue(
                new MeetingAppEmail($details)
            );
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 9,
                'notification_message' => $message,
                'mobile_notification' => json_encode([
                    'title' => $message,
                    'message' => $notificationMessage,
                    'icon' => $img,
                    'module' => 9,
                    'style' => 'font-size: 1rem;',
                ]),
                'web_link' => admin_url('meeting/task_view/' . encryptId($notfid)),
                'assigned_user' => $assigned_user,
                'created_by' => Auth::id(),
            ];
            notificationSave($notificationData);
            Session::flash('success', 'Your data has been created successfully!');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
        }
        return redirect(admin_url('meeting/task_list'));
    }
   public function saveReassignDetails(Request $request)
    {
        try {
            $task_data = $this->task_meeting->Reassignupdate();
            foreach ($task_data as $task) {
                $notfid = $task['task_id'];
                $message = 'Activity of the CA has been assigned';
                $img = url('public/assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 9,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => getUsername($task['task_reporter_id']) . ' has been assigned CA to ' . getUsername($task['assigned_to']) . ' and Target Date to complete CA' . Displaydatetimeformat($task['target_date']),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('meeting/task_view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', [$task['task_reporter_id'], $task['assigned_to']]),
                    'updated_by' => Auth::id(),
                );
                notificationSave($notificationData);
            }
            Session::flash('success', 'Your data has been updated successfully!');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
        }
        return redirect(admin_url('meeting/task_list'));
    }
    public function task_pdf(Request $request)
    {
        try {
        $id = decryptId($request->task_id);
        $taskData = $this->task_meeting->find($id);
        $fk_meeting_id = $taskData->fk_meeting_id;
        $MeetingData = $this->meeting->find($fk_meeting_id);
        $attendanceData = $this->meet_employee->getAcknowldge_details($fk_meeting_id);
        $actiontaken_log_data = $this->task_ca_log->CaActionget($id);
        $image = $this->task_image->imageget($id);
        $approval_log_data = $this->log_details->AppLogget($id);
            $data = [
                'taskData' => $taskData,
                'actiontaken_log_data' => $actiontaken_log_data,
                'image' => $image,
                'approval_log_data' => $approval_log_data,
                'MeetingData' => $MeetingData,
                'attendanceData' => $attendanceData,
                'pagetitle' => 'Task Details',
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
            $view = view('meeting_task.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Safety Meeting Task.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function task_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->task_meeting->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Task deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }


       public function task_exportPdf(Request $request)
    {
        try {
            $allData = $this->task_meeting->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                'S.No',
                'Task ID',
                'Meeting ID',
                __('common.company_name'),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                'Task Title',
                'Assigned Person',
                'Target Date',
                'Status',
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Safety Meeting Task",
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
            $view = view('meeting_task.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Task.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd(args: $ex);
            report($ex);
        }
    }

    public function task_ExportExcel(Request $request)
    {
        try {
            $allData = $this->task_meeting->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                'S.No',
                'Task ID',
                'Meeting ID',
                __('common.company_name'),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                'Task Title',
                'Assigned Person',
                'Target Date',
                'Status',

            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->task_unique_id;
                $export[] =  $data->unique_id;
                $export[] =  $data->company_name ?: '-';
                $export[] =  $data->location_name ?: '-';
                $export[] =  $data->unit_name ?: '-';
                $export[] =  $data->department_name ?: '-';
                $export[] =  $data->task_title ?: '-';
                $export[] =  $data->emp_name ?: '-';
                $export[] =  Displaydateformat($data->target_date) ?: ' -';
                $export[] = strip_tags($data->status_text) ?: ' -';
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Task.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function taskevent_delete(Request $request)
    {
        try {
            $id = $request->id;
            $this->event_meeting->deletee($id);
            return response()->json(['status' => 'success', 'msg' => 'Task deleted successfully'], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function taskdata_delete(Request $request)
    {
        try {
            $id = $request->id;
            $this->task_meeting->deletee($id);
            return response()->json(['status' => 'success', 'msg' => 'Task deleted successfully'], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

public function task_overdue_status_update()
{
    try {
        $currentDate = todayDbdate();
        $task_data = $this->task_meeting
            ->where('target_date', '<',  $currentDate)
            ->whereIn('task_status', [4, 7])
            ->where(function ($query) use ($currentDate) {
                $query->whereNull('cron_sent_data')
                      ->orWhere('cron_sent_data', '!=', $currentDate);
            })
            ->get();
        if (!$task_data->isEmpty()) {
            foreach ($task_data as $task) {
                $taskDetails = [
                    'task_id' => $task->task_id,
                    'task_unique_id' => $task->task_unique_id,
                    'fk_meeting_id' => $task->fk_meeting_id,
                    'task_comp_id' => $task->task_comp_id,
                    'task_spec_loc_id' => $task->task_spec_loc_id,
                    'task_loc_id' => $task->task_loc_id,
                    'task_dept_id' => $task->task_dept_id,
                    'task_reporter_id' => $task->task_reporter_id,
                    'target_date' => $task->target_date,
                    'assigned_to' => $task->assigned_to,
                ];
                $officer_email = getsingleUseremail($taskDetails['task_reporter_id']);
                // Send email
                Mail::to($officer_email)->queue(new CronTaskEmail($taskDetails));
                // Send notification
                $message = 'The task is overdue. Please update the target date.';
                $img = url('public/assets/images/notifcation.png');
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 9,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => 'An overdue task reported by ' . getUsername($task['task_reporter_id']) . ' was assigned to ' . getUsername($task['assigned_to']) . '. The previous target date was ' . Displaydatetimeformat($task['target_date']) . '. Please update the target date and reassign the employee.',
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    ]),
                    'web_link' => admin_url('meeting/task_view/' . encryptId($task->task_id)),
                    'assigned_user' => $task['task_reporter_id'],
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                $this->log_details->cronstore(
                    $taskDetails,
                    $officer_email,
                );
                $taskdataupdate = $this->task_meeting->cronststus($taskDetails);
            }
        }
        Session::flash('success', 'Overdue tasks processed successfully!');
    } catch (Exception $ex) {
        report($ex);
        Session::flash('error', 'Something went wrong. Please try again.');
    }
    return redirect(admin_url('meeting/list'));
}

}
