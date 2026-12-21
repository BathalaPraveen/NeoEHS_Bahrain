<?php

namespace App\Models\Safety_Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Safety_Ppe_Return_Model extends Model
{
    use  HasFactory;
    protected $table = RETURN_DETAILS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'returned_by',
        'returned_date',
        'fk_company_id',
        'fk_plant_id',
        'fk_location_id',
        'fk_department_id',
        'issue_id',
        'return_id',
        'emp_id',
        'cat_id',
        'subcat_id',
        'equipment_id',
        'supplier_id',
        'return_quantity',
        'isdamage',
        'isusable',
        'return_signature',
        'return_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'return_status' => '1',
        'trash' => 'NO',
    ];

    public function list()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->department_id;
        $userid = $user->id;
        $Permission = PERMIS;
        $query = $this->where(RETURN_DETAILS . '.return_status', '=', '1')
            ->leftJoin(PPE_CAT, RETURN_DETAILS . '.cat_id', '=', PPE_CAT . '.id')
            ->leftJoin(PPE_SUBCAT, RETURN_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
            ->leftJoin(PPE_EQUIP, RETURN_DETAILS . '.equipment_id', '=', PPE_EQUIP . '.id')
            ->leftJoin(MAS_EMP, RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
            ->leftJoin(COMP, RETURN_DETAILS . '.fk_company_id', '=', COMP . '.id')
            ->leftJoin(LOC, RETURN_DETAILS . '.fk_location_id', '=', LOC . '.id')
            ->leftJoin(DEPT, RETURN_DETAILS . '.fk_department_id', '=', DEPT . '.id')
            ->leftJoin(UNT, RETURN_DETAILS . '.fk_plant_id', '=', UNT . '.id')
            ->select(
                RETURN_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name as employee_name',
                DB::raw("MAX(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS company_name"),
                DB::raw("MAX(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                DB::raw("MAX(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                DB::raw("MAX(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_CAT . ".category_status = '1' THEN " . PPE_CAT . ".category END SEPARATOR ', ') AS categories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '1' THEN " . PPE_SUBCAT . ".subcategory END SEPARATOR ', ') AS subcategories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_EQUIP . ".equipment_status = '1' THEN " . PPE_EQUIP . ".equipment END SEPARATOR ', ') AS equipments"),
                DB::raw("MAX(" . RETURN_DETAILS . ".created_at) as latest_created")
            )
             ->groupBy(
                RETURN_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name',
                COMP . '.company_name',
                LOC . '.location_name',
                UNT . '.unit_name',
                DEPT . '.department_name'
            );

            if (in_array($user_type, $Permission['view_supadmin'])) {
                $query->where(RETURN_DETAILS . '.return_status', operator: '1');
            } elseif (in_array($user_type, $Permission['view_ad'])) {
                $query->where(RETURN_DETAILS . '.return_status', '1');
                $query->where(RETURN_DETAILS . '.fk_department_id', $user_clid);
            }
            else {
                $query->where(RETURN_DETAILS . '.return_status', '1')
                    ->where(RETURN_DETAILS . '.emp_id', $userid);
            }
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(RETURN_DETAILS . '.id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                    ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%")
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%$search%")
                    ->orWhere(PPE_CAT . '.category', 'LIKE', "%$search%")
                    ->orWhere(PPE_SUBCAT . '.subcategory', 'LIKE', "%$search%")
                    ->orWhere(PPE_EQUIP . '.equipment', 'LIKE', "%$search%");
            });
        }
        if (!empty($request->cont_company)) {
            $query->where(RETURN_DETAILS . '.fk_company_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(RETURN_DETAILS . '.fk_plant_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(RETURN_DETAILS . '.fk_location_id', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where(RETURN_DETAILS . '.fk_department_id', decryptId($request->cont_dept));
        }
        if (!empty($request->employee)) {
            $query->where(RETURN_DETAILS . '.emp_id', ($request->employee));
        }
        if (!empty($request->category)) {
            $query->where(RETURN_DETAILS . '.cat_id', ($request->category));
        }
        if (!empty($request->subcategory)) {
            $query->where(RETURN_DETAILS . '.subcat_id', ($request->subcategory));
        }
        if (!empty($request->equipment)) {
            $query->where(RETURN_DETAILS . '.equipment_id', ($request->equipment));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(RETURN_DETAILS . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(RETURN_DETAILS . '.created_at', '<=', $endDate);
        }
        $query->orderBy(RETURN_DETAILS . '.emp_id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }

        // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(RETURN_DETAILS.'.fk_company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(RETURN_DETAILS.'.fk_plant_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(RETURN_DETAILS.'.fk_location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(RETURN_DETAILS.'.fk_department_id', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(RETURN_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(RETURN_DETAILS.'.created_at', '<=', $endDate);
        }

        $data = $query->get();
        $count = $data->count();
        $datas = array(
            'data' => $data,
            'total_records' => $count,
            'filter_records' => $count,
        );
        return $datas;
    }

    public function store($request)
    {
        $stock = $request->input("stock");
        $processedItems = [];
        if (!empty($stock)) {
            foreach ($stock as $stockItem) {
                $return_quantity = isset($stockItem['return_quantity']) ? $stockItem['return_quantity'] : 0;
                $is_damage = isset($stockItem['is_damage']) ? $stockItem['is_damage'] : 0;
                $is_usable = isset($stockItem['damage_status']) ? $stockItem['damage_status'] : 1;
                $issue_id = isset($stockItem['issue_id']) ? $stockItem['issue_id'] : null;
                if (!empty($return_quantity) && $return_quantity > 0) {
                    $insert_array = [
                        "supplier_id" => $stockItem['fk_supplier_id'] ?? null,
                        "equipment_id" => $stockItem['fk_equipment_id'] ?? null,
                        "issue_id" => $issue_id,
                        "return_quantity" => $return_quantity,
                        "emp_id" => $request->employee,
                        "cat_id" => $request->category,
                        "subcat_id" => $request->subcategory,
                        "return_signature" => $request->return_reporter_id,
                        "fk_company_id" => decryptId($request->cont_company),
                        "fk_plant_id" => decryptId($request->cont_unit),
                        "fk_location_id" => decryptId($request->cont_location),
                        "fk_department_id" => decryptId($request->cont_dept),
                        "returned_by" => $request->return_reporter_id,
                        "isdamage" => $is_damage,
                        "isusable" => $is_usable,
                        "returned_date" => !empty($request->reported_date) ? DBdatetimeformat($request->reported_date) : now(),
                        "created_by" => Auth::id(),
                    ];
                    $this->create($insert_array);
                    $stockItem['processed_return_quantity'] = $return_quantity;
                    $stockItem['is_usable'] = $is_usable;
                    $processedItems[] = $stockItem;
                }
            }
        }
        return $processedItems;
    }

    public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->department_id;
        $userid = $user->id;
        $Permission = PERMIS;
        $search = '';
        $query = $this->where(RETURN_DETAILS . '.return_status', '=', '1')
            ->leftJoin(PPE_CAT, RETURN_DETAILS . '.cat_id', '=', PPE_CAT . '.id')
            ->leftJoin(PPE_SUBCAT, RETURN_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
            ->leftJoin(PPE_EQUIP, RETURN_DETAILS . '.equipment_id', '=', PPE_EQUIP . '.id')
            ->leftJoin(MAS_EMP, RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
            ->leftJoin(COMP, RETURN_DETAILS . '.fk_company_id', '=', COMP . '.id')
            ->leftJoin(LOC, RETURN_DETAILS . '.fk_location_id', '=', LOC . '.id')
            ->leftJoin(DEPT, RETURN_DETAILS . '.fk_department_id', '=', DEPT . '.id')
            ->leftJoin(UNT, RETURN_DETAILS . '.fk_plant_id', '=', UNT . '.id')
            ->select(
                RETURN_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name as employee_name',
                DB::raw("MAX(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS company_name"),
                DB::raw("MAX(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                DB::raw("MAX(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                DB::raw("MAX(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_CAT . ".category_status = '1' THEN " . PPE_CAT . ".category END SEPARATOR ', ') AS categories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '1' THEN " . PPE_SUBCAT . ".subcategory END SEPARATOR ', ') AS subcategories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_EQUIP . ".equipment_status = '1' THEN " . PPE_EQUIP . ".equipment END SEPARATOR ', ') AS equipments"),
                DB::raw("MAX(" . RETURN_DETAILS . ".created_at) as latest_created")
            )
             ->groupBy(
                RETURN_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name',
                COMP . '.company_name',
                LOC . '.location_name',
                UNT . '.unit_name',
                DEPT . '.department_name'
            )
            ->orderBy(RETURN_DETAILS . '.emp_id', 'DESC');
            if (in_array($user_type, $Permission['view_supadmin'])) {
                $query->where(RETURN_DETAILS . '.return_status', operator: '1');
            } elseif (in_array($user_type, $Permission['view_ad'])) {
                $query->where(RETURN_DETAILS . '.return_status', '1');
                $query->where(RETURN_DETAILS . '.fk_department_id', $user_clid);
            }
            else {
                $query->where(RETURN_DETAILS . '.return_status', '1')
                    ->where(RETURN_DETAILS . '.emp_id', $userid);
            }
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query->orWhere(RETURN_DETAILS . '.id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%")
                        ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%$search%")
                        ->orWhere(PPE_CAT . '.category', 'LIKE', "%$search%")
                        ->orWhere(PPE_SUBCAT . '.subcategory', 'LIKE', "%$search%")
                        ->orWhere(PPE_EQUIP . '.equipment', 'LIKE', "%$search%");
                });
            }
        if (!empty($request->cont_company)) {
            $query->where(RETURN_DETAILS . '.fk_company_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(RETURN_DETAILS . '.fk_plant_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(RETURN_DETAILS . '.fk_location_id', decryptId($request->cont_location));
        }

        if (!empty($request->cont_dept)) {
            $query->where(RETURN_DETAILS . '.fk_department_id', decryptId($request->cont_dept));
        }
        if (!empty($request->employee)) {
            $query->where(RETURN_DETAILS . '.emp_id', ($request->employee));
        }
        if (!empty($request->category)) {
            $query->where(RETURN_DETAILS . '.cat_id', ($request->category));
        }
        if (!empty($request->subcategory)) {
            $query->where(RETURN_DETAILS . '.subcat_id', ($request->subcategory));
        }
        if (!empty($request->equipment)) {
            $query->where(RETURN_DETAILS . '.equipment_id', ($request->equipment));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(RETURN_DETAILS . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(RETURN_DETAILS . '.created_at', '<=', $endDate);
        }

        // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(RETURN_DETAILS.'.fk_company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(RETURN_DETAILS.'.fk_plant_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(RETURN_DETAILS.'.fk_location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(RETURN_DETAILS.'.fk_department_id', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(RETURN_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(RETURN_DETAILS.'.created_at', '<=', $endDate);
        }

        $data = $query->get();
        return $data;
    }

    public function getreturndata($emp_id)
    {
        $returndate = $this->where([
            ['emp_id', '=', $emp_id],
        ])->get();
        return $returndate ;
    }

    public function getEquipments($emp_id)
    {
        $query = $this->where(RETURN_DETAILS . '.emp_id', $emp_id)
            ->where(PPE_EQUIP . '.trash', 'NO')
            ->leftJoin(PPE_EQUIP, RETURN_DETAILS . '.equipment_id', '=', PPE_EQUIP . '.id')
            ->select(
                RETURN_DETAILS . '.*',
                DB::raw("CASE WHEN " . PPE_EQUIP . ".equipment_status = '0' THEN NULL ELSE " . PPE_EQUIP . ".equipment END AS equipment"),
                DB::raw("CASE WHEN " . PPE_EQUIP . ".equipment_status = '0' THEN NULL ELSE " . PPE_EQUIP . ".equipment_filepath END AS equipment_filepath")
            );

        return $query->get();
    }

    public function usable_list()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->department_id;
        $userid = $user->id;
        $Permission = PERMIS;
        $query = $this->where(RETURN_DETAILS . '.return_status', '=', '1')
            ->where(RETURN_DETAILS . '.isusable', '=', '0')
            ->leftJoin(PPE_CAT, RETURN_DETAILS . '.cat_id', '=', PPE_CAT . '.id')
            ->leftJoin(PPE_SUBCAT, RETURN_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
            ->leftJoin(PPE_EQUIP, RETURN_DETAILS . '.equipment_id', '=', PPE_EQUIP . '.id')
            ->leftJoin(MAS_EMP, RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
            ->leftJoin(COMP, RETURN_DETAILS . '.fk_company_id', '=', COMP . '.id')
            ->leftJoin(LOC, RETURN_DETAILS . '.fk_location_id', '=', LOC . '.id')
            ->leftJoin(DEPT, RETURN_DETAILS . '.fk_department_id', '=', DEPT . '.id')
            ->leftJoin(UNT, RETURN_DETAILS . '.fk_plant_id', '=', UNT . '.id')
            ->select(
                RETURN_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name as employee_name',
                DB::raw("MAX(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS company_name"),
                DB::raw("MAX(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                DB::raw("MAX(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                DB::raw("MAX(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_CAT . ".category_status = '1' THEN " . PPE_CAT . ".category END SEPARATOR ', ') AS categories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '1' THEN " . PPE_SUBCAT . ".subcategory END SEPARATOR ', ') AS subcategories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_EQUIP . ".equipment_status = '1' THEN " . PPE_EQUIP . ".equipment END SEPARATOR ', ') AS equipments"),
                DB::raw("MAX(" . RETURN_DETAILS . ".created_at) as latest_created")
            )
            ->groupBy(
                RETURN_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name',
                COMP . '.company_name',
                LOC . '.location_name',
                UNT . '.unit_name',
                DEPT . '.department_name'
            );

           if (in_array($user_type, $Permission['view_supadmin'])) {
                $query->where(RETURN_DETAILS . '.return_status', operator: '1');
            } elseif (in_array($user_type, $Permission['view_ad'])) {
                $query->where(RETURN_DETAILS . '.return_status', '1');
                $query->where(RETURN_DETAILS . '.fk_department_id', $user_clid);
            }
            else {
                $query->where(RETURN_DETAILS . '.return_status', '1')
                    ->where(RETURN_DETAILS . '.emp_id', $userid);
            }

        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(RETURN_DETAILS . '.id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                    ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%")
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%$search%")
                    ->orWhere(PPE_CAT . '.category', 'LIKE', "%$search%")
                    ->orWhere(PPE_SUBCAT . '.subcategory', 'LIKE', "%$search%")
                    ->orWhere(PPE_EQUIP . '.equipment', 'LIKE', "%$search%");
            });
        }
        if (!empty($request->cont_company)) {
            $query->where(RETURN_DETAILS . '.fk_company_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(RETURN_DETAILS . '.fk_plant_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(RETURN_DETAILS . '.fk_location_id', decryptId($request->cont_location));
        }

        if (!empty($request->cont_dept)) {
            $query->where(RETURN_DETAILS . '.fk_department_id', decryptId($request->cont_dept));
        }
        if (!empty($request->employee)) {
            $query->where(RETURN_DETAILS . '.emp_id', ($request->employee));
        }
        if (!empty($request->category)) {
            $query->where(RETURN_DETAILS . '.cat_id', ($request->category));
        }
        if (!empty($request->subcategory)) {
            $query->where(RETURN_DETAILS . '.subcat_id', ($request->subcategory));
        }
        if (!empty($request->equipment)) {
            $query->where(RETURN_DETAILS . '.equipment_id', ($request->equipment));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(RETURN_DETAILS . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(RETURN_DETAILS . '.created_at', '<=', $endDate);
        }
        $query->orderBy(RETURN_DETAILS . '.emp_id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }

        // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(RETURN_DETAILS.'.fk_company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(RETURN_DETAILS.'.fk_plant_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(RETURN_DETAILS.'.fk_location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(RETURN_DETAILS.'.fk_department_id', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(RETURN_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(RETURN_DETAILS.'.created_at', '<=', $endDate);
        }

        $data = $query->get();
        $count = $data->count();
        $datas = array(
            'data' => $data,
            'total_records' => $count,
            'filter_records' => $count,
        );
        return $datas;
    }

    public function getunusabledata($emp_id)
    {
        $unusabledate = $this->where([
            ['emp_id', '=', $emp_id],
        ])->get();
        return $unusabledate ;
    }

    public function usable_getEquipments($emp_id)
    {
        $query = $this->where(RETURN_DETAILS . '.emp_id', $emp_id)
            ->where(RETURN_DETAILS . '.isusable', '=', '0')
            ->where(PPE_EQUIP . '.trash', '=', 'NO')
            ->leftJoin(PPE_EQUIP, RETURN_DETAILS . '.equipment_id', '=', PPE_EQUIP . '.id')
            ->select(
                RETURN_DETAILS . '.*',
                DB::raw("CASE WHEN " . PPE_EQUIP . ".equipment_status = '0' THEN NULL ELSE " . PPE_EQUIP . ".equipment END AS equipment"),
                DB::raw("CASE WHEN " . PPE_EQUIP . ".equipment_status = '0' THEN NULL ELSE " . PPE_EQUIP . ".equipment_filepath END AS equipment_filepath"),
            );
        $data = $query->get();
        return $data;
    }

    public function usable_exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->department_id;
        $userid = $user->id;
        $Permission = PERMIS;
        $search = '';
        $query =$this->where(RETURN_DETAILS . '.return_status', '=', '1')
            ->where(RETURN_DETAILS . '.isusable', '=', '0')
            ->leftJoin(PPE_CAT, RETURN_DETAILS . '.cat_id', '=',  PPE_CAT . '.id')
            ->leftJoin(PPE_SUBCAT, RETURN_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
            ->leftJoin(PPE_EQUIP, RETURN_DETAILS . '.equipment_id', '=', PPE_EQUIP . '.id')
            ->leftJoin(MAS_EMP, RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
            ->leftJoin(COMP, RETURN_DETAILS . '.fk_company_id', '=', COMP . '.id')
            ->leftJoin(LOC, RETURN_DETAILS . '.fk_location_id', '=', LOC . '.id')
            ->leftJoin(DEPT, RETURN_DETAILS . '.fk_department_id', '=', DEPT . '.id')
            ->leftJoin(UNT, RETURN_DETAILS . '.fk_plant_id', '=', UNT . '.id')
            ->select(
                RETURN_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name as employee_name',
                DB::raw("MAX(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS company_name"),
                DB::raw("MAX(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                DB::raw("MAX(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                DB::raw("MAX(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_CAT . ".category_status = '1' THEN " . PPE_CAT . ".category END SEPARATOR ', ') AS categories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '1' THEN " . PPE_SUBCAT . ".subcategory END SEPARATOR ', ') AS subcategories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_EQUIP . ".equipment_status = '1' THEN " . PPE_EQUIP . ".equipment END SEPARATOR ', ') AS equipments"),
                DB::raw("MAX(" . RETURN_DETAILS . ".created_at) as latest_created")
            )

            ->groupBy(
                RETURN_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name',
                COMP . '.company_name',
                LOC . '.location_name',
                UNT . '.unit_name',
                DEPT . '.department_name'
            )
            ->orderBy(RETURN_DETAILS . '.emp_id', 'DESC');

            if (in_array($user_type, $Permission['view_supadmin'])) {
                $query->where(RETURN_DETAILS . '.return_status', operator: '1');
            } elseif (in_array($user_type, $Permission['view_ad'])) {
                $query->where(RETURN_DETAILS . '.return_status', '1');
                $query->where(RETURN_DETAILS . '.fk_department_id', $user_clid);
            }
            else {
                $query->where(RETURN_DETAILS . '.return_status', '1')
                    ->where(RETURN_DETAILS . '.emp_id', $userid);
            }
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query->orWhere(RETURN_DETAILS . '.id', 'LIKE', "%$search%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%")
                        ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%$search%")
                        ->orWhere(PPE_CAT . '.category', 'LIKE', "%$search%")
                        ->orWhere(PPE_SUBCAT . '.subcategory', 'LIKE', "%$search%")
                        ->orWhere(PPE_EQUIP . '.equipment', 'LIKE', "%$search%");
                });
            }
        if (!empty($request->cont_company)) {
            $query->where(RETURN_DETAILS . '.fk_company_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(RETURN_DETAILS . '.fk_plant_id', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(RETURN_DETAILS . '.fk_location_id', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where(RETURN_DETAILS . '.fk_department_id', decryptId($request->cont_dept));
        }
        if (!empty($request->employee)) {
            $query->where(RETURN_DETAILS . '.emp_id', ($request->employee));
        }
        if (!empty($request->category)) {
            $query->where(RETURN_DETAILS . '.cat_id', ($request->category));
        }
        if (!empty($request->subcategory)) {
            $query->where(RETURN_DETAILS . '.subcat_id', ($request->subcategory));
        }
        if (!empty($request->equipment)) {
            $query->where(RETURN_DETAILS . '.equipment_id', ($request->equipment));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(RETURN_DETAILS . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(RETURN_DETAILS . '.created_at', '<=', $endDate);
        }
        if ($request->has('start_date') && $request->has('end_date') && !empty($request->start_date) && !empty($request->end_date)) {
            $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween(RETURN_DETAILS . '.created_at', [$startDate, $endDate]);
        }

        // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(RETURN_DETAILS.'.fk_company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(RETURN_DETAILS.'.fk_plant_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(RETURN_DETAILS.'.fk_location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(RETURN_DETAILS.'.fk_department_id', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(RETURN_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(RETURN_DETAILS.'.created_at', '<=', $endDate);
        }

        $data = $query->get();
        return $data;
    }

    public static function getReturncount($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(RETURN_DETAILS . '.fk_company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(RETURN_DETAILS . '.fk_location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(RETURN_DETAILS . '.fk_plant_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(RETURN_DETAILS . '.fk_department_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(RETURN_DETAILS . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(RETURN_DETAILS . '.created_at', '<=', $endDate);
        }

        $currentDate = date('Y-m-d');

        $ReturnTotal = $query
            ->where(RETURN_DETAILS . '.return_status', 1)
            ->sum('return_quantity');

        return [
            'return_total' => $ReturnTotal,
        ];
    }

    public static function getUnusablecount($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(RETURN_DETAILS . '.fk_company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(RETURN_DETAILS . '.fk_location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(RETURN_DETAILS . '.fk_plant_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(RETURN_DETAILS . '.fk_department_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(RETURN_DETAILS . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(RETURN_DETAILS . '.created_at', '<=', $endDate);
        }

        $currentDate = date('Y-m-d');

        $baseQuery = (clone $query)
            ->where(RETURN_DETAILS . '.return_status', 1)
            ->where(RETURN_DETAILS . '.isusable', 0);

        $UnusableTotal = (clone $baseQuery)->count();


        return [
            'unusable_total' => $UnusableTotal,
        ];
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(RETURN_DETAILS));
    }
}
