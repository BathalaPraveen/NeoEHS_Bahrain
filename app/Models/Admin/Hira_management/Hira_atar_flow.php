<?php

namespace App\Models\Admin\Hira_management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hira_atar_flow extends Model
{
    use  HasFactory;
    protected $table = ATAR_FLOW_HIRA;
    protected $primaryKey = 'atar_auto_id';
   protected $fillable = [
    'fk_hira_id',
    'atar_id',
    'ATAR_TYPE_ID',
    'ATAR_LANG',
    'atar_reporter_type_id',
    'atar_reporter_id',
    'atar_reporter_desig_id',
    'atar_company_id',
    'atar_unit_id',
    'atar_location_id',
    'atar_department_id',
    'atar_report_datetime',
    'atar_recommended',
    'ATAR_USEE_WHAT_RECCO',
    'atar_hsse_type_id',
    'atar_hsse_id',
    'atar_hsse_descr',
    'atar_hsse_date',
    'atar_assign_unit_id',
    'atar_assign_hod_type_id',
    'atar_assign_hod_id',
    'atar_assign_hod_date',
    'atar_assign_hod_desc',
    'atar_assign_hsse_desc',
    'atar_reject_hsse_desc',
    'atar_main_hira_id',
    'atar_fk_risk_id',
    'ATAR_INSP_SUBCAT_ID',
    'atar_final_tar_date_time',
    'cron_sent_data',
    'cron_sent_times',
    'atar_app_status',
    'atar_status',
    'trash',
    'created_on',
    'updated_on',
];


    protected $attributes = [
        'atar_status' => '1',
        'trash' => 'NO',
    ];


    public function list()
    {
        $request = request();
        // dd($request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $Permission = PERMIS;
        $Hira_atar_status = Hira_atar_status;

        $revSub = DB::table(HIRA_APP_ESC_LOG . ' as l1')
            ->join(DB::raw('(SELECT fk_atar_app_id, MAX(atar_app_auto_id) as max_id FROM ' . HIRA_APP_ESC_LOG . ' WHERE approval_type_id IN (6, 7) AND trash = "NO" GROUP BY fk_atar_app_id) as m1'), 'l1.atar_app_auto_id', '=', 'm1.max_id')
            ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', DB::raw('COALESCE(l1.approver_login_id, l1.fk_uh_login_id, l1.exec_login_id)'))
            ->select(
                'l1.fk_atar_app_id',
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN COALESCE(l1.approver_login_id, l1.fk_uh_login_id, l1.exec_login_id) ELSE NULL END as rev_user_id'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN COALESCE(l1.approver_report_dt, l1.fk_uh_datetime, l1.exec_report_dt) ELSE NULL END as review_datetime'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN emp1.emp_name ELSE NULL END as reviewed_by')
            );

        $verSub = DB::table(HIRA_APP_ESC_LOG . ' as l2')
            ->join(DB::raw('(SELECT fk_atar_app_id, MAX(atar_app_auto_id) as max_id FROM ' . HIRA_APP_ESC_LOG . ' WHERE approval_type_id IN (10, 11) AND trash = "NO" GROUP BY fk_atar_app_id) as m2'), 'l2.atar_app_auto_id', '=', 'm2.max_id')
            ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', DB::raw('COALESCE(l2.approver_login_id, l2.fk_uh_login_id, l2.exec_login_id)'))
            ->select(
                'l2.fk_atar_app_id',
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN COALESCE(l2.approver_login_id, l2.fk_uh_login_id, l2.exec_login_id) ELSE NULL END as ver_user_id'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN COALESCE(l2.approver_report_dt, l2.fk_uh_datetime, l2.exec_report_dt) ELSE NULL END as verifier_datetime'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN emp2.emp_name ELSE NULL END as verified_by')
            );

        $appSub = DB::table(HIRA_APP_ESC_LOG . ' as l3')
            ->join(DB::raw('(SELECT fk_atar_app_id, MAX(atar_app_auto_id) as max_id FROM ' . HIRA_APP_ESC_LOG . ' WHERE approval_type_id IN (3, 12) AND trash = "NO" GROUP BY fk_atar_app_id) as m3'), 'l3.atar_app_auto_id', '=', 'm3.max_id')
            ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', DB::raw('COALESCE(l3.approver_login_id, l3.fk_uh_login_id, l3.exec_login_id)'))
            ->select(
                'l3.fk_atar_app_id',
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN COALESCE(l3.approver_login_id, l3.fk_uh_login_id, l3.exec_login_id) ELSE NULL END as app_user_id'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN COALESCE(l3.approver_report_dt, l3.fk_uh_datetime, l3.exec_report_dt) ELSE NULL END as approve_datetime'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN emp3.emp_name ELSE NULL END as approved_by')
            );

        $query = $this->select(
            ATAR_FLOW_HIRA . '.atar_auto_id',
            ATAR_FLOW_HIRA . '.atar_id',
            ATAR_FLOW_HIRA . '.atar_company_id',
            ATAR_FLOW_HIRA . '.atar_location_id',
            ATAR_FLOW_HIRA . '.atar_unit_id',
            ATAR_FLOW_HIRA . '.atar_department_id',
            ATAR_FLOW_HIRA . '.atar_report_datetime',
            ATAR_FLOW_HIRA . '.atar_final_tar_date_time',
            ATAR_FLOW_HIRA . '.atar_app_status',
            ATAR_FLOW_HIRA . '.atar_assign_hod_date',
            ATAR_FLOW_HIRA . '.atar_hsse_date',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . MAS_EMP .".status = '0' THEN NULL ELSE " . MAS_EMP .".emp_name END AS responsibe_person_name"),
            'rev_log.reviewed_by',
            'rev_log.review_datetime',
            'ver_log.verified_by',
            'ver_log.verifier_datetime',
            'app_log.approved_by',
            'app_log.approve_datetime',
        );

        $query = $query->leftJoin(COMP, ATAR_FLOW_HIRA . '.atar_company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, ATAR_FLOW_HIRA . '.atar_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, ATAR_FLOW_HIRA . '.atar_department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, ATAR_FLOW_HIRA . '.atar_unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(HIRA_MAIN, ATAR_FLOW_HIRA . '.atar_main_hira_id', '=', HIRA_MAIN . '.main_auto_id');
        $query = $query->leftJoin(MAS_EMP, ATAR_FLOW_HIRA . '.atar_assign_hod_id', '=', MAS_EMP . '.user_id');
        $query = $query->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_atar_app_id', '=', ATAR_FLOW_HIRA . '.atar_auto_id');
        $query = $query->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_atar_app_id', '=', ATAR_FLOW_HIRA . '.atar_auto_id');
        $query = $query->leftJoinSub($appSub, 'app_log', 'app_log.fk_atar_app_id', '=', ATAR_FLOW_HIRA . '.atar_auto_id');


        // Permission-based filters
        $userRoleIds = getUserRoleId($userid);
        if (
            !empty(array_intersect($userRoleIds, $Permission['view_supadmin'])) ||
            !empty(array_intersect($userRoleIds, $Permission['reviewer'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $Permission['verifier'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $Permission['approve'] ?? []))
        ) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
        } elseif (!empty(array_intersect($userRoleIds, $Permission['view_ad']))) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', $user_clid);
        } else {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1')
                ->where(function ($q) use ($userid) {
                    $q->where(ATAR_FLOW_HIRA . '.atar_reporter_id', $userid)
                        ->orWhere(ATAR_FLOW_HIRA . '.atar_assign_hod_id', $userid);
                });
        }

        // Search
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(ATAR_FLOW_HIRA . '.atar_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(ATAR_FLOW_HIRA . '.atar_report_datetime', DBdateformat($search))
                    ->orWhereDate(ATAR_FLOW_HIRA . '.created_at', DBdatetimeformat($search));

            });
        }


        // Filters (Manual filter has priority over dashboard filter)
        $compFilter = !empty($request->cont_company) ? $request->cont_company : (!empty($request->dashboard_comp) ? $request->dashboard_comp : null);
        if (!empty($compFilter)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', decryptId($compFilter));
        }

        $locFilter = !empty($request->cont_location) ? $request->cont_location : (!empty($request->dashboard_loc) ? $request->dashboard_loc : null);
        if (!empty($locFilter)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_location_id', decryptId($locFilter));
        }

        $unitFilter = !empty($request->cont_unit) ? $request->cont_unit : (!empty($request->dashboard_unit) ? $request->dashboard_unit : null);
        if (!empty($unitFilter)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_unit_id', decryptId($unitFilter));
        }

        $deptFilter = !empty($request->cont_dept) ? $request->cont_dept : (!empty($request->dashboard_department) ? $request->dashboard_department : null);
        if (!empty($deptFilter)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_department_id', decryptId($deptFilter));
        }

        $projFilter = !empty($request->fk_project_id) ? $request->fk_project_id : (!empty($request->dashboard_project) ? $request->dashboard_project : null);
        if (!empty($projFilter)) {
            $query->where(HIRA_MAIN . '.fk_project_id', decryptId($projFilter));
        }
        if ($request->has('hira_assigner_id') && $request->hira_assigner_id) {
            $query->where(ATAR_FLOW_HIRA . '.atar_assign_hod_id', decryptId($request->hira_assigner_id));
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

        // Date filters
        $startDateVal = !empty($request->start_date) ? $request->start_date : (!empty($request->dashboard_start_date) ? $request->dashboard_start_date : null);
        if (!empty($startDateVal)) {
            try {
                $startDate = (strpos($startDateVal, '-') !== false && strlen(explode('-', $startDateVal)[0]) == 2)
                    ? Carbon::createFromFormat('d-m-Y', $startDateVal)->startOfDay()->format('Y-m-d H:i:s')
                    : Carbon::parse($startDateVal)->startOfDay()->format('Y-m-d H:i:s');
                $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
            } catch (\Exception $e) {}
        }

        $endDateVal = !empty($request->end_date) ? $request->end_date : (!empty($request->dashboard_end_date) ? $request->dashboard_end_date : null);
        if (!empty($endDateVal)) {
            try {
                $endDate = (strpos($endDateVal, '-') !== false && strlen(explode('-', $endDateVal)[0]) == 2)
                    ? Carbon::createFromFormat('d-m-Y', $endDateVal)->endOfDay()->format('Y-m-d H:i:s')
                    : Carbon::parse($endDateVal)->endOfDay()->format('Y-m-d H:i:s');
                $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
            } catch (\Exception $e) {}
        }

        // Status filters
        $statusFilter = ($request->has('atar_app_status') && ($request->atar_app_status !== '' && $request->atar_app_status !== null))
            ? decryptId($request->atar_app_status)
            : (($request->has('dashboard_status') && $request->dashboard_status !== '' && $request->dashboard_status !== null)
                ? (is_numeric($request->dashboard_status) ? $request->dashboard_status : decryptId($request->dashboard_status))
                : null);
        if ($statusFilter !== null && $statusFilter !== '') {
            $query->where(ATAR_FLOW_HIRA . '.atar_app_status', $statusFilter);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $query->whereMonth(
                ATAR_FLOW_HIRA . '.created_at',
                (int)$request->dashboard_month
            );
        }


        $org_total_counts = $query->count();

        $query->orderBy(ATAR_FLOW_HIRA . '.atar_auto_id', 'DESC');
        if ($request->filled('length') && (int) $request->length !== -1) {
            $query->offset((int) ($request->start ?? 0))->limit((int) $request->length);
        }

        $data = $query->get();

        foreach ($data as $row) {
            $row->status_text = $Hira_atar_status[$row->atar_app_status] ?? '';
            $row->reviewed_by = !empty($row->reviewed_by) ? $row->reviewed_by : '-';
            $row->review_datetime = !empty($row->review_datetime) ? Displaydatetimeformat($row->review_datetime) : '-';
            $row->verified_by = !empty($row->verified_by) ? $row->verified_by : '-';
            $row->verifier_datetime = !empty($row->verifier_datetime) ? Displaydatetimeformat($row->verifier_datetime) : '-';
            $row->approved_by = !empty($row->approved_by) ? $row->approved_by : '-';
            $row->approve_datetime = !empty($row->approve_datetime) ? Displaydatetimeformat($row->approve_datetime) : '-';
        }
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }



    public function exportdata()
    {
          $request = request();
        // dd($request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $Permission = PERMIS;
        $Hira_atar_status = Hira_atar_status;

        $revSub = DB::table(HIRA_APP_ESC_LOG . ' as l1')
            ->join(DB::raw('(SELECT fk_atar_app_id, MAX(atar_app_auto_id) as max_id FROM ' . HIRA_APP_ESC_LOG . ' WHERE approval_type_id IN (6, 7) AND trash = "NO" GROUP BY fk_atar_app_id) as m1'), 'l1.atar_app_auto_id', '=', 'm1.max_id')
            ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', DB::raw('COALESCE(l1.approver_login_id, l1.fk_uh_login_id, l1.exec_login_id)'))
            ->select(
                'l1.fk_atar_app_id',
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN COALESCE(l1.approver_login_id, l1.fk_uh_login_id, l1.exec_login_id) ELSE NULL END as rev_user_id'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN COALESCE(l1.approver_report_dt, l1.fk_uh_datetime, l1.exec_report_dt) ELSE NULL END as review_datetime'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN emp1.emp_name ELSE NULL END as reviewed_by')
            );

        $verSub = DB::table(HIRA_APP_ESC_LOG . ' as l2')
            ->join(DB::raw('(SELECT fk_atar_app_id, MAX(atar_app_auto_id) as max_id FROM ' . HIRA_APP_ESC_LOG . ' WHERE approval_type_id IN (10, 11) AND trash = "NO" GROUP BY fk_atar_app_id) as m2'), 'l2.atar_app_auto_id', '=', 'm2.max_id')
            ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', DB::raw('COALESCE(l2.approver_login_id, l2.fk_uh_login_id, l2.exec_login_id)'))
            ->select(
                'l2.fk_atar_app_id',
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN COALESCE(l2.approver_login_id, l2.fk_uh_login_id, l2.exec_login_id) ELSE NULL END as ver_user_id'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN COALESCE(l2.approver_report_dt, l2.fk_uh_datetime, l2.exec_report_dt) ELSE NULL END as verifier_datetime'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN emp2.emp_name ELSE NULL END as verified_by')
            );

        $appSub = DB::table(HIRA_APP_ESC_LOG . ' as l3')
            ->join(DB::raw('(SELECT fk_atar_app_id, MAX(atar_app_auto_id) as max_id FROM ' . HIRA_APP_ESC_LOG . ' WHERE approval_type_id IN (3, 12) AND trash = "NO" GROUP BY fk_atar_app_id) as m3'), 'l3.atar_app_auto_id', '=', 'm3.max_id')
            ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', DB::raw('COALESCE(l3.approver_login_id, l3.fk_uh_login_id, l3.exec_login_id)'))
            ->select(
                'l3.fk_atar_app_id',
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN COALESCE(l3.approver_login_id, l3.fk_uh_login_id, l3.exec_login_id) ELSE NULL END as app_user_id'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN COALESCE(l3.approver_report_dt, l3.fk_uh_datetime, l3.exec_report_dt) ELSE NULL END as approve_datetime'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN emp3.emp_name ELSE NULL END as approved_by')
            );

        $query = $this->select(
            ATAR_FLOW_HIRA . '.atar_auto_id',
            ATAR_FLOW_HIRA . '.atar_id',
            ATAR_FLOW_HIRA . '.atar_company_id',
            ATAR_FLOW_HIRA . '.atar_location_id',
            ATAR_FLOW_HIRA . '.atar_unit_id',
            ATAR_FLOW_HIRA . '.atar_department_id',
            ATAR_FLOW_HIRA . '.atar_report_datetime',
            ATAR_FLOW_HIRA . '.atar_final_tar_date_time',
            ATAR_FLOW_HIRA . '.atar_app_status',
            ATAR_FLOW_HIRA . '.atar_assign_hod_id',
            ATAR_FLOW_HIRA . '.atar_assign_hod_date',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . MAS_EMP .".status = '0' THEN NULL ELSE " . MAS_EMP .".emp_name END AS responsibe_person_name"),
            'rev_log.reviewed_by',
            'rev_log.review_datetime',
            'ver_log.verified_by',
            'ver_log.verifier_datetime',
            'app_log.approved_by',
            'app_log.approve_datetime',
        );

        $query = $query->leftJoin(COMP, ATAR_FLOW_HIRA . '.atar_company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, ATAR_FLOW_HIRA . '.atar_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, ATAR_FLOW_HIRA . '.atar_department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, ATAR_FLOW_HIRA . '.atar_unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(HIRA_MAIN, ATAR_FLOW_HIRA . '.atar_main_hira_id', '=', HIRA_MAIN . '.main_auto_id');
        $query = $query->leftJoin(MAS_EMP, ATAR_FLOW_HIRA . '.atar_assign_hod_id', '=', MAS_EMP . '.user_id');
        $query = $query->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_atar_app_id', '=', ATAR_FLOW_HIRA . '.atar_auto_id');
        $query = $query->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_atar_app_id', '=', ATAR_FLOW_HIRA . '.atar_auto_id');
        $query = $query->leftJoinSub($appSub, 'app_log', 'app_log.fk_atar_app_id', '=', ATAR_FLOW_HIRA . '.atar_auto_id');


        // Permission-based filters
        $userRoleIds = getUserRoleId($userid);
        if (
            !empty(array_intersect($userRoleIds, $Permission['view_supadmin'])) ||
            !empty(array_intersect($userRoleIds, $Permission['reviewer'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $Permission['verifier'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $Permission['approve'] ?? []))
        ) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
        } elseif (!empty(array_intersect($userRoleIds, $Permission['view_ad']))) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', $user_clid);
        } else {
          $query->where(ATAR_FLOW_HIRA . '.atar_status', '1')
                ->where(function ($q) use ($userid) {
                    $q->where(ATAR_FLOW_HIRA . '.atar_reporter_id', $userid)
                        ->orWhere(ATAR_FLOW_HIRA . '.atar_assign_hod_id', $userid);
           });

        }

        // Search
        if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                $query->orWhere(ATAR_FLOW_HIRA . '.atar_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(ATAR_FLOW_HIRA . '.atar_report_datetime', DBdateformat($search))
                    ->orWhereDate(ATAR_FLOW_HIRA . '.created_at', DBdatetimeformat($search));

            });
        }


        // Filters (Manual filter has priority over dashboard filter)
        $compFilter = !empty($request->cont_company) ? $request->cont_company : (!empty($request->dashboard_comp) ? $request->dashboard_comp : null);
        if (!empty($compFilter)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', decryptId($compFilter));
        }

        $locFilter = !empty($request->cont_location) ? $request->cont_location : (!empty($request->dashboard_loc) ? $request->dashboard_loc : null);
        if (!empty($locFilter)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_location_id', decryptId($locFilter));
        }

        $unitFilter = !empty($request->cont_unit) ? $request->cont_unit : (!empty($request->dashboard_unit) ? $request->dashboard_unit : null);
        if (!empty($unitFilter)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_unit_id', decryptId($unitFilter));
        }

        $deptFilter = !empty($request->cont_dept) ? $request->cont_dept : (!empty($request->dashboard_department) ? $request->dashboard_department : null);
        if (!empty($deptFilter)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_department_id', decryptId($deptFilter));
        }

        if ($request->has('hira_assigner_id') && $request->hira_assigner_id) {
            $query->where(ATAR_FLOW_HIRA . '.atar_assign_hod_id', decryptId($request->hira_assigner_id));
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

        // Date filters
        $startDateVal = !empty($request->start_date) ? $request->start_date : (!empty($request->dashboard_start_date) ? $request->dashboard_start_date : null);
        if (!empty($startDateVal)) {
            try {
                $startDate = (strpos($startDateVal, '-') !== false && strlen(explode('-', $startDateVal)[0]) == 2)
                    ? Carbon::createFromFormat('d-m-Y', $startDateVal)->startOfDay()->format('Y-m-d H:i:s')
                    : Carbon::parse($startDateVal)->startOfDay()->format('Y-m-d H:i:s');
                $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
            } catch (\Exception $e) {}
        }

        $endDateVal = !empty($request->end_date) ? $request->end_date : (!empty($request->dashboard_end_date) ? $request->dashboard_end_date : null);
        if (!empty($endDateVal)) {
            try {
                $endDate = (strpos($endDateVal, '-') !== false && strlen(explode('-', $endDateVal)[0]) == 2)
                    ? Carbon::createFromFormat('d-m-Y', $endDateVal)->endOfDay()->format('Y-m-d H:i:s')
                    : Carbon::parse($endDateVal)->endOfDay()->format('Y-m-d H:i:s');
                $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
            } catch (\Exception $e) {}
        }

        // Status filters
        $statusFilter = ($request->has('atar_app_status') && ($request->atar_app_status !== '' && $request->atar_app_status !== null))
            ? decryptId($request->atar_app_status)
            : (($request->has('dashboard_status') && $request->dashboard_status !== '' && $request->dashboard_status !== null)
                ? (is_numeric($request->dashboard_status) ? $request->dashboard_status : decryptId($request->dashboard_status))
                : null);
        if ($statusFilter !== null && $statusFilter !== '') {
            $query->where(ATAR_FLOW_HIRA . '.atar_app_status', $statusFilter);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $query->whereMonth(
                ATAR_FLOW_HIRA . '.created_at',
                (int)$request->dashboard_month
            );
        }




        $org_total_counts = $query->count();

        $query->orderBy(ATAR_FLOW_HIRA . '.atar_auto_id', 'DESC');

        $data = $query->get();

        foreach ($data as $row) {
            $row->reviewed_by = !empty($row->reviewed_by) ? $row->reviewed_by : '-';
            $row->review_datetime = !empty($row->review_datetime) ? Displaydatetimeformat($row->review_datetime) : '-';
            $row->verified_by = !empty($row->verified_by) ? $row->verified_by : '-';
            $row->verifier_datetime = !empty($row->verifier_datetime) ? Displaydatetimeformat($row->verifier_datetime) : '-';
            $row->approved_by = !empty($row->approved_by) ? $row->approved_by : '-';
            $row->approve_datetime = !empty($row->approve_datetime) ? Displaydatetimeformat($row->approve_datetime) : '-';
        }

        //  dd(last_query());
        return $data;
    }





    public function deleterecord($id)
    {
        $update_data = array(
            'atar_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('atar_auto_id', $id)->update($update_data);
    }



 public function hirastatus($id)
 {
    $request = request();
    // dd(   $request );
    $user_id = Auth::id();
    $atar_hsse_type_id = getUserRoleId($user_id)[0] ?? null;
    $atar_hsse_id      = $user_id;
    $unitDatasId       = $request->atar_assign_unit_id;
    $hodDatasGroupId   = getUserRoleId($unitDatasId)[0] ?? null;
    $givenDate = !empty($request->atar_hsse_date)
        ? date("Y-m-d", strtotime($request->atar_hsse_date))
        : null;

    $currenttime = date("H:i:s");

    $finalTargetDateTime = null; // default

    if (!empty($givenDate)) {

        $timestamp1 = strtotime($givenDate);
        $timestamp2 = strtotime(date("Y-m-d"));

        if ($timestamp1 === $timestamp2) {
            $finalTargetDateTime = $givenDate . " 23:59:00";
        } else {
            $finalTargetDateTime = $givenDate . " " . $currenttime;
        }
    }

    $id=$request->atar_auto_id;
    $cronSentData    = DB::table(ATAR_FLOW_HIRA)->select('cron_sent_times')->where('atar_auto_id', $id)->first();
    $cron_sent_times = $cronSentData?->cron_sent_times ?? 0;

    if ($cron_sent_times < cronTo_PlantHead_Escalation_Times) {
        $sentCnt = $cron_sent_times + 1;
    } else {
        $sentCnt = $cron_sent_times;
    }

    if ($sentCnt == 1) {
        $stat = $request->atar_app_statusS;
    } else {
        $stat = '4';
    }

    $update_array = array(
        'atar_hsse_type_id'         => $atar_hsse_type_id ?? null,
        'atar_hsse_id'              => $atar_hsse_id ?? null,
        'atar_hsse_descr'           => $request->assigner_desc ?? null,
        'atar_hsse_date'            => $request->atar_assigner_target_date ? DBdateformat($request->atar_assigner_target_date) : null,
        'atar_app_status'           => $stat ?? null,
        'atar_assign_hod_type_id'   => $hodDatasGroupId ?? null,
        'atar_assign_hod_id'        => $unitDatasId ?? null,
        'atar_assign_unit_id'       => $unitDatasId ?? null,
        'atar_final_tar_date_time' => $finalTargetDateTime ?? null,
        'updated_by'                => Auth::id()
    );

        return $this->where('atar_auto_id', $id)->update($update_array);
    }
    public function hiraaction($id)
    {
        $request = request();
        $cronDate = todayDbdate();
            $update_array = array(
                'atar_assign_hod_date' => $cronDate,
                'atar_app_status' => 5,
                'atar_assign_hod_desc' =>$request->atar_assigner_desc,
                'updated_by' => Auth::id()
            );

        return $this->where('atar_auto_id', $id)->update($update_array);
    }


    public function hirafinalapprove($id)
    {
        $request = request();
        if($request->approve == "Approve")
        {
            $update_array = array(
                'atar_app_status' => 3,
                'atar_assign_hsse_desc' =>$request->atar_assign_hsse_desc,
                'updated_by' => Auth::id()
            );
        }
        elseif($request->reject == "Reject")
        {
            $update_array = array(
                'atar_app_status' => 7,
                'atar_assign_hsse_desc' =>$request->atar_assign_hsse_desc,
                'updated_by' => Auth::id()
            );
        }
         $createdRecord = $this->where('atar_auto_id', $id)->update($update_array);
        return $createdRecord;
    }

    public function hiraReviewerApprove($id)
    {
        $request = request();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        if ($isApprove) {
            $update = [
                'atar_app_status' => 6,
                'updated_by' => Auth::id(),
            ];
        } else {
            $update = [
                'atar_app_status' => 7,
                'updated_by' => Auth::id(),
            ];
        }
        return $this->where('atar_auto_id', $id)->update($update);
    }

    public function hiraVerifierApprove($id)
    {
        $request = request();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        if ($isApprove) {
            $update = [
                'atar_app_status' => 11,
                'updated_by' => Auth::id(),
            ];
        } else {
            $update = [
                'atar_app_status' => 10,
                'updated_by' => Auth::id(),
            ];
        }
        return $this->where('atar_auto_id', $id)->update($update);
    }

    public function hiraApproverApprove($id)
    {
        $request = request();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        if ($isApprove) {
            $update = [
                'atar_app_status' => 3,
                'is_closed' => '1',
                'closed_date' => now(),
                'updated_by' => Auth::id(),
            ];
        } else {
            $update = [
                'atar_app_status' => 12,
                'updated_by' => Auth::id(),
            ];
        }
        return $this->where('atar_auto_id', $id)->update($update);
    }


        // Dashboard


     public static function getHiraAtarCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {

        $query = self::query();
        if (!empty($company_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_unit_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_department_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
        }

        $baseQuery = (clone $query)
            ->where(ATAR_FLOW_HIRA . '.atar_status', 1);

        $hiraTotal = (clone $baseQuery)->count();
        $closingCount = (clone $baseQuery)
            ->whereIn(ATAR_FLOW_HIRA . '.atar_app_status', [3, 9])
            ->count();
        $closingPercentage = $hiraTotal > 0
            ? round(($closingCount / $hiraTotal) * 100, 2)
            : 0;
        return [
            'hira_atar_total' => $hiraTotal,
            'hira_atar_closing_count' => $closingCount,
            'hira_atar_closing_percentage' => $closingPercentage
        ];

    }




       public function getatarmonthwise( $company_id = null, $location_id = null,$unit_id = null,  $department_id = null,$fk_project_id = null,$start_date= null,$end_date= null) {

        $currentYear = Carbon::now()->year;

        $query = self::query()
            ->whereYear(ATAR_FLOW_HIRA . '.created_at', $currentYear)
            ->where(ATAR_FLOW_HIRA . '.atar_status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_unit_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_department_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
        }
        return $query->select(
        DB::raw('MONTH(' . ATAR_FLOW_HIRA . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
        )
        ->groupBy(DB::raw('MONTH(' . ATAR_FLOW_HIRA . '.created_at)'))
        ->orderBy(DB::raw('MONTH(' . ATAR_FLOW_HIRA . '.created_at)'))
        ->get();
    }


     public function AtarStatusCount($company_id = null, $location_id = null,$unit_id = null,  $department_id = null,$fk_project_id = null,$start_date= null,$end_date= null)
        {
            $query = self::query()
                ->where(ATAR_FLOW_HIRA . '.atar_status', 1);

            // Filters

            if (!empty($company_id)) {
                $query->where(ATAR_FLOW_HIRA . '.atar_company_id', decryptId($company_id));
            }

            if (!empty($location_id)) {
                $query->where(ATAR_FLOW_HIRA . '.atar_location_id', decryptId($location_id));
            }

            if (!empty($unit_id)) {
                $query->where(ATAR_FLOW_HIRA . '.atar_unit_id', decryptId($unit_id));
            }
            if (!empty($department_id)) {
                $query->where(ATAR_FLOW_HIRA . '.atar_department_id', decryptId($department_id));
            }

            if (!empty($start_date)) {
                $startDate = Carbon::parse($start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
            }

            if (!empty($end_date)) {
                $endDate = Carbon::parse($end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
            }
            $results = $query
                ->select(
                    ATAR_FLOW_HIRA . '.atar_app_status',
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy(ATAR_FLOW_HIRA . '.atar_app_status')
                ->pluck('total', 'atar_app_status')
                ->toArray();

            $statusList = [
                1  => __('hira.pending'),
                2  => __('hira.irrelevant'),
                4  => __('hira.ca_pending'),
                5  => __('hira.waiting_for_reviewer_approval'),
                6  => __('hira.waiting_for_verifier_approval'),
                11 => __('hira.waiting_for_approver_approval'),
                3  => __('hira.approved_closed'),
                7  => __('hira.reviewer_rejected'),
                10 => __('hira.verifier_rejected'),
                12 => __('hira.approver_rejected'),
                8  => __('hira.overdue'),
                9  => __('hira.closed'),
            ];

            $data = [];
            foreach ($statusList as $code => $label) {
                $count = (int) ($results[$code] ?? 0);
                if ($count > 0) {
                    $data[] = [
                        'status'      => $label,
                        'status_code' => $code,
                        'count'       => $count,
                    ];
                }
            }

            return $data;
        }


 public function cronstatus($taskDetails)
    {
        $currentDate = todayDbdate();
        $caid = $taskDetails['atar_auto_id'];
        $status_log = [
            "audit_app_status" => '8',
            'cron_sent_data' => $currentDate,
            'updated_by' => Auth::id()
        ];
        return $this->where('nc_id', $caid)->update($status_log);
    }


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(ATAR_FLOW_HIRA));
    }
}
