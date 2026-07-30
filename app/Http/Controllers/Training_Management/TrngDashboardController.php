<?php
namespace App\Http\Controllers\Training_Management;
use Exception;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use Illuminate\Support\Facades\Crypt;
use App\Models\Admin\Master\Unit;
use App\Models\Training_Management\HSEInduction;
use App\Models\Training_Management\Visitor;
use App\Models\Training_Management\Training;
use App\Models\Training_Management\ToolBox;
use App\Models\Training_Management\HSEEmployee;
use App\Models\Training_Management\VisitorEmployee;
use App\Models\Training_Management\OtherEmployee;
use App\Models\Training_Management\ToolEmployee;
class TrngDashboardController extends Controller
{
    private $User;
    private $Employee;
    private $company;
    private $observation;
    private $location;
    private $unit;
    private $hse_induction;
    private $visitor;
    private $training;
    private $tool;
    private $hse_employee;
    private $visitor_details;
    private $trng_employee;
    private $tool_employee;
    public function __construct()
    {
        $this->User = new User();
        $this->Employee = new Employee();
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->hse_induction = new HSEInduction();
        $this->visitor = new Visitor();
        $this->training = new Training();
        $this->tool = new ToolBox();
        $this->hse_employee = new HSEEmployee();
        $this->visitor_details = new VisitorEmployee();
        $this->trng_employee = new OtherEmployee();
        $this->tool_employee = new ToolEmployee();
    }
    public function indexDashboard(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $data = [];
            if (
                in_array(ROLE_SUPERADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_ADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_NORMALUSER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_VERIFIER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_APPROVAL, getUserRoleId(Auth::id()))
            ) {
                $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
                $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
                $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
                $data = [
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                ];
            }
            return view('trng.dashboard.dashboard', $data);
        }
    }
    public function InductionDisplayCardDashboard(Request $request)
    {
        try {
            $company_id = $request->input('company_id');
            $location_id = $request->input('location_id');
            $unit_id = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $inductionCount = $this->hse_induction->getInductionCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            return response()->json(['inductionCount' => $inductionCount]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function VisitorDisplayCardDashboard(Request $request)
    {
        try {
            $company_id = $request->input('company_id');
            $location_id = $request->input('location_id');
            $unit_id = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $visitorCount = $this->visitor->getVisitorCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            return response()->json(['visitorCount' => $visitorCount]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function TrainingDisplayCardDashboard(Request $request)
    {
        try {
            $company_id = $request->input('company_id');
            $location_id = $request->input('location_id');
            $unit_id = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $trainingCount = $this->training->getTrainingCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            return response()->json(['trainingCount' => $trainingCount]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function ToolDisplayCardDashboard(Request $request)
    {
        try {
            $company_id = $request->input('company_id');
            $location_id = $request->input('location_id');
            $unit_id = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $toolCount = $this->tool->getToolCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            return response()->json(['toolCount' => $toolCount]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function HseAssigneeDisplayCardDashboard(Request $request)
    {
        try {
            $company_id = $request->input('company_id');
            $location_id = $request->input('location_id');
            $unit_id = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $AssigneeCount = $this->hse_employee->getHseAssigneeCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            return response()->json(['AssigneeCount' => $AssigneeCount]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function VisitorAssigneeDisplayCardDashboard(Request $request)
    {
        try {
            $company_id = $request->input('company_id');
            $location_id = $request->input('location_id');
            $unit_id = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $visitorAssigneeCount = $this->visitor_details->getVstAssigneeCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            return response()->json(['visitorAssigneeCount' => $visitorAssigneeCount]);
        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function TrainingAssigneeDisplayCardDashboard(Request $request)
    {
        try {
            $company_id = $request->input('company_id');
            $location_id = $request->input('location_id');
            $unit_id = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $trngAssigneeCount = $this->trng_employee->getTrngAssigneeCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            return response()->json(['trngAssigneeCount' => $trngAssigneeCount]);
        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function ToolAssigneeDisplayCardDashboard(Request $request)
    {
        try {
            $company_id = $request->input('company_id');
            $location_id = $request->input('location_id');
            $unit_id = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $toolAssigneeCount = $this->tool_employee->getToolAssigneeCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            return response()->json(['toolAssigneeCount' => $toolAssigneeCount]);
        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function inductionMonthCount(Request $request)
    {
        // dd($request);
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $end_date = $request->input('end_date');
            $rows = $this->hse_induction->induction_totalmonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month');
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
                        'name' => __('training.hse_induction'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function visitorMonthCount(Request $request)
    {
        // dd($request);
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->visitor->visitor_totalmonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month');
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
                        'name' => __('training.visitor_induction'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function trainingMonthCount(Request $request)
    {
        // dd($request);
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->training->training_totalmonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month');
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
                        'name' => __('training.hse_training'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function toolMonthCount(Request $request)
    {
        // dd($request);
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->tool->tool_totalmonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month');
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
                        'name' => __('training.toolbox_talk_meeting_label'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('training.swal_something_wrong')], 500);
        }
    }
    public function inductionStatusCount(Request $request)
    {
        try {
            $trng_status_label = config('trng_status_label');
            $rows = $this->hse_induction
                ->getInductionStatusCounts(
                    $request->company_id,
                    $request->location_id,
                    $request->unit_id,
                    $request->department_id,
                    $request->start_date,
                    $request->end_date
                );
            $current_date = now()->toDateString();
            $grouped = [];
            foreach ($rows as $row) {
                $start_date = $row->tr_start_date;
                $end_date   = $row->tr_end_date;
                $stat       = $row->tr_app_status;
                if ($stat == 0) {
                    $statusId = 0;
                } elseif ($start_date && $start_date > $current_date) {
                    $statusId = 1;
                } elseif (
                    $start_date && $end_date &&
                    $current_date >= $start_date &&
                    $current_date <= $end_date
                ) {
                    $statusId = 4;
                } elseif ($end_date && $current_date > $end_date) {
                    $statusId = 3;
                } else {
                    $statusId = 2;
                }
                if (!isset($grouped[$statusId])) {
                    $grouped[$statusId] = 1;
                } else {
                    $grouped[$statusId]++;
                }
            }
            $statusLabels = [
                0 => __('training.drafted'),
                1 => __('training.scheduled'),
                2 => __('training.irrelevant'),
                3 => __('training.completed'),
                4 => __('training.in_progress'),
                8 => __('training.overdue'),
            ];
            $labels = [];
            $series = [];
            $statusKeys = [];
            foreach ($grouped as $statusId => $count) {
                $labels[] = $statusLabels[$statusId] ?? __('training.unknown');
                $series[] = $count;
                $statusKeys[] = $statusId;
            }
            return response()->json([
                'labels' => $labels,
                'series' => $series,
                'statusKeys' => $statusKeys
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json([
                'error' => __('training.swal_something_wrong')
            ], 500);
        }
    }
    public function visitorStatusCount(Request $request)
    {
        try {
            $visitor_status = config('visitor_status');
            $rows = $this->visitor->getVisitorStatusCounts(
                $request->company_id,
                $request->location_id,
                $request->unit_id,
                $request->department_id,
                $request->start_date,
                $request->end_date
            );
            $current_date = now()->toDateString();
            $grouped = [];
            foreach ($rows as $row) {
                $start_date = $row->vst_start_date;
                $end_date   = $row->vst_end_date;
                $stat       = $row->vst_app_status;
                if ($stat == 0) {
                    $statusId = 0;
                } elseif ($start_date && $start_date > $current_date) {
                    $statusId = 1;
                } elseif (
                    $start_date && $end_date &&
                    $current_date >= $start_date &&
                    $current_date <= $end_date
                ) {
                    $statusId = 4;
                } elseif ($end_date && $current_date > $end_date) {
                    $statusId = 3;
                } else {
                    $statusId = 2;
                }
                if (!isset($grouped[$statusId])) {
                    $grouped[$statusId] = 1;
                } else {
                    $grouped[$statusId]++;
                }
            }
            $statusLabels = [
                0 => __('training.drafted'),
                1 => __('training.scheduled'),
                2 => __('training.irrelevant'),
                3 => __('training.completed'),
                4 => __('training.in_progress'),
            ];
            $labels = [];
            $series = [];
            $statusKeys = [];
            foreach ($grouped as $statusId => $count) {
                $labels[] = $statusLabels[$statusId] ?? __('training.unknown');
                $series[] = $count;
                $statusKeys[] = $statusId;
            }
            return response()->json([
                'labels' => $labels,
                'series' => $series,
                'statusKeys' => $statusKeys
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json([
                'error' => __('training.swal_something_wrong')
            ], 500);
        }
    }
    public function trainingStatusCount(Request $request)
    {
        try {
            $trng_status_label = config('trng_status_label');
            $rows = $this->training->getTrainingStatusCounts(
                $request->company_id,
                $request->location_id,
                $request->unit_id,
                $request->department_id,
                $request->start_date,
                $request->end_date
            );
            $current_date = now()->toDateString();
            $grouped = [];
            foreach ($rows as $row) {
                $start_date = $row->tr_start_date;
                $end_date   = $row->tr_end_date;
                $stat       = $row->tr_app_status;
                $attendance = $row->img_attendance_submit_method;
                if ($stat == 0) {
                    $statusId = 0;
                } elseif ($start_date > $current_date) {
                    $statusId = 1;
                } elseif ($current_date >= $start_date && $current_date <= $end_date) {
                    $statusId = 4;
                } elseif ($current_date > $end_date && empty($attendance)) {
                    $statusId = 8;
                } elseif ($current_date > $end_date && !empty($attendance)) {
                    $statusId = 3;
                } else {
                    $statusId = 2;
                }
                if (!isset($grouped[$statusId])) {
                    $grouped[$statusId] = 1;
                } else {
                    $grouped[$statusId]++;
                }
            }
            // ✅ Define status labels with translations (Direct method - Recommended)
            $statusLabels = [
                0 => __('training.drafted'),
                1 => __('training.scheduled'),
                2 => __('training.irrelevant'),
                3 => __('training.completed'),
                4 => __('training.in_progress'),
                8 => __('training.overdue'),
            ];
            $labels = [];
            $series = [];
            $statusKeys = [];
            foreach ($grouped as $statusId => $count) {
                // ✅ Use $statusLabels instead of $trng_status_label
                $labels[] = $statusLabels[$statusId] ?? __('training.unknown');
                $series[] = $count;
                $statusKeys[] = $statusId;
            }
            return response()->json([
                'labels' => $labels,
                'series' => $series,
                'statusKeys' => $statusKeys
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json([
                'error' => __('training.swal_something_wrong')
            ], 500);
        }
    }
    public function toolStatusCount(Request $request)
    {
        try {
            $visitor_status = config('visitor_status');
            $rows = $this->tool->getToolStatusCounts(
                $request->company_id,
                $request->location_id,
                $request->unit_id,
                $request->department_id,
                $request->start_date,
                $request->end_date
            );
            $current_date = now()->toDateString();
            $grouped = [];
            foreach ($rows as $row) {
                $start_date = $row->tr_start_date;
                $end_date   = $row->tr_end_date;
                $stat       = $row->tr_app_status;
                if ($stat == 0) {
                    $statusId = 0;
                } elseif ($start_date && $start_date > $current_date) {
                    $statusId = 1;
                } elseif (
                    $start_date && $end_date &&
                    $current_date >= $start_date &&
                    $current_date <= $end_date
                ) {
                    $statusId = 4;
                } elseif ($end_date && $current_date > $end_date) {
                    $statusId = 3;
                } else {
                    $statusId = 2;
                }
                if (!isset($grouped[$statusId])) {
                    $grouped[$statusId] = 1;
                } else {
                    $grouped[$statusId]++;
                }
            }
            $statusLabels = [
                0 => __('training.drafted'),
                1 => __('training.scheduled'),
                2 => __('training.irrelevant'),
                3 => __('training.completed'),
                4 => __('training.in_progress'),
                8 => __('training.overdue'),
            ];
            $labels = [];
            $series = [];
            $statusKeys = [];
            foreach ($grouped as $statusId => $count) {
                $labels[] = $statusLabels[$statusId] ?? __('training.unknown');
                $series[] = $count;
                $statusKeys[] = $statusId;
            }
            return response()->json([
                'labels' => $labels,
                'series' => $series,
                'statusKeys' => $statusKeys
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json([
                'error' => __('training.swal_something_wrong')
            ], 500);
        }
    }
    public function TrainingCalendar(Request $request)
    {
        try {
            $trainingevents = $this->training->getTrainingCalendarEvents(
                $request->company_id,
                $request->location_id,
                $request->unit_id,
                $request->department_id,
                $request->start_date,
                $request->end_date
            );
            $visitorevents = $this->visitor->getVisitorCalendarEvents(
                $request->company_id,
                $request->location_id,
                $request->unit_id,
                $request->department_id,
                $request->start_date,
                $request->end_date
            );
            $inductionevents = $this->hse_induction->getInductionCalendarEvents(
                $request->company_id,
                $request->location_id,
                $request->unit_id,
                $request->department_id,
                $request->start_date,
                $request->end_date
            );
            $toolboxevents = $this->tool->getToolCalendarEvents(
                $request->company_id,
                $request->location_id,
                $request->unit_id,
                $request->department_id,
                $request->start_date,
                $request->end_date
            );
            $events = collect()
                ->merge($trainingevents ?? [])
                ->merge($visitorevents ?? [])
                ->merge($inductionevents ?? [])
                ->merge($toolboxevents ?? [])
                ->values();
            return response()->json($events);
        } catch (\Exception $ex) {
            return response()->json([], 500);
        }
    }
}
