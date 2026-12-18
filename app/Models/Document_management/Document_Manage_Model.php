<?php

namespace App\Models\Document_management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document_Manage_Model extends Model
{
    use  HasFactory;
    protected $table = DOCMT_MAIN_FLOW;
    protected $primaryKey = 'document_auto_id';
    protected $fillable = [
        'document_id',
        'document_reporter_type_id',
        'document_reporter_id',
        'document_reporter_desg_id',
        'document_comp_id',
        'document_plant_id',
        'document_spec_loc_id',
        'document_dept_id',
        'document_doc_name',
        'document_report_datetime',
        'document_doc_type',
        'document_date_of_doc',
        'document_desc',
        'document_new_doc',
        'doc_appr_desc',
        'document_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'cron_sent_date',
        'document_appr_status',
        'trash',
    ];
    protected $attributes = [
        'document_status' => '1',
        'trash' => 'NO',
    ];

    /**
     * Whether the logged in user may act on a workflow stage for a Manage Document record.
     */
    public static function canActOnStage($stage, $status, $userId = null)
    {
        if (!isset(DOC_FLOW[$stage]) || !in_array((int) $status, DOC_FLOW[$stage]['statuses'], true)) {
            return false;
        }
        $userId = $userId ?? Auth::id();
        $userRoleIds = getUserRoleId($userId);
        $permission = DOCPERM;
        if (!empty(array_intersect($userRoleIds, $permission['view_supadmin'] ?? []))) {
            return true;
        }
        $roleKey = DOC_STAGE[$stage]['role'] ?? '';
        return !empty(array_intersect($userRoleIds, $permission[$roleKey] ?? []));
    }

    /**
     * Latest approval action of one stage per document (actor id, name and date/time).
     */
    private function stageLogSub(array $approvalTypes, $alias, $userCol, $dateCol, $nameCol)
    {
        $types = implode(',', array_map('intval', $approvalTypes));
        $approvedType = (int) $approvalTypes[0];
        return DB::table(DOC_APPR_LOG . ' as ' . $alias)
            ->join(
                DB::raw('(SELECT doc_app_fk_id, MAX(doc_app_id) as max_id FROM ' . DOC_APPR_LOG . ' WHERE approval_type_id IN (' . $types . ') AND (trash = "NO" OR trash IS NULL) GROUP BY doc_app_fk_id) as ' . $alias . '_max'),
                $alias . '.doc_app_id',
                '=',
                $alias . '_max.max_id'
            )
            ->leftJoin(MAS_EMP . ' as ' . $alias . '_emp', $alias . '_emp.user_id', '=', $alias . '.approver_log_id')
            ->select(
                $alias . '.doc_app_fk_id',
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '.approver_log_id ELSE NULL END as ' . $userCol),
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '.created_at ELSE NULL END as ' . $dateCol),
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '_emp.emp_name ELSE NULL END as ' . $nameCol)
            );
    }

    /**
     * Decodes either an encrypted filter value or a plain numeric id cleanly.
     */
    private function decodeFilterId($value)
    {
        if ($value === null || $value === '') {
            return null;
        }
        return is_numeric($value) ? (int) $value : decryptId($value);
    }

    /**
     * Role-based visibility scope for Manage Document records.
     */
    private function applyDocumentScope($query)
    {
        $userid = Auth::id();
        $userRoleIds = getUserRoleId($userid);
        $permission = DOCPERM;
        $hasRole = function ($key) use ($userRoleIds, $permission) {
            return !empty(array_intersect($userRoleIds, $permission[$key] ?? []));
        };

        $query->where(DOCMT_MAIN_FLOW . '.document_status', '1');
        if ($hasRole('view_supadmin') || $hasRole('view_ad') || $hasRole('reviewer') || $hasRole('verifier') || $hasRole('approve')) {
            return $query;
        }

        $today = date('Y-m-d');
        return $query->where(function ($q) use ($userid, $today) {
            $q->where(DOCMT_MAIN_FLOW . '.document_reporter_id', $userid)
                ->orWhereExists(function ($sub) use ($userid, $today) {
                    $sub->select(DB::raw(1))
                        ->from(DOC_MAIN_FLOW . ' as assign')
                        ->whereColumn('assign.doc_assign_docname_id', DOCMT_MAIN_FLOW . '.document_auto_id')
                        ->where('assign.trash', 'NO')
                        ->whereRaw('FIND_IN_SET(?, assign.doc_assign_emp_id)', [$userid])
                        ->whereDate('assign.doc_assign_end_date', '>=', $today);
                });
        });
    }

    /**
     * Base query for Manage Document list & export with Reviewer / Verifier / Approver log columns.
     */
    private function documentBaseQuery()
    {
        $logType = DOC_LOG_TYPE;
        $revSub = $this->stageLogSub([$logType['REVIEWER_APPROVED'], $logType['REVIEWER_REJECTED']], 'rl', 'rev_user_id', 'review_datetime', 'reviewed_by');
        $verSub = $this->stageLogSub([$logType['VERIFIER_APPROVED'], $logType['VERIFIER_REJECTED']], 'vl', 'ver_user_id', 'verifier_datetime', 'verified_by');
        $appSub = $this->stageLogSub([$logType['APPROVER_APPROVED'], $logType['APPROVER_REJECTED']], 'al', 'app_user_id', 'approve_datetime', 'approved_by');

        return $this->select(
            DOCMT_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . DOC_TYP_MAS . ".doc_document_status = '0' THEN NULL ELSE " . DOC_TYP_MAS . ".doc_document_type END AS doc_document_type"),
            DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name"),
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
            ->leftJoin(MAS_EMP, DOCMT_MAIN_FLOW . '.document_reporter_id', '=', MAS_EMP . '.user_id')
            ->leftJoin(COMP, DOCMT_MAIN_FLOW . '.document_comp_id', '=', COMP . '.id')
            ->leftJoin(LOC, DOCMT_MAIN_FLOW . '.document_spec_loc_id', '=', LOC . '.id')
            ->leftJoin(DEPT, DOCMT_MAIN_FLOW . '.document_dept_id', '=', DEPT . '.id')
            ->leftJoin(UNT, DOCMT_MAIN_FLOW . '.document_plant_id', '=', UNT . '.id')
            ->leftJoin(DOC_TYP_MAS, DOCMT_MAIN_FLOW . '.document_doc_type', '=', DOC_TYP_MAS . '.doc_document_id')
            ->leftJoinSub($revSub, 'rev_log', 'rev_log.doc_app_fk_id', '=', DOCMT_MAIN_FLOW . '.document_auto_id')
            ->leftJoinSub($verSub, 'ver_log', 'ver_log.doc_app_fk_id', '=', DOCMT_MAIN_FLOW . '.document_auto_id')
            ->leftJoinSub($appSub, 'app_log', 'app_log.doc_app_fk_id', '=', DOCMT_MAIN_FLOW . '.document_auto_id');
    }

    /**
     * Applies search keyword, form filters, stage approver filters, and dashboard drill-down filters.
     */
    private function applyDocumentFilters($query, $request, $search)
    {
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->orWhere(DOCMT_MAIN_FLOW . '.document_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(DOCMT_MAIN_FLOW . '.document_doc_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DOC_TYP_MAS . '.doc_document_type', 'LIKE', '%' . $search . '%')
                    ->orWhere('rev_log.reviewed_by', 'LIKE', "%{$search}%")
                    ->orWhere('ver_log.verified_by', 'LIKE', "%{$search}%")
                    ->orWhere('app_log.approved_by', 'LIKE', "%{$search}%")
                    ->orWhere(DOCMT_MAIN_FLOW . '.document_report_datetime', 'LIKE', '%' . DBdatetimeformat($search) . '%');
            });
        }

        if ($request->filled('cont_company')) {
            $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', $this->decodeFilterId($request->cont_company));
        }
        if ($request->filled('cont_unit')) {
            $query->where(DOCMT_MAIN_FLOW . '.document_plant_id', $this->decodeFilterId($request->cont_unit));
        }
        if ($request->filled('cont_location')) {
            $query->where(DOCMT_MAIN_FLOW . '.document_spec_loc_id', $this->decodeFilterId($request->cont_location));
        }
        if ($request->filled('cont_dept')) {
            $query->where(DOCMT_MAIN_FLOW . '.document_dept_id', $this->decodeFilterId($request->cont_dept));
        }
        if ($request->filled('document_doc_type')) {
            $query->where(DOCMT_MAIN_FLOW . '.document_doc_type', $this->decodeFilterId($request->document_doc_type));
        }
        if ($request->filled('start_date')) {
            $query->where(DOCMT_MAIN_FLOW . '.created_at', '>=', Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s'));
        }
        if ($request->filled('end_date')) {
            $query->where(DOCMT_MAIN_FLOW . '.created_at', '<=', Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s'));
        }
        if ($request->has('document_appr_status') && ($request->document_appr_status !== null && $request->document_appr_status !== '')) {
            $query->where(DOCMT_MAIN_FLOW . '.document_appr_status', $this->decodeFilterId($request->document_appr_status));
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
            $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', $this->decodeFilterId($request->dashboard_comp));
        }
        if ($request->filled('dashboard_loc')) {
            $query->where(DOCMT_MAIN_FLOW . '.document_spec_loc_id', $this->decodeFilterId($request->dashboard_loc));
        }
        if ($request->filled('dashboard_unit')) {
            $query->where(DOCMT_MAIN_FLOW . '.document_plant_id', $this->decodeFilterId($request->dashboard_unit));
        }
        if ($request->filled('dashboard_department')) {
            $query->where(DOCMT_MAIN_FLOW . '.document_dept_id', $this->decodeFilterId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && ($request->dashboard_status !== null && $request->dashboard_status !== '') && !$request->filled('document_appr_status')) {
            $query->where(DOCMT_MAIN_FLOW . '.document_appr_status', $this->decodeFilterId($request->dashboard_status));
        }
        if ($request->filled('dashboard_month')) {
            $query->whereMonth(DOCMT_MAIN_FLOW . '.created_at', (int) $request->dashboard_month);
        }
        if ($request->filled('dashboard_start_date')) {
            $query->where(DOCMT_MAIN_FLOW . '.created_at', '>=', Carbon::parse($request->dashboard_start_date)->startOfDay()->format('Y-m-d H:i:s'));
        }
        if ($request->filled('dashboard_end_date')) {
            $query->where(DOCMT_MAIN_FLOW . '.created_at', '<=', Carbon::parse($request->dashboard_end_date)->endOfDay()->format('Y-m-d H:i:s'));
        }

        return $query;
    }

    /**
     * Populates status badges and formatted Reviewer / Verifier / Approver values.
     */
    private function formatListRows($data)
    {
        foreach ($data as $row) {
            $row->status_text = getDocStatus($row->document_appr_status);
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
        $query = $this->applyDocumentScope($this->documentBaseQuery());
        $this->applyDocumentFilters($query, $request, $request->search['value'] ?? '');

        $org_total_counts = $query->count();
        $query->orderBy('document_auto_id', 'DESC');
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
    public function deleterecord($id)
    {
        $update_data = array(
            'document_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('document_auto_id', $id)->update($update_data);
    }
    public function store()
    {
        $request = request();
        $projNameThreeLetters = 'DOC-MAN';
        $areaShortName = getLocationname(decryptId($request->cont_location));
        $areaShortTwoLetters = strtoupper(substr($areaShortName, 0, 2));
        $building_block_dirName = getUnitname(decryptId($request->cont_unit));
        $build_block_dirFirstLetter = strtoupper(substr($building_block_dirName, 0, 1));
        $lastId = $this->max('document_auto_id');
        $newId = $lastId ? $lastId + 1 : 1;
        $formattedId = str_pad($newId, 4, 0, STR_PAD_LEFT);
        $uniqueObsNumber = $projNameThreeLetters . $areaShortTwoLetters . $build_block_dirFirstLetter . $formattedId;
        $insert_array = array(
            'document_id' => $uniqueObsNumber,
            'document_reporter_id' => $request->user_id,
            'document_reporter_type_id' => $request->obs_reporter_role_id,
            'document_reporter_desg_id' => $request->designation_id,
            'document_report_datetime' => !empty($request->reported_date) ? DBdatetimeformat($request->reported_date) : now(),
            'document_comp_id' => decryptId($request->cont_company),
            'document_plant_id' => decryptId($request->cont_unit),
            'document_spec_loc_id' => decryptId($request->cont_location),
            'document_dept_id' => decryptId($request->cont_dept),
            'document_doc_type' => $request->document_doc_type ? decryptId($request->document_doc_type) : null,
            'document_desc' => $request->document_desc,
            'document_new_doc' => $request->document_new_doc,
            'document_doc_name' => $request->document_doc_name,
            'document_appr_status' => $request->action_type,
            'created_by' => Auth::id()
        );
        // dd($insert_array);
        return $this->create($insert_array);
    }
    public function updateoDocument($id)
    {
        $request = request();
        $update_array = array(
            'document_reporter_id' => $request->user_id,
            'document_reporter_type_id' => $request->obs_reporter_role_id,
            'document_reporter_desg_id' => $request->designation_id,
            'document_report_datetime' => !empty($request->reported_date) ? DBdatetimeformat($request->reported_date) : now(),
            'document_comp_id' => decryptId($request->cont_company),
            'document_plant_id' => decryptId($request->cont_unit),
            'document_spec_loc_id' => decryptId($request->cont_location),
            'document_dept_id' => decryptId($request->cont_dept),
            'document_doc_type' => $request->document_doc_type ? decryptId($request->document_doc_type) : null,
            'document_desc' => $request->document_desc,
            'document_doc_name' => $request->document_doc_name,
            'document_new_doc' => $request->document_new_doc,
            'document_appr_status' => $request->action_type,
            'updated_by' => Auth::id(),
        );
        // dd($update_array);
        return $this->where('document_auto_id', $id)->update($update_array);
    }

    public function ManageDocumentstatus($id)
    {
        $request = request();
        $isApprove = ($request->approve == "Approve" || strtolower((string) $request->approve) === DOC_ACTION['APPROVE']);
        return $this->where('document_auto_id', $id)->update([
            'document_appr_status' => $isApprove ? DOC_STATUS['APPROVED'] : DOC_STATUS['APPROVER_REJECTED'],
            'doc_appr_desc' => $request->doc_appr_desc,
            'updated_by' => Auth::id(),
        ]);
    }

    /**
     * Transitions the document approval status for a single workflow stage.
     */
    public function applyApprovalAction($id, $stage, $isApproved, $remarks = null)
    {
        $nextStatus = DOC_FLOW[$stage][$isApproved ? 'approved' : 'rejected'];
        return $this->where('document_auto_id', $id)->update([
            'document_appr_status' => $nextStatus,
            'doc_appr_desc' => $remarks,
            'updated_by' => Auth::id(),
        ]);
    }

    public function exportdata()
    {
        $request = request();
        $query = $this->applyDocumentScope($this->documentBaseQuery());
        $this->applyDocumentFilters($query, $request, $request->search ?? '');
        $query->orderBy(DOCMT_MAIN_FLOW . '.document_auto_id', 'DESC');
        return $this->formatListRows($query->get());
    }


    public static function getManDocCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_plant_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOCMT_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOCMT_MAIN_FLOW . '.created_at', '<=', $endDate);
        }


        $baseQuery = (clone $query)
            ->where(DOCMT_MAIN_FLOW . '.document_status', 1);

        $DocTotal = (clone $baseQuery)->count();
        $closingCount = (clone $baseQuery)
            ->where(DOCMT_MAIN_FLOW . '.document_appr_status', 2)
            ->count();
        $closingPercentage = $DocTotal > 0
            ? round(($closingCount / $DocTotal) * 100, 2)
            : 0;
        return [
            'managedoc_total' => $DocTotal,
            'managedoc_closing_count' => $closingCount,
            'managedoc_closing_percentage' => $closingPercentage
        ];
    }

    public function getpolicymonthwise($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {

        $query = self::query()
            ->where(DOCMT_MAIN_FLOW . '.document_status', 1);

        if (!empty($company_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_plant_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOCMT_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOCMT_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        return $query->select(
            DB::raw('MONTH(' . DOCMT_MAIN_FLOW . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . DOCMT_MAIN_FLOW . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . DOCMT_MAIN_FLOW . '.created_at)'))
            ->get();
    }

    public function getDocumentStatusCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->where(DOCMT_MAIN_FLOW . '.document_status', 1);

        // Filters

        if (!empty($company_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_plant_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(DOCMT_MAIN_FLOW . '.document_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOCMT_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOCMT_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $results = $query
            ->select(
                DOCMT_MAIN_FLOW . '.document_appr_status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(DOCMT_MAIN_FLOW . '.document_appr_status')
            ->pluck('total', 'document_appr_status')
            ->toArray();

        $statusList = [
            DOC_STATUS['DRAFT']             => __('document.status_drafted'),
            DOC_STATUS['WAITING_REVIEWER']  => __('document.waiting_for_reviewer_approval'),
            DOC_STATUS['WAITING_VERIFIER']  => __('document.waiting_for_verifier_approval'),
            DOC_STATUS['WAITING_APPROVER']  => __('document.waiting_for_approver_approval'),
            DOC_STATUS['APPROVED']          => __('document.status_document_approved'),
            DOC_STATUS['REVIEWER_REJECTED'] => __('document.reviewer_rejected'),
            DOC_STATUS['VERIFIER_REJECTED'] => __('document.verifier_rejected'),
            DOC_STATUS['APPROVER_REJECTED'] => __('document.approver_rejected'),
        ];

        $data = [];

        foreach ($statusList as $key => $label) {
            $data[] = [
                'status'      => $label,
                'status_code' => $key,
                'count'       => (int) ($results[$key] ?? 0),
            ];
        }

        return $data;
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(DOCMT_MAIN_FLOW));
    }
}
