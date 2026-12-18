<?php

namespace App\Models\Chemical_Model;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Chem_Issue_Model extends Model
{
    use  HasFactory;
    protected $table = CHE_ISSUE_DETAILS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_chemdetails_id',
        'emp_id',
        'cat_id',
        'subcat_id',
        'chem_id',
        'fk_supplier_id',
        'quantity_issued',
        'qty_returned',
        'signature',
        'company_id',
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
        'updated_at',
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
        $query = DB::table(CHE_ISSUE_DETAILS)
            ->where(CHE_ISSUE_DETAILS .'.issue_status', '=', '1')
            ->leftJoin(CHE_CAT, CHE_ISSUE_DETAILS .'.cat_id', '=', CHE_CAT.'.id')
            ->leftJoin(CHE_SUBCAT, CHE_ISSUE_DETAILS .'.subcat_id', '=',  CHE_SUBCAT.'.id')
            ->leftJoin(CHE_CHEM, CHE_ISSUE_DETAILS .'.chem_id', '=', CHE_CHEM.'.id')
            ->leftJoin(MAS_EMP, CHE_ISSUE_DETAILS .'.emp_id', '=', MAS_EMP. '.user_id')
            ->leftJoin(LOC, CHE_ISSUE_DETAILS .'.location', '=', LOC .'.id')
            ->leftJoin(DEPT, CHE_ISSUE_DETAILS .'.department', '=', DEPT .'.id')
            ->leftJoin(UNT, CHE_ISSUE_DETAILS .'.plant', '=', UNT .'.id')
            ->leftJoin(COMP, CHE_ISSUE_DETAILS .'.company_id', '=', COMP .'.id')
            ->select(
                CHE_ISSUE_DETAILS .'.emp_id',
                MAS_EMP .'.emp_name as employee_name',
                DB::raw("MAX(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS company_name"),
                DB::raw("MAX(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                DB::raw("MAX(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                DB::raw("MAX(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . CHE_CAT . ".category_status = '1' THEN " . CHE_CAT . ".category END SEPARATOR ', ') AS categories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . CHE_SUBCAT . ".subcategory_status = '1' THEN " . CHE_SUBCAT . ".subcategory END SEPARATOR ', ') AS subcategories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . CHE_CHEM . ".chemical_status = '1' THEN " . CHE_CHEM . ".chemical END SEPARATOR ', ') AS chemicals"),
                DB::raw("MAX(" .CHE_ISSUE_DETAILS . ".created_at) as latest_created"),
                DB::raw("MAX(" .CHE_ISSUE_DETAILS . ".id) as latest_id")
            )

              ->groupBy(
                CHE_ISSUE_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name',
                COMP . '.company_name',
                LOC . '.location_name',
                UNT . '.unit_name',
                DEPT . '.department_name'
            );

            if (in_array($user_type, $Permission['view_supadmin'])) {
                $query->where(CHE_ISSUE_DETAILS . '.issue_status', operator: '1');
            } elseif (in_array($user_type, $Permission['view_ad'])) {
                $query->where(CHE_ISSUE_DETAILS . '.issue_status', '1');
                $query->where(CHE_ISSUE_DETAILS . '.department', $user_clid);
            }
            else {
                $query->where(CHE_ISSUE_DETAILS . '.issue_status', '1')
                    ->where(CHE_ISSUE_DETAILS . '.emp_id', $userid);
            }
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(CHE_ISSUE_DETAILS .'.id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC .'.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT .'.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT .'.department_name', 'LIKE', "%$search%")
                    ->orWhere(MAS_EMP .'.emp_name', 'LIKE', "%$search%")
                    ->orWhere(CHE_CAT.'.category', 'LIKE', "%$search%")
                    ->orWhere(CHE_SUBCAT.'.subcategory', 'LIKE', "%$search%")
                    ->orWhere(CHE_CHEM.'.chemical', 'LIKE', "%$search%");
            });
        }
        if (!empty($request->cont_company)) {
            $query->where(CHE_ISSUE_DETAILS .'.company_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(CHE_ISSUE_DETAILS .'.plant', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(CHE_ISSUE_DETAILS .'.location', decryptId($request->cont_location));
        }
        if (!empty($request->cont_dept)) {
            $query->where(CHE_ISSUE_DETAILS .'.department', decryptId($request->cont_dept));
        }
        if (!empty($request->employee)) {
            $query->where(CHE_ISSUE_DETAILS .'.emp_id', ($request->employee));
        }
        if (!empty($request->category)) {
            $query->where(CHE_ISSUE_DETAILS .'.cat_id', ($request->category));
        }
        if (!empty($request->subcategory)) {
            $query->where(CHE_ISSUE_DETAILS .'.subcat_id', ($request->subcategory));
        }
        if (!empty($request->chemical)) {
            $query->where(CHE_ISSUE_DETAILS .'.chem_id', ($request->chemical));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(CHE_ISSUE_DETAILS . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(CHE_ISSUE_DETAILS . '.created_at', '<=', $endDate);
        }

        // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(CHE_ISSUE_DETAILS . '.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(CHE_ISSUE_DETAILS . '.plant', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(CHE_ISSUE_DETAILS . '.location', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(CHE_ISSUE_DETAILS . '.department', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(CHE_ISSUE_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(CHE_ISSUE_DETAILS.'.created_at', '<=', $endDate);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = date('m', strtotime($request->dashboard_month));
            $query->whereMonth(CHE_SUP . '.created_at', $month);
        }


        $query->orderBy('latest_id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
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

    public function store()
    {
        $request = request();
        $stock = $request->stock;

        if (!empty($stock)) {
            foreach ($stock as $stockItem) {
                $chemQuantity = $stockItem['chem_quantity'] ?? 0;
                if ($chemQuantity > 0) {
                    $eqDetail = DB::table(CHE_DETAILS)
                        ->select('balance_quantity')
                        ->where('id', $stockItem['auto_id'])
                        ->where('chemical_status', '1')
                        ->first();

                    if ($eqDetail) {
                        $balanceQuantity = $eqDetail->balance_quantity - $chemQuantity;
                        $balanceQuantity = max($balanceQuantity, 0);
                        DB::table(CHE_DETAILS)
                            ->where('id', $stockItem['auto_id'])
                            ->update(['balance_quantity' => $balanceQuantity]);

                        $insert_array = [
                            "fk_supplier_id" => $stockItem['fk_supplier_id'],
                            "fk_chemdetails_id" => $stockItem['auto_id'],
                            "chem_id" => $stockItem['fk_chem_id'],
                            "quantity_issued" => $chemQuantity,
                            "emp_id" => $request->employee,
                            "cat_id" => $request->category,
                            "subcat_id" => $request->subcategory,
                            "signature" => $request->user_id,
                            "company_id" => decryptId($request->cont_company),
                            "plant" => decryptId($request->cont_unit),
                            "location" => decryptId($request->cont_location),
                            "department" => decryptId($request->cont_dept),
                            "reported_by" => $request->user_id,
                            "reported_at" => !empty($request->reported_date) ? DBdateformat($request->reported_date) : todayDbdate(),
                            'created_by'=>Auth::id()
                        ];
                        $this->create($insert_array);
                    }
                }
            }
        }
        return redirect()->back()->with('success', 'Chemical issued successfully');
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
        $query = DB::table(CHE_ISSUE_DETAILS)
            ->where(CHE_ISSUE_DETAILS . '.issue_status', '=', '1')
            ->leftJoin(CHE_CAT, CHE_ISSUE_DETAILS . '.cat_id', '=', CHE_CAT.'.id')
            ->leftJoin(CHE_SUBCAT, CHE_ISSUE_DETAILS . '.subcat_id', '=',  CHE_SUBCAT.'.id')
            ->leftJoin(CHE_CHEM, CHE_ISSUE_DETAILS . '.chem_id', '=', CHE_CHEM.'.id')
            ->leftJoin(MAS_EMP, CHE_ISSUE_DETAILS . '.emp_id', '=', MAS_EMP .'.user_id')
            ->leftJoin(LOC, CHE_ISSUE_DETAILS . '.location', '=', LOC .'.id')
            ->leftJoin(DEPT, CHE_ISSUE_DETAILS . '.department', '=', DEPT .'.id')
            ->leftJoin(UNT, CHE_ISSUE_DETAILS . '.plant', '=', UNT .'.id')
            ->leftJoin(COMP, CHE_ISSUE_DETAILS .'.company_id', '=', COMP .'.id')
            ->select(
                CHE_ISSUE_DETAILS . '.emp_id',
                MAS_EMP .'.emp_name as employee_name',

                DB::raw("MAX(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS company_name"),
                DB::raw("MAX(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                DB::raw("MAX(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                DB::raw("MAX(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . CHE_CAT . ".category_status = '1' THEN " . CHE_CAT . ".category END SEPARATOR ', ') AS categories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . CHE_SUBCAT . ".subcategory_status = '1' THEN " . CHE_SUBCAT . ".subcategory END SEPARATOR ', ') AS subcategories"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . CHE_CHEM . ".chemical_status = '1' THEN " . CHE_CHEM . ".chemical END SEPARATOR ', ') AS chemicals"),
                DB::raw("MAX(" . CHE_ISSUE_DETAILS . " .created_at) as latest_created"),
                DB::raw("MAX(" .CHE_ISSUE_DETAILS . ".id) as latest_id")
            )
              ->groupBy(
                CHE_ISSUE_DETAILS . '.emp_id',
                MAS_EMP . '.emp_name',
                COMP . '.company_name',
                LOC . '.location_name',
                UNT . '.unit_name',
                DEPT . '.department_name'
            )
            ->orderBy('latest_id', 'DESC');
            if (in_array($user_type, $Permission['view_supadmin'])) {
                $query->where(CHE_ISSUE_DETAILS . '.issue_status', operator: '1');
            } elseif (in_array($user_type, $Permission['view_ad'])) {
                $query->where(CHE_ISSUE_DETAILS . '.issue_status', '1');
                $query->where(CHE_ISSUE_DETAILS . '.department', $user_clid);
            }
            else {
                $query->where(CHE_ISSUE_DETAILS . '.issue_status', '1')
                    ->where(CHE_ISSUE_DETAILS . '.emp_id', $userid);
            }
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query->orWhere(CHE_ISSUE_DETAILS .'.id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC .'.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT .'.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT .'.department_name', 'LIKE', "%$search%")
                    ->orWhere(MAS_EMP .'.emp_name', 'LIKE', "%$search%")
                    ->orWhere(CHE_CAT.'.category', 'LIKE', "%$search%")
                    ->orWhere( CHE_SUBCAT.'.subcategory', 'LIKE', "%$search%")
                    ->orWhere(CHE_CHEM.'.chemical', 'LIKE', "%$search%");
            });
        }

        if (!empty($request->cont_company)) {
            $query->where(CHE_ISSUE_DETAILS .'.company_id', decryptId($request->cont_company));
        }

        if (!empty($request->cont_unit)) {
            $query->where(CHE_ISSUE_DETAILS .'.plant', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(CHE_ISSUE_DETAILS .'.location', decryptId($request->cont_location));
        }

        if (!empty($request->cont_dept)) {
            $query->where(CHE_ISSUE_DETAILS .'.department', decryptId($request->cont_dept));
        }
        if (!empty($request->employee)) {
            $query->where(CHE_ISSUE_DETAILS .'.emp_id', ($request->employee));
        }
        if (!empty($request->category)) {
            $query->where(CHE_ISSUE_DETAILS .'.cat_id', ($request->category));
        }
        if (!empty($request->subcategory)) {
            $query->where(CHE_ISSUE_DETAILS .'.subcat_id', ($request->subcategory));
        }
        if (!empty($request->chemical)) {
            $query->where(CHE_ISSUE_DETAILS .'.chem_id', ($request->chemical));
        }

        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(CHE_ISSUE_DETAILS .'.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(CHE_ISSUE_DETAILS .'.created_at', '<=', $endDate);
        }

        

        if ($request->has('start_date') && $request->has('end_date') && !empty($request->start_date) && !empty($request->end_date)) {
            $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween(CHE_ISSUE_DETAILS .'.created_at', [$startDate, $endDate]);
        }

        // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(CHE_ISSUE_DETAILS . '.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(CHE_ISSUE_DETAILS . '.plant', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(CHE_ISSUE_DETAILS . '.location', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(CHE_ISSUE_DETAILS . '.department', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(CHE_ISSUE_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(CHE_ISSUE_DETAILS.'.created_at', '<=', $endDate);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = date('m', strtotime($request->dashboard_month));
            $query->whereMonth(CHE_SUP . '.created_at', $month);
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

     public static function getIssuecount($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {
        $query = self::query();

        if (!empty($company_id)) {
            $query->where(CHE_ISSUE_DETAILS . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(CHE_ISSUE_DETAILS . '.location', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(CHE_ISSUE_DETAILS . '.plant', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(CHE_ISSUE_DETAILS . '.department', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $query->where(
                CHE_ISSUE_DETAILS . '.created_at',
                '>=',
                Carbon::parse($start_date)->startOfDay()
            );
        }

        if (!empty($end_date)) {
            $query->where(
                CHE_ISSUE_DETAILS . '.created_at',
                '<=',
                Carbon::parse($end_date)->endOfDay()
            );
        }

        $IssueTotal = $query
            ->where(CHE_ISSUE_DETAILS . '.issue_status', 1)
            ->sum('quantity_issued');   // 🔥 correct way

        return [
            'issue_total' => $IssueTotal,
        ];
    }


 public function getChemicals($emp_id)
    {
        $query = DB::table(CHE_ISSUE_DETAILS)
            ->where(CHE_ISSUE_DETAILS .'.emp_id', '=', $emp_id)
            ->where(CHE_CHEM.'.trash', '=', 'NO')
            ->leftJoin(CHE_CHEM, CHE_ISSUE_DETAILS .'.chem_id', '=', CHE_CHEM.'.id')
            ->select(
                CHE_ISSUE_DETAILS .'.*',
                DB::raw("CASE WHEN ". CHE_CHEM .".chemical_status = '0' THEN NULL ELSE ". CHE_CHEM .".chemical END AS chemical"),
                DB::raw("CASE WHEN ". CHE_CHEM .".chemical_status = '0' THEN NULL ELSE ". CHE_CHEM .".chemical_filepath END AS chemical_filepath"),
            );

        $data = $query->get();
        return $data;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CHE_ISSUE_DETAILS));
    }
}
