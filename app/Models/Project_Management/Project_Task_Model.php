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


        $revSub = DB::table(TASK_CA_ACT_LOG . ' as l1')
            ->join(DB::raw('(SELECT fk_task_id, MAX(task_log_id) as max_id FROM ' . TASK_CA_ACT_LOG . ' WHERE approval_type_id IN (3, 4) AND trash = "NO" GROUP BY fk_task_id) as m1'), 'l1.task_log_id', '=', 'm1.max_id')
            ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', 'l1.fk_task_assigner_login_id')
            ->select(
                'l1.fk_task_id',
                DB::raw('CASE WHEN l1.approval_type_id = 3 THEN l1.fk_task_assigner_login_id ELSE NULL END as rev_user_id'),
                DB::raw('CASE WHEN l1.approval_type_id = 3 THEN l1.task_ca_datetime ELSE NULL END as review_datetime'),
                DB::raw('CASE WHEN l1.approval_type_id = 3 THEN emp1.emp_name ELSE NULL END as reviewed_by')
            );

        $verSub = DB::table(TASK_CA_ACT_LOG . ' as l2')
            ->join(DB::raw('(SELECT fk_task_id, MAX(task_log_id) as max_id FROM ' . TASK_CA_ACT_LOG . ' WHERE approval_type_id IN (5, 6) AND trash = "NO" GROUP BY fk_task_id) as m2'), 'l2.task_log_id', '=', 'm2.max_id')
            ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', 'l2.fk_task_assigner_login_id')
            ->select(
                'l2.fk_task_id',
                DB::raw('CASE WHEN l2.approval_type_id = 6 THEN l2.fk_task_assigner_login_id ELSE NULL END as ver_user_id'),
                DB::raw('CASE WHEN l2.approval_type_id = 6 THEN l2.task_ca_datetime ELSE NULL END as verifier_datetime'),
                DB::raw('CASE WHEN l2.approval_type_id = 6 THEN emp2.emp_name ELSE NULL END as verified_by')
            );

        $appSub = DB::table(TASK_CA_ACT_LOG . ' as l3')
            ->join(DB::raw('(SELECT fk_task_id, MAX(task_log_id) as max_id FROM ' . TASK_CA_ACT_LOG . ' WHERE approval_type_id IN (7, 8) AND trash = "NO" GROUP BY fk_task_id) as m3'), 'l3.task_log_id', '=', 'm3.max_id')
            ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', 'l3.fk_task_assigner_login_id')
            ->select(
                'l3.fk_task_id',
                DB::raw('CASE WHEN l3.approval_type_id = 8 THEN l3.fk_task_assigner_login_id ELSE NULL END as app_user_id'),
                DB::raw('CASE WHEN l3.approval_type_id = 8 THEN l3.task_ca_datetime ELSE NULL END as approve_datetime'),
                DB::raw('CASE WHEN l3.approval_type_id = 8 THEN emp3.emp_name ELSE NULL END as approved_by')
            );

        $query = DB::table(PRO_TAS . ' as s')
            ->leftJoin(COMP, 's.task_com_id', '=', COMP . '.id')
            ->leftJoin(LOC, 's.task_spec_loc_id', '=', LOC . '.id')
            ->leftJoin(DEPT, 's.task_dept_id', '=', DEPT . '.id')
            ->leftJoin(UNT, 's.task_loc_id', '=', UNT . '.id')
            ->leftJoin(PROJECTS, 's.fk_project_id', '=', PROJECTS . '.project_id')
            ->leftJoin(MAS_EMP, 's.assigned_to', '=', MAS_EMP . '.user_id')
            ->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_task_id', '=', 's.task_id')
            ->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_task_id', '=', 's.task_id')
            ->leftJoinSub($appSub, 'app_log', 'app_log.fk_task_id', '=', 's.task_id')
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
            'rev_log.reviewed_by',
            'rev_log.review_datetime',
            'ver_log.verified_by',
            'ver_log.verifier_datetime',
            'app_log.approved_by',
            'app_log.approve_datetime',
        );

        $userRoleIds = getUserRoleId($userid);
        if (
            !empty(array_intersect($userRoleIds, $TaskPermission['view_supadmin'])) ||
            !empty(array_intersect($userRoleIds, $TaskPermission['reviewer'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $TaskPermission['verifier'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $TaskPermission['approve'] ?? []))
        ) {
            $query->where('s.status', '1');
        } elseif (
            !empty(array_intersect($userRoleIds, $TaskPermission['view_ad'])) ||
            !empty(array_intersect($userRoleIds, $TaskPermission['dept_head'] ?? []))
        ) {
            $query->where('s.status', '1');
            $query->where('s.task_com_id', $user_clid);
        } else {
            $query->where('s.status', '1');
            $query->where('s.assigned_to', $userid);
        }

        $compFilter = !empty($request->cont_company) ? $request->cont_company : (!empty($request->dashboard_comp) ? $request->dashboard_comp : null);
        if (!empty($compFilter)) {
            $query = $query->where('s.task_com_id', decryptId($compFilter));
        }
        $unitFilter = !empty($request->cont_unit) ? $request->cont_unit : (!empty($request->dashboard_unit) ? $request->dashboard_unit : null);
        if (!empty($unitFilter)) {
            $query = $query->where('s.task_loc_id', decryptId($unitFilter));
        }
        $locFilter = !empty($request->cont_location) ? $request->cont_location : (!empty($request->dashboard_loc) ? $request->dashboard_loc : null);
        if (!empty($locFilter)) {
            $query = $query->where('s.task_spec_loc_id', decryptId($locFilter));
        }
        $deptFilter = !empty($request->cont_dept) ? $request->cont_dept : (!empty($request->dashboard_dept) ? $request->dashboard_dept : null);
        if (!empty($deptFilter)) {
            $query = $query->where('s.task_dept_id', decryptId($deptFilter));
        }
        if ($request->has('task_assigner_id') && $request->task_assigner_id) {
            $query = $query->where('s.assigned_to', decryptId($request->task_assigner_id));
        }
        if ($request->has('reviewer_id') && !empty($request->reviewer_id)) {
            $rId = is_numeric($request->reviewer_id) ? $request->reviewer_id : decryptId($request->reviewer_id);
            $query->where('rev_log.rev_user_id', $rId);
        }
        if ($request->has('verifier_id') && !empty($request->verifier_id)) {
            $vId = is_numeric($request->verifier_id) ? $request->verifier_id : decryptId($request->verifier_id);
            $query->where('ver_log.ver_user_id', $vId);
        }
        if ($request->has('approver_id') && !empty($request->approver_id)) {
            $aId = is_numeric($request->approver_id) ? $request->approver_id : decryptId($request->approver_id);
            $query->where('app_log.app_user_id', $aId);
        }
        $statusFilter = ($request->has('task_app_status') && ($request->task_app_status !== '' && $request->task_app_status !== null))
            ? decryptId($request->task_app_status)
            : (($request->has('dashboard_taskstatus') && $request->dashboard_taskstatus !== '' && $request->dashboard_taskstatus !== null)
                ? (is_numeric($request->dashboard_taskstatus) ? $request->dashboard_taskstatus : decryptId($request->dashboard_taskstatus))
                : null);
        if ($statusFilter !== null && $statusFilter !== '') {
            $query->where('s.task_status', $statusFilter);
        }
        $startDateVal = !empty($request->start_date) ? $request->start_date : (!empty($request->dashboard_start_date) ? $request->dashboard_start_date : null);
        if (!empty($startDateVal)) {
            try {
                $startDate = (strpos($startDateVal, '-') !== false && strlen(explode('-', $startDateVal)[0]) == 2)
                    ? Carbon::createFromFormat('d-m-Y', $startDateVal)->startOfDay()->format('Y-m-d H:i:s')
                    : Carbon::parse($startDateVal)->startOfDay()->format('Y-m-d H:i:s');
                $query->where('s.created_at', '>=', $startDate);
            } catch (\Exception $e) {}
        }
        $endDateVal = !empty($request->end_date) ? $request->end_date : (!empty($request->dashboard_end_date) ? $request->dashboard_end_date : null);
        if (!empty($endDateVal)) {
            try {
                $endDate = (strpos($endDateVal, '-') !== false && strlen(explode('-', $endDateVal)[0]) == 2)
                    ? Carbon::createFromFormat('d-m-Y', $endDateVal)->endOfDay()->format('Y-m-d H:i:s')
                    : Carbon::parse($endDateVal)->endOfDay()->format('Y-m-d H:i:s');
                $query->where('s.created_at', '<=', $endDate);
            } catch (\Exception $e) {}
        }

        $search = $request->input('search.value');
        if ($search === null || $search === '') {
            $rawSearch = $request->input('search');
            $search = is_string($rawSearch) ? $rawSearch : null;
        }
        if (!empty($search) && is_string($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('s.task_unique_id', 'like', "%{$search}%")
                    ->orWhere('s.task_title', 'like', "%{$search}%")
                    ->orWhere(PROJECTS . '.project_unique_id', 'like', "%{$search}%")
                    ->orWhere(COMP . '.company_name', 'like', "%{$search}%")
                    ->orWhere(LOC . '.location_name', 'like', "%{$search}%")
                    ->orWhere(UNT . '.unit_name', 'like', "%{$search}%")
                    ->orWhere(DEPT . '.department_name', 'like', "%{$search}%")
                    ->orWhere(MAS_EMP . '.emp_name', 'like', "%{$search}%");
            });
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth('s.created_at', $month);
        }
        $org_total_counts = $query->count();
        $query->orderBy('s.task_id', 'DESC');
        if ($request->filled('length') && (int) $request->length !== -1) {
            $query->offset((int) ($request->start ?? 0))->limit((int) $request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->raw_task_status = $row->task_status;
            $row->task_status = getAtarIncStatus($row->task_status);
            $row->reviewed_by = !empty($row->reviewed_by) ? $row->reviewed_by : '-';
            $row->review_datetime = !empty($row->review_datetime) ? Displaydatetimeformat($row->review_datetime) : '-';
            $row->verified_by = !empty($row->verified_by) ? $row->verified_by : '-';
            $row->verifier_datetime = !empty($row->verifier_datetime) ? Displaydatetimeformat($row->verifier_datetime) : '-';
            $row->approved_by = !empty($row->approved_by) ? $row->approved_by : '-';
            $row->approve_datetime = !empty($row->approve_datetime) ? Displaydatetimeformat($row->approve_datetime) : '-';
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

    public function reviewerapprove($id)
    {
        $request = request();
        $id = $id ?: $request->task_id;
        if ($request->approve == "Approve") {
            $approval_log = [
                "task_status" => '6',
                'task_assign_approve_desc' => $request->task_plant_hd_approve_res,
                'updated_by' => Auth::id()
            ];
        } else {
            $approval_log = [
                "task_status" => '7',
                'task_assign_reject_desc' => $request->task_plant_hd_approve_res,
                'updated_by' => Auth::id()
            ];
        }
        return $this->where('task_id', $id)->update($approval_log);
    }

    public function verifierapprove($id)
    {
        $request = request();
        $id = $id ?: $request->task_id;
        if ($request->approve == "Approve") {
            $approval_log = [
                "task_status" => '11',
                'task_assign_approve_desc' => $request->task_plant_hd_approve_res,
                'updated_by' => Auth::id()
            ];
        } else {
            $approval_log = [
                "task_status" => '10',
                'task_assign_reject_desc' => $request->task_plant_hd_approve_res,
                'updated_by' => Auth::id()
            ];
        }
        return $this->where('task_id', $id)->update($approval_log);
    }

    public function approverapprove($id)
    {
        $request = request();
        $id = $id ?: $request->task_id;
        if ($request->approve == "Approve") {
            $approval_log = [
                "task_status" => '3',
                'task_assign_approve_desc' => $request->task_plant_hd_approve_res,
                'updated_by' => Auth::id()
            ];
        } else {
            $approval_log = [
                "task_status" => '12',
                'task_assign_reject_desc' => $request->task_plant_hd_approve_res,
                'updated_by' => Auth::id()
            ];
        }
        return $this->where('task_id', $id)->update($approval_log);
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

        $revSub = DB::table(TASK_CA_ACT_LOG . ' as l1')
            ->join(DB::raw('(SELECT fk_task_id, MAX(task_log_id) as max_id FROM ' . TASK_CA_ACT_LOG . ' WHERE approval_type_id IN (3, 4) AND trash = "NO" GROUP BY fk_task_id) as m1'), 'l1.task_log_id', '=', 'm1.max_id')
            ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', 'l1.fk_task_assigner_login_id')
            ->select(
                'l1.fk_task_id',
                DB::raw('CASE WHEN l1.approval_type_id = 3 THEN l1.fk_task_assigner_login_id ELSE NULL END as rev_user_id'),
                DB::raw('CASE WHEN l1.approval_type_id = 3 THEN l1.task_ca_datetime ELSE NULL END as review_datetime'),
                DB::raw('CASE WHEN l1.approval_type_id = 3 THEN emp1.emp_name ELSE NULL END as reviewed_by')
            );

        $verSub = DB::table(TASK_CA_ACT_LOG . ' as l2')
            ->join(DB::raw('(SELECT fk_task_id, MAX(task_log_id) as max_id FROM ' . TASK_CA_ACT_LOG . ' WHERE approval_type_id IN (5, 6) AND trash = "NO" GROUP BY fk_task_id) as m2'), 'l2.task_log_id', '=', 'm2.max_id')
            ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', 'l2.fk_task_assigner_login_id')
            ->select(
                'l2.fk_task_id',
                DB::raw('CASE WHEN l2.approval_type_id = 6 THEN l2.fk_task_assigner_login_id ELSE NULL END as ver_user_id'),
                DB::raw('CASE WHEN l2.approval_type_id = 6 THEN l2.task_ca_datetime ELSE NULL END as verifier_datetime'),
                DB::raw('CASE WHEN l2.approval_type_id = 6 THEN emp2.emp_name ELSE NULL END as verified_by')
            );

        $appSub = DB::table(TASK_CA_ACT_LOG . ' as l3')
            ->join(DB::raw('(SELECT fk_task_id, MAX(task_log_id) as max_id FROM ' . TASK_CA_ACT_LOG . ' WHERE approval_type_id IN (7, 8) AND trash = "NO" GROUP BY fk_task_id) as m3'), 'l3.task_log_id', '=', 'm3.max_id')
            ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', 'l3.fk_task_assigner_login_id')
            ->select(
                'l3.fk_task_id',
                DB::raw('CASE WHEN l3.approval_type_id = 8 THEN l3.fk_task_assigner_login_id ELSE NULL END as app_user_id'),
                DB::raw('CASE WHEN l3.approval_type_id = 8 THEN l3.task_ca_datetime ELSE NULL END as approve_datetime'),
                DB::raw('CASE WHEN l3.approval_type_id = 8 THEN emp3.emp_name ELSE NULL END as approved_by')
            );

        $query = DB::table(PRO_TAS . ' as s')
            ->leftJoin(COMP, 's.task_com_id', '=', COMP . '.id')
            ->leftJoin(LOC, 's.task_spec_loc_id', '=', LOC . '.id')
            ->leftJoin(DEPT, 's.task_dept_id', '=', DEPT . '.id')
            ->leftJoin(UNT, 's.task_loc_id', '=', UNT . '.id')
            ->leftJoin(PROJECTS, 's.fk_project_id', '=', PROJECTS . '.project_id')
            ->leftJoin(MAS_EMP, 's.assigned_to', '=', MAS_EMP . '.user_id')
            ->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_task_id', '=', 's.task_id')
            ->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_task_id', '=', 's.task_id')
            ->leftJoinSub($appSub, 'app_log', 'app_log.fk_task_id', '=', 's.task_id')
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
            'rev_log.reviewed_by',
            'rev_log.review_datetime',
            'ver_log.verified_by',
            'ver_log.verifier_datetime',
            'app_log.approved_by',
            'app_log.approve_datetime',
        );

        $userRoleIds = getUserRoleId($userid);
        if (
            !empty(array_intersect($userRoleIds, $TaskPermission['view_supadmin'])) ||
            !empty(array_intersect($userRoleIds, $TaskPermission['reviewer'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $TaskPermission['verifier'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $TaskPermission['approve'] ?? []))
        ) {
            $query->where('s.status', '1');
        } elseif (
            !empty(array_intersect($userRoleIds, $TaskPermission['view_ad'])) ||
            !empty(array_intersect($userRoleIds, $TaskPermission['dept_head'] ?? []))
        ) {
            $query->where('s.status', '1');
            $query->where('s.task_com_id', $user_clid);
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
        $compFilter = !empty($request->cont_company) ? $request->cont_company : (!empty($request->dashboard_comp) ? $request->dashboard_comp : null);
        if (!empty($compFilter)) {
            $query = $query->where('s.task_com_id', decryptId($compFilter));
        }
        $unitFilter = !empty($request->cont_unit) ? $request->cont_unit : (!empty($request->dashboard_unit) ? $request->dashboard_unit : null);
        if (!empty($unitFilter)) {
            $query = $query->where('s.task_loc_id', decryptId($unitFilter));
        }
        $locFilter = !empty($request->cont_location) ? $request->cont_location : (!empty($request->dashboard_loc) ? $request->dashboard_loc : null);
        if (!empty($locFilter)) {
            $query = $query->where('s.task_spec_loc_id', decryptId($locFilter));
        }
        $deptFilter = !empty($request->cont_dept) ? $request->cont_dept : (!empty($request->dashboard_dept) ? $request->dashboard_dept : null);
        if (!empty($deptFilter)) {
            $query = $query->where('s.task_dept_id', decryptId($deptFilter));
        }
        if ($request->has('task_assigner_id') && $request->task_assigner_id) {
            $query = $query->where('s.assigned_to', decryptId($request->task_assigner_id));
        }
        if ($request->has('reviewer_id') && !empty($request->reviewer_id)) {
            $rId = is_numeric($request->reviewer_id) ? $request->reviewer_id : decryptId($request->reviewer_id);
            $query->where('rev_log.rev_user_id', $rId);
        }
        if ($request->has('verifier_id') && !empty($request->verifier_id)) {
            $vId = is_numeric($request->verifier_id) ? $request->verifier_id : decryptId($request->verifier_id);
            $query->where('ver_log.ver_user_id', $vId);
        }
        if ($request->has('approver_id') && !empty($request->approver_id)) {
            $aId = is_numeric($request->approver_id) ? $request->approver_id : decryptId($request->approver_id);
            $query->where('app_log.app_user_id', $aId);
        }
        $statusFilter = ($request->has('task_app_status') && ($request->task_app_status !== '' && $request->task_app_status !== null))
            ? decryptId($request->task_app_status)
            : (($request->has('dashboard_taskstatus') && $request->dashboard_taskstatus !== '' && $request->dashboard_taskstatus !== null)
                ? (is_numeric($request->dashboard_taskstatus) ? $request->dashboard_taskstatus : decryptId($request->dashboard_taskstatus))
                : null);
        if ($statusFilter !== null && $statusFilter !== '') {
            $query->where('s.task_status', $statusFilter);
        }
        $startDateVal = !empty($request->start_date) ? $request->start_date : (!empty($request->dashboard_start_date) ? $request->dashboard_start_date : null);
        if (!empty($startDateVal)) {
            try {
                $startDate = (strpos($startDateVal, '-') !== false && strlen(explode('-', $startDateVal)[0]) == 2)
                    ? Carbon::createFromFormat('d-m-Y', $startDateVal)->startOfDay()->format('Y-m-d H:i:s')
                    : Carbon::parse($startDateVal)->startOfDay()->format('Y-m-d H:i:s');
                $query->where('s.created_at', '>=', $startDate);
            } catch (\Exception $e) {}
        }
        $endDateVal = !empty($request->end_date) ? $request->end_date : (!empty($request->dashboard_end_date) ? $request->dashboard_end_date : null);
        if (!empty($endDateVal)) {
            try {
                $endDate = (strpos($endDateVal, '-') !== false && strlen(explode('-', $endDateVal)[0]) == 2)
                    ? Carbon::createFromFormat('d-m-Y', $endDateVal)->endOfDay()->format('Y-m-d H:i:s')
                    : Carbon::parse($endDateVal)->endOfDay()->format('Y-m-d H:i:s');
                $query->where('s.created_at', '<=', $endDate);
            } catch (\Exception $e) {}
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth('s.created_at', $month);
        }

        $query->orderBy('s.task_id', 'DESC');
        $data = $query->get();
        foreach ($data as $row) {
            $row->reviewed_by = !empty($row->reviewed_by) ? $row->reviewed_by : '-';
            $row->review_datetime = !empty($row->review_datetime) ? Displaydatetimeformat($row->review_datetime) : '-';
            $row->verified_by = !empty($row->verified_by) ? $row->verified_by : '-';
            $row->verifier_datetime = !empty($row->verifier_datetime) ? Displaydatetimeformat($row->verifier_datetime) : '-';
            $row->approved_by = !empty($row->approved_by) ? $row->approved_by : '-';
            $row->approve_datetime = !empty($row->approve_datetime) ? Displaydatetimeformat($row->approve_datetime) : '-';
        }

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

        // Closed tasks count (Approved & Closed = 3, Closed = 9)
        $taskPending = (clone $query)
            ->where('status', 1)
            ->whereIn('task_status', [3, 9])
            ->count();
        return [
            'task_total' => $taskTotal,
            'task_pending_count' => $taskPending,
        ];
    }
    public function getTaskByMonth($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {

        $query = self::query()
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
        $query = self::query()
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

        $counts = (clone $query)
            ->select('task_status', DB::raw('COUNT(*) as total'))
            ->groupBy('task_status')
            ->pluck('total', 'task_status')
            ->toArray();

        $statusList = [
            1  => __('project.task_status_pending'),
            2  => __('project.task_status_irrelevant'),
            4  => __('project.task_status_ca_pending'),
            5  => __('project.task_status_waiting_reviewer'),
            6  => __('project.task_status_waiting_verifier'),
            11 => __('project.task_status_waiting_approver'),
            3  => __('project.task_status_approved_closed'),
            7  => __('project.task_status_reviewer_rejected'),
            10 => __('project.task_status_verifier_rejected'),
            12 => __('project.task_status_approver_rejected'),
            8  => __('project.task_status_overdue'),
            9  => __('project.task_status_closed'),
        ];

        $data = [];

        foreach ($statusList as $key => $label) {
            $count = (int) ($counts[$key] ?? 0);

            if ($count > 0) {
                $data[] = [
                    'status'      => $label,
                    'status_code' => $key,
                    'count'       => $count,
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
