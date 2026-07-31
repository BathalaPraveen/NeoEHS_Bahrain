<?php

namespace App\Models\Project_Management;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project_Task_Model extends Model
{
    use  HasFactory;
    protected $table = PRO_TAS;
    protected $primaryKey = 'task_id';
    protected $fillable = [
        'task_unique_id',
        'fk_project_id',
        'task_com_id',
        'task_loc_id',
        'task_spec_loc_id',
        'task_dept_id',
        'task_reporter_role_id',
        'task_reporter_id',
        'task_reporter_desg_id',
        'task_reporter_datetime',
        'task_title',
        'task_description',
        'assigned_to',
        'target_date',
        'cron_sent_data',
        'cron_sent_times',
        'task_status',
        'task_assign_hod_id',
        'task_assign_unit_id',
        'task_hsse_id',
        'task_assign_hod_role_id',
        'task_assign_hod_des_id',
        'task_assign_hod_date',
        'task_hod_description',
        'task_assign_approve_desc',
        'task_assign_reject_desc',
        'status',
        'trash',
        'created_by',
        'updated_by',
    ];

    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;
        $userid = $user->id;
        $TaskPermission = PERMIS;


        $query = DB::table(PRO_TAS . ' as s')
            ->leftJoin(COMP, 's.task_com_id', '=', COMP . '.id')
            ->leftJoin(LOC, 's.task_spec_loc_id', '=', LOC . '.id')
            ->leftJoin(DEPT, 's.task_dept_id', '=', DEPT . '.id')
            ->leftJoin(UNT, 's.task_loc_id', '=', UNT . '.id')
            ->leftJoin(PROJECTS, 's.fk_project_id', '=', PROJECTS . '.project_id')
            ->leftJoin(MAS_EMP, 's.assigned_to', '=', MAS_EMP . '.user_id')
            ->where('s.status', '=', '1');


        $query->select(
            's.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . PROJECTS . ".status = '0' THEN NULL ELSE " . PROJECTS . ".project_unique_id END AS project_unique_id"),
            DB::raw("CASE WHEN " . PROJECTS . ".status = '0' THEN NULL ELSE " . PROJECTS . ".team_members END AS team_members"),
        );

        if (in_array($user_type, $TaskPermission['view_supadmin'])) {
            $query->where('s.status', '1');
        } elseif (in_array($user_type, $TaskPermission['view_ad'])) {
            $query->where('s.status', '1');
            $query->where('s.task_com_id', $user_clid);
        } elseif (in_array($user_type, $TaskPermission['approve'])) {
            $query->where('s.status', '1');
            $query->where('s.task_loc_id', $user_unit);
        } else {
            $query->where('s.status', '1');
            $query->where('s.assigned_to', $userid);
        }

        if ($request->has('cont_company') && $request->cont_company) {
            $query = $query->where('s.task_com_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query = $query->where('s.task_loc_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query = $query->where('s.task_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query = $query->where('s.task_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('task_assigner_id') && $request->task_assigner_id) {
            $query = $query->where('s.assigned_to', decryptId($request->task_assigner_id));
        }
        if ($request->has('task_app_status') && ($request->task_app_status || $request->task_app_status == '0')) {
            $query->where('s.task_status', decryptId($request->task_app_status));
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

        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where('s.task_com_id', decryptId($request->dashboard_comp));
        }

        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where('s.task_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where('s.task_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where('s.task_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_taskstatus') && $request->dashboard_taskstatus) {
            $query = $query->where('s.task_status', $request->dashboard_taskstatus);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth('s.created_at', $month);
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
        $org_total_counts = $query->count();
        $query->orderBy('s.task_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->task_status = getAtarIncStatus($row->task_status);
        }
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        );
        return $datas;
    }


    public function store()
    {
        $request = request();
        $user = Auth::user();
        $role_id = $user->role;
        $repoterid = $user->id;
        $desg_id = $user->designation_id;
        $task_id = $request->task_id;
        $projectId = $request->project_id;
        $companyId = $request->company;
        $unitId = $request->unit;
        $locationId = $request->location;
        $deptId = $request->department;
        $repoter_dateandtime = $request->repoted_time;
        $taskTitle = $request->title;
        $description = $request->task_details;
        $Assigened = $request->assigned_to;
        $targetdate = $request->target_date;
        $results = [];
        foreach ($taskTitle as $index => $title) {
            $des = $description[$index] ?? null;
            $taskid = $task_id[$index] ?? null;
            $assigned_to = $Assigened[$index] ?? null;
            $target = $targetdate[$index] ?? null;
            $insert_array = [
                'task_unique_id' => getsequence('project_task'),
                'fk_project_id' => $projectId,
                'task_com_id' => $companyId,
                'task_loc_id' => $unitId,
                'task_spec_loc_id' => $locationId,
                'task_dept_id' => $deptId,
                'task_reporter_role_id' => $role_id,
                'task_reporter_id' => $repoterid,
                'task_reporter_desg_id' => $desg_id,
                'task_reporter_datetime' => date('Y-m-d H:i:s', strtotime($repoter_dateandtime)),
                'task_title' => $title,
                'task_description' => $des,
                'assigned_to' => $assigned_to,
                'target_date' => $target,
            ];
            if ($taskid) {
                unset($insert_array['task_unique_id']);
                $insert_array['updated_by'] = Auth::id();
                $this->where('task_id', $taskid)->update($insert_array);
                $results[] = array_merge(['task_id' => $taskid, 'action' => 'updated'], $insert_array);
            } else {
                $insert_array['created_by'] = Auth::id();
                $newId = $this->insertGetId($insert_array);
                $results[] = array_merge(['task_id' => $newId, 'action' => 'created'], $insert_array);
            }
        }
        return $results;
    }
    public function updates()
    {
        $request = request();
        $meeting_id =  ($request->meeting_id);
        $report_name = ($request->report_name);
        $DES_NAME = ($request->DES_NAME);
        $reported_date = ($request->reported_date);
        $cont_unit = decryptId($request->cont_unit);
        $cont_location = decryptId($request->cont_location);
        $cont_dept = decryptId($request->cont_dept);
        $start_date = ($request->start_date);
        $end_date = ($request->end_date);
        $start_time = ($request->start_time);
        $end_time = ($request->end_time);
        $theorystartdttime = ($start_date . $request->start_time);
        $theoryenddttime = ($end_date . $request->end_time);
        $meettitle = ($request->meeting_title);
        $meet_agenda = ($request->meet_agenda);
        $meetuniq = ($request->unique_id);
        $meeting_id = ($request->meeting_id);
        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $departmentList = $request->department;
        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);
        $departmentString = implode(',', $decryptedIds);
        if (!empty($sub_cat_id)) {
            $data = [
                'meeting_unique_id' => $meetuniq,
                'reporter_name'       => $report_name,
                'designation'         => $DES_NAME,
                'created_date_time'   => date('Y-m-d h:i:s', strtotime($reported_date)),
                'plant_id'            => $cont_unit,
                'location_id'         => $cont_location,
                'department'          => $cont_dept,
                'meeting_title'       => $meettitle,
                'meeting_agenda'      => $meet_agenda,
                'sdate'               => date('Y-m-d', strtotime($start_date)),
                'edate'               => date('Y-m-d', strtotime($end_date)),
                'meetingstarttime'    => date('H:i:s', strtotime($start_time)),
                'meetingendtime'      => date('H:i:s', strtotime($end_time)),
                'department_group'    => $departmentString,
                'emplist'             => $employeeString,
                'theorystartdttime'   => date('Y-m-d h:i:s', strtotime($theorystartdttime)),
                'theoryenddttime'     =>  date('Y-m-d h:i:s', strtotime($theoryenddttime)),
            ];
            $this->where('meeting_id', $meeting_id)->update($data);
        } else {
            $insert_array = [
                'meeting_unique_id' => $meetuniq,
                'reporter_name'       => $report_name,
                'designation'         => $DES_NAME,
                'created_date_time'   => date('Y-m-d h:i:s', strtotime($reported_date)),
                'plant_id'            => $cont_unit,
                'location_id'         => $cont_location,
                'department'          => $cont_dept,
                'meeting_title'       => $meettitle,
                'meeting_agenda'      => $meet_agenda,
                'sdate'               => date('Y-m-d', strtotime($start_date)),
                'edate'               => date('Y-m-d', strtotime($end_date)),
                'meetingstarttime'    => date('H:i:s', strtotime($start_time)),
                'meetingendtime'      => date('H:i:s', strtotime($end_time)),
                'department_group'    => $departmentString,
                'emplist'             => $employeeString,
                'theorystartdttime'   => date('Y-m-d h:i:s', strtotime($theorystartdttime)),
                'theoryenddttime'     =>  date('Y-m-d h:i:s', strtotime($theoryenddttime)),
            ];
            $this->create($insert_array);
        }
        return response()->json(['status' => 'success']);
    }

    public function deletee($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('task_id', $id)->update($update_data);
    }

    public function project_totalmonthwise()
    {
        return $this->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->where('status', '!=', 0)
            ->where('task_status', '!=', 0)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $item->month_name = Carbon::create()->month($item->month)->format('F');
                return $item;
            });
    }


    public function getProTaskAppStatusCounts()
    {
        return $this->select(
            DB::raw('task_status'),
            DB::raw('COUNT(*) as count')
        )
            ->where('status', '!=', '0')
            ->groupBy('task_status')
            ->get()
            ->map(function ($item) {
                $statuses = [
                    1 => 'CA',
                    2 => 'Irrelevant',
                    3 => 'Approved & Closed',
                    4 => 'CA Pending',
                    5 => 'Waiting for Approval',
                    7 => 'Rejected',
                    8 => 'Overdue',
                    9 => 'Closed',
                ];
                $item->status_name = $statuses[$item->task_status] ?? 'Unknown';
                return [
                    'status' => $item->status_name,
                    'value' => (int) $item->count,
                ];
            });
    }
    public function actstatusupdate()
    {
        $request = request();
        $id = $request->task_id;
        $status_log = [
            "task_status" => '5',
            'task_assign_approve_desc' => $request->assigner_desc,
            'task_hod_description' => $request->assigner_desc,
            'task_assign_hod_date' => DBdatetimeformat($request->datetime),
            'task_assign_hod_role_id' =>  $request->role_id,
            'task_assign_hod_des_id' => $request->designation_id,
            'updated_by' => Auth::id()
        ];
        return $this->where('task_id', $id)->update($status_log);
    }

    public function finalapprove($id)
    {
        $request = request();
        $id = $request->task_id;
        if ($request->approve == "Approve") {
            $approval_log = [
                "task_status" => '3',
                'task_assign_approve_desc' => $request->task_plant_hd_approve_res,
                'updated_by' => Auth::id()
            ];
        } elseif ($request->reject == "Reject") {
            $approval_log = [
                "task_status" => '7',
                'task_assign_reject_desc' => $request->task_plant_hd_approve_res,
                'updated_by' => Auth::id()
            ];
        }
        return $this->where('task_id', $id)->update($approval_log);
    }

    public function exportdata()
    {

        $request = request();
        $search = '';
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;
        $userid = $user->id;
        $TaskPermission = PERMIS;

        $query = DB::table(PRO_TAS . ' as s')
            ->leftJoin(COMP, 's.task_com_id', '=', COMP . '.id')
            ->leftJoin(LOC, 's.task_spec_loc_id', '=', LOC . '.id')
            ->leftJoin(DEPT, 's.task_dept_id', '=', DEPT . '.id')
            ->leftJoin(UNT, 's.task_loc_id', '=', UNT . '.id')
            ->leftJoin(PROJECTS, 's.fk_project_id', '=', PROJECTS . '.project_id')
            ->leftJoin(MAS_EMP, 's.assigned_to', '=', MAS_EMP . '.user_id')
            ->where('s.status', '=', '1');


        $query->select(
            's.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . PROJECTS . ".status = '0' THEN NULL ELSE " . PROJECTS . ".project_unique_id END AS project_unique_id"),
            DB::raw("CASE WHEN " . PROJECTS . ".status = '0' THEN NULL ELSE " . PROJECTS . ".team_members END AS team_members"),
        );

        if (in_array($user_type, $TaskPermission['view_supadmin'])) {
            $query->where('s.status', '1');
        } elseif (in_array($user_type, $TaskPermission['view_ad'])) {
            $query->where('s.status', '1');
            $query->where('s.task_com_id', $user_clid);
        } elseif (in_array($user_type, $TaskPermission['approve'])) {
            $query->where('s.status', '1');
            $query->where('s.task_loc_id', $user_unit);
        } else {
            $query->where('s.status', '1');
            $query->where('s.assigned_to', $userid);
        }

        if (!empty($request->search)) {

            $search = $request->search;

            $query->where(function ($query) use ($search) {

                $query->where('s.task_unique_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(PROJECTS . '.project_unique_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('s.task_title', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query = $query->where('s.task_com_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query = $query->where('s.task_loc_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query = $query->where('s.task_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query = $query->where('s.task_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('task_assigner_id') && $request->task_assigner_id) {
            $query = $query->where('s.assigned_to', decryptId($request->task_assigner_id));
        }
        if ($request->has('task_app_status') && ($request->task_app_status || $request->task_app_status == '0')) {
            $query->where('s.task_status', decryptId($request->task_app_status));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where('s.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where('s.created_at', '<=', $endDate);
        }

        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where('s.task_com_id', decryptId($request->dashboard_comp));
        }

        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where('s.task_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where('s.task_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where('s.task_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_taskstatus') && $request->dashboard_taskstatus) {
            $query = $query->where('s.task_status', $request->dashboard_taskstatus);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth('s.created_at', $month);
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

        $query->orderBy('s.task_id', 'DESC');
        $data = $query->get();

        return $data;
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('task_id', $id)->update($update_data);
    }
    public function Reassignupdate()
    {
        $request = request();
        $user = Auth::user();
        $task_id = $request->task_id;
        $updateData = [
            'task_reporter_role_id' => $user->role,
            'task_reporter_id' => $user->id,
            'task_reporter_desg_id' => $user->designation_id,
            'task_title' => $request->title,
            'task_description' => $request->task_details,
            'assigned_to' => $request->assigned_to,
            'target_date' => DBdateformat($request->target_date),
            'task_status' => '4',
            'updated_by' => Auth::id(),
        ];
        $result = [];
        if ($task_id) {
            $this->where('task_id', $task_id)->update($updateData);
            $result = array_merge(['task_id' => $task_id, 'action' => 'updated'], $updateData);
        }
        return $result;
    }

    public function cronststus($taskDetails)
    {
        $currentDate = Carbon::now();
        $taskid = $taskDetails['task_id'];
        $status_log = [
            "task_status" => '8',
            'cron_sent_data' => $currentDate,
            'updated_by' => Auth::id()
        ];
        return $this->where('task_id', $taskid)->update($status_log);
    }

    public static function getTaskCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $request = request();
        $query = self::query();

        if ($company_id) {
            $query->where(PRO_TAS . '.task_com_id', decryptId($company_id));
        }

        if ($location_id) {
            $query->where(PRO_TAS . '.task_spec_loc_id', decryptId($location_id));
        }

        if ($unit_id) {
            $query->where(PRO_TAS . '.task_loc_id', decryptId($unit_id));
        }

        if ($department_id) {
            $query->where(PRO_TAS . '.task_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PRO_TAS . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(PRO_TAS . '.created_at', '<=', $endDate);
        }

        $currentDate = date('Y-m-d');

        // Total observations
        $taskTotal = (clone $query)
            ->where('status', 1)
            ->count();

        // Pending only if project is completed (date condition)
        $taskPending = (clone $query)
            ->where('task_status', 3)
            ->count();
        return [
            'task_total' => $taskTotal,
            'task_pending_count' => $taskPending,
        ];
    }
    public function getTaskByMonth($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {

        $query = DB::table(PRO_TAS)
            ->where('status', 1);

        if ($company_id) {
            $query->where('task_com_id', decryptId($company_id));
        }

        if ($location_id) {
            $query->where('task_spec_loc_id', decryptId($location_id));
        }

        if ($unit_id) {
            $query->where('task_loc_id', decryptId($unit_id));
        }

        if ($department_id) {
            $query->where('task_dept_id', decryptId($department_id));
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

        return $query->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();
    }

    public function getTaskStatusCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = DB::table($this->table)
            ->where('status', 1);

        if ($company_id) {
            $query->where('task_com_id', decryptId($company_id));
        }

        if ($location_id) {
            $query->where('task_spec_loc_id', decryptId($location_id));
        }

        if ($unit_id) {
            $query->where('task_loc_id', decryptId($unit_id));
        }

        if ($department_id) {
            $query->where('task_dept_id', decryptId($department_id));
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

        $statusList = [
            1 => 'Pending',
            2 => 'Irrelevant',
            3 => 'Approved & Closed',
            4 => 'CA Pending',
            5 => 'Waiting for Approval',
            7 => 'Rejected',
            8 => 'Overdue',
            9 => 'Closed',
        ];

        $data = [];

        foreach ($statusList as $key => $label) {
            $count = (clone $query)
                ->where('task_status', $key)
                ->count();

            if ($count > 0) {
                $data[] = [
                    'status' => $label,
                    'count'  => $count
                ];
            }
        }

        return $data;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PRO_TAS));
    }
}
