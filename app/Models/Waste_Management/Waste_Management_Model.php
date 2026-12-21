<?php

namespace App\Models\Waste_Management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Waste_Management_Model extends Model
{
    use  HasFactory;
    protected $table = WAS_LIST_MAIN_FLOW;
    protected $primaryKey = 'disposal_auto_id';
    protected $fillable = [
        'disposal_id',
        'disposal_reporter_type_id',
        'disposal_reporter_id',
        'disposal_reporter_desg_id',
        'disposal_comp_id',
        'disposal_loc_id',
        'disposal_spec_loc_id',
        'disposal_dept_id',
        'disposal_report_datetime',
        'disposal_unit',
        'disposal_category',
        'disposal_sub_category',
        'disposal_type',
        'disposal_quantity',
        'disposal_uom',
        'disposed_date',
        'disposal_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'disposal_status' => '1',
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
        $atarPermission = PERMIS;
        $query = $this->select(
            WAS_LIST_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0' THEN NULL ELSE " . WAS_CAT_MAS . ".was_main_cat_name END AS cat_name"),
            DB::raw("CASE WHEN " . WAS_SUB_CAT_MAS . ".was_sub_cat_status = '0' THEN NULL ELSE " . WAS_SUB_CAT_MAS . ".was_sub_cat_name END AS subcat_name"),
            DB::raw("CASE WHEN " . WAS_TYP_MAS . ".was_waste_type_status = '0' THEN NULL ELSE " . WAS_TYP_MAS . ".was_waste_type_name END AS waste_type_name"),
        );
        $query->leftJoin(COMP, WAS_LIST_MAIN_FLOW . '.disposal_comp_id', '=', COMP . '.id');
        $query->leftJoin(LOC, WAS_LIST_MAIN_FLOW . '.disposal_spec_loc_id', '=', LOC . '.id');
        $query->leftJoin(DEPT, WAS_LIST_MAIN_FLOW . '.disposal_dept_id', '=', DEPT . '.id');
        $query->leftJoin(UNT, WAS_LIST_MAIN_FLOW . '.disposal_loc_id', '=', UNT . '.id');
        $query->leftJoin(WAS_CAT_MAS, WAS_LIST_MAIN_FLOW . '.disposal_category', '=', WAS_CAT_MAS . '.was_main_cat_id');
        $query->leftJoin(WAS_SUB_CAT_MAS, WAS_LIST_MAIN_FLOW . '.disposal_sub_category', '=', WAS_SUB_CAT_MAS . '.was_sub_cat_id');
        $query->leftJoin(WAS_TYP_MAS, WAS_LIST_MAIN_FLOW . '.disposal_type', '=', WAS_TYP_MAS . '.was_waste_type_id');
        // User type-based filtering
        if (in_array($user_type, $atarPermission['view_supadmin'])) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_status', '1');
        } elseif (in_array($user_type, $atarPermission['view_ad'])) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_status', '1')
                ->where(WAS_LIST_MAIN_FLOW . '.atar_reporter_id', $user_clid);
        } elseif (in_array($user_type, $atarPermission['view_assigner'])) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_status', '1');
        } elseif (in_array($user_type, $atarPermission['fix'])) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(WAS_LIST_MAIN_FLOW . '.atar_reporter_id', $userid);
                });
        } elseif (in_array($user_type, $atarPermission['approve'])) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_status', '1');
        }
        // Search filter
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(WAS_LIST_MAIN_FLOW . '.disposal_id', 'LIKE', "%$search%")
                    ->orWhere(WAS_CAT_MAS . '.was_main_cat_name', 'LIKE', "%$search%")
                    ->orWhere(WAS_SUB_CAT_MAS . '.was_sub_cat_name', 'LIKE', "%$search%")
                    ->orWhere(WAS_TYP_MAS . '.was_waste_type_name', 'LIKE', "%$search%")
                    ->orWhere(WAS_LIST_MAIN_FLOW . '.disposed_date', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                    ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%");
            });
        }
        if (!empty($request->cont_company)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_comp_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_loc_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_spec_loc_id', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_dept_id', decryptId($request->cont_dept));
        }
        if (!empty($request->category)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_category', ($request->category));
        }
        if (!empty($request->subcategory)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_sub_category', ($request->subcategory));
        }
        if (!empty($request->waste_type)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_type', ($request->waste_type));
        }

        // Date filter
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '<=', $endDate);
        }
        if ($request->has('start_date') && $request->has('end_date') && !empty($request->start_date) && !empty($request->end_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween(WAS_LIST_MAIN_FLOW . '.created_at', [$startDate, $endDate]);
        }
        // Application Status
        if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
            $query->where(WAS_LIST_MAIN_FLOW . '.atar_app_status', $request->atar_app_status);
        }
        // Closed Status
        if ($request->has('main_status') && ($request->main_status || $request->main_status == '0')) {
            $query->where(WAS_LIST_MAIN_FLOW . '.cron_sent_status', $request->main_status);
        }

        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(WAS_LIST_MAIN_FLOW .'.disposal_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(WAS_LIST_MAIN_FLOW .'.disposal_spec_loc_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(WAS_LIST_MAIN_FLOW .'.disposal_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(WAS_LIST_MAIN_FLOW .'.disposal_dept_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                WAS_LIST_MAIN_FLOW . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();
        $query->orderBy('disposal_auto_id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getAtarStatus($row->atar_app_status);
        }
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        );
        return $datas;
    }

    public function store()
    {
        $request = request();
        $inspidUniq = getsequence('waste_management_disposal');
        $insert_array = array(
            'disposal_id' => $inspidUniq,
            'disposal_reporter_id' => $request->atar_report_id,
            'disposal_reporter_desg_id' => $request->atar_desg_id,
            'disposal_report_datetime' => $request->atar_report_datetime,
            'disposal_comp_id' => decryptId($request->cont_company),
            'disposal_loc_id' => decryptId($request->cont_unit),
            'disposal_spec_loc_id' => decryptId($request->cont_location),
            'disposal_dept_id' => decryptId($request->cont_dept),
            'disposal_unit' => decryptId($request->UOM),
            'disposal_category' => decryptId($request->main_category_id),
            'disposal_sub_category' => $request->sub_category_id,
            'disposal_type' => $request->was_type_id,
            'disposal_quantity' => $request->quantity,
            'disposed_date' => $request->atar_report_datetime,
            'disposal_uom' => decryptId($request->UOM),
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function exportdata()
    {
        $request = request();
        $search = '';
        $query = $this->select(
            WAS_LIST_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0' THEN NULL ELSE " . WAS_CAT_MAS . ".was_main_cat_name END AS cat_name"),
            DB::raw("CASE WHEN " . WAS_SUB_CAT_MAS . ".was_sub_cat_status = '0' THEN NULL ELSE " . WAS_SUB_CAT_MAS . ".was_sub_cat_name END AS subcat_name"),
            DB::raw("CASE WHEN " . WAS_TYP_MAS . ".was_waste_type_status = '0' THEN NULL ELSE " . WAS_TYP_MAS . ".was_waste_type_name END AS waste_type_name"),
        );
        $query->leftJoin(COMP, WAS_LIST_MAIN_FLOW . '.disposal_comp_id', '=', COMP . '.id');
        $query->leftJoin(LOC, WAS_LIST_MAIN_FLOW . '.disposal_spec_loc_id', '=', LOC . '.id');
        $query->leftJoin(DEPT, WAS_LIST_MAIN_FLOW . '.disposal_dept_id', '=', DEPT . '.id');
        $query->leftJoin(UNT, WAS_LIST_MAIN_FLOW . '.disposal_loc_id', '=', UNT . '.id');
        $query->leftJoin(WAS_CAT_MAS, WAS_LIST_MAIN_FLOW . '.disposal_category', '=', WAS_CAT_MAS . '.was_main_cat_id');
        $query->leftJoin(WAS_SUB_CAT_MAS, WAS_LIST_MAIN_FLOW . '.disposal_sub_category', '=', WAS_SUB_CAT_MAS . '.was_sub_cat_id');
        $query->leftJoin(WAS_TYP_MAS, WAS_LIST_MAIN_FLOW . '.disposal_type', '=', WAS_TYP_MAS . '.was_waste_type_id');
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(WAS_LIST_MAIN_FLOW . '.disposal_id', 'LIKE', "%$search%")
                    ->orWhere(WAS_CAT_MAS . '.was_main_cat_name', 'LIKE', "%$search%")
                    ->orWhere(WAS_SUB_CAT_MAS . '.was_sub_cat_name', 'LIKE', "%$search%")
                    ->orWhere(WAS_TYP_MAS . '.was_waste_type_name', 'LIKE', "%$search%")
                    ->orWhere(WAS_LIST_MAIN_FLOW . '.disposed_date', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                    ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%");
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_loc_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('category') && $request->category) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_category', ($request->category));
        }
        if ($request->has('category') && $request->subcategory) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_sub_category', ($request->subcategory));
        }
        if ($request->has('waste_type') && $request->waste_type) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_type', ($request->waste_type));
        }
        if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
            $query->where(WAS_LIST_MAIN_FLOW . '.atar_app_status', $request->atar_app_status);
        }
        if ($request->has('main_status') && ($request->main_status || $request->main_status == '0')) {
            $query->where(WAS_LIST_MAIN_FLOW . '.cron_sent_status', $request->main_status);
        }

        //Dashboard
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = date('m', strtotime($request->dashboard_month));
            $query = $query->whereMonth(WAS_LIST_MAIN_FLOW . '.created_at', $month);
        }
        $query->orderBy(WAS_LIST_MAIN_FLOW . '.disposal_auto_id', 'DESC');
        $data = $query->get();
        return $data;
    }

    // public function waste_totalmonthwise()
    // {
    //     $query = DB::table(WAS_LIST_MAIN_FLOW)
    //         ->select(
    //             DB::raw('MONTH(created_at) as month'),
    //             DB::raw('COUNT(*) as total')
    //         )
    //         ->where('disposal_status', '!=', 0);
    //     $form18Data = $query->groupBy('month')
    //         ->orderBy('month')
    //         ->get()
    //         ->map(function ($item) {
    //             $item->month_name = Carbon::create()->month($item->month)->format('F');
    //             return $item;
    //         });
    //     $months = [
    //         'January',
    //         'February',
    //         'March',
    //         'April',
    //         'May',
    //         'June',
    //         'July',
    //         'August',
    //         'September',
    //         'October',
    //         'November',
    //         'December'
    //     ];
    //     $chartDataArray = [
    //         'labels' => $months,
    //         'mp_10_form_18' => []
    //     ];
    //     foreach ($months as $month) {
    //         $match = $form18Data->firstWhere('month_name', $month);
    //         $chartDataArray['mp_10_form_18'][] = $match ? (int)$match->total : 0;
    //     }
    //     return $chartDataArray;
    // }


    public static function getWasteCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_comp_id', decryptId($company_id));
        }
        if (!empty($location_id)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_spec_loc_id', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_loc_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '>=', $startDate);
        }
        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '<=', $endDate);
        }
        $baseQuery = (clone $query)
            ->where(WAS_LIST_MAIN_FLOW . '.disposal_status', 1);
        $WasteTotal = (clone $baseQuery)->count();
        $closingCount = (clone $baseQuery)
            ->where(WAS_LIST_MAIN_FLOW . '.disposal_quantity', 0)
            ->count();
        $closingPercentage = $WasteTotal > 0
            ? round(($closingCount / $WasteTotal) * 100, 2)
            : 0;
        return [
            'waste_total' => $WasteTotal,
            'waste_closing_count' => $closingCount,
            'waste_closing_percentage' => $closingPercentage
        ];
    }
 public function getwastestokemonthwise( $company_id = null, $location_id = null,$unit_id = null,$department_id=null,$start_date= null,$end_date= null) {

        $query = self::query()
            ->where(WAS_LIST_MAIN_FLOW . '.disposal_status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_loc_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(WAS_LIST_MAIN_FLOW . '.disposal_dept_id', decryptId($department_id));
        }

         if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        return $query->select(
        DB::raw('MONTH(' . WAS_LIST_MAIN_FLOW . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
        )
        ->groupBy(DB::raw('MONTH(' . WAS_LIST_MAIN_FLOW . '.created_at)'))
        ->orderBy(DB::raw('MONTH(' . WAS_LIST_MAIN_FLOW . '.created_at)'))
        ->get();
    }
    public function deleterecord($id)
    {
        return $this->where('disposal_auto_id', $id)->update(['trash' => 'YES']);
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(WAS_LIST_MAIN_FLOW));
    }
}
