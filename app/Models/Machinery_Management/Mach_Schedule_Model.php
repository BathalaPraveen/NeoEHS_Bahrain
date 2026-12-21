<?php

namespace App\Models\Machinery_Management;

use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class Mach_Schedule_Model extends Model
{
    protected $table = MACH_SCHE;
    protected $primaryKey = 'id';
    protected $fillable = [
        'schedule_un_id',
        'machine_name',
        'maintenance_type',
        'maintenance_date',
        'engineer_name',
        'alert_before',
        'alert_before_type',
        'alert_interval',
        'alert_interval_type',
        'alert_format',
        'schedule_desc',
        'reported_by',
        'status',
        'opertional_status',
        'cron_sent_data',
        'trash',
        'created_by',
        'updated_by',
    ];


    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];

    /**
     * Whether the logged in user may act on a workflow stage for a schedule record.
     */
    public static function canActOnStage($stage, $status, $userId = null)
    {
        if (!isset(MACH_SCHE_FLOW[$stage]) || !in_array((int) $status, MACH_SCHE_FLOW[$stage]['statuses'], true)) {
            return false;
        }
        $userId = $userId ?? Auth::id();
        $userRoleIds = getUserRoleId($userId);
        $permission = PERMIS;
        if (!empty(array_intersect($userRoleIds, $permission['view_supadmin'] ?? []))) {
            return true;
        }
        $roleKey = MACH_SCHE_STAGE[$stage]['role'] ?? '';
        return !empty(array_intersect($userRoleIds, $permission[$roleKey] ?? []));
    }

    /**
     * Latest approval action of one stage per schedule (actor id, name and date/time).
     */
    private function stageLogSub(array $approvalTypes, $alias, $userCol, $dateCol, $nameCol)
    {
        $types = implode(',', array_map('intval', $approvalTypes));
        $approvedType = (int) $approvalTypes[0];
        return DB::table(MACH_SCHE_LOG . ' as ' . $alias)
            ->join(
                DB::raw('(SELECT fk_schemain_id, MAX(sche_app_auto_id) as max_id FROM ' . MACH_SCHE_LOG . ' WHERE CAST(approval_type_id AS UNSIGNED) IN (' . $types . ') AND trash = "NO" GROUP BY fk_schemain_id) as ' . $alias . '_max'),
                $alias . '.sche_app_auto_id',
                '=',
                $alias . '_max.max_id'
            )
            ->leftJoin(MAS_EMP . ' as ' . $alias . '_emp', $alias . '_emp.user_id', '=', $alias . '.fk_uh_login_id')
            ->select(
                $alias . '.fk_schemain_id',
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '.fk_uh_login_id ELSE NULL END as ' . $userCol),
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '.fk_uh_datetime ELSE NULL END as ' . $dateCol),
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '_emp.emp_name ELSE NULL END as ' . $nameCol)
            );
    }

    /**
     * Decodes either an encrypted filter parameter or a plain numeric id cleanly.
     */
    private function decodeFilterId($value)
    {
        if ($value === null || $value === '') {
            return null;
        }
        return is_numeric($value) ? (int) $value : decryptId($value);
    }

    /**
     * Role-based visibility scope for machinery schedules.
     */
    private function applyScheduleScope($query)
    {
        $user = Auth::user();
        $userid = $user->id;
        $user_clid = $user->company_id;
        $userRoleIds = getUserRoleId($userid);
        $MachinePermission = PERMIS;
        $hasRole = function ($key) use ($userRoleIds, $MachinePermission) {
            return !empty(array_intersect($userRoleIds, $MachinePermission[$key] ?? []));
        };

        $query->where(MACH_SCHE . '.status', '1');
        if ($hasRole('view_supadmin') || $hasRole('view_assigner') || $hasRole('dept_head') || $hasRole('reviewer') || $hasRole('verifier') || $hasRole('approve')) {
            return $query;
        }
        if ($hasRole('view_ad')) {
            return $query->where(MACH_MACHINE . '.company_id', $user_clid);
        }
        return $query->where(function ($q) use ($userid) {
            $q->where(MACH_SCHE . '.reported_by', $userid)
                ->orWhere(MACH_SCHE . '.engineer_name', $userid);
        });
    }

    /**
     * Base query for schedule list & export, including Reviewer / Verifier / Approver latest log columns.
     */
    private function scheduleBaseQuery()
    {
        $logType = MACH_SCHE_LOG_TYPE;
        $revSub = $this->stageLogSub([$logType['REVIEWER_APPROVED'], $logType['REVIEWER_REJECTED']], 'rl', 'rev_user_id', 'review_datetime', 'reviewed_by');
        $verSub = $this->stageLogSub([$logType['VERIFIER_APPROVED'], $logType['VERIFIER_REJECTED']], 'vl', 'ver_user_id', 'verifier_datetime', 'verified_by');
        $appSub = $this->stageLogSub([$logType['APPROVER_APPROVED'], $logType['APPROVER_REJECTED']], 'al', 'app_user_id', 'approve_datetime', 'approved_by');

        return $this->select(
            MACH_SCHE . '.*',
            DB::raw("CASE WHEN " . MACH_MAINT_TYP . ".maintenance_status = '0' THEN NULL ELSE " . MACH_MAINT_TYP . ".maintenance_type END AS maintenance_type"),
            DB::raw("CASE WHEN " . MACH_MACHINE . ".status = '0' THEN NULL ELSE " . MACH_MACHINE . ".machine_name END AS machine_name"),
            'rev_log.rev_user_id',
            'rev_log.reviewed_by',
            'rev_log.review_datetime',
            'ver_log.ver_user_id',
            'ver_log.verified_by',
            'ver_log.verifier_datetime',
            'app_log.app_user_id',
            'app_log.approved_by',
            'app_log.approve_datetime'
        )
            ->leftJoin(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id')
            ->leftJoin(MACH_MAINT_TYP, MACH_SCHE . '.maintenance_type', '=', MACH_MAINT_TYP . '.id')
            ->leftJoin(MAS_EMP, MACH_SCHE . '.engineer_name', '=', MAS_EMP . '.user_id')
            ->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_schemain_id', '=', MACH_SCHE . '.id')
            ->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_schemain_id', '=', MACH_SCHE . '.id')
            ->leftJoinSub($appSub, 'app_log', 'app_log.fk_schemain_id', '=', MACH_SCHE . '.id');
    }

    /**
     * Applies search keyword, standard form filters, stage approver filters, and dashboard drill-down filters.
     */
    private function applyScheduleFilters($query, $request, $search)
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->orWhere(MACH_SCHE . '.schedule_un_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%$search%")
                    ->orWhere(MACH_MACHINE . '.machine_name', 'LIKE', "%$search%")
                    ->orWhere(MACH_MAINT_TYP . '.maintenance_type', 'LIKE', "%$search%")
                    ->orWhere('rev_log.reviewed_by', 'LIKE', "%$search%")
                    ->orWhere('ver_log.verified_by', 'LIKE', "%$search%")
                    ->orWhere('app_log.approved_by', 'LIKE', "%$search%")
                    ->orWhere(MACH_SCHE . '.maintenance_date', DBdateformat($search))
                    ->orWhereDate(MACH_SCHE . '.created_at', DBdatetimeformat($search));
            });
        }

        if ($request->filled('machine_name')) {
            $query->where(MACH_SCHE . '.machine_name', $this->decodeFilterId($request->machine_name));
        }
        if ($request->filled('engineer_name')) {
            $query->where(MACH_SCHE . '.engineer_name', $this->decodeFilterId($request->engineer_name));
        }
        if ($request->filled('maintenance_type')) {
            $query->where(MACH_SCHE . '.maintenance_type', $this->decodeFilterId($request->maintenance_type));
        }
        if ($request->filled('cont_dept')) {
            $query->where(MACH_MACHINE . '.department_id', $this->decodeFilterId($request->cont_dept));
        }
        if ($request->filled('maintanace_date')) {
            $query->where(MACH_SCHE . '.maintenance_date', DBdateformat($request->maintanace_date));
        }
        if ($request->filled('start_date')) {
            $query->where(MACH_SCHE . '.created_at', '>=', Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s'));
        }
        if ($request->filled('end_date')) {
            $query->where(MACH_SCHE . '.created_at', '<=', Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s'));
        }
        if ($request->has('status') && ($request->status || $request->status === '0')) {
            $query->where(MACH_SCHE . '.opertional_status', $this->decodeFilterId($request->status));
        }

        $stageFilters = [
            'reviewer_id' => 'rev_log.rev_user_id',
            'verifier_id' => 'ver_log.ver_user_id',
            'approver_id' => 'app_log.app_user_id',
        ];
        foreach ($stageFilters as $param => $col) {
            if ($request->filled($param)) {
                $query->where($col, $this->decodeFilterId($request->{$param}));
            }
        }

        if ($request->filled('dashboard_comp')) {
            $query->where(MACH_MACHINE . '.company_id', $this->decodeFilterId($request->dashboard_comp));
        }
        if ($request->filled('dashboard_loc')) {
            $query->where(MACH_MACHINE . '.location_id', $this->decodeFilterId($request->dashboard_loc));
        }
        if ($request->filled('dashboard_unit')) {
            $query->where(MACH_MACHINE . '.unit_id', $this->decodeFilterId($request->dashboard_unit));
        }
        if ($request->filled('dashboard_department')) {
            $query->where(MACH_MACHINE . '.department_id', $this->decodeFilterId($request->dashboard_department));
        }
        if ($request->filled('dashboard_status') && !$request->filled('status')) {
            $query->where(MACH_SCHE . '.opertional_status', $this->decodeFilterId($request->dashboard_status));
        }
        if ($request->filled('dashboard_month')) {
            $query->whereMonth(MACH_SCHE . '.created_at', (int) $request->dashboard_month);
        }
        if ($request->filled('dashboard_start_date')) {
            $query->where(MACH_SCHE . '.created_at', '>=', Carbon::parse($request->dashboard_start_date)->startOfDay()->format('Y-m-d H:i:s'));
        }
        if ($request->filled('dashboard_end_date')) {
            $query->where(MACH_SCHE . '.created_at', '<=', Carbon::parse($request->dashboard_end_date)->endOfDay()->format('Y-m-d H:i:s'));
        }

        return $query;
    }

    /**
     * Populates formatted status HTML and Reviewer/Verifier/Approver columns for rows.
     */
    private function formatListRows($data)
    {
        foreach ($data as $row) {
            $row->status_text = getMachScheStatus($row->opertional_status);
            $row->reviewed_by = !empty($row->reviewed_by) ? $row->reviewed_by : '-';
            $row->review_datetime = !empty($row->review_datetime) ? Displaydatetimeformat($row->review_datetime) : '-';
            $row->verified_by = !empty($row->verified_by) ? $row->verified_by : '-';
            $row->verifier_datetime = !empty($row->verifier_datetime) ? Displaydatetimeformat($row->verifier_datetime) : '-';
            $row->approved_by = !empty($row->approved_by) ? $row->approved_by : '-';
            $row->approve_datetime = !empty($row->approve_datetime) ? Displaydatetimeformat($row->approve_datetime) : '-';
        }
        return $data;
    }

    public function list()
    {
        $request = request();
        $query = $this->applyScheduleScope($this->scheduleBaseQuery());
        $search = $request->search['value'] ?? '';
        $this->applyScheduleFilters($query, $request, $search);

        $org_total_counts = $query->count();
        $query->orderBy(MACH_SCHE . '.id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }
        $data = $this->formatListRows($query->get());
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }


    public function store()
    {
        $request = request();
        $insert_array = array(
            'schedule_un_id' => $request->schedule_id,
            'reported_by' => $request->reported_by,
            'machine_name' => decryptId($request->machine_name),
            'maintenance_type' => decryptId($request->maintenance_type),
            'maintenance_date' => !empty($request->maintenance_date) ? DBdateformat($request->maintenance_date) : todayDbdate(),
            'engineer_name' => decryptId($request->engineer_name),
            'alert_before' => $request->alert_before,
            'alert_before_type' => $request->alert_before_type,
            'alert_interval' => $request->alert_interval,
            'alert_interval_type' => $request->alert_interval_type,
            'alert_format' => $request->alert_format,
            'schedule_desc' => $request->schedule_desc,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function updates()
    {
        $request = request();
        $id = $request->main_id;
        $data = [
            'reported_by' => $request->reported_by,
            'machine_name' => decryptId($request->machine_name),
            'maintenance_type' => decryptId($request->maintenance_type),
            'maintenance_date' => !empty($request->maintenance_date) ? DBdateformat($request->maintenance_date) : todayDbdate(),
            'engineer_name' => decryptId($request->engineer_name),
            'alert_before' => $request->alert_before,
            'alert_before_type' => $request->alert_before_type,
            'alert_interval' => $request->alert_interval,
            'alert_interval_type' => $request->alert_interval_type,
            'alert_format' => $request->alert_format,
            'opertional_status' => 1,
            'schedule_desc' => $request->schedule_desc,
            'updated_by' => Auth::id()
        ];

        $this->where('id', $id)->update($data);
        return response()->json(['status' => 'success']);
    }

    public function exportdata()
    {
        $request = request();
        $query = $this->applyScheduleScope($this->scheduleBaseQuery());
        $this->applyScheduleFilters($query, $request, $request->search ?? '');
        $query->orderBy(MACH_SCHE . '.id', 'DESC');
        return $this->formatListRows($query->get());
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function getscheduledata($id)
    {
        $supdata = $this->where(column: [
            ['id', '=', $id],
        ])->first();
        return $supdata;
    }
    public function statusupdate()
    {
        $request = request();
        // dd($request);
        $id = $request->sche_main_id;
        $data = [
            'opertional_status' => $request->status,
            'updated_by' => Auth::id()
        ];
        $this->where('id', $id)->update($data);
        return response()->json(['status' => 'success']);
    }

    public function approvestatus()
    {
        $request = request();
        $id = $request->sche_main_id;
        $status = ($request->approve === 'Approve' || strtolower((string) $request->approve) === MACH_SCHE_ACTION['APPROVE'])
            ? MACH_SCHE_STATUS['COMPLETED']
            : MACH_SCHE_STATUS['APPROVER_REJECTED'];

        return $this->where('id', $id)->update([
            'opertional_status' => $status,
            'updated_by' => Auth::id(),
        ]);
    }

    /**
     * Transitions the schedule's operational approval status for one workflow stage.
     */
    public function applyApprovalAction($id, $stage, $isApproved)
    {
        $nextStatus = MACH_SCHE_FLOW[$stage][$isApproved ? 'approved' : 'rejected'];
        return $this->where('id', $id)->update([
            'opertional_status' => $nextStatus,
            'updated_by' => Auth::id(),
        ]);
    }



    public function cronststus($scheduleId, $date)
    {
        return $this->where('id', $scheduleId)
            ->update([
                'cron_sent_data' => $date,
                'opertional_status' => 5,
            ]);
    }

    public function alertstus($scheduleId, $date)
    {
        return $this->where('id', $scheduleId)
            ->update([
                'cron_sent_data' => $date,
            ]);
    }

    /**
     * Shared query for completed machinery schedule report list & export.
     */
    private function reportBaseQuery($search = '')
    {
        $sparePartsSub = DB::table(MACH_SCHE_REP)
            ->select(
                MACH_SCHE_REP . '.fk_main_id',
                DB::raw("GROUP_CONCAT(" . MACH_SPARE_PART . ".sparepart_name SEPARATOR ', ') as spare_parts")
            )
            ->leftJoin(
                MACH_SPARE_PART,
                DB::raw("FIND_IN_SET(" . MACH_SPARE_PART . ".id, " . MACH_SCHE_REP . ".spare_part)"),
                '>',
                DB::raw('0')
            )
            ->groupBy(MACH_SCHE_REP . '.fk_main_id');

        $query = $this->select(
            MACH_SCHE . '.id',
            MACH_SCHE . '.schedule_un_id',
            MACH_SCHE . '.machine_name as machine_id',
            MACH_SCHE . '.maintenance_type as maintenance_id',
            MACH_SCHE . '.engineer_name',
            MACH_SCHE . '.maintenance_date',
            MACH_SCHE . '.created_at',
            DB::raw("CASE WHEN " . MACH_MAINT_TYP . ".maintenance_status = '0' THEN NULL ELSE " . MACH_MAINT_TYP . ".maintenance_type END AS maintenance_type"),
            DB::raw("CASE WHEN " . MACH_MACHINE . ".status = '0' THEN NULL ELSE " . MACH_MACHINE . ".machine_name END AS machine_name"),
            DB::raw("sp.spare_parts")
        )
            ->leftJoin(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id')
            ->leftJoin(MACH_MAINT_TYP, MACH_SCHE . '.maintenance_type', '=', MACH_MAINT_TYP . '.id')
            ->leftJoin(MAS_EMP, MACH_SCHE . '.engineer_name', '=', MAS_EMP . '.user_id')
            ->leftJoinSub($sparePartsSub, 'sp', function ($join) {
                $join->on('sp.fk_main_id', '=', MACH_SCHE . '.id');
            });

        $this->applyScheduleScope($query);
        $query->where(MACH_SCHE . '.opertional_status', MACH_SCHE_STATUS['COMPLETED']);

        if (!empty(trim((string) $search))) {
            $search = trim((string) $search);
            $query->where(function ($q) use ($search) {
                $q->orWhere(MACH_SCHE . '.schedule_un_id', 'LIKE', "%{$search}%")
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                    ->orWhere(MACH_MACHINE . '.machine_name', 'LIKE', "%{$search}%")
                    ->orWhere(MACH_MAINT_TYP . '.maintenance_type', 'LIKE', "%{$search}%")
                    ->orWhere('sp.spare_parts', 'LIKE', "%{$search}%")
                    ->orWhereDate(MACH_SCHE . '.maintenance_date', DBdateformat($search))
                    ->orWhereDate(MACH_SCHE . '.created_at', DBdatetimeformat($search));
            });
        }

        return $query;
    }

     public function reportlist()
    {
        $request = request();
        $query = $this->reportBaseQuery($request->search['value'] ?? '');

        $countQuery = clone $query;
        $org_total_counts = $countQuery->count();

        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)
                ->limit((int)$request->length);
        }

        return [
            'data' => $query->get(),
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }
    public function reportexportdata()
    {
        $request = request();
        return $this->reportBaseQuery($request->search ?? '')->get();
    }
public function getscheByMonth($company = null, $location = null, $unit = null, $department = null,$start_date= null,$end_date= null)
{


    $query = DB::table(MACH_SCHE)
        ->join(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id')
        ->where(MACH_SCHE . '.status', 1)
        ->where(MACH_SCHE . '.trash', 'NO')
        ->where(MACH_MACHINE . '.status', 1)
        ->where(MACH_MACHINE . '.trash', 'NO');

    if (!empty($company)) {
        $query->where(MACH_MACHINE . '.company_id', decryptId($company));
    }

    if (!empty($location)) {
        $query->where(MACH_MACHINE . '.location_id', decryptId($location));
    }

    if (!empty($unit)) {
        $query->where(MACH_MACHINE . '.unit_id', decryptId($unit));
    }

    if (!empty($department)) {
        $query->where(MACH_MACHINE . '.department_id', decryptId($department));
    }
    if (!empty($start_date)) {
        $startDate = Carbon::parse($start_date)
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(MACH_SCHE . '.created_at', '>=', $startDate);
    }
    if (!empty($end_date)) {
        $endDate = Carbon::parse($end_date)
            ->endOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(MACH_SCHE . '.created_at', '<=', $endDate);
    }
    return $query->select(
        DB::raw('MONTH(' . MACH_SCHE . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
    )
    ->groupBy(DB::raw('MONTH(' . MACH_SCHE . '.created_at)'))
    ->orderBy(DB::raw('MONTH(' . MACH_SCHE . '.created_at)'))
    ->get();
}


 public function getScheStatusCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
{
    $query = DB::table(MACH_SCHE)
        ->join(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id')
        ->where(MACH_SCHE . '.status', 1)
        ->where(MACH_SCHE . '.trash', 'NO')
        ->where(MACH_MACHINE . '.status', 1)
        ->where(MACH_MACHINE . '.trash', 'NO');

    // Filters

    if (!empty($company_id)) {
        $query->where(MACH_MACHINE . '.company_id', decryptId($company_id));
    }

    if (!empty($location_id)) {
        $query->where(MACH_MACHINE . '.location_id', decryptId($location_id));
    }

    if (!empty($unit_id)) {
        $query->where(MACH_MACHINE . '.unit_id', decryptId($unit_id));
    }

    if (!empty($department_id)) {
        $query->where(MACH_MACHINE . '.department_id', decryptId($department_id));
    }

    if (!empty($start_date)) {
        $startDate = Carbon::parse($start_date)
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(MACH_SCHE . '.created_at', '>=', $startDate);
    }

    if (!empty($end_date)) {
        $endDate = Carbon::parse($end_date)
            ->endOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(MACH_SCHE . '.created_at', '<=', $endDate);
    }

    $results = $query
        ->select(
            MACH_SCHE . '.opertional_status',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy(MACH_SCHE . '.opertional_status')
        ->pluck('total', 'opertional_status')
        ->toArray();

    // All 3-level workflow statuses matching MACH_SCHE_STATUS
    $statusList = [
        MACH_SCHE_STATUS['SCHEDULED']         => 'Scheduled',
        MACH_SCHE_STATUS['IN_PROGRESS']       => 'In Progress',
        MACH_SCHE_STATUS['WAITING_REVIEWER']  => 'Waiting For Reviewer Approval',
        MACH_SCHE_STATUS['WAITING_VERIFIER']  => 'Waiting For Verifier Approval',
        MACH_SCHE_STATUS['WAITING_APPROVER']  => 'Waiting For Approver Approval',
        MACH_SCHE_STATUS['COMPLETED']         => 'Completed',
        MACH_SCHE_STATUS['OVERDUE']           => 'Over Due',
        MACH_SCHE_STATUS['REVIEWER_REJECTED'] => 'Reviewer Rejected',
        MACH_SCHE_STATUS['VERIFIER_REJECTED'] => 'Verifier Rejected',
        MACH_SCHE_STATUS['APPROVER_REJECTED'] => 'Approver Rejected',
    ];

    $data = [];

    foreach ($statusList as $key => $label) {
        $data[] = [
            'status_id' => $key,
            'status'    => $label,
            'count'     => $results[$key] ?? 0,
        ];
    }

    return $data;
}
 public static function getScheduleCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {

        $query = DB::table(MACH_SCHE)
        ->join(MACH_MACHINE, MACH_SCHE . '.machine_name', '=', MACH_MACHINE . '.id')
        ->where(MACH_SCHE . '.status', 1)
        ->where(MACH_SCHE . '.trash', 'NO')
        ->where(MACH_MACHINE . '.status', 1)
        ->where(MACH_MACHINE . '.trash', 'NO');

        if (!empty($company_id)) {
            $query->where(MACH_MACHINE . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(MACH_MACHINE . '.location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(MACH_MACHINE . '.unit_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(MACH_MACHINE . '.department_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_SCHE . '.created_at', '<=', $endDate);
        }

    $baseQuery = (clone $query)
        ->where(MACH_SCHE . '.status', 1);

    $ScheduleTotal = (clone $baseQuery)->count();
    $closingCount = (clone $baseQuery)
        ->where(MACH_SCHE . '.opertional_status', 4)
        ->count();
    $closingPercentage = $ScheduleTotal > 0
        ? round(($closingCount / $ScheduleTotal) * 100, 2)
        : 0;
    return [
        'schedule_total' => $ScheduleTotal,
        'schedule_closing_count' => $closingCount,
        'schedule_closing_percentage' => $closingPercentage
    ];

    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MACH_SCHE));
    }
}
