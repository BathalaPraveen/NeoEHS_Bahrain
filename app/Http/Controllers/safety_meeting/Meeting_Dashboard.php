<?php

namespace App\Http\Controllers\safety_meeting;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Master\Unit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Master\Location;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\safety_meeting\Meeting_Model;
use App\Models\safety_meeting\Meeting_Task_Model;

class Meeting_Dashboard extends Controller
{
    private $User;
    private $Employee;
    private $unit;
    private $task_meeting;
    private $meeting;
    private $location;
    private $company;
    public function __construct()
    {
        $this->User = new User();
        $this->Employee = new Employee();
        $this->unit = new Unit();
        $this->meeting = new Meeting_Model();
        $this->task_meeting = new Meeting_Task_Model();
        $this->company = new Company();
        $this->location = new Location();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $data = [];
            if (
                in_array(ROLE_SUPERADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_ADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_NORMALUSER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_SUPERVISOR, getUserRoleId(Auth::id())) ||
                in_array(ROLE_VERIFIER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_APPROVAL, getUserRoleId(Auth::id()))
            ) {
                $masterLink = [
                    [
                        'link' => 'meeting/list',
                        'name' => 'Safety Meeting',
                        'count' => gettotalCount('meeting'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'meeting/task_list',
                        'name' => 'Safety Meeting Task',
                        'count' => gettotalCount('meeting_task'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                ];
                $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
                $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
                $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
                $data = [
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                    'masterLink' => $masterLink,
                ];
            }
            return view('safety_meeting.dashboard', $data);
        }
    }
    public function MeetingDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $MeetingStatus = $this->meeting->getMeetingcount(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'MeetingStatus' => $MeetingStatus,
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
    public function TaskDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $TaskStatus = $this->task_meeting->getMeetingCard(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'TaskStatus' => $TaskStatus,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
    public function MeetingCalendar(Request $request)
    {
        try {
            $events = $this->meeting->getMeetingCalendarEvents(
                $request->company_id,
                $request->location_id,
                $request->unit_id,
                $request->department_id,
                $request->start_date,
                $request->end_date
            );
            return response()->json($events);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json([], 500);
        }
    }
    public function MeetingMonthCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->meeting->Meetingmonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month'); // important
            $categories = [];
            $data = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }
            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => 'Meeting',
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
    public function MeetingStatusCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $statusData = $this->meeting->taskStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
    public function TaskStatusCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $statusData = $this->task_meeting->taskStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
    public function TaskMonthCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->task_meeting->taskmonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month'); // important
            $categories = [];
            $data = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }
            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => 'Task',
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
}
