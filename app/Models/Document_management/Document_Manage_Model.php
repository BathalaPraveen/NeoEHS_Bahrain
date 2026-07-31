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

    public function list()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $Permission = PERMIS;
        $query = $this->select(
            DOCMT_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . DOC_TYP_MAS . ".doc_document_status = '0' THEN NULL ELSE " . DOC_TYP_MAS . ".doc_document_type END AS doc_document_type"),
            DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE  " . MAS_EMP . ".emp_name END AS emp_name"),
        );
        $query = $query->leftJoin(MAS_EMP, DOCMT_MAIN_FLOW . '.document_reporter_id', '=', MAS_EMP . '.user_id');
        $query = $query->leftJoin(COMP, DOCMT_MAIN_FLOW . '.document_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, DOCMT_MAIN_FLOW . '.document_plant_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, DOCMT_MAIN_FLOW . '.document_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, DOCMT_MAIN_FLOW . '.document_spec_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(DOC_TYP_MAS, DOCMT_MAIN_FLOW . '.document_doc_type', '=', DOC_TYP_MAS . '.doc_document_id');

        $today = date('Y-m-d');

        if (in_array($user_type, $Permission['view_supadmin']) || (in_array($user_type, $Permission['view_ad']))) {
            $query->where(DOCMT_MAIN_FLOW . '.document_status', '1');
        } elseif (in_array($user_type, $Permission['approve'])) {
            $query->where(DOCMT_MAIN_FLOW . '.document_status', '1');
            $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', $user_clid);
        } elseif (!in_array($user_type, $Permission['view_supadmin']) && !in_array($user_type, $Permission['view_ad'])) {
            $query->leftJoin(DOC_MAIN_FLOW . ' as assign', 'assign.doc_assign_docname_id', '=', DOCMT_MAIN_FLOW . '.document_auto_id')
                ->whereRaw("FIND_IN_SET(?, assign.doc_assign_emp_id)", [$userid])
                ->whereDate('assign.doc_assign_end_date', '>=', $today);
        }
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(DOCMT_MAIN_FLOW . '.document_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(DOCMT_MAIN_FLOW . '.document_doc_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DOC_TYP_MAS . '.doc_document_type', 'LIKE', '%' . $search . '%')
                    ->orWhere(DOCMT_MAIN_FLOW . '.document_report_datetime', 'LIKE', '%' . DBdatetimeformat($search) . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_plant_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('document_doc_type') && $request->document_doc_type) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_doc_type', decryptId($request->document_doc_type));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(DOCMT_MAIN_FLOW . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(DOCMT_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        if ($request->has('document_appr_status') && $request->document_appr_status || $request->document_appr_status == '0') {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_appr_status', decryptId($request->document_appr_status));
        }

        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_plant_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_dept_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_appr_status', $request->dashboard_status);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                DOCMT_MAIN_FLOW . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse($request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOCMT_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse($request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOCMT_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();
        $query->orderBy('document_auto_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        // dd($query->toSql($data));
        foreach ($data as $row) {
            $row->status_text = getDocStatus($row->document_appr_status);
        }
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        );
        return $datas;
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
            'document_report_datetime' => DBdatetimeformat($request->reported_date),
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
            'document_report_datetime' => DBdatetimeformat($request->reported_date),
            'document_comp_id' => decryptId($request->cont_company),
            'document_plant_id' => decryptId($request->cont_unit),
            'document_spec_loc_id' => decryptId($request->cont_location),
            'document_dept_id' => decryptId($request->cont_dept),
            'document_doc_type' => decryptId($request->document_doc_type),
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
        // dd($id);
        if ($request->approve == "Approve") {
            $update_array = array(
                'document_appr_status' => 2,
                'doc_appr_desc' => $request->doc_appr_desc,
                'updated_by' => Auth::id()
            );
        } elseif ($request->reject == "Reject") {
            $update_array = array(
                'document_appr_status' => 3,
                'doc_appr_desc' => $request->doc_appr_desc,
                'updated_by' => Auth::id()
            );
        }
        $createdRecord = $this->where('document_auto_id', $id)->update($update_array);
        return $createdRecord;
    }
    public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $Permission = PERMIS;
        $query = $this->select(
            DOCMT_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . DOC_TYP_MAS . ".doc_document_status = '0' THEN NULL ELSE " . DOC_TYP_MAS . ".doc_document_type END AS doc_document_type"),
            DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name"),
        );
        $query = $query->leftJoin(MAS_EMP, DOCMT_MAIN_FLOW . '.document_reporter_id', '=', MAS_EMP . '.id');
        $query = $query->leftJoin(COMP, DOCMT_MAIN_FLOW . '.document_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, DOCMT_MAIN_FLOW . '.document_plant_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, DOCMT_MAIN_FLOW . '.document_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, DOCMT_MAIN_FLOW . '.document_spec_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(DOC_TYP_MAS, DOCMT_MAIN_FLOW . '.document_doc_type', '=', DOC_TYP_MAS . '.doc_document_id');
        $today = date('Y-m-d');
        if (in_array($user_type, $Permission['view_supadmin']) || (in_array($user_type, $Permission['view_ad']))) {
            $query->where(DOCMT_MAIN_FLOW . '.document_status', '1');
        } elseif (in_array($user_type, $Permission['approve'])) {
            $query->where(DOCMT_MAIN_FLOW . '.document_status', '1');
            $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', $user_clid);
            // $query->where(DOCMT_MAIN_FLOW . '.document_appr_status', '!=', 2);
        } elseif (!in_array($user_type, $Permission['view_supadmin']) && !in_array($user_type, $Permission['view_ad'])) {
            $query->leftJoin(DOC_MAIN_FLOW . ' as assign', 'assign.doc_assign_docname_id', '=', DOCMT_MAIN_FLOW . '.document_auto_id')
                ->whereRaw("FIND_IN_SET(?, assign.doc_assign_emp_id)", [$userid])
                ->whereDate('assign.doc_assign_end_date', '>=', $today);
        }
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(DOCMT_MAIN_FLOW . '.document_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(DOCMT_MAIN_FLOW . '.document_doc_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DOC_TYP_MAS . '.doc_document_type', 'LIKE', '%' . $search . '%')
                    ->orWhere(DOCMT_MAIN_FLOW . '.document_report_datetime', 'LIKE', '%' . DBdatetimeformat($search) . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_plant_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('document_doc_type') && $request->document_doc_type) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_doc_type', decryptId($request->document_doc_type));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(DOCMT_MAIN_FLOW . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(DOCMT_MAIN_FLOW . '.created_at', '<=', $endDate);
        }
        if ($request->has('document_appr_status') && $request->document_appr_status || $request->document_appr_status == '0') {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_appr_status', decryptId($request->document_appr_status));
        }

        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_plant_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_dept_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(DOCMT_MAIN_FLOW . '.document_appr_status', $request->dashboard_status);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                DOCMT_MAIN_FLOW . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse($request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOCMT_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse($request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOCMT_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $query->orderBy(DOCMT_MAIN_FLOW . '.document_auto_id', 'DESC');
        $data = $query->get();
        return $data;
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
            ->where(DOCMT_MAIN_FLOW . '.document_status', '!=', 0);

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
            ->where(DOCMT_MAIN_FLOW . '.document_status', '!=', 0);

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
            0 => __('document.status_drafted'),
            1 => __('document.status_new_document'),
            2 => __('document.status_document_approved'),
            3 => __('document.status_document_rejected'),
        ];

        $data = [];

        foreach ($statusList as $key => $label) {
            $data[] = [
                'status'      => $label,
                'status_code' => $key,
                'count'       => $results[$key] ?? 0,
            ];
        }

        return $data;
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(DOCMT_MAIN_FLOW));
    }
}
