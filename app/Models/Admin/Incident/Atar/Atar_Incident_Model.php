<?php

namespace App\Models\Admin\Incident\Atar;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Atar_Incident_Model extends Model
{
    use  HasFactory;
    protected $table = ATAR_MAIN;
    protected $primaryKey = 'atar_auto_id';
    protected $fillable = [
        'atar_id',
        'atar_type_id',
        'inc_fk_id',
        'inc_uni_id',
        'atar_lang',
        'atar_reporter_type_id',
        'atar_reporter_id',
        'atar_reporter_desig_id',
        'atar_com_id',
        'atar_loc_id',
        'atar_spec_loc_id',
        'atar_spec_loc_other',
        'atar_dept_id',
        'atar_report_datetime',
        'atar_usee_what_reccom',
        'atar_inc_desc_finding',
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
        'atar_main_cat_id',
        'atar_insp_inc_id',
        'atar_insp_subcat_id',
        'atar_final_tar_date_time',
        'cron_sent_data	',
        'cron_sent_times',
        'atar_app_status',
        'atar_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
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
        $user_clid = $user->department_id;
        $search = '';
        $userid = $user->id;
        $IncidentPermission = INCPERM;
        $search = '';
        $revSub = DB::table(ATAR_APP_ESL . ' as l1')
            ->join(DB::raw('(SELECT fk_atar_id, MAX(atar_app_auto_id) as max_id FROM ' . ATAR_APP_ESL . ' WHERE approval_type_id IN (6, 7) AND trash = "NO" GROUP BY fk_atar_id) as m1'), 'l1.atar_app_auto_id', '=', 'm1.max_id')
            ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', 'l1.fk_uh_login_id')
            ->select(
                'l1.fk_atar_id',
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN l1.fk_uh_login_id ELSE NULL END as rev_user_id'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN l1.fk_uh_datetime ELSE NULL END as review_datetime'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN emp1.emp_name ELSE NULL END as reviewed_by')
            );

        $verSub = DB::table(ATAR_APP_ESL . ' as l2')
            ->join(DB::raw('(SELECT fk_atar_id, MAX(atar_app_auto_id) as max_id FROM ' . ATAR_APP_ESL . ' WHERE approval_type_id IN (10, 11) AND trash = "NO" GROUP BY fk_atar_id) as m2'), 'l2.atar_app_auto_id', '=', 'm2.max_id')
            ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', 'l2.fk_uh_login_id')
            ->select(
                'l2.fk_atar_id',
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN l2.fk_uh_login_id ELSE NULL END as ver_user_id'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN l2.fk_uh_datetime ELSE NULL END as verifier_datetime'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN emp2.emp_name ELSE NULL END as verified_by')
            );

        $appSub = DB::table(ATAR_APP_ESL . ' as l3')
            ->join(DB::raw('(SELECT fk_atar_id, MAX(atar_app_auto_id) as max_id FROM ' . ATAR_APP_ESL . ' WHERE approval_type_id IN (3, 12) AND trash = "NO" GROUP BY fk_atar_id) as m3'), 'l3.atar_app_auto_id', '=', 'm3.max_id')
            ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', 'l3.fk_uh_login_id')
            ->select(
                'l3.fk_atar_id',
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN l3.fk_uh_login_id ELSE NULL END as app_user_id'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN l3.fk_uh_datetime ELSE NULL END as approve_datetime'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN emp3.emp_name ELSE NULL END as approved_by')
            );

        $query = $this->select(
            ATAR_MAIN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . " .status = '0' THEN NULL ELSE " . LOC . " .location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . " .status = '0' THEN NULL ELSE " . UNT . " .unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . " .status = '0' THEN NULL ELSE " . DEPT . " .department_name END AS department_name"),
            DB::raw("CASE WHEN " . MAS_EMP . " .status = '0' THEN NULL ELSE " . MAS_EMP . " .emp_name END AS emp_name"),
            'rev_log.reviewed_by',
            'rev_log.review_datetime',
            'ver_log.verified_by',
            'ver_log.verifier_datetime',
            'app_log.approved_by',
            'app_log.approve_datetime',
        );
        $query = $query->leftJoin(MAS_EMP, ATAR_MAIN . '.atar_assign_unit_id', '=', MAS_EMP . '.user_id');
        $query = $query->leftJoin(COMP, ATAR_MAIN . '.atar_com_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, ATAR_MAIN . '.atar_spec_loc_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, ATAR_MAIN . '.atar_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, ATAR_MAIN . '.atar_loc_id', '=', UNT . '.id');
        $query = $query->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_atar_id', '=', ATAR_MAIN . '.atar_auto_id');
        $query = $query->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_atar_id', '=', ATAR_MAIN . '.atar_auto_id');
        $query = $query->leftJoinSub($appSub, 'app_log', 'app_log.fk_atar_id', '=', ATAR_MAIN . '.atar_auto_id');


        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(ATAR_MAIN . '.atar_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(ATAR_MAIN . '.atar_assign_unit_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(ATAR_MAIN . '.atar_com_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query = $query->where(ATAR_MAIN . '.atar_loc_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query = $query->where(ATAR_MAIN . '.atar_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query = $query->where(ATAR_MAIN . '.atar_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('atar_assign_unit_id') && $request->atar_assign_unit_id) {
            $query = $query->where(ATAR_MAIN . '.atar_assign_unit_id', decryptId($request->atar_assign_unit_id));
        }
        if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
            $query->where(ATAR_MAIN . '.atar_app_status', decryptId($request->atar_app_status));
        }
        if ($request->has('reviewer_id') && !empty($request->reviewer_id)) {
            $query->where('rev_log.rev_user_id', decryptId($request->reviewer_id));
        }
        if ($request->has('verifier_id') && !empty($request->verifier_id)) {
            $query->where('ver_log.ver_user_id', decryptId($request->verifier_id));
        }
        if ($request->has('approver_id') && !empty($request->approver_id)) {
            $query->where('app_log.app_user_id', decryptId($request->approver_id));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_MAIN . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_MAIN . '.created_at', '<=', $endDate);
        }


        //dashboard filters
        $dashComp = $request->dashboard_comp ?: $request->dashboard_company;
        if (!empty($dashComp)) {
            $query = $query->where(ATAR_MAIN . '.atar_com_id', decryptId($dashComp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(ATAR_MAIN . '.atar_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(ATAR_MAIN . '.atar_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where(ATAR_MAIN . '.atar_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('atar_status') && $request->atar_status) {
            $query = $query->where(ATAR_MAIN . '.atar_app_status', $request->atar_status);
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00

            $query->where(ATAR_MAIN . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(ATAR_MAIN . '.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();

        $query->orderBy('atar_auto_id', 'DESC');
        if ($request->filled('length') && (int) $request->length !== -1) {
            $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getAtarIncStatus($row->atar_app_status);
        }
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        );
        // dd($data);
        return $datas;
    }
    public function AtarStatus($id)
    {
        $request = request();
        $user = Auth::user();
        $givenDate = !empty($request->atar_hsse_date) ? DBdateformat($request->atar_hsse_date) : null;

        $currenttime = currenttime();
        $currentdate = todayDbdate();
        $dept_head_role = ROLE_DEPT_HEAD;
        $finalTargetDateTime = null;
        if (!empty($givenDate)) {
            $timestamp1 = strtotime($givenDate);
            $timestamp2 = strtotime($currentdate);
            if ($timestamp1 === $timestamp2) {
                $finalTargetDateTime = $givenDate . " 23:59:00";
            } else {
                $finalTargetDateTime = $givenDate . " " . $currenttime;
            }
        }
        $assignUnitId = !empty($request->atar_assign_unit_id) ? decryptId($request->atar_assign_unit_id) : null;
        $update_array = array(
            'atar_hsse_type_id' =>  Auth::id(),
            'atar_hsse_id' => $user->id,
            'atar_hsse_descr' => $request->atar_hsse_descr,
            'atar_hsse_date' => $givenDate,
            'atar_assign_hod_type_id' => $assignUnitId ? $dept_head_role : null,
            'atar_assign_hod_id' => $assignUnitId,
            'atar_assign_unit_id' => $assignUnitId,
            'atar_app_status' => $request->atar_app_statusS,
            "atar_final_tar_date_time" => !empty($finalTargetDateTime) ? DBdatetimeformat($finalTargetDateTime) : null,
            'updated_by' => Auth::id()
        );
        // dd($update_array);
        return $this->where('atar_auto_id', $id)->update($update_array);
    }
    public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $revSub = DB::table(ATAR_APP_ESL . ' as l1')
            ->join(DB::raw('(SELECT fk_atar_id, MAX(atar_app_auto_id) as max_id FROM ' . ATAR_APP_ESL . ' WHERE approval_type_id IN (6, 7) AND trash = "NO" GROUP BY fk_atar_id) as m1'), 'l1.atar_app_auto_id', '=', 'm1.max_id')
            ->leftJoin(MAS_EMP . ' as emp1', 'emp1.user_id', '=', 'l1.fk_uh_login_id')
            ->select(
                'l1.fk_atar_id',
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN l1.fk_uh_login_id ELSE NULL END as rev_user_id'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN l1.fk_uh_datetime ELSE NULL END as review_datetime'),
                DB::raw('CASE WHEN l1.approval_type_id = 6 THEN emp1.emp_name ELSE NULL END as reviewed_by')
            );

        $verSub = DB::table(ATAR_APP_ESL . ' as l2')
            ->join(DB::raw('(SELECT fk_atar_id, MAX(atar_app_auto_id) as max_id FROM ' . ATAR_APP_ESL . ' WHERE approval_type_id IN (10, 11) AND trash = "NO" GROUP BY fk_atar_id) as m2'), 'l2.atar_app_auto_id', '=', 'm2.max_id')
            ->leftJoin(MAS_EMP . ' as emp2', 'emp2.user_id', '=', 'l2.fk_uh_login_id')
            ->select(
                'l2.fk_atar_id',
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN l2.fk_uh_login_id ELSE NULL END as ver_user_id'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN l2.fk_uh_datetime ELSE NULL END as verifier_datetime'),
                DB::raw('CASE WHEN l2.approval_type_id = 11 THEN emp2.emp_name ELSE NULL END as verified_by')
            );

        $appSub = DB::table(ATAR_APP_ESL . ' as l3')
            ->join(DB::raw('(SELECT fk_atar_id, MAX(atar_app_auto_id) as max_id FROM ' . ATAR_APP_ESL . ' WHERE approval_type_id IN (3, 12) AND trash = "NO" GROUP BY fk_atar_id) as m3'), 'l3.atar_app_auto_id', '=', 'm3.max_id')
            ->leftJoin(MAS_EMP . ' as emp3', 'emp3.user_id', '=', 'l3.fk_uh_login_id')
            ->select(
                'l3.fk_atar_id',
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN l3.fk_uh_login_id ELSE NULL END as app_user_id'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN l3.fk_uh_datetime ELSE NULL END as approve_datetime'),
                DB::raw('CASE WHEN l3.approval_type_id = 3 THEN emp3.emp_name ELSE NULL END as approved_by')
            );

        $query = $this->select(
            ATAR_MAIN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . " .status = '0' THEN NULL ELSE " . LOC . " .location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . " .status = '0' THEN NULL ELSE " . UNT . " .unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . " .status = '0' THEN NULL ELSE " . DEPT . " .department_name END AS department_name"),
            DB::raw("CASE WHEN " . MAS_EMP . " .status = '0' THEN NULL ELSE " . MAS_EMP . " .emp_name END AS emp_name"),
            'rev_log.reviewed_by',
            'rev_log.review_datetime',
            'ver_log.verified_by',
            'ver_log.verifier_datetime',
            'app_log.approved_by',
            'app_log.approve_datetime',
        );
        $query = $query->leftJoin(MAS_EMP, ATAR_MAIN . '.atar_assign_unit_id', '=', MAS_EMP . '.user_id');
        $query = $query->leftJoin(COMP, ATAR_MAIN . '.atar_com_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, ATAR_MAIN . '.atar_spec_loc_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, ATAR_MAIN . '.atar_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, ATAR_MAIN . '.atar_loc_id', '=', UNT . '.id');
        $query = $query->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_atar_id', '=', ATAR_MAIN . '.atar_auto_id');
        $query = $query->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_atar_id', '=', ATAR_MAIN . '.atar_auto_id');
        $query = $query->leftJoinSub($appSub, 'app_log', 'app_log.fk_atar_id', '=', ATAR_MAIN . '.atar_auto_id');

        $search = data_get($request, 'search.value');

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(ATAR_MAIN . '.atar_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(ATAR_MAIN . '.atar_assign_hod_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(ATAR_MAIN . '.atar_com_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query = $query->where(ATAR_MAIN . '.atar_loc_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query = $query->where(ATAR_MAIN . '.atar_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query = $query->where(ATAR_MAIN . '.atar_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('atar_assign_unit_id') && $request->atar_assign_unit_id) {
            $query = $query->where(ATAR_MAIN . '.atar_assign_unit_id', decryptId($request->atar_assign_unit_id));
        }
        if ($request->has('atar_assign_hod_id') && $request->atar_assign_hod_id) {
            $query = $query->where(ATAR_MAIN . '.atar_assign_hod_id', decryptId($request->atar_assign_hod_id));
        }
        if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
            $query->where(ATAR_MAIN . '.atar_app_status', decryptId($request->atar_app_status));
        }
        if ($request->has('reviewer_id') && !empty($request->reviewer_id)) {
            $query->where('rev_log.rev_user_id', decryptId($request->reviewer_id));
        }
        if ($request->has('verifier_id') && !empty($request->verifier_id)) {
            $query->where('ver_log.ver_user_id', decryptId($request->verifier_id));
        }
        if ($request->has('approver_id') && !empty($request->approver_id)) {
            $query->where('app_log.app_user_id', decryptId($request->approver_id));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(ATAR_MAIN . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(ATAR_MAIN . '.created_at', '<=', $endDate);
        }

        //dashboard filters
        $dashComp = $request->dashboard_comp ?: $request->dashboard_company;
        if (!empty($dashComp)) {
            $query = $query->where(ATAR_MAIN . '.atar_com_id', decryptId($dashComp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(ATAR_MAIN . '.atar_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(ATAR_MAIN . '.atar_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where(ATAR_MAIN . '.atar_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('atar_status') && $request->atar_status) {
            $query = $query->where(ATAR_MAIN . '.atar_app_status', $request->atar_status);
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00

            $query->where(ATAR_MAIN . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(ATAR_MAIN . '.created_at', '<=', $endDate);
        }
        $query->orderBy(ATAR_MAIN . '.atar_auto_id', 'DESC');
        $data = $query->get();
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
    public function actstatusupdate()
    {
        $request = request();
        $id = $request->atar_auto_id;
        $status_log = [
            "atar_app_status" => '5',
            'atar_hsse_descr' => $request->assigner_desc,
            'updated_by' => Auth::id()
        ];
        return $this->where('atar_auto_id', $id)->update($status_log);
    }
    public function DeptHeadappr_rejstatus($id)
    {
        $request = request();
        $id = $request->atar_auto_id;
        if ($request->approve == "Approve") {
            $approval_log = [
                "atar_app_status" => '3',
                'atar_assign_hsse_desc' => $request->atar_approve_res,
                'updated_by' => Auth::id()
            ];
        } elseif ($request->reject == "Reject") {
            $approval_log = [
                "atar_app_status" => '7',
                'atar_reject_hsse_desc' => $request->atar_approve_res,
                'updated_by' => Auth::id()
            ];
        }
        return $this->where('atar_auto_id', $id)->update($approval_log);
    }

    public function atarReviewerApprove($id, $request = null)
    {
        $request = $request ?? request();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        $update = [
            'atar_app_status' => $isApprove ? 6 : 7,
            'updated_by'      => Auth::id(),
        ];
        return $this->where('atar_auto_id', $id)->update($update);
    }

    public function atarVerifierApprove($id, $request = null)
    {
        $request = $request ?? request();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        $update = [
            'atar_app_status' => $isApprove ? 11 : 10,
            'updated_by'      => Auth::id(),
        ];
        return $this->where('atar_auto_id', $id)->update($update);
    }

    public function atarApproverApprove($id, $request = null)
    {
        $request = $request ?? request();
        $isApprove = strtolower((string)($request->approve ?? '')) === 'approve';
        if ($isApprove) {
            $update = [
                'atar_app_status' => 3,
                'is_closed'       => '1',
                'closed_date'     => now(),
                'updated_by'      => Auth::id(),
            ];
        } else {
            $update = [
                'atar_app_status' => 12,
                'updated_by'      => Auth::id(),
            ];
        }
        return $this->where('atar_auto_id', $id)->update($update);
    }
public static function generateAtarNumber(string $module, string $locationCode, int $locationId): string
{
    $year = now()->format('y');

    $prefix = "{$module}-{$locationCode}-{$year}-";

    $lastNumber = DB::table(ATAR_MAIN)
        ->where('atar_type_id', 4)
        ->where('atar_loc_id', $locationId)
        ->where('atar_id', 'like', "{$prefix}%")
        ->selectRaw("MAX(CAST(SUBSTRING_INDEX(atar_id, '-', -1) AS UNSIGNED)) as last_no")
        ->value('last_no');

    $nextNumber = $lastNumber ? $lastNumber + 1 : 1;

    $paddedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

    return $prefix . $paddedNumber;
}

    public function updatePrimaryId($oldCapa, $capa)
    {
        return $this->where('atar_usee_what_reccom', $oldCapa)
            ->where('atar_type_id', 4)
            ->update(['atar_insp_inc_id' => $capa]);
    }
    public function insertAttrMainDetails($data)
    {
        $model = $this->create($data);
        return $model->atar_auto_id;
    }

    public function updateAttrMainDetails($newRecommendation, $capa): string
    {
        $updated = $this->where('atar_insp_inc_id', $capa)
            ->where('atar_type_id', 4)
            ->update([
                'atar_usee_what_reccom' => $newRecommendation,
            ]);

        return $capa;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(ATAR_MAIN));
    }


 


    public function getInsAppStatusCounts($company = null, $location = null, $unit = null, $department = null,$start_date = null, $end_date = null)
    {

        $query = $this->newQuery()
            ->select('atar_app_status', DB::raw('COUNT(*) as count'))
            ->where(ATAR_MAIN . '.atar_status', 1)
            ->whereNotNull('atar_app_status');


        if ($company) {
            $query->where(ATAR_MAIN . '.atar_com_id', decryptId($company));
        }


        if ($location) {
            $query->where(ATAR_MAIN . '.atar_spec_loc_id', decryptId($location));
        }

        if ($unit) {
            $query->where(ATAR_MAIN . '.atar_loc_id', decryptId($unit));
        }

        if ($department) {
            $query->where(ATAR_MAIN . '.atar_dept_id', decryptId($department));
        }
    
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_MAIN . '.created_at', '<=', $endDate);
        }

        $results = $query->groupBy('atar_app_status')->pluck('count', 'atar_app_status');

        $statusLabels = [
            1  => __('incident.pending'),
            2  => __('incident.irrelevant'),
            4  => __('incident.ca_pending'),
            5  => __('incident.waiting_for_reviewer'),
            6  => __('incident.waiting_for_verifier'),
            11 => __('incident.waiting_for_approval'),
            3  => __('incident.approved_closed'),
            7  => __('incident.reviewer_rejected'),
            10 => __('incident.verifier_rejected'),
            12 => __('incident.approver_rejected'),
            8  => __('incident.overdue'),
            9  => __('incident.closed'),
        ];

        $finalData = [];

        foreach ($statusLabels as $status => $label) {
            $count = (int) $results->get($status, 0);
            if ($count > 0) {
                $finalData[] = [
                    'status' => $status,
                    'label'  => $label,
                    'count'  => $count,
                ];
            }
        }

        return $finalData;
    }

    public function cronststus($taskDetails)
    {
        $currentDate = Carbon::now();
        $taskid = $taskDetails['atar_auto_id'];
        $status_log = [
            "atar_app_status" => '8',
            'cron_sent_data' => $currentDate,
            'updated_by' => Auth::id()
        ];
        return $this->where('atar_auto_id', $taskid)->update($status_log);
    }
}
