<?php

namespace App\Models\Project_Management;

use Exception;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project_Model extends Model
{
    use  HasFactory;
    protected $table = PROJECTS;
    public $incrementing = true;
    protected $primaryKey = 'project_id';
    protected $fillable = [
        'project_unique_id',
        'reporter_name',
        'reporter_id',
        'role_id',
        'designation',
        'position_id',
        'created_date_time',
        'company_id',
        'plant_id',
        'location_id',
        'department',
        'project_title',
        'project_description',
        'sdate',
        'edate',
        'department_groups',
        'team_members',
        'attendance_status',
        'status',
        'created_by',
        'updated_by',
        'trash',
    ];

    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();
        $user = Auth::user();
        date_default_timezone_set('Asia/Kolkata');
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;
        $userid = $user->id;
        $MeetingPermission = PERMIS;
        $query = DB::table(PROJECTS . ' as s')
            ->leftJoin(COMP, 's.company_id', '=', COMP . '.id')
            ->leftJoin(LOC, 's.location_id', '=', LOC . '.id')
            ->leftJoin(DEPT, 's.department', '=', DEPT . '.id')
            ->leftJoin(UNT, 's.plant_id', '=', UNT . '.id')
            ->leftJoin(PRO, 's.project_title', '=', PRO . '.id')
            ->where('s.status', '=', '1');

        $query->select(
            's.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name")
        );

        $userRoleIds = getUserRoleId($userid);
        if (
            !empty(array_intersect($userRoleIds, $MeetingPermission['view_supadmin'])) ||
            !empty(array_intersect($userRoleIds, $MeetingPermission['reviewer'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $MeetingPermission['verifier'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $MeetingPermission['approve'] ?? []))
        ) {
            $query->where('s.status', '1');
        } elseif (
            !empty(array_intersect($userRoleIds, $MeetingPermission['view_ad'])) ||
            !empty(array_intersect($userRoleIds, $MeetingPermission['dept_head'] ?? []))
        ) {
            $query->where('s.status', '1');
            $query->where('s.company_id', $user_clid);
        } else {
            $query->where('s.status', '1')
                ->where(function ($q) use ($userid) {
                    $q->whereRaw("FIND_IN_SET(?, s.team_members)", [$userid])
                        ->orWhere('s.created_by', $userid);
                });
        }

        if (!empty($request->cont_company)) {
            $query->where('s.company_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where('s.plant_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where('s.location_id', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where('s.department', decryptId($request->cont_dept));
        }
        if ($request->statuslist == '2') {
            $currentDate = date("Y-m-d");
            $query->where('s.sdate', '<=', $currentDate)
                ->where('s.edate', '>=', $currentDate);
        } elseif ($request->statuslist == '1') {
            $currentDate = date("Y-m-d");
            $query->where('s.sdate', '>', $currentDate);
        } elseif ($request->statuslist == '3') {
            $currentDate = date("Y-m-d");
            $query->where('s.sdate', '<', $currentDate)
                ->where('s.edate', '<', $currentDate);
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('s.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('s.created_at', '<=', $endDate);
        }
        $search = $request->input('search.value');
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('s.project_unique_id', 'like', "%{$search}%")
                    ->orWhere(COMP . '.company_name', 'like', "%{$search}%")
                    ->orWhere(LOC . '.location_name', 'like', "%{$search}%")
                    ->orWhere(UNT . '.unit_name', 'like', "%{$search}%")
                    ->orWhere(DEPT . '.department_name', 'like', "%{$search}%")
                    ->orWhere(PRO . '.project_name', 'like', "%{$search}%");
            });
        }
        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where('s.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where('s.plant_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where('s.location_id', decryptId($request->dashboard_loc));
        }

        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where('s.department', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth('s.created_at', $month);
        }
        if ($request->has('calendar_date') && $request->calendar_date) {
            $query->whereDate('s.sdate', '<=', $request->calendar_date)
                ->whereDate('s.edate', '>=', $request->calendar_date);
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00

            $query->where('s.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where('s.created_at', '<=', $endDate);
        }
        if ($request->has('project_status') && $request->project_status == '2') {
            $currentDate = date("Y-m-d");
            $query->where('s.sdate', '<=', $currentDate)
                ->where('s.edate', '>=', $currentDate);
        } elseif ($request->has('project_status') && $request->project_status == '1') {
            $currentDate = date("Y-m-d");
            $query->where('s.sdate', '>', $currentDate);
        } elseif ($request->has('project_status') && $request->project_status == '3') {
            $currentDate = date("Y-m-d");
            $query->where('s.sdate', '<', $currentDate)
                ->where('s.edate', '<', $currentDate);
        }
        $query->orderBy('s.project_id', 'DESC');
        $org_total_counts = $query->count();
        $total_records = $org_total_counts;

        if ($request->filled('length') && (int) $request->length !== -1) {
            $query->offset((int) ($request->start ?? 0))->limit((int) $request->length);
        }
        $data = $query->get();

        $datas = [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        ];
        return $datas;
    }
    public function getProjectByMonthAndStatus()
    {
        return $this->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->where('status', '!=', 0)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $item->month_name = Carbon::create()->month($item->month)->format('F');
                return $item;
            });
    }

    public function getProjectAppStatusCounts()
    {
        $projects = $this->where('status', '!=', 0)->get();

        $statuses = [
            'Scheduled' => 0,
            'In Progress' => 0,
            'Completed' => 0,
        ];
        $currentDate = now()->toDateString(); // Keep format same as list view (Y-m-d)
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
                $statuses['Scheduled']++;
            }
        }
        return collect($statuses)->map(function ($count, $status) {
            return ['status' => $status, 'value' => $count];
        })->values();
    }

    public function store()
    {
        $request = request();
        $user = Auth::user();
        $projectuniq = getsequence('projects');
        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $departmentList = $request->department;
        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);
        $departmentString = implode(',', $decryptedIds);
        $insert_array = [
            'project_unique_id'     => $projectuniq,
            'reporter_id'           => $request->user_id,
            'role_id'               => $user->role,
            'reporter_name'         => $request->user_id,
            'designation'           => $request->designation_id,
            'created_date_time'     => DBdatetimeformat($request->reported_date),
            'company_id'            => decryptId($request->cont_company),
            'location_id'           => decryptId($request->cont_location),
            'plant_id'              => decryptId($request->cont_unit),
            'department'            => decryptId($request->cont_dept),
            'project_title'         => decryptId($request->project_title),
            'project_description'   => $request->project_description,
            'sdate'                 => DBdateformat($request->start_date),
            'edate'                 => DBdateformat($request->end_date),
            'department_groups'     => $departmentString,
            'team_members'          => $employeeString,
            'created_by'            => Auth::id()
        ];

        $data = $this->create($insert_array);


        $proid = $data->project_id;
        foreach ($request->employee as $empId) {
            Project_Employee_Model::create([
                'fk_project_id' => $proid,
                'employee_id' => $empId,
                'created_by' => Auth::id()
            ]);
        }

        return $data;
    }

    public function updates()
    {
        $request = request();
        $user = Auth::user();
        $employeeList = (array) ($request->employee ?? []);
        $employeeString = implode(',', $employeeList);
        $departmentList = (array) ($request->department ?? []);
        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);
        $project_id = ($request->project_id);

        if (!empty($project_id)) {
            $data = [
                'reporter_id'           => $request->user_id,
                'role_id'               => $user->role,
                'designation'           => $request->designation_id,
                'created_date_time'     => DBdatetimeformat($request->reported_date),
                'company_id'            => decryptId($request->cont_company),
                'plant_id'              => decryptId($request->cont_unit),
                'location_id'           => decryptId($request->cont_location),
                'department'            => decryptId($request->cont_dept),
                'project_title'         => decryptId($request->project_title),
                'project_description'   => $request->project_description ?? $request->project_decription,
                'sdate'                 => DBdateformat($request->start_date),
                'edate'                 => DBdateformat($request->end_date),
                'department_groups'     => $departmentString,
                'team_members'          => $employeeString,
                'updated_by'            => Auth::id()

            ];
            $this->where('project_id', $project_id)->update($data);
            Project_Employee_Model::where('fk_project_id', $project_id)->delete();
            foreach ($employeeList as $empId) {
                Project_Employee_Model::create([
                    'fk_project_id'     => $project_id,
                    'employee_id' => $empId,
                    'updated_by'          => Auth::id()

                ]);
            }
        }
        return $this->where('project_id', $project_id)->first();
    }


    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('project_id', $id)->update($update_data);
    }

    public function deletee($id)
    {
        $update_data = array(
            'subcategory_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

    public function exportdata()
    {
        try {

            $request = request();
            $user = Auth::user();
            date_default_timezone_set('Asia/Kolkata');
            $user_type = $user->role;
            $user_clid = $user->company_id;
            $userid = $user->id;
            $MeetingPermission = PERMIS;
            $query = DB::table(PROJECTS . ' as s')
                ->leftJoin(COMP, 's.company_id', '=', COMP . '.id')
                ->leftJoin(LOC, 's.location_id', '=', LOC . '.id')
                ->leftJoin(DEPT, 's.department', '=', DEPT . '.id')
                ->leftJoin(UNT, 's.plant_id', '=', UNT . '.id')
                ->leftJoin(PRO, 's.project_title', '=', PRO . '.id')
                ->where('s.status', '=', '1');
            $query->select(
                's.*',
                DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name")
            );
            $userRoleIds = getUserRoleId($userid);
            if (
                !empty(array_intersect($userRoleIds, $MeetingPermission['view_supadmin'])) ||
                !empty(array_intersect($userRoleIds, $MeetingPermission['reviewer'] ?? [])) ||
                !empty(array_intersect($userRoleIds, $MeetingPermission['verifier'] ?? [])) ||
                !empty(array_intersect($userRoleIds, $MeetingPermission['approve'] ?? []))
            ) {
                $query->where('s.status', '1');
            } elseif (
                !empty(array_intersect($userRoleIds, $MeetingPermission['view_ad'])) ||
                !empty(array_intersect($userRoleIds, $MeetingPermission['dept_head'] ?? []))
            ) {
                $query->where('s.status', '1');
                $query->where('s.company_id', $user_clid);
            } else {
                $query->where('s.status', '1')
                    ->where(function ($q) use ($userid) {
                        $q->whereRaw("FIND_IN_SET(?, s.team_members)", [$userid])
                            ->orWhere('s.created_by', $userid);
                    });
            }
            if (!empty($request->cont_company)) {
                $query->where('s.company_id', decryptId($request->cont_company));
            }
            if (!empty($request->cont_unit)) {
                $query->where('s.plant_id', decryptId($request->cont_unit));
            }
            if (!empty($request->cont_location)) {
                $query->where('s.location_id', decryptId($request->cont_location));
            }

            if (!empty($request->cont_dept)) {
                $query->where('s.department', decryptId($request->cont_dept));
            }
            if ($request->statuslist == '2') {
                $currentDate = date("Y-m-d");
                $query->where('s.sdate', '<=', $currentDate)
                    ->where('s.edate', '>=', $currentDate);
            } elseif ($request->statuslist == '1') {
                $currentDate = date("Y-m-d");
                $query->where('s.sdate', '>', $currentDate);
            } elseif ($request->statuslist == '3') {
                $currentDate = date("Y-m-d");
                $query->where('s.sdate', '<', $currentDate)
                    ->where('s.edate', '<', $currentDate);
            }

            if ($request->has('start_date') && !empty($request->start_date)) {
                $startDate = Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s');
                $query->where('s.created_at', '>=', $startDate);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $endDate = Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s');
                $query->where('s.created_at', '<=', $endDate);
            }

            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query->where('s.project_unique_id', 'LIKE', '%' . $search . '%')
                        ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(PRO . '.project_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('s.sdate', 'LIKE', '%' . $search . '%')
                        ->orWhere('s.edate', 'LIKE', '%' . $search . '%');
                });
            }

            ///dashboard filters
            if ($request->has('dashboard_comp') && $request->dashboard_comp) {
                $query = $query->where('s.company_id', decryptId($request->dashboard_comp));
            }
            if ($request->has('dashboard_unit') && $request->dashboard_unit) {
                $query = $query->where('s.plant_id', decryptId($request->dashboard_unit));
            }

            if ($request->has('dashboard_loc') && $request->dashboard_loc) {
                $query = $query->where('s.location_id', decryptId($request->dashboard_loc));
            }

            if ($request->has('dashboard_dept') && $request->dashboard_dept) {
                $query = $query->where('s.department', decryptId($request->dashboard_dept));
            }
            if ($request->has('dashboard_month') && $request->dashboard_month) {
                $month = (int) $request->dashboard_month;
                $query = $query->whereMonth('s.created_at', $month);
            }
            if ($request->has('calendar_date') && $request->calendar_date) {
                $query->whereDate('s.sdate', '<=', $request->calendar_date)
                    ->whereDate('s.edate', '>=', $request->calendar_date);
            }
            if ($request->filled('dashboard_start_date')) {

                $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                    ->startOfDay();   // 2026-02-11 00:00:00
                $query->where('s.created_at', '>=', $startDate);
            }
            if ($request->filled('dashboard_end_date')) {

                $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                    ->endOfDay();     // 2026-02-12 23:59:59

                $query->where('s.created_at', '<=', $endDate);
            }
            if ($request->has('project_status') && $request->project_status == '2') {
                $currentDate = date("Y-m-d");
                $query->where('s.sdate', '<=', $currentDate)
                    ->where('s.edate', '>=', $currentDate);
            } elseif ($request->has('project_status') && $request->project_status == '1') {
                $currentDate = date("Y-m-d");
                $query->where('s.sdate', '>', $currentDate);
            } elseif ($request->has('project_status') && $request->project_status == '3') {
                $currentDate = date("Y-m-d");
                $query->where('s.sdate', '<', $currentDate)
                    ->where('s.edate', '<', $currentDate);
            }
            $query->orderBy('project_id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            dd($e);
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public static function getProjectCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $request = request();
        $query = self::query();

        if ($company_id) {
            $query->where(PROJECTS . '.company_id', decryptId($company_id));
        }

        if ($location_id) {
            $query->where(PROJECTS . '.location_id', decryptId($location_id));
        }

        if ($unit_id) {
            $query->where(PROJECTS . '.plant_id', decryptId($unit_id));
        }

        if ($department_id) {
            $query->where(PROJECTS . '.department', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PROJECTS . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PROJECTS . '.created_at', '<=', $endDate);
        }

        $currentDate = date('Y-m-d');

        // Total observations
        $projectTotal = (clone $query)
            ->where('status', 1)
            ->count();

        // Pending only if project is completed (date condition)
        $projectPending = (clone $query)
            ->where('status', 1)
            ->whereDate('sdate', '<', $currentDate)
            ->whereDate('edate', '<', $currentDate)
            ->count();
        return [
            'project_total' => $projectTotal,
            'project_pending_count' => $projectPending,
        ];
    }

    public function getProjectByMonth($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->where(PROJECTS . '.status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(PROJECTS . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(PROJECTS . '.location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(PROJECTS . '.plant_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(PROJECTS . '.department', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PROJECTS . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PROJECTS . '.created_at', '<=', $endDate);
        }
        // \DB::enableQueryLog();

        return $query->select(
            DB::raw('MONTH(' . PROJECTS . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . PROJECTS . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . PROJECTS . '.created_at)'))
            ->get();
    }

    public function getProjectStatusCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $currentDate = date('Y-m-d');

        $baseQuery = self::query()
            ->where(PROJECTS . '.status', 1);

        // Filters
        if (!empty($company_id)) {
            $baseQuery->where(PROJECTS . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $baseQuery->where(PROJECTS . '.location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $baseQuery->where(PROJECTS . '.plant_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $baseQuery->where(PROJECTS . '.department', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $baseQuery->where(PROJECTS . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $baseQuery->where(PROJECTS . '.created_at', '<=', $endDate);
        }

        // ---- STATUS COUNTS ----
        $scheduled = (clone $baseQuery)
            ->whereDate(PROJECTS . '.sdate', '>', $currentDate)
            ->count();

        $inProgress = (clone $baseQuery)
            ->whereDate(PROJECTS . '.sdate', '<=', $currentDate)
            ->whereDate(PROJECTS . '.edate', '>=', $currentDate)
            ->count();

        $completed = (clone $baseQuery)
            ->whereDate(PROJECTS . '.edate', '<', $currentDate)
            ->count();

        // 🔑 TOTAL CHECK (MOST IMPORTANT PART)
        $total = $scheduled + $inProgress + $completed;

        // ✅ IF ALL ARE ZERO → RETURN NULL
        if ($total === 0) {
            return null;
        }

        // ✅ OTHERWISE RETURN STATUS ARRAY
        return [
            [
                'status'      => 'Scheduled',
                'status_code' => 1,
                'count'       => $scheduled
            ],
            [
                'status'      => 'In Progress',
                'status_code' => 2,
                'count'       => $inProgress
            ],
            [
                'status'      => 'Completed',
                'status_code' => 3,
                'count'       => $completed
            ]
        ];
    }

    public function getProjectCalendarEvents($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->where('status', 1);

        // 🔹 Filters
        if (!empty($company_id)) {
            $query->where('company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where('location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where('plant_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where('department', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('created_at', '<=', $endDate);
        }

        $projects = $query->get();

        // 🔹 Zabuto Calendar format
        return $projects->map(function ($p) {
            return [
                'date'  => $p->sdate, // yyyy-mm-dd
                'badge' => true,
                'title' => $p->project_unique_id,
                'url'   => admin_url(
                    'project_management/view/' . encryptId($p->project_id)
                ),
            ];
        })->values();
    }


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PROJECTS));
    }
}
