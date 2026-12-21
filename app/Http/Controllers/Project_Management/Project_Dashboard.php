<?php

namespace App\Http\Controllers\Project_Management;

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
use App\Models\Project_Management\Project_Model;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Project_Management\Project_Task_Model;

class Project_Dashboard extends Controller
{
    private $User;
    private $Employee;
    private $unit;
    private $pro_task;
    private $projects;
    private $location;
    private $company;

    public function __construct()
    {
        $this->User = new User();
        $this->Employee = new Employee();
        $this->unit = new Unit();
        $this->pro_task = new Project_Task_Model();
        $this->projects = new Project_Model();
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
                in_array(ROLE_DEPT_HEAD, getUserRoleId(Auth::id())) ||
                in_array(ROLE_REVIEWER, getUserRoleId(Auth::id())) ||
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
            return view('project_management.dashboard.dashboard', $data);
        }
    }

    public function ProjectDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');

            $ProjectStatus = $this->projects->getProjectCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );

            $TaskStatus = $this->pro_task->getTaskCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );

            return response()->json([
                'ProjectStatus' => $ProjectStatus,
                'TaskStatus'    => $TaskStatus
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
        }
    }
    public function ProjectMonthCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date      = $request->start_date;
            $end_date = $request->end_date;

            // Fetch DB data
            $rows = $this->projects->getProjectByMonth($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month'); // important

            $categories = [];
            $data = [];
            $months = [];

            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;

                $data[] = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }
            // dd($data);

            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' =>  __('project.project'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
        }
    }

    public function ProjectStatusCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date      = $request->start_date;
            $end_date = $request->end_date;

            $statusData = $this->projects->getProjectStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            // dd($statusData);

            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
        }
    }

    public function TaskMonthCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date      = $request->start_date;
            $end_date = $request->end_date;

            $rows = $this->pro_task
                ->getTaskByMonth($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month');

            $categories = [];
            $data = [];
            $months = [];

            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int)$rows[$m]->count : 0;
            }

            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => __('project.pro_task'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
        }
    }

    public function TaskStatusCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date      = $request->start_date;
            $end_date = $request->end_date;

            $statusData = $this->pro_task->getTaskStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);

            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json([
                'error' => __('common.something_went_wrong')
            ], 500);
        }
    }

    public function ProjectCalendar(Request $request)
    {
        try {
            $events = $this->projects->getProjectCalendarEvents(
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




    public function filter(Request $request)
    {
        $masterLink = [
            [
                'link' => 'project_management/project/list',
                'name' => 'Project Management',
                'count' => $this->getFilteredProjectCount('Monthly', $request),
                'icon' => 'bx bx-message-square-detail',
                'icon_color' => 'text-primary',
            ],
            [
                'link' => 'project_management/task/list',
                'name' => 'Task Count',
                'count' => $this->getFilteredTaskCount('Monthly', $request),
                'icon' => 'bx bx-message-square-detail',
                'icon_color' => 'text-primary',
            ],
        ];
        $incidentbyMonth = DB::table(PRO_TAS)
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as count'))
            ->where('status', '!=', 0)
            ->where(function ($q) use ($request) {
                if ($request->has('company') && $request->company) {
                    $q->where('task_com_id', decryptId($request->company));
                }
                if ($request->has('unit') && $request->unit) {
                    $q->where('task_loc_id', decryptId($request->unit));
                }
                if ($request->has('location') && $request->location) {
                    $q->where('task_spec_loc_id', decryptId($request->location));
                }
                if ($request->has('department') && $request->department) {
                    $q->where('task_dept_id', decryptId($request->department));
                }
            })
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $item->month_name = Carbon::create()->month($item->month)->format('F');
                return $item;
            });
        $inspStatusTaskCounts = DB::table(PRO_TAS)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                'task_status',
                DB::raw('COUNT(*) as count')
            )
            ->where('status', '!=', 0)
            ->when($request->has('company') && $request->company, function ($q) use ($request) {
                $q->where('task_com_id', decryptId($request->company));
            })
            ->when($request->has('unit') && $request->unit, function ($q) use ($request) {
                $q->where('task_loc_id', decryptId($request->unit));
            })
            ->when($request->has('location') && $request->location, function ($q) use ($request) {
                $q->where('task_spec_loc_id', decryptId($request->location));
            })
            ->when($request->has('department') && $request->department, function ($q) use ($request) {
                $q->where('task_dept_id', decryptId($request->department));
            })
            ->groupBy('month', 'task_status')
            ->get()
            ->map(function ($item) {
                $statuses = [
                    1 => 'Pending',
                    2 => 'Irrelevant',
                    3 => 'Approved & Closed',
                    4 => 'CA Pending',
                    5 => 'Waiting for Approval',
                    7 => 'Rejected',
                    8 => 'Overdue',
                    9 => 'Closed',
                ];
                return [
                    'month' => $item->month,
                    'status' => $statuses[$item->task_status] ?? 'Unknown',
                    'value' => (int) $item->count,
                ];
            });
        $IncidentByMonthAndStatus = DB::table(PROJECTS)
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as count'))
            ->where('status', '!=', 0)
            ->where('trash', '!=', 'YES')
            ->where(function ($q) use ($request) {
                if ($request->has('company') && $request->company) {
                    $q->where('company_id', decryptId($request->company));
                }
                if ($request->has('unit') && $request->unit) {
                    $q->where('plant_id', decryptId($request->unit));
                }
                if ($request->has('location') && $request->location) {
                    $q->where('location_id', decryptId($request->location));
                }
                if ($request->has('department') && $request->department) {
                    $q->where('department', decryptId($request->department));
                }
            })
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $item->month_name = Carbon::create()->month($item->month)->format('F');
                return $item;
            });
        $projects = DB::table(PROJECTS)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                'sdate',
                'edate',
                DB::raw('COUNT(*) as count')
            )
            ->where('status', '!=', 0)
            ->where('trash', '!=', 'YES')
            ->when($request->filled('company'), function ($q) use ($request) {
                $q->where('company_id', decryptId($request->company));
            })
            ->when($request->filled('unit'), function ($q) use ($request) {
                $q->where('plant_id', decryptId($request->unit));
            })
            ->when($request->filled('location'), function ($q) use ($request) {
                $q->where('location_id', decryptId($request->location));
            })
            ->when($request->filled('department'), function ($q) use ($request) {
                $q->where('department', decryptId($request->department));
            })
            ->groupBy('month', 'sdate', 'edate')
            ->get();
        $statuses = [
            'Scheduled' => 0,
            'In Progress' => 0,
            'Completed' => 0,
        ];
        $currentDate = now()->toDateString();
        foreach ($projects as $project) {
            $start = $project->sdate;
            $end = $project->edate;
            if ($start && $end) {
                if ($currentDate >= $start && $currentDate <= $end) {
                    $statuses['In Progress']++;
                } elseif ($start > $currentDate) {
                    $statuses['Scheduled']++;
                } elseif ($start < $currentDate && $end < $currentDate) {
                    $statuses['Completed']++;
                }
            } else {
                $statuses['Scheduled']++; // fallback
            }
        }

        $formattedStatuses = collect($statuses)->map(function ($count, $status) {
            return ['status' => $status, 'value' => $count];
        })->values();
        $filteredProjects = DB::table(PROJECTS)
            ->select('project_id', 'project_unique_id', 'sdate', 'edate', DB::raw('MONTH(created_at) as month'))
            ->where('status', '!=', 0)
            ->where('trash', '!=', 'YES')
            ->when($request->filled('company'), function ($q) use ($request) {
                $q->where('company_id', decryptId($request->company));
            })
            ->when($request->filled('unit'), function ($q) use ($request) {
                $q->where('plant_id', decryptId($request->unit));
            })
            ->when($request->filled('location'), function ($q) use ($request) {
                $q->where('location_id', decryptId($request->location));
            })
            ->when($request->filled('department'), function ($q) use ($request) {
                $q->where('department', decryptId($request->department));
            })
            ->get();

        $calendarEvents = $filteredProjects->map(function ($project) {
            return [
                'id' => encryptId($project->project_id),
                'title' => $project->project_unique_id,
                'start' => $project->sdate,
                'end' => $project->edate,
            ];
        });

        $statuses = [
            'Scheduled'   => 0,
            'In Progress' => 0,
            'Completed'   => 0,
        ];
        $currentDate = now()->toDateString();
        foreach ($filteredProjects as $project) {
            $start = $project->sdate;
            $end   = $project->edate;

            if ($start && $end) {
                if ($currentDate >= $start && $currentDate <= $end) {
                    $statuses['In Progress']++;
                } elseif ($start > $currentDate) {
                    $statuses['Scheduled']++;
                } elseif ($start < $currentDate && $end < $currentDate) {
                    $statuses['Completed']++;
                }
            } else {
                $statuses['Scheduled']++;
            }
        }
        $formattedStatuses = collect($statuses)->map(function ($count, $status) {
            return ['status' => $status, 'value' => $count];
        })->values();

        return response()->json([
            'incidentbyMonth' => $incidentbyMonth,
            'IncidentByMonthAndStatus' => $IncidentByMonthAndStatus,
            'inspStatusTaskCounts' => $inspStatusTaskCounts,
            'projectStsCounts' => $formattedStatuses,
            'masterLink' => $masterLink,
            'calendarEvents'         => $calendarEvents,

        ]);
    }

    function getFilteredProjectCount($type, $request = null)
    {
        switch ($type) {
            case 'Monthly':
                $query = Project_Model::where('status', '1');
                if ($request) {
                    if ($request->has('company') && $request->company) {
                        $query->where('company_id', decryptId($request->company));
                    }
                    if ($request->has('location') && $request->location) {
                        $query->where('location_id', decryptId($request->location));
                    }
                    if ($request->has('unit') && $request->unit) {
                        $query->where('plant_id', decryptId($request->unit));
                    }

                    if ($request->has('department') && $request->department) {
                        $query->where('department', decryptId($request->department));
                    }
                }
                $count = $query->count();
                break;
            default:
                $count = 0;
                break;
        }
        return $count;
    }

    function getFilteredTaskCount($type, $request = null)
    {
        switch ($type) {
            case 'Monthly':
                $query = Project_Task_Model::where('status', '1');

                if ($request) {
                    if ($request->has('company') && $request->company) {
                        $query->where('task_com_id', decryptId($request->company));
                    }
                    if ($request->has('location') && $request->location) {
                        $query->where('task_spec_loc_id', decryptId($request->location));
                    }
                    if ($request->has('unit') && $request->unit) {
                        $query->where('task_loc_id', decryptId($request->unit));
                    }

                    if ($request->has('department') && $request->department) {
                        $query->where('task_dept_id', decryptId($request->department));
                    }
                }

                $count = $query->count();
                break;

            default:
                $count = 0;
                break;
        }
        return $count;
    }
}
