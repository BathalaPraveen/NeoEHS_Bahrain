<?php

namespace App\Models\Audit;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Audit_CA_Model extends Model
{
    use  HasFactory;
    protected $table = AUD_CA;
    protected $primaryKey = 'nc_id';
    protected $fillable = [
        'ca_reference_no',
        'audit_plan_id',
        'audit_plan_loc_id',
        'nc_type',
        'nc_image',
        'nc_description',
        'action_by',
        'dept_id',
        'sub_dept_id',
        'target_date',
        'nc_comment',
        'nc_root_cause',
        'nc_completed_date',
        'nc_image_upload',
        'nc_rejected_comment',
        'nc_ca_root_cause',
        'nc_ca_desc',
        'nc_form_status',
        'nc_draft_status',
        'send_atar',
        'nc_status',
        'nc_final_appr_description',
        'nc_approved_by',
        'audit_ca_approved_role_by',
        'nc_created_by',
        'nc_created_role_by',
        'cron_sent_data',
        'auditplan_status',
        'audit_app_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'auditplan_status' => '1',
        'trash' => 'NO',
    ];


    /**
     * Latest decision of one approval stage per ATAR item (actor id, name and date/time).
     */
    private function stageLogSub(array $approvalTypes, $alias, $userCol, $dateCol, $nameCol)
    {
        $types = implode(',', array_map('intval', $approvalTypes));
        $approvedType = (int) $approvalTypes[0];
        return DB::table(AUD_CA_LOG . ' as ' . $alias)
            ->join(
                DB::raw('(SELECT fk_audit_id, MAX(audit_app_auto_id) as max_id FROM ' . AUD_CA_LOG . ' WHERE approval_type_id IN (' . $types . ') AND trash = "NO" GROUP BY fk_audit_id) as ' . $alias . '_max'),
                $alias . '.audit_app_auto_id',
                '=',
                $alias . '_max.max_id'
            )
            ->leftJoin(MAS_EMP . ' as ' . $alias . '_emp', $alias . '_emp.user_id', '=', $alias . '.fk_uh_login_id')
            ->select(
                $alias . '.fk_audit_id',
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '.fk_uh_login_id ELSE NULL END as ' . $userCol),
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN COALESCE(' . $alias . '.fk_uh_datetime, ' . $alias . '.created_at) ELSE NULL END as ' . $dateCol),
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '_emp.emp_name ELSE NULL END as ' . $nameCol)
            );
    }

    /**
     * Adds the latest Reviewer / Verifier / Approver action of each ATAR item to the list query.
     */
    private function withStageLogs($query)
    {
        $type = AUDIT_ATAR_LOG_TYPE;
        $query->addSelect([
            'rev_log.rev_user_id', 'rev_log.reviewed_by', 'rev_log.review_datetime',
            'ver_log.ver_user_id', 'ver_log.verified_by', 'ver_log.verifier_datetime',
            'app_log.app_user_id', 'app_log.approved_by', 'app_log.approve_datetime',
        ]);
        $query->leftJoinSub($this->stageLogSub([$type['REVIEWER_APPROVED'], $type['REVIEWER_REJECTED']], 'rl', 'rev_user_id', 'review_datetime', 'reviewed_by'), 'rev_log', 'rev_log.fk_audit_id', '=', AUD_CA . '.nc_id');
        $query->leftJoinSub($this->stageLogSub([$type['VERIFIER_APPROVED'], $type['VERIFIER_REJECTED']], 'vl', 'ver_user_id', 'verifier_datetime', 'verified_by'), 'ver_log', 'ver_log.fk_audit_id', '=', AUD_CA . '.nc_id');
        $query->leftJoinSub($this->stageLogSub([$type['APPROVER_APPROVED'], $type['APPROVER_REJECTED']], 'al', 'app_user_id', 'approve_datetime', 'approved_by'), 'app_log', 'app_log.fk_audit_id', '=', AUD_CA . '.nc_id');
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
     * Role based visibility: super admin sees all, admin their company, the approval
     * roles (Reviewer / Verifier / Approver) all items, everyone else their own CA items.
     */
    private function applyAccessScope($query)
    {
        $user = Auth::user();
        $user_type = $user->role;
        $AuditPermission = AUDITPERM;
        $stageRoles = array_merge($AuditPermission['reviewer'], $AuditPermission['verifier'], $AuditPermission['approve']);

        $query->where(AUD_CA . '.auditplan_status', '1');
        if (in_array($user_type, $AuditPermission['view_supadmin'])) {
            return $query;
        }
        if (in_array($user_type, $AuditPermission['view_ad'])) {
            return $query->where(AUD_MAIN_FLOW . '.audit_com_id', $user->company_id);
        }
        if (in_array($user_type, $stageRoles)) {
            return $query;
        }
        return $query->where(AUD_CA . '.action_by', $user->id);
    }

    /**
     * Status label and Reviewer / Verifier / Approver display values for list / export rows.
     */
    private function formatRows($data)
    {
        foreach ($data as $row) {
            $row->status_text = getAuditAtarStatus($row->audit_app_status);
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
        // dd( $request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $AuditPermission = AUDITPERM;
        $query = $this->select(
            AUD_CA . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),

        );
        $query->addSelect([
            AUD_CA . '.audit_plan_id',
            AUD_MAIN_FLOW . '.audit_auto_id',
            AUD_MAIN_FLOW . '.audit_loc_id',
            AUD_MAIN_FLOW . '.audit_spec_loc_id',
            AUD_MAIN_FLOW . '.audit_id',


        ]);
        $query->where(AUD_CA . '.auditplan_status', '!=', 0);
        $query = $query->leftJoin(AUD_MAIN_FLOW, AUD_CA . '.audit_plan_id', '=', AUD_MAIN_FLOW . '.audit_auto_id');
        $query = $query->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id');
        $this->withStageLogs($query);

        // Permission-based filters
        $this->applyAccessScope($query);

        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(AUD_MAIN_FLOW . '.audit_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(AUD_CA . '.ca_reference_no', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('rev_log.reviewed_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('ver_log.verified_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('app_log.approved_by', 'LIKE', '%' . $search . '%');
                    if (strtolower($search) == 'critical') {
                        $query->orWhere(AUD_CA . '.nc_type', 0);
                    } elseif (strtolower($search) == 'major') {
                        $query->orWhere(AUD_CA . '.nc_type', 1);
                    } elseif (strtolower($search) == 'minor') {
                        $query->orWhere(AUD_CA . '.nc_type', 2);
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
        if ($request->has('conformity_type') && $request->conformity_type || $request->conformity_type == '0') {
            $query->where(AUD_CA . '.nc_type', $request->conformity_type);
        }
        if ($request->has('atar_status') && ($request->atar_status)) {
            $query->where(AUD_CA . '.audit_app_status', decryptId($request->atar_status));
        }
        $this->applyStageFilters($query, $request);
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }


         //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_com_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(AUD_CA .'.audit_app_status', $request->dashboard_status);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                AUD_CA . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }
        $org_total_counts = $query->count();

        $query->orderBy(AUD_CA . '.nc_id', 'DESC');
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
    public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $AuditPermission = AUDITPERM;
        // dd($request);
        $query = $this->select(
            AUD_CA . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),

        );

        $query->addSelect([
            AUD_CA . '.audit_plan_id',
            AUD_MAIN_FLOW . '.audit_auto_id',
            AUD_MAIN_FLOW . '.audit_loc_id',
            AUD_MAIN_FLOW . '.audit_spec_loc_id',
            AUD_MAIN_FLOW . '.audit_id',


        ]);
        $query->where(AUD_CA . '.auditplan_status', '!=', 0);
        $query = $query->leftJoin(AUD_MAIN_FLOW, AUD_CA . '.audit_plan_id', '=', AUD_MAIN_FLOW . '.audit_auto_id');
        $query = $query->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id');
        $this->withStageLogs($query);

        $this->applyAccessScope($query);
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query->orWhere(AUD_MAIN_FLOW . '.audit_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(AUD_CA . '.ca_reference_no', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('rev_log.reviewed_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('ver_log.verified_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('app_log.approved_by', 'LIKE', '%' . $search . '%');
                    if (strtolower($search) == 'critical') {
                        $query->orWhere(AUD_CA . '.nc_type', 0);
                    } elseif (strtolower($search) == 'major') {
                        $query->orWhere(AUD_CA . '.nc_type', 1);
                    } elseif (strtolower($search) == 'minor') {
                        $query->orWhere(AUD_CA . '.nc_type', 2);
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
        if ($request->has('conformity_type') && ($request->conformity_type || $request->conformity_type == '0')) {
            $query->where(AUD_CA . '.nc_type', $request->conformity_type);
        }
        if ($request->has('atar_status') && ($request->atar_status || $request->atar_status == '0')) {
            $query->where(AUD_CA . '.audit_app_status', decryptId($request->atar_status));
        }
        $this->applyStageFilters($query, $request);
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }

          //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_com_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(AUD_CA .'.audit_app_status', $request->dashboard_status);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                AUD_CA . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }
        $query->orderBy(AUD_CA . '.nc_id', 'DESC');
        return $this->formatRows($query->get());
    }


    public function corrective_preventive($request)
    {
        $capa = $request->input('corrective_preventive', []);
        $auditPlanId = $request->input('auditfkid');
        $auditPlanLocId = $request->input('audit_plan_auto_id');
        $audReport = $request->input('action_type');
        $req_ca = $request->input('checkaccOptin', '2');
        $files = $request->file('corrective_preventive');
        $upload_data = [];
        $destinationPath = storage_path('app/public/audit/capa');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }

        if ($request->file('corrective_preventive')) {
            foreach ($files as $index => $group) {
                if (isset($group['image'])) {
                    $file = $group['image'];
                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $file->move($destinationPath, $fileName);
                    $upload_data[$index] = 'storage/audit/capa/' . $fileName;
                } else {
                    $upload_data[$index] = '';
                }
            }
        }

        $ca_ids = [];
        if (!empty($capa)) {
            foreach ($capa as $index => $cval) {
                if (!empty($cval['desc']) && !empty($cval['action_by'])) {
                    $uniqueRefId = 'CA-' . strtoupper(uniqid());

                    $data = [
                        'ca_reference_no'     => $uniqueRefId,
                        'audit_plan_id'       => $auditPlanId, //maintable
                        'audit_plan_loc_id'   => $auditPlanLocId, //reporttable
                        'nc_image' => $upload_data[$index] ?? null,
                        'nc_type'             => $cval['non_con'] ?? '',
                        'nc_description'      => $cval['desc'],
                        'action_by'           => decryptId($cval['action_by']),
                        'send_atar'           => $cval['send_atar'] ?? '',
                        'target_date'         => DBdateformat($cval['target_date'])??'',
                        'nc_draft_status'     => $audReport,
                        'nc_created_by'       => Auth::id(),
                        'nc_created_role_by'  => Auth::user()->role,
                        'nc_status'           => $req_ca == '2' ? "0" : "1",
                        'created_by'       => Auth::id(),
                    ];
                    $created = $this->create($data);
                    $ca_ids[$index] = $created->nc_id;
                }
            }
        }
        return $ca_ids;
    }

    public function corrective_preventive_update($request)
    {
        $capa = $request->input('corrective_preventive', []);
        $auditPlanId = $request->input('auditfkid');
        $auditPlanLocId = $request->input('audit_plan_auto_id');
        $audReport = $request->input('action_type');
        $req_ca = $request->input('checkaccOptin', '2');
        $files = $request->file('corrective_preventive');
        $upload_data = [];
        $destinationPath = storage_path('app/public/audit/capa');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }
        if ($request->file('corrective_preventive')) {
            foreach ($files as $index => $group) {
                if (isset($group['image'])) {
                    $file = $group['image'];
                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $file->move($destinationPath, $fileName);
                    $upload_data[$index] = 'storage/audit/capa/' . $fileName;
                } else {
                    $upload_data[$index] = '';
                }
            }
        }
        $nc_ids = [];
        if (!empty($capa)) {
            foreach ($capa as $index => $cval) {
                if (!empty($cval['desc']) && !empty($cval['action_by'])) {
                    $nc_id = $cval['nc_id'] ?? null;

                    $data = [
                        'audit_plan_id'       => $auditPlanId,
                        'audit_plan_loc_id'   => $auditPlanLocId,
                        'nc_image'            => $upload_data[$index] ?? null,
                        'nc_type'             => $cval['non_con'] ?? '',
                        'nc_description'      => $cval['desc'],
                        'action_by'           => decryptId($cval['action_by']),
                        'send_atar'           => $cval['send_atar'] ?? '',
                        'target_date'         => DBdateformat($cval['target_date']),
                        'nc_draft_status'     => $audReport,
                        'nc_created_by'       => Auth::id(),
                        'nc_created_role_by'  => Auth::user()->role,
                        'nc_status'           => $req_ca == '2' ? "0" : "1",
                        'updated_by'       => Auth::id(),
                    ];
                    if ($nc_id) {
                        $filteredData = array_filter($data, function ($value) {
                            return !is_null($value);
                        });
                        $this->where('nc_id', $nc_id)->update($filteredData);
                        $nc_ids[$index] = $nc_id;
                    } else {
                        $data['ca_reference_no'] = 'CA-' . strtoupper(uniqid());
                        $created = $this->create($data);
                        $nc_ids[$index] = $created->nc_id; // 👈 capture new id
                    }
                }
            }
        }
        return $nc_ids;
    }

    public function getdata($audit_plan_auto_id)
    {
        $data = $this->where([
            ['auditplan_status', '=', 1],
            ['audit_plan_loc_id', '=', $audit_plan_auto_id],
        ])
            ->orderBy('nc_id', 'asc')
            ->get();

        return $data;
    }
    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'auditplan_status' => '0',
        );
        return $this->where('nc_id', $id)->update($update_data);
    }



    public function actstatusupdate()
    {
        $request = request();
        $id = $request->ca_id;
        $status_log = [
            "audit_app_status" => AUDIT_ATAR_STATUS['WAITING_REVIEWER'],
            'nc_ca_desc' => $request->assigner_desc,
            'updated_by' => Auth::id()
        ];
        return $this->where('nc_id', $id)->update($status_log);
    }


    public function getplanautodata($id)
    {
        $auditope = $this->where([
            ['audit_plan_loc_id', '=', $id],
        ])->first();
        return $auditope;
    }


    /**
     * Whether the user can act on the given stage of an ATAR item in this status:
     * the item must wait on that stage and the user must hold its PERMIS role (or be super admin).
     */
    public static function canActOnStage($stage, $status, $userId = null)
    {
        if (!isset(AUDIT_FLOW['atar'][$stage]) || !in_array((int) $status, AUDIT_FLOW['atar'][$stage]['statuses'], true)) {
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
     * Moves an ATAR item to the next status of the Reviewer -> Verifier -> Approver flow.
     * The full remarks are kept in the approval log; the item keeps the latest decision.
     */
    public function applyApprovalAction($id, $stage, $isApproved, $remarks)
    {
        $config = AUDIT_FLOW['atar'][$stage];
        $user = Auth::user();
        $update = [
            'audit_app_status' => $isApproved ? $config['approved'] : $config['rejected'],
            'audit_ca_approved_role_by' => $user->role,
            'nc_final_appr_description' => Str::limit((string) $remarks, 250, ''),
            'audit_ca_appr_rej_date' => now()->format('Y-m-d H:i:s'),
            'updated_by' => $user->id,
        ];
        if ($stage === 'approver' && $isApproved) {
            $update['nc_approved_by'] = $user->id;
        }
        return $this->where('nc_id', $id)->update($update);
    }
    public function overdue_update($request)
    {
        $data = [
            'nc_type'             => $request->non_con,
            'nc_description'      => $request->desc,
            'action_by'           => decryptId($request->action_by),
            'target_date'         => DBdateformat($request->target_date),
            'audit_app_status'    => '1',
            'updated_by'       => Auth::id(),
        ];
        $this->where('nc_id', $request->nc_id)->update($data);
        return true;
    }

    public function cronststus($taskDetails)
    {
        $currentDate = todayDbdate();
        $caid = $taskDetails['nc_id'];
        $status_log = [
            "audit_app_status" => '5',
            'cron_sent_data' => $currentDate,
            'updated_by' => Auth::id()
        ];
        return $this->where('nc_id', $caid)->update($status_log);
    }
    public function getatarmonthwise($company = null, $location = null, $unit = null, $start_date = null, $end_date = null)
    {

        $query = self::query()
            ->leftJoin(
                AUD_MAIN_FLOW,
                AUD_CA . '.audit_plan_id',
                '=',
                AUD_MAIN_FLOW . '.audit_auto_id'
            )
            ->where(AUD_CA . '.auditplan_status', '!=', 0);

        if (!empty($company)) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($location));
        }

        if (!empty($unit)) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($unit));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }

        return $query->select(
            DB::raw('MONTH(' . AUD_CA . '.created_at) as month'),
            DB::raw('COUNT(' . AUD_CA . '.nc_id) as count')
        )
            ->groupBy(DB::raw('MONTH(' . AUD_CA . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . AUD_CA . '.created_at)'))
            ->get();
    }
public function getAtarStatusCount(
    $company = null,
    $location = null,
    $unit = null,
    $start_date = null,
    $end_date = null
) {

    $query = self::query()
        ->leftJoin(
            AUD_MAIN_FLOW,
            AUD_CA . '.audit_plan_id',
            '=',
            AUD_MAIN_FLOW . '.audit_auto_id'
        )
        ->where(AUD_CA . '.auditplan_status', '!=', 0);

    // Company filter
    if (!empty($company)) {
        $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($company));
    }

    // Location filter
    if (!empty($location)) {
        $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($location));
    }

    // Unit filter
    if (!empty($unit)) {
        $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($unit));
    }

    // Start Date
    if (!empty($start_date)) {
        $startDate = Carbon::parse($start_date)
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(AUD_CA . '.created_at', '>=', $startDate);
    }

    // End Date
    if (!empty($end_date)) {
        $endDate = Carbon::parse($end_date)
            ->endOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(AUD_CA . '.created_at', '<=', $endDate);
    }

    $results = $query
        ->select(
            AUD_CA . '.audit_app_status',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy(AUD_CA . '.audit_app_status')
        ->pluck('total', 'audit_app_status')
        ->toArray();

    $statusList = [
        1 => 'CA Pending',
        2 => 'Waiting For Reviewer Approval',
        6 => 'Waiting For Verifier Approval',
        7 => 'Waiting For Approver Approval',
        3 => 'CA Closed',
        4 => 'Reviewer Rejected',
        8 => 'Verifier Rejected',
        9 => 'Approver Rejected',
        5 => 'Overdue',
    ];
    $counts = [];
    foreach ($statusList as $statusId => $label) {
        $counts[] = ['status_id' => $statusId, 'status' => $label, 'count' => $results[$statusId] ?? 0];
    }
    return $counts;
}
public static function getAuditAtarCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {

        $query = self::query()
        ->leftJoin(
            AUD_MAIN_FLOW,
            AUD_CA . '.audit_plan_id',
            '=',
            AUD_MAIN_FLOW . '.audit_auto_id'
        )
        ->where(AUD_CA . '.auditplan_status', '!=', 0);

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

            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }

    $baseQuery = (clone $query)
        ->where(AUD_CA . '.auditplan_status', 1);

    $AuditAtarTotal = (clone $baseQuery)->count();
    $closingCount = (clone $baseQuery)
        ->where(AUD_CA . '.audit_app_status', 3)
        ->count();
    $closingPercentage = $AuditAtarTotal > 0
        ? round(($closingCount / $AuditAtarTotal) * 100, 2)
        : 0;
    return [
        'auditatar_total' => $AuditAtarTotal,
        'auditatar_closing_count' => $closingCount,
        'auditatar_closing_percentage' => $closingPercentage
    ];

    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(AUD_CA));
    }
}
