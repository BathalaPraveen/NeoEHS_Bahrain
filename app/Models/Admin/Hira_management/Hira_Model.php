<?php

namespace App\Models\Admin\Hira_management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hira_Model extends Model
{
    use  HasFactory;
    protected $table = HIRA_MAIN;
    protected $primaryKey = 'main_auto_id';
    protected $fillable = [
        'hirarc_unique_id',
        'hira_no',
        'fk_company_id',
        'fk_location_id',
        'fk_unit_id',
        'fk_department_id',
        'fk_project_id',
        'reporter_id',
        'reporter_role_id',
        'reporter',
        'reporter_designation',
        'reporter_designation_id',
        'reported_datetime',
        'review_by',
        'activity_details',
        'hira_issue_no',
        'hira_issue_date',
        'hira_revision_no',
        'hira_revision_date',
        'reported_hod_id',
        'hod_reason',
        'hod_reported_datetime',
        'reported_hsse_id',
        'hsse_reason',
        'hsse_reported_datetime',
        'hira_verifier_id',
        'hira_verifier_type_id',
        'hira_verifier_appr_rej_desc',
        'hira_verifier_datetime',
        'hira_approver_id',
        'hira_approver_type_id',
        'hira_approver_appr_rej_desc',
        'hira_approver_datetime',
        'is_closed',
        'closed_date',
        'hirarc_flow_status',
        'hirarc_status',
        'is_rejected',
        'trash',
    ];

    protected $attributes = [
        'hirarc_status' => '1',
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
        $Hira_status = Hira_status;

        $revSub = DB::table(HIRA_MAIN_LOG . ' as l1')
            ->join(DB::raw('(SELECT fk_hir_main_id, MAX(hir_app_auto_id) as max_id FROM ' . HIRA_MAIN_LOG . ' WHERE approval_type_id IN (6, 7) AND trash = "NO" GROUP BY fk_hir_main_id) as m1'), 'l1.hir_app_auto_id', '=', 'm1.max_id')
            ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', DB::raw('COALESCE(l1.approver_login_id, l1.exec_login_id)'))
            ->select(
                'l1.fk_hir_main_id',
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN COALESCE(l1.approver_login_id, l1.exec_login_id) ELSE NULL END as rev_user_id'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN COALESCE(l1.action_datetime, l1.exec_report_dt) ELSE NULL END as review_datetime'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN emp1.emp_name ELSE NULL END as reviewed_by')
            );

        $verSub = DB::table(HIRA_MAIN_LOG . ' as l2')
            ->join(DB::raw('(SELECT fk_hir_main_id, MAX(hir_app_auto_id) as max_id FROM ' . HIRA_MAIN_LOG . ' WHERE approval_type_id IN (10, 11) AND trash = "NO" GROUP BY fk_hir_main_id) as m2'), 'l2.hir_app_auto_id', '=', 'm2.max_id')
            ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', DB::raw('COALESCE(l2.approver_login_id, l2.exec_login_id)'))
            ->select(
                'l2.fk_hir_main_id',
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN COALESCE(l2.approver_login_id, l2.exec_login_id) ELSE NULL END as ver_user_id'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN COALESCE(l2.action_datetime, l2.exec_report_dt) ELSE NULL END as verifier_datetime'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN emp2.emp_name ELSE NULL END as verified_by')
            );

        $appSub = DB::table(HIRA_MAIN_LOG . ' as l3')
            ->join(DB::raw('(SELECT fk_hir_main_id, MAX(hir_app_auto_id) as max_id FROM ' . HIRA_MAIN_LOG . ' WHERE approval_type_id IN (3, 12) AND trash = "NO" GROUP BY fk_hir_main_id) as m3'), 'l3.hir_app_auto_id', '=', 'm3.max_id')
            ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', DB::raw('COALESCE(l3.approver_login_id, l3.exec_login_id)'))
            ->select(
                'l3.fk_hir_main_id',
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN COALESCE(l3.approver_login_id, l3.exec_login_id) ELSE NULL END as app_user_id'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN COALESCE(l3.action_datetime, l3.exec_report_dt) ELSE NULL END as approve_datetime'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN emp3.emp_name ELSE NULL END as approved_by')
            );

        $query = $this->select(
            HIRA_MAIN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),
            'rev_log.reviewed_by',
            'rev_log.review_datetime',
            'ver_log.verified_by',
            'ver_log.verifier_datetime',
            'app_log.approved_by',
            'app_log.approve_datetime',
        );

        $query = $query->leftJoin(COMP, HIRA_MAIN . '.fk_company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, HIRA_MAIN . '.fk_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, HIRA_MAIN . '.fk_department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, HIRA_MAIN . '.fk_unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(PRO, HIRA_MAIN . '.fk_project_id', '=', PRO . '.id');
        $query = $query->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_hir_main_id', '=', HIRA_MAIN . '.main_auto_id');
        $query = $query->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_hir_main_id', '=', HIRA_MAIN . '.main_auto_id');
        $query = $query->leftJoinSub($appSub, 'app_log', 'app_log.fk_hir_main_id', '=', HIRA_MAIN . '.main_auto_id');
        $query->leftJoin(HIRA_RISK . ' as hr', function ($join) {
            $join->on(HIRA_MAIN . '.main_auto_id', '=', 'hr.fk_hirarc_main_id')
                ->whereRaw('hr.rp_auto_id = (
                    SELECT MAX(x.rp_auto_id)
                    FROM ' . HIRA_RISK . ' x
                    WHERE x.fk_hirarc_main_id = ' . HIRA_MAIN . '.main_auto_id
                )');
        });


        // Permission-based filters
        $userRoleIds = getUserRoleId($userid);
        if (
            !empty(array_intersect($userRoleIds, $Permission['view_supadmin'])) ||
            !empty(array_intersect($userRoleIds, $Permission['reviewer'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $Permission['verifier'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $Permission['approve'] ?? []))
        ) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
        } elseif (!empty(array_intersect($userRoleIds, $Permission['view_ad']))) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
            $query->where(HIRA_MAIN . '.fk_company_id', $user_clid);
        } else {
            $query->where(HIRA_MAIN . '.hirarc_status', '1')
                ->where(HIRA_MAIN . '.reporter_id', $userid);
        }

        // Search
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(HIRA_MAIN . '.hirarc_unique_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(HIRA_MAIN . '.hira_no', 'LIKE', '%' . $search . '%');
            });
        }


        // Filters (Manual filter has priority over dashboard filter)
        $compFilter = !empty($request->cont_company) ? $request->cont_company : (!empty($request->dashboard_comp) ? $request->dashboard_comp : null);
        if (!empty($compFilter)) {
            $query->where(HIRA_MAIN . '.fk_company_id', decryptId($compFilter));
        }

        $locFilter = !empty($request->cont_location) ? $request->cont_location : (!empty($request->dashboard_loc) ? $request->dashboard_loc : null);
        if (!empty($locFilter)) {
            $query->where(HIRA_MAIN . '.fk_location_id', decryptId($locFilter));
        }

        $unitFilter = !empty($request->cont_unit) ? $request->cont_unit : (!empty($request->dashboard_unit) ? $request->dashboard_unit : null);
        if (!empty($unitFilter)) {
            $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($unitFilter));
        }

        $deptFilter = !empty($request->cont_dept) ? $request->cont_dept : (!empty($request->dashboard_department) ? $request->dashboard_department : null);
        if (!empty($deptFilter)) {
            $query->where(HIRA_MAIN . '.fk_department_id', decryptId($deptFilter));
        }

        $projFilter = !empty($request->fk_project_id) ? $request->fk_project_id : (!empty($request->dashboard_project) ? $request->dashboard_project : null);
        if (!empty($projFilter)) {
            $query->where(HIRA_MAIN . '.fk_project_id', decryptId($projFilter));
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
                $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
            } catch (\Exception $e) {}
        }

        $endDateVal = !empty($request->end_date) ? $request->end_date : (!empty($request->dashboard_end_date) ? $request->dashboard_end_date : null);
        if (!empty($endDateVal)) {
            try {
                $endDate = (strpos($endDateVal, '-') !== false && strlen(explode('-', $endDateVal)[0]) == 2)
                    ? Carbon::createFromFormat('d-m-Y', $endDateVal)->endOfDay()->format('Y-m-d H:i:s')
                    : Carbon::parse($endDateVal)->endOfDay()->format('Y-m-d H:i:s');
                $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
            } catch (\Exception $e) {}
        }

        // Status filters
        $statusFilter = ($request->has('hirarc_flow_status') && ($request->hirarc_flow_status !== '' && $request->hirarc_flow_status !== null))
            ? decryptId($request->hirarc_flow_status)
            : (($request->has('dashboard_status') && $request->dashboard_status !== '' && $request->dashboard_status !== null)
                ? (is_numeric($request->dashboard_status) ? $request->dashboard_status : decryptId($request->dashboard_status))
                : null);
        if ($statusFilter !== null && $statusFilter !== '') {
            $query->where(HIRA_MAIN . '.hirarc_flow_status', $statusFilter);
        }

        if ($request->has('dashboard_likelihood') && $request->dashboard_likelihood) {
            $query->where('hr.likelihood', $request->dashboard_likelihood);
        }

        if ($request->has('dashboard_severity') && $request->dashboard_severity) {
            $query->where('hr.severity', $request->dashboard_severity);
        }

        if ($request->has('dashboard_risk') && $request->dashboard_risk) {
            $query->where('hr.fk_haz_type_id', $request->dashboard_risk);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $query->whereMonth(
                HIRA_MAIN . '.created_at',
                (int)$request->dashboard_month
            );
        }

        $org_total_counts = $query->count();

        $query->orderBy(HIRA_MAIN . '.main_auto_id', 'DESC');
        if ($request->filled('length') && (int) $request->length !== -1) {
            $query->offset((int) ($request->start ?? 0))->limit((int) $request->length);
        }

        $data = $query->get();


        foreach ($data as $row) {
            $row->status_text = $Hira_status[$row->hirarc_flow_status] ?? '';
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


    public function deleterecord($id)
    {
        $update_data = array(
            'hirarc_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('main_auto_id', $id)->update($update_data);
    }
    public function store()
    {
        $request = request();
        // dd($request);
        $projNameThreeLetters = 'HIRA';
        $areaShortName = getLocationname(decryptId($request->cont_location));
        $areaShortTwoLetters = strtoupper(substr($areaShortName, 0, 2));
        $building_block_dirName = getDepartment(decryptId($request->cont_dept));
        $build_block_dirFirstLetter = strtoupper(substr($building_block_dirName, 0, 1));
        $lastId = $this->max('main_auto_id');
        $newId = $lastId ? $lastId + 1 : 1;
        $formattedId = str_pad($newId, 4, 0, STR_PAD_LEFT);
        $uniqueObsNumber = $projNameThreeLetters . ' - ' . $areaShortTwoLetters . ' - ' . $build_block_dirFirstLetter . $formattedId;

        $action = $request->action_type;



        $insert_array = array(
            'hirarc_unique_id' => $uniqueObsNumber,
            'reporter_id' => $request->reporter_id,
            'reporter' => $request->reporter,
            'reporter_role_id' => $request->reporter_role_id,
            'reporter_designation_id' => $request->user_desgination_id,
            'reporter_designation' => $request->DES_NAME,
            'reported_datetime' => DBdatetimeformat($request->report_datetime),
            'fk_company_id' => decryptId($request->cont_company),
            'fk_location_id' => decryptId($request->cont_location),
            'fk_unit_id' => decryptId($request->cont_unit),
            'fk_department_id' => decryptId($request->cont_dept),
            'fk_project_id' => decryptId($request->fk_project_id),
            'review_by' => $request->review_by ? decryptId($request->review_by) : null,
            'hira_no' => $request->doc_no ? $request->doc_no : null,
            'activity_details' => $request->activity_details ? $request->activity_details : null,
            'hira_issue_no' => $request->issue_no ? $request->issue_no : null,
            'hira_revision_no' => $request->revision_no ? decryptId($request->revision_no) : null,
            'hira_revision_date' => $request->revision_date ? DBdateformat($request->revision_date) : null,
            'hira_issue_date' => $request->issue_date ? DBdateformat($request->issue_date) : null,
            'hirarc_flow_status' => ($action == 1) ? '2' : '0',
            'created_by' => Auth::id()
        );
        // dd($insert_array);
        return $this->create($insert_array);
    }


    public function updateHira($id)
    {
        $request = request();
        $action = $request->action_type;
        $update_array = [
            'reporter_id' => $request->reporter_id,
            'reporter' => $request->reporter,
            'reporter_role_id' => $request->reporter_role_id,
            'reporter_designation_id' => $request->user_desgination_id,
            'reporter_designation' => $request->DES_NAME,
            'reported_datetime' => DBdatetimeformat($request->report_datetime),
            'review_by' => $request->review_by ? decryptId($request->review_by) : null,
            'hira_no' => $request->doc_no ?: null,
            'activity_details' => $request->activity_details ?: null,
            'hira_issue_no' => $request->issue_no ?: null,
            'hira_revision_no' => $request->revision_no ? decryptId($request->revision_no) : null,
            'hira_revision_date' => $request->revision_date ? DBdateformat($request->revision_date) : null,
            'hira_issue_date' => $request->issue_date ? DBdateformat($request->issue_date) : null,
            'hirarc_flow_status' => ($action == 1) ? 2 : 0,
            'updated_by' => Auth::id(),
            'updated_at' => now(),
        ];

        return $this->where('main_auto_id', $id)->update($update_array);
    }

    public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $Permission = PERMIS;
        $Hira_status = Hira_status;

        $revSub = DB::table(HIRA_MAIN_LOG . ' as l1')
            ->join(DB::raw('(SELECT fk_hir_main_id, MAX(hir_app_auto_id) as max_id FROM ' . HIRA_MAIN_LOG . ' WHERE approval_type_id IN (6, 7) AND trash = "NO" GROUP BY fk_hir_main_id) as m1'), 'l1.hir_app_auto_id', '=', 'm1.max_id')
            ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', DB::raw('COALESCE(l1.approver_login_id, l1.exec_login_id)'))
            ->select(
                'l1.fk_hir_main_id',
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN COALESCE(l1.approver_login_id, l1.exec_login_id) ELSE NULL END as rev_user_id'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN COALESCE(l1.action_datetime, l1.exec_report_dt) ELSE NULL END as review_datetime'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN emp1.emp_name ELSE NULL END as reviewed_by')
            );

        $verSub = DB::table(HIRA_MAIN_LOG . ' as l2')
            ->join(DB::raw('(SELECT fk_hir_main_id, MAX(hir_app_auto_id) as max_id FROM ' . HIRA_MAIN_LOG . ' WHERE approval_type_id IN (10, 11) AND trash = "NO" GROUP BY fk_hir_main_id) as m2'), 'l2.hir_app_auto_id', '=', 'm2.max_id')
            ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', DB::raw('COALESCE(l2.approver_login_id, l2.exec_login_id)'))
            ->select(
                'l2.fk_hir_main_id',
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN COALESCE(l2.approver_login_id, l2.exec_login_id) ELSE NULL END as ver_user_id'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN COALESCE(l2.action_datetime, l2.exec_report_dt) ELSE NULL END as verifier_datetime'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN emp2.emp_name ELSE NULL END as verified_by')
            );

        $appSub = DB::table(HIRA_MAIN_LOG . ' as l3')
            ->join(DB::raw('(SELECT fk_hir_main_id, MAX(hir_app_auto_id) as max_id FROM ' . HIRA_MAIN_LOG . ' WHERE approval_type_id IN (3, 12) AND trash = "NO" GROUP BY fk_hir_main_id) as m3'), 'l3.hir_app_auto_id', '=', 'm3.max_id')
            ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', DB::raw('COALESCE(l3.approver_login_id, l3.exec_login_id)'))
            ->select(
                'l3.fk_hir_main_id',
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN COALESCE(l3.approver_login_id, l3.exec_login_id) ELSE NULL END as app_user_id'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN COALESCE(l3.action_datetime, l3.exec_report_dt) ELSE NULL END as approve_datetime'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN emp3.emp_name ELSE NULL END as approved_by')
            );

        $query = $this->select(
            HIRA_MAIN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),
            'rev_log.reviewed_by',
            'rev_log.review_datetime',
            'ver_log.verified_by',
            'ver_log.verifier_datetime',
            'app_log.approved_by',
            'app_log.approve_datetime',
        );

        $query = $query->leftJoin(COMP, HIRA_MAIN . '.fk_company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, HIRA_MAIN . '.fk_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, HIRA_MAIN . '.fk_department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, HIRA_MAIN . '.fk_unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(PRO, HIRA_MAIN . '.fk_project_id', '=', PRO . '.id');
        $query = $query->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_hir_main_id', '=', HIRA_MAIN . '.main_auto_id');
        $query = $query->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_hir_main_id', '=', HIRA_MAIN . '.main_auto_id');
        $query = $query->leftJoinSub($appSub, 'app_log', 'app_log.fk_hir_main_id', '=', HIRA_MAIN . '.main_auto_id');
        $query->leftJoin(HIRA_RISK . ' as hr', function ($join) {
            $join->on(HIRA_MAIN . '.main_auto_id', '=', 'hr.fk_hirarc_main_id')
                ->whereRaw('hr.rp_auto_id = (
                SELECT MAX(x.rp_auto_id)
                FROM ' . HIRA_RISK . ' x
                WHERE x.fk_hirarc_main_id = ' . HIRA_MAIN . '.main_auto_id
            )');
        });


        // Permission-based filters
        $userRoleIds = getUserRoleId($userid);
        if (
            !empty(array_intersect($userRoleIds, $Permission['view_supadmin'])) ||
            !empty(array_intersect($userRoleIds, $Permission['reviewer'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $Permission['verifier'] ?? [])) ||
            !empty(array_intersect($userRoleIds, $Permission['approve'] ?? []))
        ) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
        } elseif (!empty(array_intersect($userRoleIds, $Permission['view_ad']))) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
            $query->where(HIRA_MAIN . '.fk_company_id', $user_clid);
        } else {
            $query->where(HIRA_MAIN . '.hirarc_status', '1')
                ->where(HIRA_MAIN . '.reporter_id', $userid);
        }

        // Search
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query->orWhere(HIRA_MAIN . '.hirarc_unique_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(HIRA_MAIN . '.hira_no', 'LIKE', '%' . $search . '%');
            });
        }


        // Filters (Manual filter has priority over dashboard filter)
        $compFilter = !empty($request->cont_company) ? $request->cont_company : (!empty($request->dashboard_comp) ? $request->dashboard_comp : null);
        if (!empty($compFilter)) {
            $query->where(HIRA_MAIN . '.fk_company_id', decryptId($compFilter));
        }

        $locFilter = !empty($request->cont_location) ? $request->cont_location : (!empty($request->dashboard_loc) ? $request->dashboard_loc : null);
        if (!empty($locFilter)) {
            $query->where(HIRA_MAIN . '.fk_location_id', decryptId($locFilter));
        }

        $unitFilter = !empty($request->cont_unit) ? $request->cont_unit : (!empty($request->dashboard_unit) ? $request->dashboard_unit : null);
        if (!empty($unitFilter)) {
            $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($unitFilter));
        }

        $deptFilter = !empty($request->cont_dept) ? $request->cont_dept : (!empty($request->dashboard_department) ? $request->dashboard_department : null);
        if (!empty($deptFilter)) {
            $query->where(HIRA_MAIN . '.fk_department_id', decryptId($deptFilter));
        }

        $projFilter = !empty($request->fk_project_id) ? $request->fk_project_id : (!empty($request->dashboard_project) ? $request->dashboard_project : null);
        if (!empty($projFilter)) {
            $query->where(HIRA_MAIN . '.fk_project_id', decryptId($projFilter));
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
                $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
            } catch (\Exception $e) {}
        }

        $endDateVal = !empty($request->end_date) ? $request->end_date : (!empty($request->dashboard_end_date) ? $request->dashboard_end_date : null);
        if (!empty($endDateVal)) {
            try {
                $endDate = (strpos($endDateVal, '-') !== false && strlen(explode('-', $endDateVal)[0]) == 2)
                    ? Carbon::createFromFormat('d-m-Y', $endDateVal)->endOfDay()->format('Y-m-d H:i:s')
                    : Carbon::parse($endDateVal)->endOfDay()->format('Y-m-d H:i:s');
                $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
            } catch (\Exception $e) {}
        }

        // Status filters
        $statusFilter = ($request->has('hirarc_flow_status') && ($request->hirarc_flow_status !== '' && $request->hirarc_flow_status !== null))
            ? decryptId($request->hirarc_flow_status)
            : (($request->has('dashboard_status') && $request->dashboard_status !== '' && $request->dashboard_status !== null)
                ? (is_numeric($request->dashboard_status) ? $request->dashboard_status : decryptId($request->dashboard_status))
                : null);
        if ($statusFilter !== null && $statusFilter !== '') {
            $query->where(HIRA_MAIN . '.hirarc_flow_status', $statusFilter);
        }

        if ($request->has('dashboard_likelihood') && $request->dashboard_likelihood) {
            $query->where('hr.likelihood', $request->dashboard_likelihood);
        }

        if ($request->has('dashboard_severity') && $request->dashboard_severity) {
            $query->where('hr.severity', $request->dashboard_severity);
        }

        if ($request->has('dashboard_risk') && $request->dashboard_risk) {
            $query->where('hr.fk_haz_type_id', $request->dashboard_risk);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $query->whereMonth(
                HIRA_MAIN . '.created_at',
                (int)$request->dashboard_month
            );
        }


        $org_total_counts = $query->count();

        $query->orderBy(HIRA_MAIN . '.main_auto_id', 'DESC');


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




    public function hiraApprove($id)
    {
        $request = request();

        if ($request->approve == "Approve") {
            $update_array = array(
                'reported_hod_id' => $request->fk_hira_so_login_id,
                'hod_reason' => $request->hira_approval_reason,
                'hod_reported_datetime' => now(),
                'hirarc_flow_status' => 3,
            );
        } elseif ($request->reject == "Reject") {
            $update_array = array(
                'reported_hod_id' => $request->fk_hira_so_login_id,
                'hod_reason' => $request->hira_approval_reason,
                'hirarc_flow_status' => -3,
            );
        }
        $createdRecord = $this->where('main_auto_id', $id)->update($update_array);
        return $createdRecord;
    }
    public function hiraFinalApprove($id)
    {
        $request = request();

        if ($request->approve == "Approve") {
            $update_array = array(
                'reported_hsse_id' => $request->fk_hira_so_login_id,
                'hsse_reason' => $request->hira_approval_reason,
                'hsse_reported_datetime' => now(),
                'hirarc_flow_status' => 4,
            );
        } elseif ($request->reject == "Reject") {
            $update_array = array(
                'reported_hsse_id' => $request->fk_hira_so_login_id,
                'hsse_reason' => $request->hira_approval_reason,
                'is_rejected' => 2,
                'hsse_reported_datetime' => now(),
                'hirarc_flow_status' => -4,
            );
        }
        $createdRecord = $this->where('main_auto_id', $id)->update($update_array);
        return $createdRecord;
    }

    public function mainReviewerApprove($id)
    {
        $request = request();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        $remarks = $request->main_reviewer_res ?? $request->hira_approval_reason;
        if ($isApprove) {
            $update = [
                'hirarc_flow_status'    => 6,
                'reported_hod_id'       => Auth::id(),
                'hod_reason'            => $remarks,
                'hod_reported_datetime' => now(),
                'updated_by'            => Auth::id(),
            ];
        } else {
            $update = [
                'hirarc_flow_status'    => 7,
                'reported_hod_id'       => Auth::id(),
                'hod_reason'            => $remarks,
                'hod_reported_datetime' => now(),
                'updated_by'            => Auth::id(),
            ];
        }
        return $this->where('main_auto_id', $id)->update($update);
    }

    public function mainVerifierApprove($id)
    {
        $request = request();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        $user = Auth::user();
        $remarks = $request->main_verifier_res ?? $request->hira_approval_reason;
        if ($isApprove) {
            $update = [
                'hirarc_flow_status'          => 11,
                'hira_verifier_id'            => $user->id ?? Auth::id(),
                'hira_verifier_type_id'       => $user->role ?? null,
                'hira_verifier_appr_rej_desc' => $remarks,
                'hira_verifier_datetime'      => now(),
                'updated_by'                  => Auth::id(),
            ];
        } else {
            $update = [
                'hirarc_flow_status'          => 10,
                'hira_verifier_id'            => $user->id ?? Auth::id(),
                'hira_verifier_type_id'       => $user->role ?? null,
                'hira_verifier_appr_rej_desc' => $remarks,
                'hira_verifier_datetime'      => now(),
                'updated_by'                  => Auth::id(),
            ];
        }
        return $this->where('main_auto_id', $id)->update($update);
    }

    public function mainApproverApprove($id)
    {
        $request = request();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        $user = Auth::user();
        $remarks = $request->main_approver_res ?? $request->hira_approval_reason;
        if ($isApprove) {
            $openAtarExists = DB::table(ATAR_FLOW_HIRA)
                ->where('atar_main_hira_id', $id)
                ->where('trash', 'NO')
                ->where(function ($q) {
                    $q->where('is_closed', '!=', '1')
                        ->orWhereNull('is_closed');
                })
                ->where('atar_app_status', '!=', 3)
                ->exists();

            if (!$openAtarExists) {
                $update = [
                    'hirarc_flow_status'          => 4,
                    'is_closed'                   => '1',
                    'closed_date'                 => now(),
                    'hira_approver_id'            => $user->id ?? Auth::id(),
                    'hira_approver_type_id'       => $user->role ?? null,
                    'hira_approver_appr_rej_desc' => $remarks,
                    'hira_approver_datetime'      => now(),
                    'reported_hsse_id'            => $user->id ?? Auth::id(),
                    'hsse_reason'                 => $remarks,
                    'hsse_reported_datetime'      => now(),
                    'updated_by'                  => Auth::id(),
                ];
            } else {
                $update = [
                    'hirarc_flow_status'          => 3,
                    'hira_approver_id'            => $user->id ?? Auth::id(),
                    'hira_approver_type_id'       => $user->role ?? null,
                    'hira_approver_appr_rej_desc' => $remarks,
                    'hira_approver_datetime'      => now(),
                    'reported_hsse_id'            => $user->id ?? Auth::id(),
                    'hsse_reason'                 => $remarks,
                    'hsse_reported_datetime'      => now(),
                    'updated_by'                  => Auth::id(),
                ];
            }
        } else {
            $update = [
                'hirarc_flow_status'          => 12,
                'hira_approver_id'            => $user->id ?? Auth::id(),
                'hira_approver_type_id'       => $user->role ?? null,
                'hira_approver_appr_rej_desc' => $remarks,
                'hira_approver_datetime'      => now(),
                'updated_by'                  => Auth::id(),
            ];
        }
        return $this->where('main_auto_id', $id)->update($update);
    }


    // Dashboard

    public static function getHiraCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $fk_project_id = null, $start_date = null, $end_date = null)
    {

        $query = self::query();
        if (!empty($company_id)) {
            $query->where(HIRA_MAIN . '.fk_company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(HIRA_MAIN . '.fk_location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(HIRA_MAIN . '.fk_department_id', decryptId($department_id));
        }
        if (!empty($fk_project_id)) {
            $query->where(HIRA_MAIN . '.fk_project_id', decryptId($fk_project_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
        }

        $baseQuery = (clone $query)
            ->where(HIRA_MAIN . '.hirarc_status', 1);

        $hiraTotal = (clone $baseQuery)->count();
        $closingCount = (clone $baseQuery)
            ->where(HIRA_MAIN . '.hirarc_flow_status', 4)
            ->count();
        $closingPercentage = $hiraTotal > 0
            ? round(($closingCount / $hiraTotal) * 100, 2)
            : 0;
        return [
            'hira_total' => $hiraTotal,
            'hira_closing_count' => $closingCount,
            'hira_closing_percentage' => $closingPercentage
        ];
    }


    public function gethiramonthwise($company = null, $location = null, $unit = null,  $department_id = null, $fk_project_id = null, $start_date = null, $end_date = null)
    {

        $currentYear = Carbon::now()->year;

        $query = self::query()
            ->whereYear(HIRA_MAIN . '.created_at', $currentYear)
            ->where(HIRA_MAIN . '.hirarc_status', '!=', 0);

        if (!empty($company)) {
            $query->where(HIRA_MAIN . '.fk_company_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where(HIRA_MAIN . '.fk_location_id', decryptId($location));
        }
        if (!empty($unit)) {
            $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($unit));
        }
        if (!empty($department_id)) {
            $query->where(HIRA_MAIN . '.fk_department_id', decryptId($department_id));
        }
        if (!empty($fk_project_id)) {
            $query->where(HIRA_MAIN . '.fk_project_id', decryptId($fk_project_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
        }
        return $query->select(
            DB::raw('MONTH(' . HIRA_MAIN . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . HIRA_MAIN . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . HIRA_MAIN . '.created_at)'))
            ->get();
    }


    public function HiraStatusCount($company = null, $location = null, $unit = null, $department_id = null, $fk_project_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->where(HIRA_MAIN . '.hirarc_status', 1);

        // Filters
        if (!empty($company)) {
            $query->where(HIRA_MAIN . '.fk_company_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where(HIRA_MAIN . '.fk_location_id', decryptId($location));
        }
        if (!empty($unit)) {
            $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($unit));
        }
        if (!empty($department_id)) {
            $query->where(HIRA_MAIN . '.fk_department_id', decryptId($department_id));
        }
        if (!empty($fk_project_id)) {
            $query->where(HIRA_MAIN . '.fk_project_id', decryptId($fk_project_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
        }
        $results = $query
            ->select(
                HIRA_MAIN . '.hirarc_flow_status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(HIRA_MAIN . '.hirarc_flow_status')
            ->pluck('total', 'hirarc_flow_status')
            ->toArray();

        $statusList = [
            0   => __('hira.drafted'),
            1   => __('hira.waiting_to_perform_hira'),
            2   => __('hira.waiting_for_reviewer_approval'),
            6   => __('hira.waiting_for_verifier_approval'),
            11  => __('hira.waiting_for_approver_approval'),
            3   => __('hira.approver_approved'),
            4   => __('hira.hira_completed'),
            7   => __('hira.reviewer_rejected'),
            10  => __('hira.verifier_rejected'),
            12  => __('hira.approver_rejected'),
            -3  => __('hira.reviewer_rejected'),
            -4  => __('hira.hira_rejected'),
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

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(HIRA_MAIN));
    }
}
