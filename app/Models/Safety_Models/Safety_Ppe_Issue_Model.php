<?php

namespace App\Models\Safety_Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Safety_Ppe_Issue_Model extends Model
{
    use  HasFactory;
    protected $table = ISSUE_DETAILS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_eqdetails_id',
        'emp_id',
        'cat_id',
        'subcat_id',
        'equip_id',
        'fk_supplier_id',
        'quantity_issued',
        'qty_returned',
        'signature',
        'company',
        'plant',
        'location',
        'department',
        'reported_by',
        'reported_at',
        'issue_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'issue_status' => '1',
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

        $query = DB::table(ISSUE_DETAILS)
            ->where(ISSUE_DETAILS . '.issue_status', '=', '1')
            ->leftJoin(PPE_CAT, ISSUE_DETAILS . '.cat_id', '=', PPE_CAT . '.id')
            ->leftJoin(PPE_SUBCAT, ISSUE_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
            ->leftJoin(PPE_EQUIP, ISSUE_DETAILS . '.equip_id', '=', PPE_EQUIP . '.id')
            ->leftJoin(MAS_EMP, ISSUE_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
            ->leftJoin(LOC, ISSUE_DETAILS . '.location', '=', LOC . '.id')
            ->leftJoin(DEPT, ISSUE_DETAILS . '.department', '=', DEPT . '.id')
            ->leftJoin(UNT, ISSUE_DETAILS . '.plant', '=', UNT . '.id')
            ->leftJoin(COMP, ISSUE_DETAILS . '.company', '=', COMP . '.id')
            ->select(
                ISSUE_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name as employee_name',
                DB::raw("MAX(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS company_name"),
                DB::raw("MAX(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                DB::raw("MAX(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                DB::raw("MAX(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_CAT . ".category_status = '1' THEN " . PPE_CAT . ".category END SEPARATOR ', ') AS categories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '1' THEN " . PPE_SUBCAT . ".subcategory END SEPARATOR ', ') AS subcategories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_EQUIP . ".equipment_status = '1' THEN " . PPE_EQUIP . ".equipment END SEPARATOR ', ') AS equipments"),
                DB::raw("MAX(" . ISSUE_DETAILS . ".created_at) as latest_created")
            )

            ->groupBy(
                ISSUE_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name',
                COMP . '.company_name',
                LOC . '.location_name',
                UNT . '.unit_name',
                DEPT . '.department_name'
            );



            if (in_array($user_type, $Permission['view_supadmin'])) {
                $query->where(ISSUE_DETAILS . '.issue_status', operator: '1');
            } elseif (in_array($user_type, $Permission['view_ad'])) {
                $query->where(ISSUE_DETAILS . '.issue_status', '1');
                $query->where(ISSUE_DETAILS . '.department', $user_clid);
            }
            else {
                $query->where(ISSUE_DETAILS . '.issue_status', '1')
                    ->where(ISSUE_DETAILS . '.emp_id', $userid);
            }



        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(ISSUE_DETAILS . '.id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                    ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%")
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%$search%")
                    ->orWhere(PPE_CAT.  '.category', 'LIKE', "%$search%")
                    ->orWhere(PPE_SUBCAT . '.subcategory', 'LIKE', "%$search%")
                    ->orWhere(PPE_EQUIP. '.equipment', 'LIKE', "%$search%");
            });
        }
        if (!empty($request->cont_company)) {
            $query->where(ISSUE_DETAILS . '.company', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(ISSUE_DETAILS . '.plant', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(ISSUE_DETAILS . '.location', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where(ISSUE_DETAILS . '.department', decryptId($request->cont_dept));
        }
        if (!empty($request->employee)) {
            $query->where(ISSUE_DETAILS . '.emp_id', ($request->employee));
        }
        if (!empty($request->category)) {
            $query->where(ISSUE_DETAILS . '.cat_id', ($request->category));
        }
        if (!empty($request->subcategory)) {
            $query->where(ISSUE_DETAILS . '.subcat_id', ($request->subcategory));
        }
        if (!empty($request->equipment)) {
            $query->where(ISSUE_DETAILS . '.equip_id', ($request->equipment));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ISSUE_DETAILS . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ISSUE_DETAILS . '.created_at', '<=', $endDate);
        }

        $query->orderBy(ISSUE_DETAILS . '.emp_id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }

        // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(ISSUE_DETAILS.'.company', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(ISSUE_DETAILS.'.plant', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(ISSUE_DETAILS.'.location', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(ISSUE_DETAILS.'.department', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(ISSUE_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(ISSUE_DETAILS.'.created_at', '<=', $endDate);
        }

        $data = $query->get();
         $org_total_counts = $data->count();
        $total_records =  $data->count();
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        );
        return $datas;
    }

    public function store()
    {
        $request = request();
        $stock = $request->stock;
        if (!empty($stock)) {
            foreach ($stock as $stockItem) {
                $equipQuantity = $stockItem['equip_quantity'] ?? 0;
                if ($equipQuantity > 0) {
                    $eqDetail = DB::table(EQ_DETAILS)
                        ->select('balance_quantity')
                        ->where('id', $stockItem['auto_id'])
                        ->where('equipment_status', '1')
                        ->first();
                    if ($eqDetail) {
                        $balanceQuantity = $eqDetail->balance_quantity - $equipQuantity;
                        $balanceQuantity = max($balanceQuantity, 0);
                        DB::table(EQ_DETAILS)
                            ->where('id', $stockItem['auto_id'])
                            ->update(['balance_quantity' => $balanceQuantity]);
                        $insert_array = [
                            "fk_supplier_id" => $stockItem['fk_supplier_id'],
                            "fk_eqdetails_id" => $stockItem['auto_id'],
                            "equip_id" => $stockItem['fk_equipment_id'],
                            "quantity_issued" => $equipQuantity,
                            "emp_id" => $request->employee,
                            "cat_id" => $request->category,
                            "subcat_id" => $request->subcategory,
                            "signature" =>$request->user_id,
                            "company" =>decryptId($request->cont_company),
                            "plant" => decryptId($request->cont_unit),
                            "location" => decryptId($request->cont_location),
                            "department" => decryptId($request->cont_dept),
                            "reported_by" => $request->user_id,
                            "reported_at" => !empty($request->reported_date) ? DBdateformat($request->reported_date) : todayDbdate(),
                            'created_by' => Auth::id(),
                        ];
                        $this->create($insert_array);
                    }
                }
            }
        }
        return redirect()->back()->with('success', 'Equipment issued successfully');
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
        $query = DB::table(ISSUE_DETAILS . '')
            ->where(ISSUE_DETAILS . '.issue_status', '=', '1')
            ->leftJoin(PPE_CAT, ISSUE_DETAILS . '.cat_id', '=', PPE_CAT . '.id')
            ->leftJoin(PPE_SUBCAT, ISSUE_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
            ->leftJoin(PPE_EQUIP, ISSUE_DETAILS . '.equip_id', '=', PPE_EQUIP. '.id')
            ->leftJoin(MAS_EMP, ISSUE_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
            ->leftJoin(LOC, ISSUE_DETAILS . '.location', '=', LOC . '.id')
            ->leftJoin(DEPT, ISSUE_DETAILS . '.department', '=', DEPT . '.id')
            ->leftJoin(UNT, ISSUE_DETAILS . '.plant', '=', UNT . '.id')
            ->leftJoin(COMP, ISSUE_DETAILS . '.company', '=', COMP . '.id')

            ->select(
                ISSUE_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name as employee_name',
                DB::raw("MAX(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS company_name"),
                DB::raw("MAX(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                DB::raw("MAX(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                DB::raw("MAX(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_CAT . ".category_status = '1' THEN " . PPE_CAT . ".category END SEPARATOR ', ') AS categories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '1' THEN " . PPE_SUBCAT . ".subcategory END SEPARATOR ', ') AS subcategories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_EQUIP . ".equipment_status = '1' THEN " . PPE_EQUIP . ".equipment END SEPARATOR ', ') AS equipments"),
                DB::raw("MAX(" . ISSUE_DETAILS . ".created_at) as latest_created")
            )
            ->groupBy(
                ISSUE_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name',
                COMP . '.company_name',
                LOC . '.location_name',
                UNT . '.unit_name',
                DEPT . '.department_name'
            )
            ->orderBy(ISSUE_DETAILS . '.emp_id', 'DESC');
            if (in_array($user_type, $Permission['view_supadmin'])) {
                $query->where(ISSUE_DETAILS . '.issue_status', operator: '1');
            } elseif (in_array($user_type, $Permission['view_ad'])) {
                $query->where(ISSUE_DETAILS . '.issue_status', '1');
                $query->where(ISSUE_DETAILS . '.department', $user_clid);
            }
            else {
                $query->where(ISSUE_DETAILS . '.issue_status', '1')
                    ->where(ISSUE_DETAILS . '.emp_id', $userid);
            }
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query->orWhere(ISSUE_DETAILS . '.id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                    ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%")
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%$search%")
                    ->orWhere(PPE_CAT . '.category', 'LIKE', "%$search%")
                    ->orWhere(PPE_SUBCAT . '.subcategory', 'LIKE', "%$search%")
                    ->orWhere(PPE_EQUIP. '.equipment', 'LIKE', "%$search%");
            });
        }
        if (!empty($request->cont_company)) {
            $query->where(ISSUE_DETAILS . '.company', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(ISSUE_DETAILS . '.plant', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(ISSUE_DETAILS . '.location', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where(ISSUE_DETAILS . '.department', decryptId($request->cont_dept));
        }
        if (!empty($request->employee)) {
            $query->where(ISSUE_DETAILS . '.emp_id', ($request->employee));
        }
        if (!empty($request->category)) {
            $query->where(ISSUE_DETAILS . '.cat_id', ($request->category));
        }
        if (!empty($request->subcategory)) {
            $query->where(ISSUE_DETAILS . '.subcat_id', ($request->subcategory));
        }
        if (!empty($request->equipment)) {
            $query->where(ISSUE_DETAILS . '.equip_id', ($request->equipment));
        }

        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(ISSUE_DETAILS . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(ISSUE_DETAILS . '.created_at', '<=', $endDate);
        }
        if ($request->has('start_date') && $request->has('end_date') && !empty($request->start_date) && !empty($request->end_date)) {
            $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween(ISSUE_DETAILS . '.created_at', [$startDate, $endDate]);
        }

        // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(ISSUE_DETAILS.'.company', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(ISSUE_DETAILS.'.plant', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(ISSUE_DETAILS.'.location', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(ISSUE_DETAILS.'.department', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(ISSUE_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(ISSUE_DETAILS.'.created_at', '<=', $endDate);
        }


        $data = $query->get();
        return $data;
    }

  public function getissuedata($emp_id)
    {
        $issuedate = $this->where([
            ['emp_id', '=', $emp_id],
        ])->get();
        return $issuedate ;
    }

    public function getEquipments($emp_id)
    {
        $query = DB::table(ISSUE_DETAILS)
            ->where(ISSUE_DETAILS . '.emp_id', '=', $emp_id)
            ->where(PPE_EQUIP. '.trash', '=', 'NO')
            ->leftJoin(PPE_EQUIP, ISSUE_DETAILS . '.equip_id', '=', PPE_EQUIP. '.id')
            ->select(
                ISSUE_DETAILS . '.*',
                DB::raw("CASE WHEN ". PPE_EQUIP .".equipment_status = '0' THEN NULL ELSE ". PPE_EQUIP .".equipment END AS equipment"),
                DB::raw("CASE WHEN ". PPE_EQUIP .".equipment_status = '0' THEN NULL ELSE ". PPE_EQUIP .".equipment_filepath END AS equipment_filepath"),
            );

        $data = $query->get();
        return $data;
    }

    public static function getIssuecount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
{
    $query = self::query();

    if (!empty($company_id)) {
        $query->where(ISSUE_DETAILS . '.company', decryptId($company_id));
    }

    if (!empty($location_id)) {
        $query->where(ISSUE_DETAILS . '.location', decryptId($location_id));
    }

    if (!empty($unit_id)) {
        $query->where(ISSUE_DETAILS . '.plant', decryptId($unit_id));
    }

    if (!empty($department_id)) {
        $query->where(ISSUE_DETAILS . '.department', decryptId($department_id));
    }

    if (!empty($start_date)) {
        $startDate = Carbon::parse($start_date)
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(ISSUE_DETAILS . '.created_at', '>=', $startDate);
    }

    if (!empty($end_date)) {
        $endDate = Carbon::parse($end_date)
            ->endOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(ISSUE_DETAILS . '.created_at', '<=', $endDate);
    }

    $baseQuery = (clone $query)
        ->where(ISSUE_DETAILS . '.issue_status', 1);

    // 🔥 CHANGE HERE
    $IssueTotal = (clone $baseQuery)->sum(ISSUE_DETAILS . '.quantity_issued');

    return [
        'issue_total' => $IssueTotal ?? 0,
    ];
}

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(ISSUE_DETAILS));
    }
}
