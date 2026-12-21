<?php

namespace App\Models\Inspection\Monthly;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Monthly_items_model extends Model
{
    use  HasFactory;
    protected $table = INS_MON_ITEMS;
    protected $primaryKey = 'insp_item_auto_id';
    protected $fillable = [
        'insp_item_auto_id',
        'insp_atar_uni_id',
        'fk_insp_main_auto_id',
        'fk_item_cat_id',
        'fk_item_subcat_id',
        'fk_item_subcatdata_id',
        'insp_reporter_type_id',
        'insp_reporter_id',
        'insp_reporter_desg_id',
        'insp_owner_id',
        'insp_owner_eng',
        'insp_epc_id',
        'insp_comp_id',
        'insp_area_id',
        'insp_building_id',
        'insp_project_id',
        'insp_dept_id',
        'insp_report_datetime',
        'insp_cat_id',
        'insp_date',
        'insp_desc',
        'insp_item_condition',
        'send_to_atar',
        'insp_status',
        'insp_app_status',
        'closed_date',
        'is_closed',
        'created_at',
        'updated_at',
        'insp_owner_eng',
        'insp_supervisor_id',
        'insp_supervisor_type_id',
        'insp_supervisor_risk_id',
        'insp_supervisor_desc',
        'insp_supervisor_date',
        'insp_assigner_target_date',
        'insp_hsse_es_appr_rej_date',
        'insp_assigner_type_id',
        'insp_assigner_id',
        'insp_assigner_desc',
        'insp_assigner_ca_submitted_date',
        'insp_final_tar_date_time',
        'cron_sent_date',
        'trash',
    ];
    protected $attributes = [
        'insp_status' => '1',
        'trash' => 'NO',
    ];

    /**
     * Latest ATAR approval action of one stage per item (actor id, name and date/time).
     */
    private function stageLogSub(array $approvalTypes, array $approvedTypes, $alias, $userCol, $dateCol, $nameCol)
    {
        $types = implode(',', array_map('intval', $approvalTypes));
        $appTypes = implode(',', array_map('intval', $approvedTypes));
        return DB::table(INS_MON_APP_LOG . ' as ' . $alias)
            ->join(
                DB::raw('(SELECT fk_insp_app_id, MAX(insp_app_auto_id) as max_id FROM ' . INS_MON_APP_LOG . ' WHERE approval_type_id IN (' . $types . ') AND trash = "NO" GROUP BY fk_insp_app_id) as ' . $alias . '_max'),
                $alias . '.insp_app_auto_id',
                '=',
                $alias . '_max.max_id'
            )
            ->leftJoin(MAS_EMP . ' as ' . $alias . '_emp', $alias . '_emp.user_id', '=', $alias . '.approver_login_id')
            ->select(
                $alias . '.fk_insp_app_id',
                DB::raw("CASE WHEN {$alias}.approval_type_id IN ({$appTypes}) THEN {$alias}.approver_login_id ELSE NULL END as {$userCol}"),
                DB::raw("CASE WHEN {$alias}.approval_type_id IN ({$appTypes}) THEN {$alias}.approver_report_dt ELSE NULL END as {$dateCol}"),
                DB::raw("CASE WHEN {$alias}.approval_type_id IN ({$appTypes}) THEN {$alias}_emp.emp_name ELSE NULL END as {$nameCol}")
            );
    }

    /**
     * ATAR list/export base query: master names plus the latest Reviewer / Verifier / Approver action.
     * Legacy single-level approvals are shown on the Approver stage.
     */
    private function listBaseQuery($categoryInactive, $projectKey)
    {
        $logType = INSP_LOG_TYPE;
        $revSub = $this->stageLogSub(
            [$logType['REVIEWER_APPROVED'], $logType['REVIEWER_REJECTED']],
            [$logType['REVIEWER_APPROVED']],
            'rl', 'rev_user_id', 'review_datetime', 'reviewed_by'
        );
        $verSub = $this->stageLogSub(
            [$logType['VERIFIER_APPROVED'], $logType['VERIFIER_REJECTED']],
            [$logType['VERIFIER_APPROVED']],
            'vl', 'ver_user_id', 'verifier_datetime', 'verified_by'
        );
        $appSub = $this->stageLogSub(
            [$logType['APPROVER_APPROVED'], $logType['APPROVER_REJECTED'], $logType['LEGACY_APPROVED'], $logType['LEGACY_REJECTED']],
            [$logType['APPROVER_APPROVED'], $logType['LEGACY_APPROVED']],
            'al', 'app_user_id', 'approve_datetime', 'approved_by'
        );

        return $this->select(
            INS_MON_ITEMS . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . INS_CAT . ".category_status = '" . $categoryInactive . "' THEN NULL ELSE " . INS_CAT . ".category END AS category"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),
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
            ->leftJoin(COMP, INS_MON_ITEMS . '.insp_comp_id', '=', COMP . '.id')
            ->leftJoin(LOC, INS_MON_ITEMS . '.insp_area_id', '=', LOC . '.id')
            ->leftJoin(DEPT, INS_MON_ITEMS . '.insp_dept_id', '=', DEPT . '.id')
            ->leftJoin(UNT, INS_MON_ITEMS . '.insp_building_id', '=', UNT . '.id')
            ->leftJoin(INS_CAT, INS_MON_ITEMS . '.fk_item_cat_id', '=', INS_CAT . '.id')
            ->leftJoin(PRO, INS_MON_ITEMS . '.insp_project_id', '=', PRO . '.' . $projectKey)
            ->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_insp_app_id', '=', INS_MON_ITEMS . '.insp_item_auto_id')
            ->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_insp_app_id', '=', INS_MON_ITEMS . '.insp_item_auto_id')
            ->leftJoinSub($appSub, 'app_log', 'app_log.fk_insp_app_id', '=', INS_MON_ITEMS . '.insp_item_auto_id');
    }

    /**
     * Role based ATAR visibility. Super admin and CA assigners keep full access (existing rule),
     * admin / reviewer / verifier see their company, others see items they reported or must fix.
     */
    private function applyAccessScope($query)
    {
        $user = Auth::user();
        $userid = $user->id;
        $userRoleIds = getUserRoleId($userid);
        $insPermission = PERMIS;
        $hasRole = function ($key) use ($userRoleIds, $insPermission) {
            return !empty(array_intersect($userRoleIds, $insPermission[$key] ?? []));
        };

        $query->where(INS_MON_ITEMS . '.insp_status', '1');
        $query->where(INS_MON_ITEMS . '.insp_app_status', '!=', INSP_STATUS['DRAFT']);
        $query->where(INS_MON_ITEMS . '.send_to_atar', '1');

        if ($hasRole('view_supadmin')) {
            return $query;
        }
        if (!$hasRole('view_ad') && ($hasRole('view_assigner') || $hasRole(INSP_STAGE_ROLE['reviewer']) || $hasRole(INSP_STAGE_ROLE['verifier']) || $hasRole('approve') || $hasRole('approve_final'))) {
            return $query;
        }

        return $query->where(function ($q) use ($user, $userid, $hasRole) {
            $q->where(INS_MON_ITEMS . '.insp_reporter_id', $userid)
                ->orWhere(INS_MON_ITEMS . '.insp_assigner_id', $userid);
            if ($hasRole('view_ad')) {
                $q->orWhere(INS_MON_ITEMS . '.insp_comp_id', $user->company_id);
            }
        });
    }

    /**
     * Search box plus list filters shared by the ATAR list and export.
     */
    private function applyListFilters($query, $request, $search)
    {
        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(INS_MON_ITEMS . '.insp_atar_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(PRO . '.project_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(INS_MON_ITEMS . '.insp_report_datetime', DBdatetimeformat($search))
                    ->orWhere(INS_CAT . '.category', 'LIKE', '%' . $search . '%')
                    ->orWhere('rev_log.reviewed_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('ver_log.verified_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('app_log.approved_by', 'LIKE', '%' . $search . '%');
            });
        }

        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(INS_MON_ITEMS . '.insp_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(INS_MON_ITEMS . '.insp_area_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(INS_MON_ITEMS . '.insp_building_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(INS_MON_ITEMS . '.insp_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('insp_project_id') && $request->insp_project_id) {
            $query->where(INS_MON_ITEMS . '.insp_project_id', decryptId($request->insp_project_id));
        }
        if ($request->has('insp_cat_id') && $request->insp_cat_id) {
            $query->where(INS_MON_ITEMS . '.fk_item_cat_id', decryptId($request->insp_cat_id));
        }
        if ($request->has('insp_risk_id') && $request->insp_risk_id) {
            $query->where(INS_MON_ITEMS . '.insp_supervisor_risk_id', decryptId($request->insp_risk_id));
        }

        if ($request->filled('start_date')) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '>=', $startDate);
        }

        if ($request->filled('end_date')) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '<=', $endDate);
        }

        if ($request->has('insp_app_status') && ($request->insp_app_status != '')) {
            $query->where(INS_MON_ITEMS . '.insp_app_status', $request->insp_app_status);
        }
        if ($request->has('main_status') && ($request->main_status != '')) {
            $query->where(INS_MON_ITEMS . '.is_closed', $request->main_status);
        }

        //Dasboard Filter

        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(INS_MON_ITEMS . '.insp_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(INS_MON_ITEMS . '.insp_building_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(INS_MON_ITEMS . '.insp_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(INS_MON_ITEMS . '.insp_dept_id', decryptId($request->dashboard_dept));
        }
         if ($request->filled('dashboard_start_date')) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '>=', $startDate);
        }

        if ($request->filled('dashboard_end_date')) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '<=', $endDate);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = date('m', strtotime($request->dashboard_month));
            $query->whereMonth(INS_MON_ITEMS . '.created_at', $month);
        }
       if ($request->has('dashboard_is_closed') && !is_null($request->dashboard_is_closed) && $request->dashboard_is_closed !== '') {
            $query->where(INS_MON_ITEMS . '.is_closed', $request->dashboard_is_closed);
        }

        if ($request->has('dashboard_insp_supervisor_risk_id') && !is_null($request->dashboard_insp_supervisor_risk_id) && $request->dashboard_insp_supervisor_risk_id !== '') {
            $query->where(INS_MON_ITEMS . '.insp_supervisor_risk_id', $request->dashboard_insp_supervisor_risk_id);
        }

        if ($request->has('dashboard_risktype') && $request->dashboard_risktype) {
            $query->where(INS_MON_ITEMS . '.insp_type_id', $request->dashboard_risktype);
        }
       
        if ($request->has('dashboardriskrating') && ($request->dashboardriskrating != '')) {
            $query->where(INS_MON_ITEMS . '.insp_supervisor_risk_id', $request->dashboardriskrating);
        }
     
        if ($request->has('ins_app_status') && $request->ins_app_status) {
            $query->where(INS_MON_ITEMS . '.insp_app_status', $request->ins_app_status);
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query->where(INS_MON_ITEMS . '.insp_app_status', $request->dashboard_status);
        }

        $filters = ['reviewer_id' => 'rev_log.rev_user_id', 'verifier_id' => 'ver_log.ver_user_id', 'approver_id' => 'app_log.app_user_id'];
        foreach ($filters as $param => $column) {
            if (!empty($request->{$param})) {
                $value = is_numeric($request->{$param}) ? $request->{$param} : decryptId($request->{$param});
                $query->where($column, $value);
            }
        }
        return $query;
    }

    /**
     * Status label and Reviewer / Verifier / Approver display values for ATAR rows.
     */
    private function formatListRows($data)
    {
        foreach ($data as $row) {
            $row->status_text = getInspStatus($row->insp_app_status);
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
        $query = $this->listBaseQuery('0', 'id');
        $this->applyAccessScope($query);
        $this->applyListFilters($query, $request, $request->search['value'] ?? '');

        $org_total_counts = $query->count();

        $query->orderBy(INS_MON_ITEMS . '.insp_item_auto_id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }
        $data = $this->formatListRows($query->get());

        return array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        );
    }

    public function getitems($ins_auto_id)
    {
        return $this->select('*')
            ->where('fk_insp_main_auto_id', '=', $ins_auto_id)
            ->get();
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'insp_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('insp_item_auto_id', $id)->update($update_data);
    }
    public function itemstore($data)
    {
        $request = request();
        // dd($request);
        $uniqueinspNumber = null;
        if ($data['is_checked'] == 1) {
            $projNameThreeLetters = 'INS';
            $areaShortName = getLocationname(decryptId($request->cont_location));
            $areaShortTwoLetters = strtoupper(substr($areaShortName, 0, 2));
            $building_block_dirName = getUnitname(decryptId($request->cont_unit));
            $blockFirstLetter = strtoupper(substr($building_block_dirName, 0, 1));

            $lastRow = DB::table(INS_MON_ITEMS)
                ->where('send_to_atar', '1')
                ->orderBy('insp_item_auto_id', 'desc')
                ->first();

            $maxid = $lastRow ? $lastRow->insp_item_auto_id : 0;
            $maxid = $maxid + 1;
            $returnId = str_pad($maxid, 4, '0', STR_PAD_LEFT);
            $uniqueinspNumber = $projNameThreeLetters . '-' . 'ATAR' . '-' . $areaShortTwoLetters . $blockFirstLetter . '-' . $returnId;
        }

        $insert_array = array(
            'insp_atar_uni_id' => $data['is_checked'] == 1 ? $uniqueinspNumber : null,
            'insp_reporter_id' => $request->ins_reporter_id,
            'insp_reporter_type_id' => $request->ins_reporter_role_id,
            'insp_reporter_desg_id' => $request->user_desgination_id,
            'insp_report_datetime' => DBdatetimeformat($request->ins_report_datetime),
            'insp_owner_id' => $request->owner ?? null,
            'insp_owner_eng' => $request->ins_owner_eng ?? null,
            'insp_epc_id' => $request->ins_epc_id ?? null,
            'insp_comp_id' => decryptId($request->cont_company) ?? null,
            'insp_area_id' => decryptId($request->cont_location) ?? null,
            'insp_building_id' => decryptId($request->cont_unit) ?? null,
            'insp_dept_id' => decryptId($request->cont_dept) ?? null,
            'insp_project_id' => decryptId($request->ins_project_id) ?? null,
            'fk_item_cat_id' => $request->ins_cat_id ?? null,
            'insp_date' => $request->ins_date ? DBdateformat($request->ins_date) : null,
            'insp_desc' => $data['notes'],
            'fk_insp_main_auto_id' => $data['inspection_id'],
            'fk_item_subcat_id' => $data['sub_category_id'],
            'fk_item_subcatdata_id' => $data['sub_category_data_id'],
            'insp_item_condition' => $data['selection'],
            'send_to_atar' => $data['is_checked'],
            'insp_app_status' => $request->action_type,
        );
        // dd($insert_array);
        return $this->create($insert_array);
    }



    public function itemupdate($insp_item_auto_id, $data)
    {
        $request = request();
        $existing = $this->find($insp_item_auto_id);

        $isAtarChecked = (int)$data['is_checked'] === 1;
        $isSubmitting = (int)$request->action_type === INSP_STATUS['SUBMITTED'];

        $update_array = [

            'insp_reporter_id' => $request->ins_reporter_id,
            'insp_reporter_desg_id' => $request->ins_reporter_desg_id,
            'insp_report_datetime' => DBdatetimeformat($request->insp_report_datetime),
            'insp_date' => !empty($request->ins_date) ? DBdateformat($request->ins_date) : null,
            'insp_desc' => $data['notes'],
            'fk_insp_main_auto_id' => $data['inspection_id'],
            'fk_item_subcat_id' => $data['sub_category_id'],
            'fk_item_subcatdata_id' => $data['sub_category_data_id'],
            'insp_item_condition' => $data['selection'],
            'send_to_atar' => $data['is_checked'],
            'insp_app_status' => ($isAtarChecked && $isSubmitting) ? INSP_STATUS['WAITING_CA_ASSIGN'] : $request->action_type,
        ];

        if ($isAtarChecked) {
            $update_array['is_closed'] = '0';
            $areaId = $request->cont_location ? decryptId($request->cont_location) : ($existing->insp_area_id ?? null);
            $unitId = $request->cont_unit ? decryptId($request->cont_unit) : ($existing->insp_building_id ?? null);

            if ($existing && empty($existing->insp_atar_uni_id)) {
                $projNameThreeLetters = 'INS';
                $areaShortName = getLocationname($areaId);
                $areaShortTwoLetters = strtoupper(substr($areaShortName, 0, 2));
                $building_block_dirName = getUnitname($unitId);
                $blockFirstLetter = strtoupper(substr($building_block_dirName, 0, 1));

                $lastRow = DB::table(INS_MON_ITEMS)
                    ->where('send_to_atar', '1')
                    ->whereNotNull('insp_atar_uni_id')
                    ->orderBy('insp_item_auto_id', 'desc')
                    ->first();

                $maxid = $lastRow ? $lastRow->insp_item_auto_id : 0;
                $maxid = $maxid + 1;
                $returnId = str_pad($maxid, 4, '0', STR_PAD_LEFT);
                $update_array['insp_atar_uni_id'] = $projNameThreeLetters . '-' . 'ATAR' . '-' . $areaShortTwoLetters . $blockFirstLetter . '-' . $returnId;
            }

            if ($areaId) {
                $update_array['insp_area_id'] = $areaId;
            }
            if ($unitId) {
                $update_array['insp_building_id'] = $unitId;
            }
            $compId = $request->cont_company ? decryptId($request->cont_company) : ($existing->insp_comp_id ?? null);
            if ($compId) {
                $update_array['insp_comp_id'] = $compId;
            }
            $deptId = $request->cont_dept ? decryptId($request->cont_dept) : ($existing->insp_dept_id ?? null);
            if ($deptId) {
                $update_array['insp_dept_id'] = $deptId;
            }
            $projId = $request->ins_project_id ? decryptId($request->ins_project_id) : ($existing->insp_project_id ?? null);
            if ($projId) {
                $update_array['insp_project_id'] = $projId;
            }
            $catId = $request->ins_cat_id ?? ($existing->fk_item_cat_id ?? null);
            if ($catId) {
                $update_array['fk_item_cat_id'] = $catId;
            }
        }

        return $this->where('insp_item_auto_id', $insp_item_auto_id)->update($update_array);
    }



    public function monthlyaction($id)
    {
        $request = request();
        $cronDate = todayDbdate();
        $update_array = array(
            "insp_assigner_ca_submitted_date" => $cronDate,
            'insp_app_status' => INSP_STATUS['WAITING_REVIEWER'],
            'insp_assigner_desc' => $request->insp_assigner_desc,
        );
        return $this->where('insp_item_auto_id', $id)->update($update_array);
    }
    public function monthlyapprove($id)
    {
        $request = request();
        if ($request->approve == "Approve") {
            $update_array = array(
                'insp_app_status' => INSP_STATUS['APPROVED_CLOSED'],
                'insp_hsse_es_id' => $request->fk_insp_so_login_id,
                'insp_hsse_es_type_id' => $request->fk_insp_so_role_id,
                'insp_hsse_es_appr_rej_desc' => $request->insp_hsse_es_type_id,
                'insp_hsse_es_appr_rej_date' => now(),
                'is_closed' => '1',
            );
        } elseif ($request->reject == "Reject") {
            $update_array = array(
                'insp_app_status' => INSP_STATUS['REVIEWER_REJECTED'],
                'insp_hsse_es_id' => $request->fk_insp_so_login_id,
                'insp_hsse_es_type_id' => $request->fk_insp_so_role_id,
                'insp_hsse_es_appr_rej_desc' => $request->insp_hsse_es_type_id,
                'insp_hsse_es_appr_rej_date' => now(),

            );
        }
        $createdRecord = $this->where('insp_item_auto_id', $id)->update($update_array);
        return $createdRecord;
    }

    /**
     * ATAR Reviewer / Verifier / Approver decision. Approval moves the item to the next stage;
     * rejection returns the item one stage back
     * (Reviewer -> CA assignee, Verifier -> Reviewer, Approver -> Verifier).
     */
    public function applyApprovalAction($id, $stage, $isApproved)
    {
        $status = INSP_STATUS;
        $transitions = [
            'reviewer' => $isApproved
                ? ['insp_app_status' => $status['WAITING_VERIFIER']]
                : ['insp_app_status' => $status['REVIEWER_REJECTED']],
            'verifier' => $isApproved
                ? ['insp_app_status' => $status['WAITING_APPROVER']]
                : ['insp_app_status' => $status['VERIFIER_REJECTED']],
            'approver' => $isApproved
                ? ['insp_app_status' => $status['APPROVED_CLOSED'], 'is_closed' => '1', 'closed_date' => now()]
                : ['insp_app_status' => $status['APPROVER_REJECTED']],
        ];
        if (!isset($transitions[$stage])) {
            return false;
        }
        return $this->where('insp_item_auto_id', $id)->update($transitions[$stage]);
    }

    public function exportdata()
    {
        $request = request();
        $query = $this->listBaseQuery('N', 'project_id');
        $this->applyAccessScope($query);
        $this->applyListFilters($query, $request, is_string($request->search) ? $request->search : '');

        $query->orderBy(INS_MON_ITEMS . '.insp_item_auto_id', 'DESC');
        return $this->formatListRows($query->get());
    }


    public function monthlyitemstatus($id)
    {
        $request = request();
        $givenDate = DBdateformat($request->insp_assigner_target_date);
        $currenttime = currenttime();
        $currentdate = todayDbdate();
        $timestamp1 = strtotime($givenDate);
        $timestamp2 = strtotime($currentdate);

        $update_array = array(

            'insp_supervisor_id' =>  $request->supperviser_reporter_id,
            'insp_supervisor_type_id' => $request->insp_reporter_id,
            'insp_supervisor_risk_id' => $request->insp_risk_id,
            'insp_supervisor_desc' => $request->assigner_desc,
            'insp_supervisor_date' => $currentdate,
            'insp_assigner_target_date' => $givenDate,
            'insp_assigner_type_id' => $request->assigner_type_id,
            'insp_assigner_id' => decryptId($request->insp_assigner_id),
            "insp_final_tar_date_time" => DBdateformat($givenDate),
            "insp_app_status" => INSP_STATUS['CA_PENDING'],
        );
        return $this->where('insp_item_auto_id', $id)->update($update_array);
    }

    public function selectOne($ins_auto_id)
    {
        $data = $this->select(INS_MON_ITEMS . '.*')
            ->where(INS_MON_ITEMS . '.fk_insp_main_auto_id', $ins_auto_id)
            ->get();
        return $data;
    }


    public function monthlyInspectionRiskwise()
    {
        return $this->select(
            'insp_supervisor_risk_id',
            DB::raw('COUNT(*) as count')
        )
            ->where('insp_status', '!=', 0)
            ->groupBy('insp_supervisor_risk_id')
            ->get()
            ->map(function ($riskitem) {
                $riskNames = [
                    1 => 'Low',
                    2 => 'Medium',
                    3 => 'High'
                ];


                $riskitem->risk_name = $riskNames[$riskitem->insp_supervisor_risk_id] ?? 'Others';
                return $riskitem;
            });
    }


    public function monthlyStatusCount()
    {
        $insp = $this->selectRaw("
                    SUM(CASE WHEN is_closed = '1' THEN 1 ELSE 0 END) as Closed,
                    SUM(CASE WHEN is_closed = '0' THEN 1 ELSE 0 END) as Open
                ")
            ->where('insp_status', '!=', 'N')
            ->first(); // use first() instead of get() for single row

        if (empty($insp->Closed) && empty($insp->Open)) {
            $insp_status = [];
        } else {
            $insp_status = [
                ['status' => 'Open',   'value' => !empty($insp->Open) ? (int)$insp->Open : 0],
                ['status' => 'Closed', 'value' => !empty($insp->Closed) ? (int)$insp->Closed : 0],
            ];
        }

        return $insp_status;
    }

    /**
     * Base query for Inspection ATAR dashboard charts matching ATAR list visibility rules
     * and applying all common dashboard filters.
     */
    private function atarDashboardQuery(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null
    ) {
        $query = self::query()
            ->where(INS_MON_ITEMS . '.trash', 'NO')
            ->where(INS_MON_ITEMS . '.insp_status', '1')
            ->where(INS_MON_ITEMS . '.insp_app_status', '!=', INSP_STATUS['DRAFT'])
            ->where(INS_MON_ITEMS . '.send_to_atar', '1');

        if (!empty($company_id)) {
            $query->where(INS_MON_ITEMS . '.insp_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(INS_MON_ITEMS . '.insp_area_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(INS_MON_ITEMS . '.insp_building_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(INS_MON_ITEMS . '.insp_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $query->where(
                INS_MON_ITEMS . '.created_at',
                '>=',
                Carbon::parse($start_date)->startOfDay()
            );
        }

        if (!empty($end_date)) {
            $query->where(
                INS_MON_ITEMS . '.created_at',
                '<=',
                Carbon::parse($end_date)->endOfDay()
            );
        }

        return $query;
    }

    public function inspectionataropenclosedStatusCount(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null
    ) {
            $query = $this->atarDashboardQuery($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);

            $results = $query
                ->select(
                    INS_MON_ITEMS . '.is_closed',
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy(INS_MON_ITEMS . '.is_closed')
                ->pluck('total', 'is_closed')
                ->toArray();

            return [
                [
                    'status'      => __('safety_inspection_management.open'),
                    'status_code' => 0,
                    'count'       => (int) ($results['0'] ?? $results[0] ?? 0),
                ],
                [
                    'status'      => __('safety_inspection_management.closed'),
                    'status_code' => 1,
                    'count'       => (int) ($results['1'] ?? $results[1] ?? 0),
                ]
            ];
        }


    public function inspectionriskratingStatusCount(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null
    ) {
        $query = $this->atarDashboardQuery($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);

        $results = $query
            ->select(
                INS_MON_ITEMS . '.insp_supervisor_risk_id',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(INS_MON_ITEMS . '.insp_supervisor_risk_id')
            ->pluck('total', 'insp_supervisor_risk_id')
            ->toArray();

        return [
            [
                'status'      => __('safety_inspection_management.risk_low'),
                'status_code' => 1,
                'count'       => (int) ($results[1] ?? 0),
            ],
            [
                'status'      => __('safety_inspection_management.risk_medium'),
                'status_code' => 2,
                'count'       => (int) ($results[2] ?? 0),
            ],
            [
                'status'      => __('safety_inspection_management.risk_high'),
                'status_code' => 3,
                'count'       => (int) ($results[3] ?? 0),
            ]
        ];
    }


   public function inspectionatarStatusCount(
    $company_id = null,
    $location_id = null,
    $unit_id = null,
    $department_id = null,
    $start_date = null,
    $end_date = null
) {
    $query = $this->atarDashboardQuery($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);

    $results = $query
        ->select(
            INS_MON_ITEMS . '.insp_app_status',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy(INS_MON_ITEMS . '.insp_app_status')
        ->pluck('total', 'insp_app_status')
        ->toArray();

    $statuses = [
        INSP_STATUS['WAITING_CA_ASSIGN'] => __('safety_inspection_management.waiting_for_ca_assign'),
        INSP_STATUS['CA_PENDING']        => __('safety_inspection_management.ca_pending'),
        INSP_STATUS['WAITING_REVIEWER']  => __('safety_inspection_management.waiting_for_reviewer_approval'),
        INSP_STATUS['WAITING_VERIFIER']  => __('safety_inspection_management.waiting_for_verifier_approval'),
        INSP_STATUS['WAITING_APPROVER']  => __('safety_inspection_management.waiting_for_approver_approval'),
        INSP_STATUS['REVIEWER_REJECTED'] => __('safety_inspection_management.reviewer_rejected'),
        INSP_STATUS['VERIFIER_REJECTED'] => __('safety_inspection_management.verifier_rejected'),
        INSP_STATUS['APPROVER_REJECTED'] => __('safety_inspection_management.approver_rejected'),
        INSP_STATUS['APPROVED_CLOSED']   => __('safety_inspection_management.approved_closed'),
        INSP_STATUS['OVERDUE']           => __('safety_inspection_management.overdue'),
    ];

    $data = [];
    foreach ($statuses as $code => $label) {
        $data[] = [
            'status'      => $label,
            'status_code' => $code,
            'count'       => (int) ($results[$code] ?? 0),
        ];
    }

    return $data;
}




    public function getInspAppStatusCounts()
    {
        return $this->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('insp_app_status'),
            DB::raw('COUNT(*) as count')
        )
            ->where('insp_status', '!=', '0')
            ->groupBy('month', 'insp_app_status')
            ->get()
            ->map(function ($item) {
                $statuses = [
                    1 => 'Waiting for CA Assign',
                    3 => 'Inspection Closed',
                    4 => 'CA Pending',
                    5 => 'Waiting for Approval',
                    7 => 'CA Rejected',
                    8 => 'Overdue'
                ];
                $item->status_name = $statuses[$item->insp_app_status] ?? 'Unknown';
                return [
                    'status' => $item->status_name,
                    'value' => (int) $item->count,
                ];
            });
    }

    public function cronststus($taskDetails)
    {
        $currentDate = todayDbdate();
        $incid = $taskDetails['insp_item_auto_id'];
        $status_log = [
            "insp_app_status" => '8',
            'cron_sent_date' => $currentDate,
        ];
        return $this->where('insp_item_auto_id', $incid)->update($status_log);
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(INS_MON_ITEMS));
    }
}
