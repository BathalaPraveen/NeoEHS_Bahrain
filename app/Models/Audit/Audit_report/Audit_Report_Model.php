<?php

namespace App\Models\Audit\Audit_report;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Audit_Report_Model extends Model
{
    use  HasFactory;
    protected $table = AUD_PLAN;
    protected $primaryKey = 'audit_plan_auto_id';
    protected $fillable = [
        'audit_plan_id',
        'audit_fk_id',
        'audit_dept_id',
        'start_date',
        'end_date',
        'time',
        'auditor',
        'lead_auditor',
        'auditee',
        'lead_auditee',
        'comments',
        'auditor_approval_reason',
        'auditor_reschedule_reason',
        'audit_plan_report_datetime',
        'req_ca',
        'nc_overall_cmd',
        'nc_overall_image_upload',
        'report_form_submited_by',
        'report_form_submited_role',
        'audit_f_appr_id',
        'audit_f_appr_role_id',
        'report_appr_rej_reason',
        'audit_s_appr_id',
        'audit_s_appr_role_id',
        'final_report_appr_rej_reason',
        'audit_plan_app_status',
        'status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];

    /**
     * Latest decision of one approval stage per audit report (actor id, name and date/time).
     */
    private function stageLogSub(array $approvalTypes, $alias, $userCol, $dateCol, $nameCol)
    {
        $types = implode(',', array_map('intval', $approvalTypes));
        $approvedType = (int) $approvalTypes[0];
        return DB::table(AUD_REP_ESC_LOG . ' as ' . $alias)
            ->join(
                DB::raw('(SELECT fk_audit_app_id, MAX(audit_app_auto_id) as max_id FROM ' . AUD_REP_ESC_LOG . ' WHERE approval_type_id IN (' . $types . ') AND trash = "NO" GROUP BY fk_audit_app_id) as ' . $alias . '_max'),
                $alias . '.audit_app_auto_id',
                '=',
                $alias . '_max.max_id'
            )
            ->leftJoin(MAS_EMP . ' as ' . $alias . '_emp', $alias . '_emp.user_id', '=', $alias . '.approver_login_id')
            ->select(
                $alias . '.fk_audit_app_id',
                DB::raw("CASE WHEN CAST({$alias}.approval_type_id AS UNSIGNED) = {$approvedType} THEN {$alias}.approver_login_id ELSE NULL END as {$userCol}"),
                DB::raw("CASE WHEN CAST({$alias}.approval_type_id AS UNSIGNED) = {$approvedType} THEN COALESCE({$alias}.approver_report_dt, {$alias}.created_at) ELSE NULL END as {$dateCol}"),
                DB::raw("CASE WHEN CAST({$alias}.approval_type_id AS UNSIGNED) = {$approvedType} THEN {$alias}_emp.emp_name ELSE NULL END as {$nameCol}")
            );
    }

    /**
     * Adds the latest Reviewer / Verifier / Approver action of each report to the list query.
     */
    private function withStageLogs($query)
    {
        $type = AUDIT_REPORT_LOG_TYPE;
        $query->addSelect([
            'rev_log.rev_user_id', 'rev_log.reviewed_by', 'rev_log.review_datetime',
            'ver_log.ver_user_id', 'ver_log.verified_by', 'ver_log.verifier_datetime',
            'app_log.app_user_id', 'app_log.approved_by', 'app_log.approve_datetime',
        ]);
        $query->leftJoinSub($this->stageLogSub([$type['REVIEWER_APPROVED'], $type['REVIEWER_REJECTED']], 'rl', 'rev_user_id', 'review_datetime', 'reviewed_by'), 'rev_log', 'rev_log.fk_audit_app_id', '=', AUD_PLAN . '.audit_plan_auto_id');
        $query->leftJoinSub($this->stageLogSub([$type['VERIFIER_APPROVED'], $type['VERIFIER_REJECTED']], 'vl', 'ver_user_id', 'verifier_datetime', 'verified_by'), 'ver_log', 'ver_log.fk_audit_app_id', '=', AUD_PLAN . '.audit_plan_auto_id');
        $query->leftJoinSub($this->stageLogSub([$type['APPROVER_APPROVED'], $type['APPROVER_REJECTED']], 'al', 'app_user_id', 'approve_datetime', 'approved_by'), 'app_log', 'app_log.fk_audit_app_id', '=', AUD_PLAN . '.audit_plan_auto_id');
        return $query;
    }

    /**
     * Reviewer / Verifier / Approver filters: the employee who acted on that stage.
     */
    private function applyStageFilters($query, $request)
    {
        $filters = ['reviewer_id' => 'rev_log.rev_user_id', 'verifier_id' => 'ver_log.ver_user_id', 'approver_id' => 'app_log.app_user_id'];
        foreach ($filters as $param => $column) {
            if (!empty($request->{$param})) {
                $query->where($column, decryptId($request->{$param}));
            }
        }
        return $query;
    }

    /**
     * Status label and Reviewer / Verifier / Approver display values for list / export rows.
     */
    private function formatRows($data)
    {
        foreach ($data as $row) {
            $row->status_text = getAuditReportStatus($row->audit_plan_app_status);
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
        // dd($request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->department_id;
        $search = '';
        $userid = $user->id;
        $AuditPermission = AUDITPERM;
        $query = $this->select(
            AUD_PLAN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name")
        );

        $query->addSelect([
            AUD_PLAN . '.audit_fk_id',
            AUD_MAIN_FLOW . '.audit_auto_id',
            AUD_MAIN_FLOW . '.audit_loc_id',
            AUD_MAIN_FLOW . '.audit_spec_loc_id',
            AUD_PLAN . '.audit_dept_id'
        ]);
        $query->where(AUD_PLAN . '.audit_plan_app_status', '!=', 0);
        $query = $query->leftJoin(AUD_MAIN_FLOW, AUD_PLAN . '.audit_fk_id', '=', AUD_MAIN_FLOW . '.audit_auto_id');
        $query = $query->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, AUD_PLAN . '.audit_dept_id', '=', DEPT . '.id');
        $this->withStageLogs($query);

        // Permission-based filters

        if (in_array($user_type, $AuditPermission['view_supadmin'])) {
            $query->where(AUD_PLAN . '.status', '1');
        } elseif (in_array($user_type, $AuditPermission['view_ad'])) {
            $query->where(AUD_PLAN . '.status', '1');
        } elseif (in_array($user_type, $AuditPermission['dept_head'])) {
            $query->where(AUD_PLAN . '.status', '1');
            $query->where(AUD_PLAN . '.audit_dept_id', $user_clid);
        } elseif (in_array($user_type, $AuditPermission['listadd'])) {
            $query->where(AUD_PLAN . '.status', '1');
        } elseif (in_array($user_type, $AuditPermission['view_assigner'])) {
            $query->where(AUD_PLAN . '.status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(AUD_PLAN . '.lead_auditee', $userid)
                        ->orWhere(AUD_PLAN . '.lead_auditor', $userid);
                });
        } elseif (in_array($user_type, $AuditPermission['approve'])) {
            $query->where(AUD_PLAN . '.status', '1');
            $query->where(AUD_PLAN . '.audit_plan_app_status', '8');
        } elseif (in_array($user_type, $AuditPermission['approve_final'])) {
            $query->where(AUD_PLAN . '.status', '1');
            $query->where(AUD_PLAN . '.audit_plan_app_status', '10');
        } else {
            $query->where(AUD_PLAN . '.status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(AUD_PLAN . '.lead_auditee', $userid)
                        ->orWhere(AUD_PLAN . '.lead_auditor', $userid);
                });
        }
        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(AUD_PLAN . '.audit_plan_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('rev_log.reviewed_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('ver_log.verified_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('app_log.approved_by', 'LIKE', '%' . $search . '%');
                // Date search (SAFE)
                try {
                    $date = \Carbon\Carbon::parse($search)->format('Y-m-d');
                    $query->orWhereDate(AUD_PLAN . '.start_date', $date);
                    $query->orWhereDate(AUD_PLAN . '.end_date', $date);
                } catch (\Exception $e) {
                    // Ignore if not a date
                }
            });
        }
        // Filters
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('audit_type') && $request->audit_type) {
            $query->where(AUD_MAIN_FLOW . '.audit_type', decryptId($request->audit_type));
        }
        if ($request->has('start_date') && $request->start_date) {
            $query->where(AUD_PLAN . '.start_date', DBdateformat($request->start_date));
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->where(AUD_PLAN . '.end_date', DBdateformat($request->end_date));
        }
        if ($request->has('audit_status') && ($request->audit_status || $request->audit_status == '0')) {
            $query->where(AUD_PLAN . '.audit_plan_app_status', decryptId($request->audit_status));
        }
        $this->applyStageFilters($query, $request);

        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_status') && ($request->dashboard_status !== null && $request->dashboard_status !== '')) {
            $query = $query->where(AUD_PLAN . '.audit_plan_app_status', $request->dashboard_status);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                AUD_PLAN . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse($request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse($request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();

        $query->orderBy(AUD_PLAN . '.audit_plan_auto_id', 'DESC');
        if ($request->filled('length') && (int) $request->length !== -1) {
            $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
        }
        $data = $this->formatRows($query->get());
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }

      public function apilist()
    {
        $query = $this->select(
            AUD_PLAN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name")
        );
        $query->addSelect([
            AUD_PLAN . '.audit_fk_id',
            AUD_MAIN_FLOW . '.audit_auto_id',
            AUD_MAIN_FLOW . '.audit_loc_id',
            AUD_MAIN_FLOW . '.audit_spec_loc_id',
            AUD_PLAN . '.audit_dept_id'
        ]);
        $query->where(AUD_PLAN . '.audit_plan_app_status', '!=', 0);
        $query = $query->leftJoin(AUD_MAIN_FLOW, AUD_PLAN . '.audit_fk_id', '=', AUD_MAIN_FLOW . '.audit_auto_id');
        $query = $query->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, AUD_PLAN . '.audit_dept_id', '=', DEPT . '.id');

        $query->orderBy(AUD_PLAN . '.audit_plan_auto_id', 'DESC');
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getAuditReportStatus($row->audit_plan_app_status);
        }
        return [
            'status' => true,
            'message' => 'Audit Report List',
            'data' => $data
        ];
    }

    public function exportdata()
    {
        $request = request();

        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->department_id;
        $search = '';
        $userid = $user->id;
        $AuditPermission = AUDITPERM;

        $query = $this->select(
            AUD_PLAN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name")
        );

        $query->addSelect([
            AUD_PLAN . '.audit_fk_id',
            AUD_MAIN_FLOW . '.audit_auto_id',
            AUD_MAIN_FLOW . '.audit_loc_id',
            AUD_MAIN_FLOW . '.audit_spec_loc_id',
            AUD_PLAN . '.audit_dept_id'
        ]);
        $query->where(AUD_PLAN . '.audit_plan_app_status', '!=', 0);
        $query = $query->leftJoin(AUD_MAIN_FLOW, AUD_PLAN . '.audit_fk_id', '=', AUD_MAIN_FLOW . '.audit_auto_id');
        $query = $query->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, AUD_PLAN . '.audit_dept_id', '=', DEPT . '.id');
        $this->withStageLogs($query);

        // Permission-based filters
        if (in_array($user_type, $AuditPermission['view_supadmin'])) {
            $query->where(AUD_PLAN . '.status', '1');
        } elseif (in_array($user_type, $AuditPermission['view_ad'])) {
            $query->where(AUD_PLAN . '.status', '1');
        } elseif (in_array($user_type, $AuditPermission['dept_head'])) {
            $query->where(AUD_PLAN . '.status', '1');
            $query->where(AUD_PLAN . '.audit_dept_id', $user_clid);
        } elseif (in_array($user_type, $AuditPermission['listadd'])) {
            $query->where(AUD_PLAN . '.status', '1');
        } elseif (in_array($user_type, $AuditPermission['view_assigner'])) {
            $query->where(AUD_PLAN . '.status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(AUD_PLAN . '.lead_auditee', $userid)
                        ->orWhere(AUD_PLAN . '.lead_auditor', $userid);
                });
        } elseif (in_array($user_type, $AuditPermission['approve'])) {
            $query->where(AUD_PLAN . '.status', '1');
            $query->where(AUD_PLAN . '.audit_plan_app_status', '8');
        } elseif (in_array($user_type, $AuditPermission['approve_final'])) {
            $query->where(AUD_PLAN . '.status', '1');
            $query->where(AUD_PLAN . '.audit_plan_app_status', '10');
        } else {
            $query->where(AUD_PLAN . '.status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(AUD_PLAN . '.lead_auditee', $userid)
                        ->orWhere(AUD_PLAN . '.lead_auditor', $userid);
                });
        }
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query->orWhere(AUD_PLAN . '.audit_plan_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('rev_log.reviewed_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('ver_log.verified_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('app_log.approved_by', 'LIKE', '%' . $search . '%');
                // Date search (SAFE)
                try {
                    $date = \Carbon\Carbon::parse($search)->format('Y-m-d');
                    $query->orWhereDate(AUD_PLAN . '.start_date', $date);
                    $query->orWhereDate(AUD_PLAN . '.end_date', $date);
                } catch (\Exception $e) {
                    // Ignore if not a date
                }
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('audit_type') && $request->audit_type) {
            $query->where(AUD_MAIN_FLOW . '.audit_type', decryptId($request->audit_type));
        }
        if ($request->has('start_date') && $request->start_date) {
            $query->where(AUD_PLAN . '.start_date', DBdateformat($request->start_date));
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->where(AUD_PLAN . '.end_date', DBdateformat($request->end_date));
        }
        if ($request->has('audit_status') && ($request->audit_status || $request->audit_status == '0')) {
            $query->where(AUD_PLAN . '.audit_plan_app_status', decryptId($request->audit_status));
        }
        $this->applyStageFilters($query, $request);
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse($request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse($request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_MAIN_FLOW . '.created_at', '<=', $endDate);
        }
        $query->orderBy(AUD_PLAN . '.audit_plan_auto_id', 'DESC');

        return $this->formatRows($query->get());
    }
    public function auditopedata($id)
    {
        $auditope = $this->where([
            ['audit_fk_id', '=', $id],
        ])->get();
        return $auditope;
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('audit_plan_auto_id', $id)->update($update_data);
    }
    public function deletereport($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('audit_fk_id', $id)->update($update_data);
    }
    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'status' => '0',
        );
        return $this->where('audit_plan_auto_id', $id)->update($update_data);
    }
    public function reportappstatus($id)
    {
        $request = request();
        if ($request->approve == "Approve") {
            $approval_log = [
                "audit_plan_app_status" => '3',
                'updated_by' => Auth::id()
            ];
        } elseif ($request->reject == "Reject") {
            $approval_log = [
                "audit_plan_app_status" => '2',
                'updated_by' => Auth::id()
            ];
        }
        return $this->where('audit_plan_auto_id', $id)->update($approval_log);
    }
    public function reschedulestatus($id)
    {
        $request = request();
        $approveAction = $request->input('audit.approve');
        $rescheduleAction = $request->input('audit.reschedule');
        if ($approveAction === "Approve") {
            $approval_log = [
                "audit_plan_app_status" => 6,
                'updated_by' => Auth::id()
            ];
        } elseif ($rescheduleAction === "Request Reschedule") {
            $approval_log = [
                "audit_plan_app_status" => 4,
                'updated_by' => Auth::id()
            ];
        }
        return $this->where('audit_plan_auto_id', $id)->update($approval_log);
    }
    public function rescheduleupdatestatus($id)
    {
        $request = request();
        $approveAction = $request->input('audit.reject');
        $rescheduleAction = $request->input('audit.reschedule');
        if ($approveAction === "Reject") {
            $approval_log = [
                "audit_plan_app_status" => 6,
                'updated_by' => Auth::id()
            ];
        } elseif ($rescheduleAction === "Reschedule") {
            $approval_log = [
                "audit_plan_app_status" => 6,
                'updated_by' => Auth::id()
            ];
            // The plan moves to the new dates chosen on the reschedule form.
            if ($request->filled('start_date')) {
                $approval_log['start_date'] = $request->start_date;
            }
            if ($request->filled('end_date')) {
                $approval_log['end_date'] = $request->end_date;
            }
        }
        return $this->where('audit_plan_auto_id', $id)->update($approval_log);
    }
    /**
     * Whether the user can act on the given stage of an audit report in this status:
     * the report must wait on that stage and the user must hold its PERMIS role (or be super admin).
     */
    public static function canActOnStage($stage, $status, $userId = null)
    {
        if (!isset(AUDIT_FLOW['report'][$stage]) || !in_array((int) $status, AUDIT_FLOW['report'][$stage]['statuses'], true)) {
            return false;
        }
        $userRoleIds = getUserRoleId($userId ?? Auth::id());
        $Permission = PERMIS;
        if (!empty(array_intersect($userRoleIds, $Permission['view_supadmin']))) {
            return true;
        }
        return !empty(array_intersect($userRoleIds, $Permission[AUDIT_STAGE[$stage]['role']] ?? []));
    }
    /**
     * Moves the audit report on after a Reviewer / Verifier / Approver decision
     * (AUDIT_FLOW['report']). The final approval is also stored in audit_s_appr_*.
     *
     * @param string $stage reviewer | verifier | approver
     */
    public function applyApprovalAction($id, $stage, $isApproved, $remarks)
    {
        $config = AUDIT_FLOW['report'][$stage];
        $user = Auth::user();
        $update = [
            'audit_plan_app_status' => $isApproved ? $config['approved'] : $config['rejected'],
            'audit_f_appr_id' => $user->id,
            'audit_f_appr_role_id' => $user->role,
            'report_appr_rej_reason' => $remarks,
            'updated_by' => $user->id,
        ];
        if ($stage === 'approver') {
            $update['audit_s_appr_id'] = $user->id;
            $update['audit_s_appr_role_id'] = $user->role;
            $update['final_report_appr_rej_reason'] = $remarks;
        }
        return $this->where('audit_plan_auto_id', $id)->update($update);
    }
    public function store($data)
    {
        $request = request();

        $audit_id = $data['audit_id'];
        $audit_auto_id = $data['audit_auto_id'];
        if ($request->has('auditplans')) {
            foreach ($request->auditplans as $plan) {
                $auditor = isset($plan['auditor']) ? implode(',', $plan['auditor']) : null;
                $auditee = isset($plan['auditee']) ? implode(',', $plan['auditee']) : null;

                $planData = [
                    'audit_plan_id' => $audit_id,
                    'audit_fk_id' => $audit_auto_id,
                    'audit_dept_id' => isset($plan['department']) ? decryptId($plan['department']) : null,
                    'start_date' => $plan['start_date'] ?? null,
                    'end_date' => $plan['end_date'] ?? null,
                    'time' => $plan['time'] ?? null,
                    'auditor' => $auditor,
                    'auditee' => $auditee,
                    'lead_auditor'          => $plan['lead_auditor'] ?? null,
                    'lead_auditee'          => $plan['lead_auditee'] ?? null,
                    'comments' => $plan['comment'] ?? null,
                    'audit_plan_app_status' => $request->action_type,
                    'created_by' => Auth::id()

                ];
                $data = $this->create($planData);
            }
        }
        return $data;
    }


    public function plan_update($id, $audit_data)
    {
        $request = request();
        $data = null;

        if ($request->has('auditplans')) {
            foreach ($request->auditplans as $plan) {

                $auditee = isset($plan['auditee']) ? implode(',',  $plan['auditee']) : null;
                $auditor = isset($plan['auditor']) ? implode(',', $plan['auditor']) : null;

                $planData = [
                    'audit_fk_id' => $id,
                    'audit_dept_id' => isset($plan['department']) ? decryptId($plan['department']) : null,
                    'start_date' => $plan['start_date'] ?? null,
                    'end_date' => $plan['end_date'] ?? null,
                    'time' => $plan['time'] ?? null,
                    'auditor' => $auditor,
                    'auditee' => $auditee,
                    'lead_auditor' => $plan['lead_auditor'] ?? null,
                    'lead_auditee' => $plan['lead_auditee'] ?? null,
                    'comments' => $plan['comment'] ?? null,
                    'audit_plan_app_status' => $request->action_type,
                    'updated_by' => Auth::id()
                ];
                if (!empty($plan['audit_plan_auto_id'])) {
                    $data = $this->where('audit_plan_auto_id', $plan['audit_plan_auto_id'])->update($planData);
                } else {
                    $planData['audit_plan_id'] = $audit_data['audit_id'];
                    $data = $this->create($planData);
                }
            }
        }

        return $data;
    }
    public function get_audit_report($id)
    {
        $audit_report_data = $this->where('audit_fk_id', $id)->get();

        return $audit_report_data;
    }
    public function getTaskByMonth($company = null, $location = null, $unit = null, $department = null, $start_date = null, $end_date = null)
    {
        $currentYear = Carbon::now()->year;

        $query = DB::table(AUD_PLAN)
            ->join(AUD_MAIN_FLOW, AUD_PLAN . '.audit_fk_id', '=', AUD_MAIN_FLOW . '.audit_auto_id')
            ->where(AUD_PLAN . '.trash', 'NO')
            ->where(AUD_MAIN_FLOW . '.trash', 'NO')
            ->whereYear(AUD_PLAN . '.created_at', $currentYear)
            ->where(AUD_PLAN . '.status', 1)
            ->where(AUD_PLAN . '.audit_plan_app_status', '!=', 0)
            ->where(AUD_MAIN_FLOW . '.auditplan_status', 1);

        if (!empty($company)) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($location));
        }

        if (!empty($unit)) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($unit));
        }

        if (!empty($department)) {
            $query->where(AUD_PLAN . '.audit_dept_id', decryptId($department));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_PLAN . '.created_at', '>=', $startDate);
        }
        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_PLAN . '.created_at', '<=', $endDate);
        }
        return $query->select(
            DB::raw('MONTH(' . AUD_PLAN . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . AUD_PLAN . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . AUD_PLAN . '.created_at)'))
            ->get();
    }
    public function getautreportStatusCount(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null

    ) {

        $query = DB::table(AUD_PLAN)
            ->join(AUD_MAIN_FLOW, AUD_PLAN . '.audit_fk_id', '=', AUD_MAIN_FLOW . '.audit_auto_id')
            ->where(AUD_PLAN . '.trash', 'NO')
            ->where(AUD_MAIN_FLOW . '.trash', 'NO')
            ->where(AUD_PLAN . '.status', 1)
            ->where(AUD_PLAN . '.audit_plan_app_status', '!=', 0)
            ->where(AUD_MAIN_FLOW . '.auditplan_status', 1);

        // Filters
        if (!empty($company_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(AUD_PLAN . '.audit_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_PLAN . '.created_at', '>=', $startDate);
        }
        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_PLAN . '.created_at', '<=', $endDate);
        }
        $results = $query
            ->select(
                AUD_PLAN . '.audit_plan_app_status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(AUD_PLAN . '.audit_plan_app_status')
            ->pluck('total', 'audit_plan_app_status')
            ->toArray();

        $statusList = [
            1  => 'Waiting For Audit Plan Approval',
            2  => 'Audit Plan Rejected',
            3  => 'Auditor Approval/Request Reschedule',
            4  => 'Waiting For Reschedule',
            5  => 'Waiting For Reschedule Approval',
            6  => 'Waiting For Audit Report',
            7  => 'Audit Report Drafted',
            13 => 'Waiting For Reviewer Approval',
            14 => 'Reviewer Rejected',
            8  => 'Waiting For Verifier Approval',
            10 => 'Verifier Rejected',
            9  => 'Waiting For Approver Approval',
            12 => 'Approver Rejected',
            11 => 'Audit Report Completed',
        ];

        $data = [];

        foreach ($statusList as $key => $label) {
            if (!empty($results[$key])) {
                $data[] = [
                    'status_id' => $key,
                    'status' => $label,
                    'count'  => $results[$key]
                ];
            }
        }

        return $data;
    }


    public static function getAuditReportCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {

        $query = DB::table(AUD_PLAN)
            ->join(AUD_MAIN_FLOW, AUD_PLAN . '.audit_fk_id', '=', AUD_MAIN_FLOW . '.audit_auto_id')
            ->where(AUD_PLAN . '.trash', 'NO')
            ->where(AUD_MAIN_FLOW . '.trash', 'NO')
            ->where(AUD_PLAN . '.status', 1)
            ->where(AUD_PLAN . '.audit_plan_app_status', '!=', 0)
            ->where(AUD_MAIN_FLOW . '.auditplan_status', 1);

        if (!empty($company_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($unit_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_PLAN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_PLAN . '.created_at', '<=', $endDate);
        }

        $baseQuery = (clone $query)
            ->where(AUD_PLAN . '.status', 1);

        $AuditReportTotal = (clone $baseQuery)->count();
        $closingCount = (clone $baseQuery)
            ->where(AUD_PLAN . '.audit_plan_app_status', 11)
            ->count();
        $closingPercentage = $AuditReportTotal > 0
            ? round(($closingCount / $AuditReportTotal) * 100, 2)
            : 0;
        return [
            'auditreport_total' => $AuditReportTotal,
            'auditreport_closing_count' => $closingCount,
            'auditreport_closing_percentage' => $closingPercentage
        ];
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(AUD_PLAN));
    }
}
