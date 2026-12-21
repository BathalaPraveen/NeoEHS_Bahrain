<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class Incident_Investigation extends Model
{
    use  HasFactory;
    protected $table = INS_INVESTIGATION;
    protected $primaryKey = 'incident_investigation_id';
    protected $fillable = [
        'incident_notify_id',
        'incident_work_related',
        'activity',
        'emp_cont',
        'inc_classification',
        'inc_authority_involved',
        'authority_involved_detail',
        'injured_person',
        'injured_person_cont',
        'asset_details',
        'competency_records',
        'immediate_causes',
        'possible_root_causes',
        'contribute_causal_factor',
        'root_cause_analysis',
        'hazard_risk_identify',
        'accitent_avoidable',
        'accitent_avoidable_des',
        'invest_proposed_action',
        'investigation_status',
        'sumbit_process',
        'prepared_by',
        'prepared_remark',
        'prepared_date',
        'prepared_status',
        'reviewed_by',
        'reviewed_remark',
        'reviewed_date',
        'reviewed_status',
        'verified_by',
        'verified_remark',
        'verified_date',
        'verified_status',
        'approved_status',
        'approved_by',
        'approved_remark',
        'approved_date',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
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
        $userRoles = getUserRoleId($user->id);
        $user_clid = $user->department_id;
        $search = '';
        $userid = $user->id;
        $IncidentPermission = INCPERM;

        $revSub = DB::table(INV_APP_LOG . ' as l1')
            ->join(DB::raw('(SELECT investigation_id, MAX(inv_app_main_id) as max_id FROM ' . INV_APP_LOG . ' WHERE approval_type_id IN (1, 2) AND trash = "NO" GROUP BY investigation_id) as m1'), 'l1.inv_app_main_id', '=', 'm1.max_id')
            ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', 'l1.approver_log_id')
            ->select(
                'l1.investigation_id',
                DB::raw('CASE WHEN l1.approval_type_id = 1 THEN l1.approver_log_id ELSE NULL END as rev_user_id'),
                DB::raw('CASE WHEN l1.approval_type_id = 1 THEN l1.approval_date_time ELSE NULL END as review_datetime'),
                DB::raw('CASE WHEN l1.approval_type_id = 1 THEN emp1.emp_name ELSE NULL END as reviewed_by')
            );

        $verSub = DB::table(INV_APP_LOG . ' as l2')
            ->join(DB::raw('(SELECT investigation_id, MAX(inv_app_main_id) as max_id FROM ' . INV_APP_LOG . ' WHERE approval_type_id IN (3, 4) AND trash = "NO" GROUP BY investigation_id) as m2'), 'l2.inv_app_main_id', '=', 'm2.max_id')
            ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', 'l2.approver_log_id')
            ->select(
                'l2.investigation_id',
                DB::raw('CASE WHEN l2.approval_type_id = 3 THEN l2.approver_log_id ELSE NULL END as ver_user_id'),
                DB::raw('CASE WHEN l2.approval_type_id = 3 THEN l2.approval_date_time ELSE NULL END as verifier_datetime'),
                DB::raw('CASE WHEN l2.approval_type_id = 3 THEN emp2.emp_name ELSE NULL END as verified_by')
            );

        $appSub = DB::table(INV_APP_LOG . ' as l3')
            ->join(DB::raw('(SELECT investigation_id, MAX(inv_app_main_id) as max_id FROM ' . INV_APP_LOG . ' WHERE approval_type_id IN (5, 6) AND trash = "NO" GROUP BY investigation_id) as m3'), 'l3.inv_app_main_id', '=', 'm3.max_id')
            ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', 'l3.approver_log_id')
            ->select(
                'l3.investigation_id',
                DB::raw('CASE WHEN l3.approval_type_id = 5 THEN l3.approver_log_id ELSE NULL END as app_user_id'),
                DB::raw('CASE WHEN l3.approval_type_id = 5 THEN l3.approval_date_time ELSE NULL END as approve_datetime'),
                DB::raw('CASE WHEN l3.approval_type_id = 5 THEN emp3.emp_name ELSE NULL END as approved_by')
            );

        $query = $this->select(
            INS_INVESTIGATION . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("(SELECT GROUP_CONCAT(CASE WHEN event_type_status = '0' THEN NULL ELSE event_type_name END SEPARATOR ', ')
            FROM " . MAS_EVN_TYP . "
            WHERE FIND_IN_SET(event_type_id, " . MAIN_INS_NOTIF . ".event_type_ids)) AS event_type_names"),
            'rev_log.reviewed_by as log_reviewed_by',
            'rev_log.review_datetime as log_review_datetime',
            'ver_log.verified_by as log_verified_by',
            'ver_log.verifier_datetime as log_verifier_datetime',
            'app_log.approved_by as log_approved_by',
            'app_log.approve_datetime as log_approve_datetime',
        );
        $query->addSelect([
            INS_INVESTIGATION . '.incident_notify_id',
            MAIN_INS_NOTIF . '.incident_id',
            MAIN_INS_NOTIF . '.incident_notify_id',
            MAIN_INS_NOTIF . '.location_id',
            MAIN_INS_NOTIF . '.specific_location_id',
            MAIN_INS_NOTIF . '.dept_id',
            MAIN_INS_NOTIF . '.event_date',
            MAIN_INS_NOTIF . '.event_time',
            MAIN_INS_NOTIF . '.event_report_name',
            MAIN_INS_NOTIF . '.ins_app_status',
            MAIN_INS_NOTIF . '.lead_investigator_id',
        ]);
        $query->where(INS_INVESTIGATION . '.status', '!=', 0);
        $query = $query->leftJoin(MAIN_INS_NOTIF, INS_INVESTIGATION . '.incident_notify_id', '=', MAIN_INS_NOTIF . '.incident_id');
        $query = $query->leftJoin(COMP, MAIN_INS_NOTIF . '.company_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, MAIN_INS_NOTIF . '.location_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, MAIN_INS_NOTIF . '.specific_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, MAIN_INS_NOTIF . '.dept_id', '=', DEPT . '.id');
        $query = $query->leftJoinSub($revSub, 'rev_log', 'rev_log.investigation_id', '=', INS_INVESTIGATION . '.incident_investigation_id');
        $query = $query->leftJoinSub($verSub, 'ver_log', 'ver_log.investigation_id', '=', INS_INVESTIGATION . '.incident_investigation_id');
        $query = $query->leftJoinSub($appSub, 'app_log', 'app_log.investigation_id', '=', INS_INVESTIGATION . '.incident_investigation_id');


        // Permission-based filters

        if (!empty(array_intersect($userRoles, $IncidentPermission['view_supadmin']))) {
            $query->where(INS_INVESTIGATION . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_ad']))) {
            $query->where(INS_INVESTIGATION . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_assigner']))) {
            $query->where(INS_INVESTIGATION . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['listadd']))) {
            $query->where(INS_INVESTIGATION . '.status', '1');
        }
         elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_filter']))) {
            $query->where(INS_INVESTIGATION . '.status', '1')
                  ->where(function($query) use ($userid) {
                      $query->orWhere(INS_INVESTIGATION . '.verified_by', $userid);
                  });
        }
        elseif (
            !empty(array_intersect($userRoles, $IncidentPermission['reviewer'] ?? [])) ||
            !empty(array_intersect($userRoles, $IncidentPermission['verifier'] ?? [])) ||
            !empty(array_intersect($userRoles, $IncidentPermission['approve'] ?? [])) ||
            !empty(array_intersect($userRoles, $IncidentPermission['approve_final'] ?? []))
        ) {
            $query->where(INS_INVESTIGATION . '.status', '1');
        }
        else {

        // 🔥 Normal user OR Lead Investigator
        $query->where(INS_INVESTIGATION . '.status', '1')
            ->where(function ($q) use ($userid) {

                $q->where(INS_INVESTIGATION . '.created_by', $userid)
                    ->orWhere(MAIN_INS_NOTIF . '.lead_investigator_id', $userid);

            });
    }
        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(MAIN_INS_NOTIF . '.incident_notify_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%');
            });
        }


        // Filters
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(MAIN_INS_NOTIF . '.company_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(MAIN_INS_NOTIF . '.location_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(MAIN_INS_NOTIF . '.specific_location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(MAIN_INS_NOTIF . '.dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('inc_type') && $request->inc_type) {
            $decryptedId = decryptId($request->inc_type);
            $query->whereRaw("FIND_IN_SET(?, " . MAIN_INS_NOTIF . ".event_type_ids)", [$decryptedId]);
        }
        if ($request->has('inc_app_status') && ($request->inc_app_status)) {
            $query->where(MAIN_INS_NOTIF . '.ins_app_status', decryptId($request->inc_app_status));
        }
        if ($request->has('reviewer_id') && !empty($request->reviewer_id)) {
            $rId = decryptId($request->reviewer_id);
            $query->where(function ($q) use ($rId) {
                $q->where('rev_log.rev_user_id', $rId)
                  ->orWhere(INS_INVESTIGATION . '.reviewed_by', $rId);
            });
        }
        if ($request->has('verifier_id') && !empty($request->verifier_id)) {
            $vId = decryptId($request->verifier_id);
            $query->where(function ($q) use ($vId) {
                $q->where('ver_log.ver_user_id', $vId)
                  ->orWhere(INS_INVESTIGATION . '.verified_by', $vId);
            });
        }
        if ($request->has('approver_id') && !empty($request->approver_id)) {
            $aId = decryptId($request->approver_id);
            $query->where(function ($q) use ($aId) {
                $q->where('app_log.app_user_id', $aId)
                  ->orWhere(INS_INVESTIGATION . '.approved_by', $aId);
            });
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAIN_INS_NOTIF . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAIN_INS_NOTIF . '.created_at', '<=', $endDate);
        }


        $org_total_counts = $query->count();

        $query->orderBy(INS_INVESTIGATION .'.incident_investigation_id', 'DESC');
        if ($request->filled('length') && (int) $request->length !== -1) {
            $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getIncRepStatus($row->ins_app_status);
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
        $user = Auth::user();
        $user_type = $user->role;
        $userRoles = getUserRoleId($user->id);
        $user_clid = $user->department_id;
        $search = '';
        $userid = $user->id;
        $IncidentPermission = INCPERM;

        $revSub = DB::table(INV_APP_LOG . ' as l1')
            ->join(DB::raw('(SELECT investigation_id, MAX(inv_app_main_id) as max_id FROM ' . INV_APP_LOG . ' WHERE approval_type_id IN (1, 2) AND trash = "NO" GROUP BY investigation_id) as m1'), 'l1.inv_app_main_id', '=', 'm1.max_id')
            ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', 'l1.approver_log_id')
            ->select(
                'l1.investigation_id',
                DB::raw('CASE WHEN l1.approval_type_id = 1 THEN l1.approver_log_id ELSE NULL END as rev_user_id'),
                DB::raw('CASE WHEN l1.approval_type_id = 1 THEN l1.approval_date_time ELSE NULL END as review_datetime'),
                DB::raw('CASE WHEN l1.approval_type_id = 1 THEN emp1.emp_name ELSE NULL END as reviewed_by')
            );

        $verSub = DB::table(INV_APP_LOG . ' as l2')
            ->join(DB::raw('(SELECT investigation_id, MAX(inv_app_main_id) as max_id FROM ' . INV_APP_LOG . ' WHERE approval_type_id IN (3, 4) AND trash = "NO" GROUP BY investigation_id) as m2'), 'l2.inv_app_main_id', '=', 'm2.max_id')
            ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', 'l2.approver_log_id')
            ->select(
                'l2.investigation_id',
                DB::raw('CASE WHEN l2.approval_type_id = 3 THEN l2.approver_log_id ELSE NULL END as ver_user_id'),
                DB::raw('CASE WHEN l2.approval_type_id = 3 THEN l2.approval_date_time ELSE NULL END as verifier_datetime'),
                DB::raw('CASE WHEN l2.approval_type_id = 3 THEN emp2.emp_name ELSE NULL END as verified_by')
            );

        $appSub = DB::table(INV_APP_LOG . ' as l3')
            ->join(DB::raw('(SELECT investigation_id, MAX(inv_app_main_id) as max_id FROM ' . INV_APP_LOG . ' WHERE approval_type_id IN (5, 6) AND trash = "NO" GROUP BY investigation_id) as m3'), 'l3.inv_app_main_id', '=', 'm3.max_id')
            ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', 'l3.approver_log_id')
            ->select(
                'l3.investigation_id',
                DB::raw('CASE WHEN l3.approval_type_id = 5 THEN l3.approver_log_id ELSE NULL END as app_user_id'),
                DB::raw('CASE WHEN l3.approval_type_id = 5 THEN l3.approval_date_time ELSE NULL END as approve_datetime'),
                DB::raw('CASE WHEN l3.approval_type_id = 5 THEN emp3.emp_name ELSE NULL END as approved_by')
            );

        $query = $this->select(
            INS_INVESTIGATION . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("(SELECT GROUP_CONCAT(CASE WHEN event_type_status = '0' THEN NULL ELSE event_type_name END SEPARATOR ', ')
            FROM " . MAS_EVN_TYP . "
            WHERE FIND_IN_SET(event_type_id, " . MAIN_INS_NOTIF . ".event_type_ids)) AS event_type_names"),
            DB::raw("CASE WHEN " . INS_NOTIF_STA . ".status = '0' THEN NULL ELSE " . INS_NOTIF_STA . ".inc_form_status_name END AS inc_form_status_name"),
            'rev_log.reviewed_by as log_reviewed_by',
            'rev_log.review_datetime as log_review_datetime',
            'ver_log.verified_by as log_verified_by',
            'ver_log.verifier_datetime as log_verifier_datetime',
            'app_log.approved_by as log_approved_by',
            'app_log.approve_datetime as log_approve_datetime',
        );
        $query->addSelect([
            INS_INVESTIGATION . '.incident_notify_id',
            MAIN_INS_NOTIF . '.incident_id',
            MAIN_INS_NOTIF . '.incident_notify_id',
            MAIN_INS_NOTIF . '.location_id',
            MAIN_INS_NOTIF . '.specific_location_id',
            MAIN_INS_NOTIF . '.dept_id',
            MAIN_INS_NOTIF . '.event_date',
            MAIN_INS_NOTIF . '.event_time',
            MAIN_INS_NOTIF . '.event_report_name',
            MAIN_INS_NOTIF . '.status',
        ]);
        $query->where(INS_INVESTIGATION . '.status', '!=', 0);
        $query = $query->leftJoin(MAIN_INS_NOTIF, INS_INVESTIGATION . '.incident_notify_id', '=', MAIN_INS_NOTIF . '.incident_id');
        $query = $query->leftJoin(COMP, MAIN_INS_NOTIF . '.company_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, MAIN_INS_NOTIF . '.location_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, MAIN_INS_NOTIF . '.specific_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, MAIN_INS_NOTIF . '.dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(INS_NOTIF_STA, MAIN_INS_NOTIF . '.ins_app_status', '=', INS_NOTIF_STA . '.inc_notify_status_id');
        $query = $query->leftJoinSub($revSub, 'rev_log', 'rev_log.investigation_id', '=', INS_INVESTIGATION . '.incident_investigation_id');
        $query = $query->leftJoinSub($verSub, 'ver_log', 'ver_log.investigation_id', '=', INS_INVESTIGATION . '.incident_investigation_id');
        $query = $query->leftJoinSub($appSub, 'app_log', 'app_log.investigation_id', '=', INS_INVESTIGATION . '.incident_investigation_id');
        if (!empty($request->search)) {
            $search = is_array($request->search) ? ($request->search['value'] ?? '') : $request->search;
            if (!empty($search)) {
                $query->where(function ($query) use ($search) {
                    $query->orWhere(MAIN_INS_NOTIF . '.incident_notify_id', 'LIKE', '%' . $search . '%')
                        ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%');
                });
            }
        }


 // Permission-based filters

        if (!empty(array_intersect($userRoles, $IncidentPermission['view_supadmin']))) {
            $query->where(INS_INVESTIGATION . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_ad']))) {
            $query->where(INS_INVESTIGATION . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_assigner']))) {
            $query->where(INS_INVESTIGATION . '.status', '1');
        } elseif (!empty(array_intersect($userRoles, $IncidentPermission['listadd']))) {
            $query->where(INS_INVESTIGATION . '.status', '1');
        }
         elseif (!empty(array_intersect($userRoles, $IncidentPermission['view_filter']))) {
            $query->where(INS_INVESTIGATION . '.status', '1')
                  ->where(function($query) use ($userid) {
                      $query->orWhere(INS_INVESTIGATION . '.verified_by', $userid);
                  });
        }
        elseif (
            !empty(array_intersect($userRoles, $IncidentPermission['reviewer'] ?? [])) ||
            !empty(array_intersect($userRoles, $IncidentPermission['verifier'] ?? [])) ||
            !empty(array_intersect($userRoles, $IncidentPermission['approve'] ?? [])) ||
            !empty(array_intersect($userRoles, $IncidentPermission['approve_final'] ?? []))
        ) {
            $query->where(INS_INVESTIGATION . '.status', '1');
        }
        else {

            // 🔥 Normal user OR Lead Investigator
            $query->where(INS_INVESTIGATION . '.status', '1')
                ->where(function ($q) use ($userid) {

                    $q->where(INS_INVESTIGATION . '.created_by', $userid)
                        ->orWhere(MAIN_INS_NOTIF . '.lead_investigator_id', $userid);

                });
        }
        // Filters
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(MAIN_INS_NOTIF . '.company_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(MAIN_INS_NOTIF . '.location_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(MAIN_INS_NOTIF . '.specific_location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(MAIN_INS_NOTIF . '.dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('inc_type') && $request->inc_type) {
            $decryptedId = decryptId($request->inc_type);
            $query->whereRaw("FIND_IN_SET(?, " . MAIN_INS_NOTIF . ".event_type_ids)", [$decryptedId]);
        }
        if ($request->has('inc_app_status') && ($request->inc_app_status)) {
            $query->where(MAIN_INS_NOTIF . '.ins_app_status', decryptId($request->inc_app_status));
        }
        if ($request->has('reviewer_id') && !empty($request->reviewer_id)) {
            $rId = decryptId($request->reviewer_id);
            $query->where(function ($q) use ($rId) {
                $q->where('rev_log.rev_user_id', $rId)
                  ->orWhere(INS_INVESTIGATION . '.reviewed_by', $rId);
            });
        }
        if ($request->has('verifier_id') && !empty($request->verifier_id)) {
            $vId = decryptId($request->verifier_id);
            $query->where(function ($q) use ($vId) {
                $q->where('ver_log.ver_user_id', $vId)
                  ->orWhere(INS_INVESTIGATION . '.verified_by', $vId);
            });
        }
        if ($request->has('approver_id') && !empty($request->approver_id)) {
            $aId = decryptId($request->approver_id);
            $query->where(function ($q) use ($aId) {
                $q->where('app_log.app_user_id', $aId)
                  ->orWhere(INS_INVESTIGATION . '.approved_by', $aId);
            });
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(MAIN_INS_NOTIF . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(MAIN_INS_NOTIF . '.created_at', '<=', $endDate);
        }
        $query->orderBy(INS_INVESTIGATION . '.incident_investigation_id', 'DESC');
        return $query->get();
    }

    public function updateOrInsert($data)
    {
        if (!empty($data['incident_investigation_id'])) {
            $affectedRows = $this->where('incident_investigation_id', $data['incident_investigation_id'])
                ->update($data);

            return $affectedRows;
        } else {
            return $this->insertGetId($data);
        }
    }
    public function getNotifyTableData($id)
    {
        $inv_notify_id = $id;
        $query = DB::table(MAIN_INS_NOTIF . ' as IND')
            ->select('IND.*', 'II.*')
            ->join(INS_INVESTIGATION . ' as II', 'II.incident_notify_id', '=', 'IND.incident_id')
            ->where('IND.incident_id', $inv_notify_id);

        return $query->first();
    }

 public function invstore(Request $request)
    {
        $data = [
            'incident_notify_id' => $request->acc_prim_id,
            'created_by' => Auth::id(),
        ];
        return $created = $this->create($data);
    }

}
