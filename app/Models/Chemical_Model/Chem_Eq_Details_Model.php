<?php

namespace App\Models\Chemical_Model;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Google\Rpc\Context\AttributeContext\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;

class Chem_Eq_Details_Model extends Model
{
    use  HasFactory;
    protected $table = CHE_DETAILS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_stock_id',
        'fk_supplier_id',
        'fk_cat_id',
        'fk_subcat_id',
        'fk_chem_id',
        'total_quantity',
        'balance_quantity',
        'purchase_date',
        'expiry_date',
        'chemical_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'chemical_status' => '1',
    ];

    public function list()
    {
        $request = request();

        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $atarPermission = app('obsPermission');
        $query = $this->select(
            STK_DETAILS.'.*',
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE  " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN  " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE  " . CHE_SUP . ".supplier_un_id END AS uniqueid"),
            DB::raw("CASE WHEN  " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE  " . CHE_SUP . ".company_name END AS supplier_name"),
            DB::raw("CASE WHEN  " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE  " . CHE_SUP . ".email_id END AS email"),
            DB::raw("CASE WHEN  " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE  " . CHE_SUP . ".phone_number END AS phone_number"),
        );
        // Joins
        $query->leftJoin(LOC, STK_DETAILS.'.location', '=', LOC .'.id');
        $query->leftJoin(DEPT, STK_DETAILS.'.department', '=', DEPT .'.id');
        $query->leftJoin(UNT, STK_DETAILS.'.plant', '=', UNT .'.id');
        $query->leftJoin(CHE_SUP, STK_DETAILS.'.fk_supplier_id', '=', CHE_SUP .'.id');

        if (in_array($user_type, $atarPermission['view_supadmin'])) {
            $query->where(STK_DETAILS.'.stock_status', '1');
        } elseif (in_array($user_type, $atarPermission['view_ad'])) {
            $query->where(STK_DETAILS.'.stock_status', '1')
                ->where(STK_DETAILS.'.atar_reporter_id', $user_clid);
        } elseif (in_array($user_type, $atarPermission['view_assigner'])) {
            $query->where(STK_DETAILS.'.stock_status', '1');
        } elseif (in_array($user_type, $atarPermission['fix'])) {
            $query->where(STK_DETAILS.'.stock_status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(STK_DETAILS.'.atar_reporter_id', $userid);
                });
        } elseif (in_array($user_type, $atarPermission['approve'])) {
            $query->where(STK_DETAILS.'.stock_status', '1');
        }

        // Search filter
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(STK_DETAILS.'.id', 'LIKE', "%$search%")
                    ->orWhere(LOC .'.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT .'.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT .'.department_name', 'LIKE', "%$search%");
            });
        }


        if (!empty($request->cont_unit)) {
            $query->where(STK_DETAILS.'.disposal_loc_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(STK_DETAILS.'.disposal_spec_loc_id', decryptId($request->cont_location));
        }

        if (!empty($request->cont_dept)) {
            $query->where(STK_DETAILS.'.disposal_dept_id', decryptId($request->cont_dept));
        }
        if (!empty($request->category)) {
            $query->where(STK_DETAILS.'.disposal_category', ($request->category));
        }
        if (!empty($request->subcategory)) {
            $query->where(STK_DETAILS.'.disposal_sub_category', ($request->subcategory));
        }
        if (!empty($request->type)) {
            $query->where(STK_DETAILS.'.disposal_type', ($request->waste_type));
        }

        // Date filter
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(STK_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(STK_DETAILS.'.created_at', '<=', $endDate);
        }
        if ($request->has('start_date') && $request->has('end_date') && !empty($request->start_date) && !empty($request->end_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween(STK_DETAILS.'.created_at', [$startDate, $endDate]);
        }
        // Application Status
        if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
            $query->where(STK_DETAILS.'.atar_app_status', $request->atar_app_status);
        }
        // Closed Status
        if ($request->has('main_status') && ($request->main_status || $request->main_status == '0')) {
            $query->where(STK_DETAILS.'.cron_sent_status', $request->main_status);
        }
        // Dashboard Filters
        $org_total_counts = $query->count();
        $query->orderBy('id', 'DESC');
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

    public function chem_list()
    {
        $request = request();
        $search = '';
        $query = $this->select(
            CHE_DETAILS . '.*',
            DB::raw("CASE WHEN " .CHE_CAT . ".category_status = '0' THEN NULL ELSE " .CHE_CAT . ".category END AS category"),
            DB::raw("CASE WHEN " . CHE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . CHE_SUBCAT . ".subcategory END AS subcategory"),
            DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE  " . CHE_SUP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN ". CHE_CHEM .".chemical_status = '0' THEN NULL ELSE ". CHE_CHEM .".chemical END AS chemical"),
        );

        // Joins
        $query->leftJoin(CHE_CAT, CHE_DETAILS . '.fk_cat_id', '=', CHE_CAT.'.id');
        $query->leftJoin(CHE_SUBCAT, CHE_DETAILS . '.fk_subcat_id', '=',  CHE_SUBCAT.'.id');
        $query->leftJoin(CHE_CHEM, CHE_DETAILS . '.fk_chem_id', '=', CHE_CHEM.'.id');
        $query->leftJoin(CHE_SUP, CHE_DETAILS . '.fk_supplier_id', '=', CHE_SUP .'.id');
        $query->leftJoin(STK_DETAILS, CHE_DETAILS . '.fk_stock_id', '=', STK_DETAILS.'.id');

        // Search filter
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(CHE_DETAILS .'.id', 'LIKE', "%$search%")
                    ->orWhere(CHE_CAT.'.category', 'LIKE', "%$search%")
                    ->orWhere( CHE_SUBCAT.'.subcategory', 'LIKE', "%$search%")
                    ->orWhere(CHE_SUP .'.company_name', 'LIKE', "%$search%")
                    ->orWhere(CHE_CHEM.'.chemical', 'LIKE', "%$search%");
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
                $query->where(STK_DETAILS . '.company_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(STK_DETAILS.'.plant', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(STK_DETAILS.'.location', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where(STK_DETAILS.'.department', decryptId($request->cont_dept));
        }
        if (!empty($request->category)) {
            $query->where(CHE_DETAILS .'.fk_cat_id', $request->category);
        }
        if (!empty($request->supplier_data)) {
            $query->where(CHE_DETAILS .'.fk_supplier_id', $request->supplier_data);
        }
        if (!empty($request->subcategory)) {
            $query->where(CHE_DETAILS .'.fk_subcat_id', $request->subcategory);
        }
        if (!empty($request->chemical)) {
            $query->where(CHE_DETAILS .'.fk_chem_id', $request->chemical);
        }
        if (!empty($request->start_date)) {
            $query->where(CHE_DETAILS .'.purchase_date', DBdateformat($request->start_date));
        }
        if (!empty($request->end_date)) {
            $query->where(CHE_DETAILS .'.expiry_date', DBdateformat($request->end_date));
        }

        // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(CHE_DETAILS . '.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(CHE_DETAILS . '.plant', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(CHE_DETAILS . '.location', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(CHE_DETAILS . '.department', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_category') && $request->dashboard_category) {
            $query->where(CHE_DETAILS . '.fk_cat_id', decryptId($request->dashboard_category));
        }
        if ($request->has('dashboard_sub_category') && $request->dashboard_sub_category) {
            $query->where(CHE_DETAILS . '.fk_subcat_id', decryptId($request->dashboard_sub_category));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(CHE_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(CHE_DETAILS.'.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();
        $query->orderBy(CHE_DETAILS .'.id', 'DESC');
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

    public function store($stock_id)
    {
        $request = request();
        $supplier = $request->supplier;
        $categories = $request->category;
        $subcategories = $request->subcategory;
        $chemicals = $request->chemical;
        $quantities = $request->quantity;
        $purchase_dates = $request->purchase_date;
        $expiry_dates = $request->expiry_date;

        $insert_array = [];

        foreach ($categories as $index => $cat) {
            $insert_array[] = [
                'fk_stock_id' => $stock_id,
                'fk_supplier_id' => $supplier,
                'fk_cat_id' => $cat,
                'fk_subcat_id' => $subcategories[$index],
                'fk_chem_id' => $chemicals[$index],
                'total_quantity' => $quantities[$index],
                'balance_quantity' => $quantities[$index],
                'purchase_date' => $purchase_dates[$index],
                'expiry_date' => $expiry_dates[$index],

            ];
        }
        return $this->insert($insert_array);
    }
    public function updates(
        $eq_detail_id,
        $cat,
        $subcategory,
        $chemical,
        $quantity,
        $purchase_date,
        $expiry_date,
        $stock_id,
        $supplier_id
    ) {
        $data = [
            'id' => $eq_detail_id,
            'fk_stock_id' => $stock_id,
            'fk_supplier_id' => $supplier_id,
            'fk_cat_id'  => $cat,
            'fk_subcat_id' => $subcategory,
            'fk_chem_id' => $chemical,
            'total_quantity' => $quantity,
            'balance_quantity' => $quantity,
            'purchase_date' => $purchase_date,
            'expiry_date' => $expiry_date,
            'updated_by' => Auth::id()
        ];
        if ($eq_detail_id != null && $eq_detail_id != '') {
            $this->where('id', $eq_detail_id)->update($data);
        } else {
            $this->create($data);
        }
        return true;
    }
    public function deletee($id)
    {
        $update_data = array(
            'chemical_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

    public function chem_exportdata()
    {
        try {
            $request = request();
            // dd($request);
            $search = '';
            $query = $this->select(
                CHE_DETAILS .'.*',
                DB::raw("CASE WHEN " .CHE_CAT . ".category_status = '0' THEN NULL ELSE " .CHE_CAT . ".category END AS category"),
                DB::raw("CASE WHEN " . CHE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . CHE_SUBCAT . ".subcategory END AS subcategory"),
                DB::raw("CASE WHEN  " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE  " . CHE_SUP . ".company_name END AS company_name"),
                DB::raw("CASE WHEN ". CHE_CHEM .".chemical_status = '0' THEN NULL ELSE ". CHE_CHEM .".chemical END AS chemical"),
            );

            $query->leftJoin(CHE_CAT, CHE_DETAILS .'.fk_cat_id', '=', CHE_CAT.'.id');
            $query->leftJoin(CHE_SUBCAT, CHE_DETAILS .'.fk_subcat_id', '=',  CHE_SUBCAT.'.id');
            $query->leftJoin(CHE_CHEM, CHE_DETAILS .'.fk_chem_id', '=', CHE_CHEM.'.id');
            $query->leftJoin(CHE_SUP, CHE_DETAILS .'.fk_supplier_id', '=', CHE_SUP .'.id');
            $query->leftJoin(STK_DETAILS, CHE_DETAILS .'.fk_stock_id', '=', STK_DETAILS.'.id');
            // Search filter
            if (!empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where(function ($query) use ($search) {
                    $query->orWhere(STK_DETAILS.'.id', 'LIKE', "%$search%")
                        ->orWhere(CHE_CAT.'.category', 'LIKE', "%$search%")
                        ->orWhere( CHE_SUBCAT.'.subcategory', 'LIKE', "%$search%")
                        ->orWhere(CHE_SUP .'.company_name', 'LIKE', "%$search%")
                        ->orWhere(CHE_CHEM.'.chemical', 'LIKE', "%$search%");
                });
            }
            if ($request->has('cont_company') && $request->cont_company) {
                $query->where(STK_DETAILS . '.company_id', decryptId($request->cont_company));
            }
            if (!empty($request->cont_unit)) {
                $query->where(STK_DETAILS.'.plant', decryptId($request->cont_unit));
            }
            if (!empty($request->cont_location)) {
                $query->where(STK_DETAILS.'.location', decryptId($request->cont_location));
            }
            if (!empty($request->cont_dept)) {
                $query->where(STK_DETAILS.'.department', decryptId($request->cont_dept));
            }
            if (!empty($request->supplier_data)) {
                $query->where(CHE_DETAILS .'.fk_supplier_id', $request->supplier_data);
            }
            if (!empty($request->category)) {
                $query->where(CHE_DETAILS .'.fk_cat_id', $request->category);
            }
            if (!empty($request->subcategory)) {
                $query->where(CHE_DETAILS .'.fk_subcat_id', $request->subcategory);
            }
            if (!empty($request->chemical)) {
                $query->where(CHE_DETAILS .'.fk_chem_id', $request->chemical);
            }
            if (!empty($request->start_date)) {
                $query->where(CHE_DETAILS .'.purchase_date', DBdateformat($request->start_date));
            }
            if (!empty($request->end_date)) {
                $query->where(CHE_DETAILS .'.expiry_date', DBdateformat($request->end_date));
            }

            // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(CHE_DETAILS . '.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(CHE_DETAILS . '.plant', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(CHE_DETAILS . '.location', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(CHE_DETAILS . '.department', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_category') && $request->dashboard_category) {
            $query->where(CHE_DETAILS . '.fk_cat_id', decryptId($request->dashboard_category));
        }
        if ($request->has('dashboard_sub_category') && $request->dashboard_sub_category) {
            $query->where(CHE_DETAILS . '.fk_subcat_id', decryptId($request->dashboard_sub_category));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(CHE_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(CHE_DETAILS.'.created_at', '<=', $endDate);
        }
            $query->orderBy(CHE_DETAILS .'.id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }

     public function EquipmentCategoryStatusCount($company = null,$location = null,$unit = null,$department_id = null,$start_date = null,$end_date = null) {

        $query = DB::table(CHE_DETAILS . ' as e')
            ->leftJoin(STK_DETAILS . ' as s', 's.id', '=', 'e.fk_stock_id')
            ->leftJoin(CHE_CAT . ' as c', 'c.id', '=', 'e.fk_cat_id')
            ->where('e.trash', 'NO')
            ->where('c.trash', 'NO')
            ->where('s.trash', 'NO');

        // 🔹 Filters from STOCK table
        if (!empty($company)) {
            $query->where('s.company_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where('s.location', decryptId($location));
        }

        if (!empty($unit)) {
            $query->where('s.plant', decryptId($unit));
        }

        if (!empty($department_id)) {
            $query->where('s.department', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)->startOfDay();
            $query->where('s.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)->endOfDay();
            $query->where('s.created_at', '<=', $endDate);
        }

        $results = $query
            ->select(
                'c.id as category_id',
                'c.category',
                DB::raw('COUNT(e.id) as total'),
                DB::raw('SUM(CASE WHEN e.chemical_status = 1 THEN 1 ELSE 0 END) as usable'),
                DB::raw('SUM(CASE WHEN e.chemical_status = 0 THEN 1 ELSE 0 END) as unusable')
            )
            ->groupBy('c.id', 'c.category')
            ->get();

        return $results;
    }

     public function EquipmentSubcategoryStatusCount($company = null,$location = null,$unit = null,$department_id = null,$start_date = null,$end_date = null) {

        $query = DB::table(CHE_DETAILS . ' as e')
            ->leftJoin(STK_DETAILS . ' as s', 's.id', '=', 'e.fk_stock_id')
            ->leftJoin(CHE_SUBCAT . ' as c', 'c.id', '=', 'e.fk_subcat_id')
            ->where('e.trash', 'NO')
            ->where('c.trash', 'NO')
            ->where('s.trash', 'NO');

        // 🔹 Filters from STOCK table
        if (!empty($company)) {
            $query->where('s.company_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where('s.location', decryptId($location));
        }

        if (!empty($unit)) {
            $query->where('s.plant', decryptId($unit));
        }

        if (!empty($department_id)) {
            $query->where('s.department', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)->startOfDay();
            $query->where('s.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)->endOfDay();
            $query->where('s.created_at', '<=', $endDate);
        }

        $results = $query
            ->select(
                'c.id as subcategory_id',
                'c.subcategory',
                DB::raw('COUNT(e.id) as total'),
                DB::raw('SUM(CASE WHEN e.chemical_status = 1 THEN 1 ELSE 0 END) as usable'),
                DB::raw('SUM(CASE WHEN e.chemical_status = 0 THEN 1 ELSE 0 END) as unusable')
            )
            ->groupBy('c.id', 'c.subcategory')
            ->get();
        return $results;
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'chemical_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_stock_id', $id)->update($update_data);
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CHE_DETAILS));
    }
}
