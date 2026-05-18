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

     public function list()
    {
        $request = request();

        // dd($request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $insPermission = INCPERM;
        $insp_status = [
            '' => 'Select Status',
            '0' => "<label class='btn btn-xs btn-warning'>Drafted</label>",
            '1' => "<label class='btn btn-xs btn-success'>Submitted</label>",
        ];
        $atar_status = [
            '' => 'Select Status',
            '0' => "<label class='btn btn-xs btn-danger'>Open</label>",
            '1' => "<label class='btn btn-xs btn-success'>Closed</label>",
            '2' => "<label class='btn btn-xs btn-warning'>Pending</label>",
        ];
        $query = $this->select(
            INS_MON_FLO . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . INS_CAT . ".category_status = 'N' THEN NULL ELSE " . INS_CAT . ".category END AS category"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),

        );
        $query = $query->leftJoin(COMP, INS_MON_FLO . '.ins_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC,  INS_MON_FLO . '.ins_area_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, INS_MON_FLO . '.ins_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, INS_MON_FLO . '.ins_building_id', '=', UNT . '.id');
        $query = $query->leftJoin(INS_CAT, INS_MON_FLO . '.ins_cat_id', '=', INS_CAT . '.id');
        $query = $query->leftJoin(PRO, INS_MON_FLO . '.ins_project_id', '=', PRO . '.id');
        if (in_array($user_type, $insPermission['view_supadmin'])) {
            $query->where(INS_MON_FLO . '.ins_status', 'Y');
        } elseif (in_array($user_type, $insPermission['view_ad'])) {
            $query->where(INS_MON_FLO . '.ins_status', 'Y');
            $query->where(INS_MON_FLO . '.ins_comp_id', $user_clid);
        } elseif (in_array($user_type, $insPermission['view_assigner'])) {
            $query->where(INS_MON_FLO . '.ins_status', 'Y');
        } elseif (in_array($user_type, $insPermission['fix'])) {
            $query->where(INS_MON_FLO . '.ins_status', 'Y')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(INS_MON_FLO . '.ins_reporter_id', $userid);
                });
        } elseif (in_array($user_type, $insPermission['approve'])) {
            $query->where(INS_MON_FLO . '.ins_status', 'Y');
            // $query->where('insp_monthly_main_flow.ins_app_status', '5');
        } elseif (in_array($user_type, $insPermission['approve_final'])) {
            $query->where(INS_MON_FLO . '.ins_status', 'Y');
            // $query->where('insp_monthly_main_flow.ins_app_status', '9');
        } else {
            $query->where(INS_MON_FLO . '.ins_status', 'Y')
                ->where(INS_MON_FLO . '.ins_reporter_id', $userid);
        }
        if ($request->search['value'] != null || $request->search['value'] != '') {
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
                    ->orWhere(INS_CAT . '.category', 'LIKE', '%' . $search . '%');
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
        if ($request->has('insp_app_status') && $request->insp_app_status || $request->insp_app_status == '0') {
            $query = $query->where(INS_MON_FLO . '.ins_app_status', $request->insp_app_status);
        }
        if ($request->has('main_status') && $request->main_status || $request->main_status == '0') {
            $query = $query->where(INS_MON_FLO . '.is_closed', $request->main_status);
        }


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
       if ($request->has('dashboard_is_closed') && $request->dashboard_is_closed !== null) {
            $query->where(INS_MON_FLO . '.is_closed', $request->dashboard_is_closed);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $query->whereMonth(
                INS_MON_FLO . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_inspstatus') && $request->dashboard_inspstatus) {
            $query = $query->where(INS_MON_FLO . '.ins_app_status', $request->dashboard_inspstatus);
        }
        if ($request->has('dashboard_status') && $request->dashboard_status || $request->dashboard_status == '0') {
            $query = $query->where(INS_MON_FLO . '.is_closed', $request->dashboard_status);
        }
        $org_total_counts = $query->count();
        $query->orderBy('ins_auto_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = $insp_status[$row->ins_app_status];
        }
        foreach ($data as $row) {
            $row->atar_status_text = $atar_status[$row->is_closed];
        }
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        );
        return $datas;
    }
   public function apilist()
    {
        $request = request();
        $insp_status = [
            '' => 'Select Status',
            '0' => "<label class='btn btn-xs btn-warning'>Drafted</label>",
            '1' => "<label class='btn btn-xs btn-success'>Submitted</label>",
        ];
        $atar_status = [
            '' => 'Select Status',
            '0' => "<label class='btn btn-xs btn-danger'>Open</label>",
            '1' => "<label class='btn btn-xs btn-success'>Closed</label>",
            '2' => "<label class='btn btn-xs btn-warning'>Pending</label>",
        ];
        $query = $this->select(
            INS_MON_FLO . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . INS_CAT . ".category_status = 'N' THEN NULL ELSE " . INS_CAT . ".category END AS category"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),

        );
        $query = $query->leftJoin(COMP, INS_MON_FLO . '.ins_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC,  INS_MON_FLO . '.ins_area_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, INS_MON_FLO . '.ins_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, INS_MON_FLO . '.ins_building_id', '=', UNT . '.id');
        $query = $query->leftJoin(INS_CAT, INS_MON_FLO . '.ins_cat_id', '=', INS_CAT . '.id');
        $query = $query->leftJoin(PRO, INS_MON_FLO . '.ins_project_id', '=', PRO . '.id');

        $query->orderBy('ins_auto_id', 'DESC');
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = $insp_status[$row->ins_app_status];
        }
        foreach ($data as $row) {
            $row->atar_status_text = $atar_status[$row->is_closed];
        }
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
     public function store()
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
            'ins_report_datetime' =>  DBdatetimeformat($request->ins_report_datetime),
            'ins_date' => !empty($request->ins_date) ? DBdateformat($request->ins_date) : null,
            'ins_comp_id' => decryptId($request->cont_company) ?? null,
            'ins_area_id' => decryptId($request->cont_location) ?? null,
            'ins_building_id' => decryptId($request->cont_unit) ?? null,
            'ins_dept_id' => decryptId($request->cont_dept) ?? null,
            'ins_project_id' => decryptId($request->ins_project_id) ?? null,
            'ins_cat_id' => $request->ins_cat_id ?? null,
            'ins_app_status' => $request->action_type,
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


     public function updateinspection($id)
    {
        $request = request();
        $update_array = array(
            'ins_reporter_id' => $request->ins_reporter_id,
            'ins_reporter_desg_id' => $request->ins_reporter_desg_id,
            'ins_report_datetime' => DBdatetimeformat($request->ins_report_datetime),
            'ins_date' => !empty($request->ins_date) ? DBdateformat($request->ins_date) : null,
            'ins_app_status' => $request->action_type,
        );
        return $this->where('ins_auto_id', $id)->update($update_array);
    }


    public function exportdata()
    {
        $request = request();
        // dd($request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $insPermission = PERMIS;
        $insp_status = [
            '' => 'Select Status',
            '0' => "<label class='btn btn-xs btn-warning'>Drafted</label>",
            '1' => "<label class='btn btn-xs btn-success'>Submitted</label>",
        ];
        $atar_status = [
            '' => 'Select Status',
            '0' => "<label class='btn btn-xs btn-danger'>Open</label>",
            '1' => "<label class='btn btn-xs btn-success'>Closed</label>",
            '2' => "<label class='btn btn-xs btn-warning'>Pending</label>",
        ];
        $query = $this->select(
            INS_MON_FLO . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . INS_CAT . ".category_status = 'N' THEN NULL ELSE " . INS_CAT . ".category END AS category"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),
        );
        $query = $query->leftJoin(COMP, INS_MON_FLO . '.ins_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, INS_MON_FLO . '.ins_area_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, INS_MON_FLO . '.ins_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, INS_MON_FLO . '.ins_building_id', '=', UNT . '.id');
        $query = $query->leftJoin(INS_CAT, INS_MON_FLO . '.ins_cat_id', '=', INS_CAT . '.id');
        $query = $query->leftJoin(PRO, INS_MON_FLO . '.ins_project_id', '=', PRO . '.id');
        if (in_array($user_type, $insPermission['view_supadmin'])) {
            $query->where(INS_MON_FLO . '.ins_status', 'Y');
        } elseif (in_array($user_type, $insPermission['view_ad'])) {
            $query->where(INS_MON_FLO . '.ins_status', 'Y');
            $query->where(INS_MON_FLO . '.ins_comp_id', $user_clid);
        } elseif (in_array($user_type, $insPermission['view_assigner'])) {
            $query->where(INS_MON_FLO . '.ins_status', 'Y');
        } elseif (in_array($user_type, $insPermission['fix'])) {
            $query->where(INS_MON_FLO . '.ins_status', 'Y')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(INS_MON_FLO . '.ins_reporter_id', $userid);
                });
        } elseif (in_array($user_type, $insPermission['approve'])) {
            $query->where(INS_MON_FLO . '.ins_status', 'Y');
            // $query->where(INS_MON_FLO .'.ins_app_status', '5');
        } elseif (in_array($user_type, $insPermission['approve_final'])) {
            $query->where(INS_MON_FLO . '.ins_status', '1');
            // $query->where(INS_MON_FLO .'.ins_app_status', '9');
        } else {
            $query->where(INS_MON_FLO . '.ins_status', '1')
                ->where(INS_MON_FLO . '.ins_reporter_id', $userid);
        }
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
                    ->orWhere(INS_CAT . '.category', 'LIKE', '%' . $search . '%');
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
        if ($request->has('insp_app_status') && $request->insp_app_status || $request->insp_app_status == '0') {
            $query = $query->where(INS_MON_FLO . '.ins_app_status', $request->insp_app_status);
        }
        if ($request->has('main_status') && $request->main_status || $request->main_status == '0') {
            $query = $query->where(INS_MON_FLO . '.is_closed', $request->main_status);
        }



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
        if ($request->has('dashboard_is_closed') && $request->dashboard_is_closed !== null) {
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


        // $org_total_counts = $query->count();
        $query->orderBy('ins_auto_id', 'DESC');
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = $insp_status[$row->ins_app_status];
        }
        foreach ($data as $row) {
            $row->atar_status_text = $atar_status[$row->is_closed];
        }
        return $data;
    }

    public function statusupdate($id)
    {
        $update_array = [
            'is_closed' => '1'
        ];
        return $this->where('ins_auto_id', $id)->update($update_array);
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
            ->where(INS_MON_FLO . '.ins_status', '!=', 0);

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
                INS_MON_FLO . '.is_closed',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(INS_MON_FLO . '.is_closed')
            ->pluck('total', 'is_closed')
            ->toArray();

        return [
            [
                'status' => 'Open',
                'count'  => $results[0] ?? 0
            ],
            [
                'status' => 'Closed',
                'count'  => $results[1] ?? 0
            ]
        ];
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
