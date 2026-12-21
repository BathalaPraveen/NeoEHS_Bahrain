<?php

namespace App\Models\Waste_Management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Waste_Management_Report_Model extends Model
{
    use  HasFactory;
    protected $table = WAS_REP_MAIN_FLOW;
    protected $primaryKey = 'disposal_report_auto_id';
    protected $fillable = [
        'disposal_report_id',
        'disposal_report_comp_id',
        'disposal_report_spec_loc_id',
        'disposal_report_loc_id',
        'disposal_report_dept_id',
        'disposal_report_category',
        'disposal_report_sub_category',
        'disposal_report_type',
        'disposal_report_quantity',
        'disposal_report_vendor_name',
        'disposal_report_disposed_date',
        'disposal_report_uom',
        'disposal_report_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'disposal_report_status' => '1',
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
            WAS_REP_MAIN_FLOW .'.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0' THEN NULL ELSE " . WAS_CAT_MAS . ".was_main_cat_name END AS cat_name"),
            DB::raw("CASE WHEN " . WAS_SUB_CAT_MAS . ".was_sub_cat_status = '0' THEN NULL ELSE " . WAS_SUB_CAT_MAS . ".was_sub_cat_name END AS subcat_name"),
            DB::raw("CASE WHEN " . WAS_TYP_MAS . ".was_waste_type_status = '0' THEN NULL ELSE " . WAS_TYP_MAS . ".was_waste_type_name END AS waste_type_name"),
            DB::raw("CASE WHEN " . WAS_VEN_MAIN_FLOW . ".vendor_status = '0' THEN NULL ELSE " . WAS_VEN_MAIN_FLOW . ".vendor_name END AS vendor_name"),
        );

        // Joins
        $query->leftJoin(COMP, WAS_REP_MAIN_FLOW .'.disposal_report_comp_id', '=', COMP .'.id');
        $query->leftJoin(LOC, WAS_REP_MAIN_FLOW .'.disposal_report_spec_loc_id', '=', LOC .'.id');
        $query->leftJoin(DEPT, WAS_REP_MAIN_FLOW .'.disposal_report_dept_id', '=', DEPT .'.id');
        $query->leftJoin(UNT, WAS_REP_MAIN_FLOW .'.disposal_report_loc_id', '=', UNT .'.id');
        $query->leftJoin(WAS_CAT_MAS, WAS_REP_MAIN_FLOW .'.disposal_report_category', '=', WAS_CAT_MAS .'.was_main_cat_id');
        $query->leftJoin(WAS_SUB_CAT_MAS, WAS_REP_MAIN_FLOW .'.disposal_report_sub_category', '=', WAS_SUB_CAT_MAS .'.was_sub_cat_id');
        $query->leftJoin(WAS_TYP_MAS, WAS_REP_MAIN_FLOW .'.disposal_report_type', '=', WAS_TYP_MAS .'.was_waste_type_id');
        $query->leftJoin(WAS_VEN_MAIN_FLOW, WAS_REP_MAIN_FLOW .'.disposal_report_vendor_name', '=', WAS_VEN_MAIN_FLOW .'.vendor_auto_id');
        // User type-based filtering
        if (in_array($user_type, $atarPermission['view_supadmin'])) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_status', '1');
        } elseif (in_array($user_type, $atarPermission['view_ad'])) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_status', '1')
                ->where(WAS_REP_MAIN_FLOW .'.disposal_report_id', $user_clid);
        } elseif (in_array($user_type, $atarPermission['view_assigner'])) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_status', '1');
        } elseif (in_array($user_type, $atarPermission['fix'])) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(WAS_REP_MAIN_FLOW .'.disposal_report_id', $userid);
                });
        } elseif (in_array($user_type, $atarPermission['approve'])) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_status', '1');
        }
        // Search filter
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(WAS_REP_MAIN_FLOW .'.disposal_report_id', 'LIKE', "%$search%")
                    ->orWhere(COMP .'.company_name', 'LIKE', "%$search%")
                    ->orWhere(LOC .'.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT .'.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT .'.department_name', 'LIKE', "%$search%");
            });
        }
        if (!empty($request->cont_company)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_comp_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_loc_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_spec_loc_id', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_dept_id', decryptId($request->cont_dept));
        }
        if (!empty($request->cont_cat)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_category', $request->cont_cat);
        }
         if (!empty($request->cont_subcat)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_sub_category', $request->cont_subcat);
        }
         if (!empty($request->cont_type)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_type', $request->cont_type);
        }
        // Date filter
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(WAS_REP_MAIN_FLOW .'.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(WAS_REP_MAIN_FLOW .'.created_at', '<=', $endDate);
        }
        if ($request->has('start_date') && $request->has('end_date') && !empty($request->start_date) && !empty($request->end_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween(WAS_REP_MAIN_FLOW .'.created_at', [$startDate, $endDate]);
        }
          //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_spec_loc_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_dept_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                WAS_REP_MAIN_FLOW . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(WAS_REP_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '<=', $endDate);
        }
        // Total Count Before Pagination
        $org_total_counts = $query->count();
        $query->orderBy('disposal_report_auto_id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getAtarStatus($row->atar_app_status); // Use your own status function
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
        $wasteType = $request->input('waste.waste_type_id');
        $inspidUniq = getsequence('waste_management_disposal_report');
        $tot_quan=$request->input('waste.total_quatity');
        $quan_dis=$request->input('waste.quantity_to_dispose');
        $final_qan = $tot_quan - $quan_dis;
        $disposal_id= decryptId($request->input('waste.disposal_id'));
        DB::table(WAS_LIST_MAIN_FLOW)
            ->where('disposal_auto_id', $disposal_id)
            ->update([
                'disposed_date' => now(), // or date('Y-m-d H:i:s')
                'disposal_quantity' => $final_qan
            ]);
            $unique_id=DB::table(WAS_LIST_MAIN_FLOW)
            ->where('disposal_auto_id', $disposal_id)
           ->value('disposal_id');
        $insert_array = [
            'disposal_report_id' => $unique_id,
            'disposal_report_disposed_date' => $request->input('waste.atar_report_datetime'),
            'disposal_report_comp_id' => $request->input('waste.company_id'),
            'disposal_report_spec_loc_id' => $request->input('waste.location_id'),
            'disposal_report_loc_id' => $request->input('waste.unit_id'),
            'disposal_report_dept_id' => $request->input('waste.department_id'),
            'disposal_report_category' => $request->input('waste.category_id'),
            'disposal_report_sub_category' => $request->input('waste.subcategory_id'),
            'disposal_report_type' => ($wasteType === '-' || empty($wasteType)) ? null : $wasteType,
            'disposal_report_quantity' => $request->input('waste.quantity_to_dispose'),
            'disposal_report_vendor_name' => $request->input('waste.vendor_name'),
            'disposal_report_uom' => $request->input('waste.was_uom_id'),
            'created_by' => Auth::id(),
        ];
        return $this->create($insert_array);
    }


    public function updatewaste($id ,$disposed)
    {
        $request = request();
        $update_array = array(
            'disposed_date' => date('Y-m-d H:i:s'),
            'disposal_quantity' => $disposed
        );
        return $this->where('disposal_auto_id', $id)->update($update_array);
    }

 public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $atarPermission = PERMIS;
        $query = $this->select(
            WAS_REP_MAIN_FLOW .'.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0' THEN NULL ELSE " . WAS_CAT_MAS . ".was_main_cat_name END AS cat_name"),
            DB::raw("CASE WHEN " . WAS_SUB_CAT_MAS . ".was_sub_cat_status = '0' THEN NULL ELSE " . WAS_SUB_CAT_MAS . ".was_sub_cat_name END AS subcat_name"),
            DB::raw("CASE WHEN " . WAS_TYP_MAS . ".was_waste_type_status = '0' THEN NULL ELSE " . WAS_TYP_MAS . ".was_waste_type_name END AS waste_type_name"),
            DB::raw("CASE WHEN " . WAS_VEN_MAIN_FLOW . ".vendor_status = '0' THEN NULL ELSE " . WAS_VEN_MAIN_FLOW . ".vendor_name END AS vendor_name"),

        );

        // Joins
        $query->leftJoin(COMP, WAS_REP_MAIN_FLOW .'.disposal_report_comp_id', '=', COMP .'.id');
        $query->leftJoin(LOC, WAS_REP_MAIN_FLOW .'.disposal_report_spec_loc_id', '=', LOC .'.id');
        $query->leftJoin(DEPT, WAS_REP_MAIN_FLOW .'.disposal_report_dept_id', '=', DEPT .'.id');
        $query->leftJoin(UNT, WAS_REP_MAIN_FLOW .'.disposal_report_loc_id', '=', UNT .'.id');
        $query->leftJoin(WAS_CAT_MAS, WAS_REP_MAIN_FLOW .'.disposal_report_category', '=', WAS_CAT_MAS .'.was_main_cat_id');
        $query->leftJoin(WAS_SUB_CAT_MAS, WAS_REP_MAIN_FLOW .'.disposal_report_sub_category', '=', WAS_SUB_CAT_MAS .'.was_sub_cat_id');
        $query->leftJoin(WAS_TYP_MAS, WAS_REP_MAIN_FLOW .'.disposal_report_type', '=', WAS_TYP_MAS .'.was_waste_type_id');
        $query->leftJoin(WAS_VEN_MAIN_FLOW, WAS_REP_MAIN_FLOW .'.disposal_report_vendor_name', '=', WAS_VEN_MAIN_FLOW .'.vendor_auto_id');

        // User type-based filtering
        if (in_array($user_type, $atarPermission['view_supadmin'])) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_status', '1');
        } elseif (in_array($user_type, $atarPermission['view_ad'])) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_status', '1')
                ->where(WAS_REP_MAIN_FLOW .'.disposal_report_id', $user_clid);
        } elseif (in_array($user_type, $atarPermission['view_assigner'])) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_status', '1');
        } elseif (in_array($user_type, $atarPermission['fix'])) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(WAS_REP_MAIN_FLOW .'.disposal_report_id', $userid);
                });
        } elseif (in_array($user_type, $atarPermission['approve'])) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_status', '1');
        }
        // Search filter
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(WAS_REP_MAIN_FLOW .'.disposal_report_id', 'LIKE', "%$search%")
                    ->orWhere(COMP .'.company_name', 'LIKE', "%$search%")
                    ->orWhere(LOC .'.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT .'.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT .'.department_name', 'LIKE', "%$search%");
            });
        }
        if (!empty($request->cont_company)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_comp_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_loc_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_spec_loc_id', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_dept_id', decryptId($request->cont_dept));
        }
        if (!empty($request->cont_cat)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_category', $request->cont_cat);
        }
        if (!empty($request->cont_subcat)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_sub_category', $request->cont_subcat);
        }
        if (!empty($request->cont_type)) {
            $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_type', $request->cont_type);
        }
           //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_spec_loc_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(WAS_REP_MAIN_FLOW .'.disposal_report_dept_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                WAS_REP_MAIN_FLOW . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(WAS_REP_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '<=', $endDate);
        }
        $query->orderBy(WAS_REP_MAIN_FLOW .'.disposal_report_auto_id', 'DESC');
        $data = $query->get();
        return $data;
    }
public function getreportByMonth($company = null, $location = null, $unit = null, $department = null, $start_date = null, $end_date = null)
{
    $query = self::query()
        ->where(WAS_REP_MAIN_FLOW . '.disposal_report_status', 1); // ✅ Important

    if (!empty($company)) {
        $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_comp_id', decryptId($company));
    }

    if (!empty($location)) {
        $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_spec_loc_id', decryptId($location));
    }

    if (!empty($unit)) {
        $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_loc_id', decryptId($unit));
    }

    if (!empty($department)) {
        $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_dept_id', decryptId($department));
    }

    if (!empty($start_date)) {
        $query->where(WAS_REP_MAIN_FLOW . '.created_at', '>=',
            Carbon::parse($start_date)->startOfDay()
        );
    }

    if (!empty($end_date)) {
        $query->where(WAS_REP_MAIN_FLOW . '.created_at', '<=',
            Carbon::parse($end_date)->endOfDay()
        );
    }

    return $query->select(
        DB::raw('MONTH(' . WAS_REP_MAIN_FLOW . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
    )
    ->groupBy(DB::raw('MONTH(' . WAS_REP_MAIN_FLOW . '.created_at)'))
    ->orderBy(DB::raw('MONTH(' . WAS_REP_MAIN_FLOW . '.created_at)'))
    ->get();
}

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(WAS_REP_MAIN_FLOW));
    }
}
