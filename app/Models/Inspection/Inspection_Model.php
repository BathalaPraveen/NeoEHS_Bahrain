<?php

namespace App\Models\Inspection;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inspection_Model extends Model
{
    use  HasFactory;
    protected $table = INS_MON_FLO;
    protected $primaryKey = 'ins_auto_id';
    protected $fillable = [
        'ins_auto_id',
        'ins_id',
        'ins_reporter_type_id',
        'ins_reporter_id',
        'ins_reporter_desg_id',
        'ins_owner_id',
        'ins_owner_eng',
        'ins_epc_id',
        'ins_comp_id',
        'ins_area_id',
        'ins_building_id',
        'ins_project_id',
        'ins_dept_id',
        'ins_report_datetime',
        'ins_cat_id',
        'ins_date',
        'ins_type_id',
        'ins_desc',
        'ins_status',
        'ins_app_status',
        'closed_date',
        'is_closed',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'ins_status' => 'Y',
        'trash' => 'NO',
    ];

    /**
     * Latest approval action of one stage per inspection (actor id, name and date/time).
     */
    private function stageLogSub(array $approvalTypes, $alias, $userCol, $dateCol, $nameCol)
    {
        $types = implode(',', array_map('intval', $approvalTypes));
        $approvedType = (int) $approvalTypes[0];
        return DB::table(INS_MON_MAIN_APP_LOG . ' as ' . $alias)
            ->join(
                DB::raw('(SELECT fk_ins_auto_id, MAX(id) as max_id FROM ' . INS_MON_MAIN_APP_LOG . ' WHERE approval_type_id IN (' . $types . ') AND trash = "NO" GROUP BY fk_ins_auto_id) as ' . $alias . '_max'),
                $alias . '.id',
                '=',
                $alias . '_max.max_id'
            )
            ->leftJoin(MAS_EMP . ' as ' . $alias . '_emp', $alias . '_emp.user_id', '=', $alias . '.approver_login_id')
            ->select(
                $alias . '.fk_ins_auto_id',
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '.approver_login_id ELSE NULL END as ' . $userCol),
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '.action_datetime ELSE NULL END as ' . $dateCol),
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '_emp.emp_name ELSE NULL END as ' . $nameCol)
            );
    }

    /**
     * List/export base query: master names plus the latest Reviewer / Verifier / Approver action.
     */
    private function listBaseQuery()
    {
        $logType = INSP_LOG_TYPE;
        $revSub = $this->stageLogSub([$logType['REVIEWER_APPROVED'], $logType['REVIEWER_REJECTED']], 'rl', 'rev_user_id', 'review_datetime', 'reviewed_by');
        $verSub = $this->stageLogSub([$logType['VERIFIER_APPROVED'], $logType['VERIFIER_REJECTED']], 'vl', 'ver_user_id', 'verifier_datetime', 'verified_by');
        $appSub = $this->stageLogSub([$logType['APPROVER_APPROVED'], $logType['APPROVER_REJECTED']], 'al', 'app_user_id', 'approve_datetime', 'approved_by');

        return $this->select(
            INS_MON_FLO . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . INS_CAT . ".category_status = 'N' THEN NULL ELSE " . INS_CAT . ".category END AS category"),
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
            ->leftJoin(COMP, INS_MON_FLO . '.ins_comp_id', '=', COMP . '.id')
            ->leftJoin(LOC, INS_MON_FLO . '.ins_area_id', '=', LOC . '.id')
            ->leftJoin(DEPT, INS_MON_FLO . '.ins_dept_id', '=', DEPT . '.id')
            ->leftJoin(UNT, INS_MON_FLO . '.ins_building_id', '=', UNT . '.id')
            ->leftJoin(INS_CAT, INS_MON_FLO . '.ins_cat_id', '=', INS_CAT . '.id')
            ->leftJoin(PRO, INS_MON_FLO . '.ins_project_id', '=', PRO . '.id')
            ->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_ins_auto_id', '=', INS_MON_FLO . '.ins_auto_id')
            ->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_ins_auto_id', '=', INS_MON_FLO . '.ins_auto_id')
            ->leftJoinSub($appSub, 'app_log', 'app_log.fk_ins_auto_id', '=', INS_MON_FLO . '.ins_auto_id');
    }

    /**
     * Role based visibility (same rules as Project Management tasks): super admin sees all,
     * admin / reviewer / verifier see their company, approver sees their unit, others see
     * their own inspections.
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

        $query->where(INS_MON_FLO . '.ins_status', 'Y');
        if (
            $hasRole('view_supadmin') ||
            $hasRole(INSP_STAGE_ROLE['reviewer']) ||
            $hasRole(INSP_STAGE_ROLE['verifier']) ||
            $hasRole(INSP_STAGE_ROLE['approver'])
        ) {
            return $query;
        }

        return $query->where(function ($q) use ($user, $userid, $hasRole) {
            if ($hasRole('view_ad')) {
                $q->where(INS_MON_FLO . '.ins_comp_id', $user->company_id);
            } else {
                $q->where(INS_MON_FLO . '.ins_reporter_id', $userid);
            }
        });
    }

    /**
     * Reviewer / Verifier / Approver filters: matches the employee who acted on that stage.
     */
    private function applyApproverFilters($query, $request)
    {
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
     * Main inspection status label. Status 1 means "Submitted" on the main inspection
     * (inspections submitted before the 3-level flow or without a reviewer).
     */
    public static function mainStatusLabel($status)
    {
        if ((string) $status === (string) INSP_STATUS['SUBMITTED']) {
            return "<label class='btn btn-xs btn-success'>" . __('safety_inspection_management.status_submitted') . "</label>";
        }
        return getInspStatus($status);
    }

    /**
     * Whether the logged in user may act on an approval stage (main inspection or ATAR item).
     * Same permission as Project Management: the record must be waiting on that stage and the
     * user must hold the stage role in PERMIS (reviewer / verifier / approve) or be super admin.
     *
     * @param string     $stage  reviewer | verifier | approver
     * @param int|string $status Current approval status of the record
     */
    public static function canActOnStage($stage, $status, $userId = null)
    {
        if (!isset(INSP_STAGE_STATUS[$stage]) || !in_array((int) $status, INSP_STAGE_STATUS[$stage], true)) {
            return false;
        }
        $userId = $userId ?? Auth::id();
        $userRoleIds = getUserRoleId($userId);
        $insPermission = PERMIS;
        if (!empty(array_intersect($userRoleIds, $insPermission['view_supadmin']))) {
            return true;
        }
        return !empty(array_intersect($userRoleIds, $insPermission[INSP_STAGE_ROLE[$stage]] ?? []));
    }

    /**
     * Status / ATAR status labels and Reviewer / Verifier / Approver display values for list rows.
     */
    private function formatListRows($data)
    {
        $atar_status = [
            '0' => "<label class='btn btn-xs btn-danger'>" . __('safety_inspection_management.open') . "</label>",
            '1' => "<label class='btn btn-xs btn-success'>" . __('safety_inspection_management.closed') . "</label>",
            '2' => "<label class='btn btn-xs btn-warning'>" . __('common.draft') . "</label>",
        ];
        foreach ($data as $row) {
            $row->status_text = self::mainStatusLabel($row->ins_app_status);
            if ((int) $row->ins_app_status === INSP_STATUS['DRAFT']) {
                $row->atar_status_text = $atar_status['2'];
            } else {
                $row->atar_status_text = $atar_status[$row->is_closed] ?? '';
            }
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
        $query = $this->applyAccessScope($this->listBaseQuery());

        if (!empty($request->search['value'])) {
            $search = $request->search['value'];

            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(INS_MON_FLO . '.ins_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(PRO . '.project_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(INS_MON_FLO . '.ins_report_datetime', DBdatetimeformat($search))
                    ->orWhere(INS_CAT . '.category', 'LIKE', '%' . $search . '%')
                    ->orWhere('rev_log.reviewed_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('ver_log.verified_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('app_log.approved_by', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query = $query->where(INS_MON_FLO . '.ins_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query = $query->where(INS_MON_FLO . '.ins_area_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query = $query->where(INS_MON_FLO . '.ins_building_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query = $query->where(INS_MON_FLO . '.ins_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('insp_project_id') && $request->insp_project_id) {
            $query = $query->where(INS_MON_FLO . '.ins_project_id', decryptId($request->insp_project_id));
        }
        if ($request->has('insp_cat_id') && $request->insp_cat_id) {
            $query = $query->where(INS_MON_FLO . '.ins_cat_id', decryptId($request->insp_cat_id));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(INS_MON_FLO . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_FLO . '.created_at', '<=', $endDate);
        }
        if ($request->has('insp_app_status') && $request->insp_app_status !== '' && !is_null($request->insp_app_status)) {
            $query = $query->where(INS_MON_FLO . '.ins_app_status', $request->insp_app_status);
        }
        if ($request->has('main_status') && $request->main_status !== '' && !is_null($request->main_status)) {
            $query = $query->where(INS_MON_FLO . '.is_closed', $request->main_status);
        }
        $this->applyApproverFilters($query, $request);

        //Dashboard
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(INS_MON_FLO . '.ins_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(INS_MON_FLO . '.ins_building_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(INS_MON_FLO . '.ins_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where(INS_MON_FLO . '.ins_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(INS_MON_FLO . '.created_at', '>=', $startDate);
        }
        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_FLO . '.created_at', '<=', $endDate);
        }
        if ($request->has('dashboard_is_closed') && $request->dashboard_is_closed !== null && $request->dashboard_is_closed !== '') {
            $query->where(INS_MON_FLO . '.is_closed', $request->dashboard_is_closed);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $query->whereMonth(
                INS_MON_FLO . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_inspstatus') && $request->dashboard_inspstatus !== null && $request->dashboard_inspstatus !== '') {
            $query = $query->where(INS_MON_FLO . '.ins_app_status', $request->dashboard_inspstatus);
        }
        if ($request->has('dashboard_status') && $request->dashboard_status !== null && $request->dashboard_status !== '') {
            $query = $query->where(INS_MON_FLO . '.is_closed', $request->dashboard_status);
        }
        $org_total_counts = $query->count();
        $query->orderBy('ins_auto_id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }
        $data = $this->formatListRows($query->get());
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        );
        return $datas;
    }

    public function apilist()
    {
        $query = $this->listBaseQuery();
        $query->orderBy('ins_auto_id', 'DESC');
        $data = $this->formatListRows($query->get());
        return [
            'status' => true,
            'message' => 'Inspection List',
            'data' => $data
        ];
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'ins_status' => 'N',
            'trash' => 'YES',
        );
        return $this->where('ins_auto_id', $id)->update($update_data);
    }

    /**
     * A web submission starts the 3-level approval (waiting for the Reviewer role); the mobile
     * API keeps its legacy "Submitted" status.
     */
    private function submittedStatus($request, $startApproval)
    {
        if ((int) $request->action_type === INSP_STATUS['DRAFT']) {
            return INSP_STATUS['DRAFT'];
        }
        return $startApproval ? INSP_STATUS['WAITING_REVIEWER'] : $request->action_type;
    }

    public function store($startApproval = false)
    {
        $request = request();
        $projNameThreeLetters = 'INS-';
        $areaShortName = getLocationname(decryptId($request->cont_location));
        $areaShortTwoLetters = strtoupper(substr($areaShortName, 0, 2));
        $building_block_dirName = getUnitname(decryptId($request->cont_unit));
        $build_block_dirFirstLetter = strtoupper(substr($building_block_dirName, 0, 1));
        $lastId = $this->max('ins_auto_id');
        $newId = $lastId ? $lastId + 1 : 1;
        $formattedId = str_pad($newId, 4, 0, STR_PAD_LEFT);
        $uniqueinsNumber = $projNameThreeLetters . $areaShortTwoLetters . '-' . $build_block_dirFirstLetter . '-' . $formattedId;
        $insert_array = array(
            'ins_id' => $uniqueinsNumber,
            'ins_reporter_id' => $request->ins_reporter_id,
            'ins_reporter_type_id' => $request->ins_reporter_role_id,
            'ins_reporter_desg_id' => $request->user_desgination_id,
            'ins_report_datetime' => !empty($request->ins_report_datetime) ? DBdatetimeformat($request->ins_report_datetime) : now(),
            'ins_date' => !empty($request->ins_date) ? DBdateformat($request->ins_date) : null,
            'ins_comp_id' => decryptId($request->cont_company) ?? null,
            'ins_area_id' => decryptId($request->cont_location) ?? null,
            'ins_building_id' => decryptId($request->cont_unit) ?? null,
            'ins_dept_id' => decryptId($request->cont_dept) ?? null,
            'ins_project_id' => decryptId($request->ins_project_id) ?? null,
            'ins_cat_id' => $request->ins_cat_id ?? null,
            'ins_app_status' => $this->submittedStatus($request, $startApproval),
        );
        return $this->create($insert_array);
    }

    public static function getInspectionCardStatus(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null
    ) {
        $query = self::query()
            ->where(INS_MON_FLO . '.trash', 'NO');

        // Company Filter
        if (!empty($company_id)) {
            $query->where(INS_MON_FLO . '.ins_comp_id', decryptId($company_id));
        }

        // Department Filter
        if (!empty($department_id)) {
            $query->where(INS_MON_FLO . '.ins_dept_id', decryptId($department_id));
        }

          // Location Filter
        if (!empty($location_id)) {
            $query->where(INS_MON_FLO . '.ins_area_id', decryptId($location_id));
        }

        //Unit filter
        if (!empty($unit_id)) {
            $query->where(INS_MON_FLO . '.ins_building_id', decryptId($unit_id));
        }

        // Start Date Filter
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(INS_MON_FLO . '.created_at', '>=', $startDate);
        }

        // End Date Filter
        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(INS_MON_FLO . '.created_at', '<=', $endDate);
        }

        // Base Query (Active Inspections)
        $baseQuery = (clone $query)
            ->where(INS_MON_FLO . '.ins_status', 'Y');

        $inspectionTotal = (clone $baseQuery)->count();

        $closingCount = (clone $baseQuery)
            ->where(INS_MON_FLO . '.is_closed', 1)
            ->count();

        $closingPercentage = $inspectionTotal > 0
            ? round(($closingCount / $inspectionTotal) * 100, 2)
            : 0;

        return [
            'inspection_total' => $inspectionTotal,
            'inspection_closing_count' => $closingCount,
            'inspection_closing_percentage' => $closingPercentage
        ];
    }

    public function Inspectionmonthwise($company_id = null, $location_id =null , $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $currentYear = Carbon::now()->year;

        $query = self::query()
            ->whereYear(INS_MON_FLO . '.created_at', $currentYear)
            ->where(INS_MON_FLO . '.ins_status', '!=', 0)
            ->where(INS_MON_FLO . '.trash', 'NO');

        // Company Filter
        if (!empty($company_id)) {
            $query->where(INS_MON_FLO . '.ins_comp_id', decryptId($company_id));
        }

        // Department Filter
        if (!empty($department_id)) {
            $query->where(INS_MON_FLO . '.ins_dept_id', decryptId($department_id));
        }

           // Location Filter
        if (!empty($location_id)) {
            $query->where(INS_MON_FLO . '.ins_area_id', decryptId($location_id));
        }

        //Unit filter
        if (!empty($unit_id)) {
            $query->where(INS_MON_FLO . '.ins_building_id', decryptId($unit_id));
        }
        // Start Date Filter
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(INS_MON_FLO . '.created_at', '>=', $startDate);
        }

        // End Date Filter
        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(INS_MON_FLO . '.created_at', '<=', $endDate);
        }

        return $query->select(
            DB::raw('MONTH(' . INS_MON_FLO . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . INS_MON_FLO . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . INS_MON_FLO . '.created_at)'))
            ->get();
    }

    public function updateinspection($id, $startApproval = false)
    {
        $request = request();
        $update_array = array(
            'ins_reporter_id' => $request->ins_reporter_id,
            'ins_reporter_desg_id' => $request->ins_reporter_desg_id,
            'ins_report_datetime' => !empty($request->ins_report_datetime) ? DBdatetimeformat($request->ins_report_datetime) : now(),
            'ins_date' => !empty($request->ins_date) ? DBdateformat($request->ins_date) : null,
            'ins_app_status' => $this->submittedStatus($request, $startApproval),
        );
        return $this->where('ins_auto_id', $id)->update($update_array);
    }


    public function exportdata()
    {
        $request = request();
        $query = $this->applyAccessScope($this->listBaseQuery());
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(INS_MON_FLO . '.ins_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(PRO . '.project_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(INS_MON_FLO . '.ins_report_datetime', DBdatetimeformat($search))
                    ->orWhere(INS_CAT . '.category', 'LIKE', '%' . $search . '%')
                    ->orWhere('rev_log.reviewed_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('ver_log.verified_by', 'LIKE', '%' . $search . '%')
                    ->orWhere('app_log.approved_by', 'LIKE', '%' . $search . '%');
            });
        }

        if ($request->has('cont_company') && $request->cont_company) {
            $query = $query->where(INS_MON_FLO . '.ins_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query = $query->where(INS_MON_FLO . '.ins_area_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query = $query->where(INS_MON_FLO . '.ins_building_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query = $query->where(INS_MON_FLO . '.ins_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('insp_project_id') && $request->insp_project_id) {
            $query = $query->where(INS_MON_FLO . '.ins_project_id', decryptId($request->insp_project_id));
        }

        if ($request->has('insp_cat_id') && $request->insp_cat_id) {
            $query = $query->where(INS_MON_FLO . '.ins_cat_id', decryptId($request->insp_cat_id));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_FLO . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_FLO . '.created_at', '<=', $endDate);
        }
        if ($request->has('insp_app_status') && $request->insp_app_status !== '' && !is_null($request->insp_app_status)) {
            $query = $query->where(INS_MON_FLO . '.ins_app_status', $request->insp_app_status);
        }
        if ($request->has('main_status') && $request->main_status !== '' && !is_null($request->main_status)) {
            $query = $query->where(INS_MON_FLO . '.is_closed', $request->main_status);
        }
        $this->applyApproverFilters($query, $request);

        //Dashboard Filter
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(INS_MON_FLO . '.ins_comp_id', decryptId($request->dashboard_comp));
        }

        if ($request->filled('dashboard_start_date')) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_FLO . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_FLO . '.created_at', '<=', $endDate);
        }

        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(INS_MON_FLO . '.ins_building_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(INS_MON_FLO . '.ins_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_is_closed') && $request->dashboard_is_closed !== null && $request->dashboard_is_closed !== '') {
            $query->where(INS_MON_FLO . '.is_closed', $request->dashboard_is_closed);
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where(INS_MON_FLO . '.ins_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = date('m', strtotime($request->dashboard_month));
            $query = $query->whereMonth(INS_MON_FLO . '.created_at', $month);
        }
        if ($request->has('dashboard_inspstatus') && $request->dashboard_inspstatus) {
            $query = $query->where(INS_MON_FLO . '.ins_app_status', $request->dashboard_inspstatus);
        }
        if ($request->has('dashboard_status') && $request->dashboard_status || $request->dashboard_status == '0') {
            $query = $query->where(INS_MON_FLO . '.is_closed', $request->dashboard_status);
        }

        $query->orderBy('ins_auto_id', 'DESC');
        return $this->formatListRows($query->get());
    }

    public function statusupdate($id)
    {
        $update_array = [
            'is_closed' => '1'
        ];
        return $this->where('ins_auto_id', $id)->update($update_array);
    }

    /**
     * Move the main inspection to the next status after a Reviewer / Verifier / Approver action.
     * Rejections send the inspection back one stage (Reviewer -> Reporter, Verifier -> Reviewer,
     * Approver -> Verifier).
     *
     * @param int    $id         Main inspection id
     * @param string $stage      reviewer | verifier | approver
     * @param bool   $isApproved
     */
    public function applyApprovalAction($id, $stage, $isApproved)
    {
        $status = INSP_STATUS;
        $update = [];
        if ($stage === 'reviewer') {
            $update = ['ins_app_status' => $isApproved ? $status['WAITING_VERIFIER'] : $status['REVIEWER_REJECTED']];
        } elseif ($stage === 'verifier') {
            $update = ['ins_app_status' => $isApproved ? $status['WAITING_APPROVER'] : $status['VERIFIER_REJECTED']];
        } elseif ($stage === 'approver') {
            if (!$isApproved) {
                $update = ['ins_app_status' => $status['APPROVER_REJECTED']];
            } elseif ($this->hasOpenAtar($id)) {
                // Main inspection approved, ATAR actions still open
                $update = ['ins_app_status' => $status['APPROVED_CLOSED']];
            } else {
                $update = ['ins_app_status' => $status['INSPECTION_CLOSED'], 'is_closed' => '1', 'closed_date' => now()];
            }
        }
        return $this->where('ins_auto_id', $id)->update($update);
    }

    private function hasOpenAtar($id)
    {
        return DB::table(INS_MON_ITEMS)
            ->where('fk_insp_main_auto_id', $id)
            ->where('send_to_atar', '1')
            ->where('trash', 'NO')
            ->where('is_closed', '!=', '1')
            ->exists();
    }

    /**
     * Keep the ATAR status (is_closed) and final closure of the main inspection in sync
     * with its ATAR items: closed when every ATAR item is closed and the main approver approved.
     */
    public function syncAtarStatus($id)
    {
        $inspection = $this->find($id);
        if (!$inspection) {
            return;
        }
        $status = INSP_STATUS;
        if ((int) $inspection->ins_app_status === $status['DRAFT']) {
            $this->where('ins_auto_id', $id)->update(['is_closed' => '2']);
            return;
        }

        $update = ['is_closed' => $this->hasOpenAtar($id) ? '0' : '1'];
        if ($update['is_closed'] === '1' && (int) $inspection->ins_app_status === $status['APPROVED_CLOSED']) {
            $update['ins_app_status'] = $status['INSPECTION_CLOSED'];
            $update['closed_date'] = now();
        } elseif ($update['is_closed'] === '0' && (int) $inspection->ins_app_status === $status['INSPECTION_CLOSED']) {
            $update['ins_app_status'] = $status['APPROVED_CLOSED'];
        }
        $this->where('ins_auto_id', $id)->update($update);
    }

    public function insptotalmonthwise()
    {
        $user = Auth::user();
        $userId = $user->id;
        $userType = $user->user_type_id;
        $userCompId = $user->company_id;
        $userDeptId = $user->department_id;
        $inspPermission = app('insPermission');
        $inspStackedColorCode = config('custom.insp_stacked_color_code');
        $query = DB::table(INS_MON_FLO)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('ins_status', 'Y');
        if (in_array($userType, $inspPermission['view_supadmin'])) {
        } elseif (in_array($userType, $inspPermission['view_ad'])) {
            $query->where('ins_comp_id', $userCompId);
        } elseif (
            in_array($userType, $inspPermission['view_assigner']) ||
            in_array($userType, $inspPermission['approve']) ||
            in_array($userType, $inspPermission['approve_final'])
        ) {
        } else {
            $query->where('ins_reporter_id', $userId);
        }
        $form18Data = $query->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $item->month_name = Carbon::create()->month($item->month)->format('F');
                return $item;
            });
        $months = [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ];
        $chartDataArray = [
            'labels' => $months,
            'mp_10_form_18' => []
        ];
        foreach ($months as $month) {
            $match = $form18Data->firstWhere('month_name', $month);
            $chartDataArray['mp_10_form_18'][] = $match ? (int)$match->total : 0;
        }
        return $chartDataArray;
    }

    public function inspectionStatusCount(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null
    ) {

        $query = self::query()
            ->where(INS_MON_FLO . '.trash', 'NO')
            ->where(INS_MON_FLO . '.ins_status', 'Y');

        // Company Filter
        if (!empty($company_id)) {
            $query->where(INS_MON_FLO . '.ins_comp_id', decryptId($company_id));
        }

        // Department Filter
        if (!empty($department_id)) {
            $query->where(INS_MON_FLO . '.ins_dept_id', decryptId($department_id));
        }

           // Location Filter
        if (!empty($location_id)) {
            $query->where(INS_MON_FLO . '.ins_area_id', decryptId($location_id));
        }

        //Unit filter
        if (!empty($unit_id)) {
            $query->where(INS_MON_FLO . '.ins_building_id', decryptId($unit_id));
        }

        // Date Filters
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(INS_MON_FLO . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(INS_MON_FLO . '.created_at', '<=', $endDate);
        }

        $results = $query
            ->select(
                INS_MON_FLO . '.ins_app_status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(INS_MON_FLO . '.ins_app_status')
            ->pluck('total', 'ins_app_status')
            ->toArray();

        $statuses = [
            INSP_STATUS['DRAFT']             => __('safety_inspection_management.status_drafted'),
            INSP_STATUS['SUBMITTED']         => __('safety_inspection_management.status_submitted'),
            INSP_STATUS['WAITING_REVIEWER']  => __('safety_inspection_management.waiting_for_reviewer_approval'),
            INSP_STATUS['WAITING_VERIFIER']  => __('safety_inspection_management.waiting_for_verifier_approval'),
            INSP_STATUS['WAITING_APPROVER']  => __('safety_inspection_management.waiting_for_approver_approval'),
            INSP_STATUS['REVIEWER_REJECTED'] => __('safety_inspection_management.reviewer_rejected'),
            INSP_STATUS['VERIFIER_REJECTED'] => __('safety_inspection_management.verifier_rejected'),
            INSP_STATUS['APPROVER_REJECTED'] => __('safety_inspection_management.approver_rejected'),
            INSP_STATUS['APPROVED_CLOSED']   => __('safety_inspection_management.approved_closed'),
            INSP_STATUS['INSPECTION_CLOSED'] => __('safety_inspection_management.inspection_closed'),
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





    public function monthlyStatusCounts()
    {
        $counts = $this->where('ins_status', '!=', 'N')
            ->select('is_closed', DB::raw('count(*) as count'))
            ->groupBy('is_closed')
            ->pluck('count', 'is_closed');
        return [
            ['status' => 'Open',    'value' => (int) ($counts[0] ?? 0)],
            ['status' => 'Closed',  'value' => (int) ($counts[1] ?? 0)],
            ['status' => 'Pending', 'value' => (int) ($counts[2] ?? 0)],
        ];
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(INS_MON_FLO));
    }
}
