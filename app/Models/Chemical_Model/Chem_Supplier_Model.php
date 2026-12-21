<?php

namespace App\Models\Chemical_Model;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;

class Chem_Supplier_Model extends Model
{
    use  HasFactory;
    protected $table = CHE_SUP;
    protected $primaryKey = 'id';
    protected $fillable = [
        'supplier_un_id',
        'company_name',
        'contact_person',
        'mobile_number',
        'phone_number',
        'email_id',
        'address_1',
        'address_2',
        'city',
        'state',
        'country',
        'zip_code',
        'supplier_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'supplier_status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();

        $query = DB::table(CHE_SUP)
            ->where(CHE_SUP . '.supplier_status', '=', '1')
            ->select('*');
        $org_total = $query;
        $org_total_counts = $org_total->count();
        $data_count = $query;
        $total_records = $data_count->count();
        $query->orderBy(CHE_SUP . '.id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }
        $data = $query->get();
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
        $inspidUniq = getsequence('supp');
        $insert_array = [
            'supplier_un_id'   => $inspidUniq,
            'company_name' => $request->company_name,
            'contact_person' =>$request->contact_person,
            'mobile_number' =>$request->mobile_number,
            'phone_number' =>  $request->phone_number,
            'email_id' => $request->email,
            'address_1' => $request->address1,
            'address_2' =>$request->address2,
            'city' => $request->city,
            'state' =>$request->state,
            'country' =>$request->country,
            'zip_code' =>$request->zip_code,
        ];
        $this->create($insert_array);
    }
  public function updates()
    {
        $request = request();
        $id = $request->id;
        $data = [
            'company_name' => $request->company_name,
            'contact_person' =>$request->contact_person,
            'mobile_number' =>$request->mobile_number,
            'phone_number' =>  $request->phone_number,
            'email_id' => $request->email,
            'address_1' => $request->address1,
            'address_2' => $request->address2,
            'city' => $request->city,
            'state' => $request->state,
            'country' =>$request->country,
            'zip_code' =>$request->zip_code,
        ];
        $this->where('id', $id)->update($data);
        return response()->json(['status' => 'success']);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'supplier_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

  public function getsupplierdata($id)
    {
        $supdata = $this->where(column: [
            ['id', '=', $id],
        ])->first();
        return $supdata ;
    }
  public function exportdata()
    {
        try {
            $request = request();
            $query = DB::table(CHE_SUP)
                ->where('supplier_status', '1')
                ->select('*');
            if (!empty($request->search)) {
                $search = '%' . $request->search . '%';
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere(CHE_SUP . '.supplier_un_id', 'LIKE', $search)
                        ->orWhere(CHE_SUP . '.company_name', 'LIKE', $search)
                        ->orWhere(CHE_SUP . '.contact_person', 'LIKE', $search)
                        ->orWhere(CHE_SUP . '.email_id', 'LIKE', $search)
                        ->orWhere(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), 'LIKE', $search);
                });
            }
            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public function stock_list()
    {
        $request = request();
        $search = '';
        $query = DB::table(STK_DETAILS)
            ->select(
                DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".id END as supplier_id"),
                DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".supplier_un_id END as supplier_un_id"),
                DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".company_name END as company_name"),
                DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".phone_number END as phone_number"),
                DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".email_id END as email_id"),
                STK_DETAILS . '.id as stock_id',
                STK_DETAILS . '.company_id',
                STK_DETAILS . '.location',
                STK_DETAILS . '.plant',
                STK_DETAILS . '.department',
                STK_DETAILS . '.created_at',
                DB::raw("MIN(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS mas_company_name"),
                DB::raw("MIN(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                DB::raw("MIN(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                DB::raw("MIN(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
            )
            ->where(STK_DETAILS . '.stock_status', 1);
        $query->leftJoin(CHE_SUP, STK_DETAILS . '.fk_supplier_id', '=', CHE_SUP . '.id');
        $query->leftJoin(COMP, STK_DETAILS . '.company_id', '=', COMP . '.id');
        $query->leftJoin(LOC, STK_DETAILS . '.location', '=', LOC . '.id');
        $query->leftJoin(DEPT, STK_DETAILS . '.department', '=', DEPT . '.id');
        $query->leftJoin(UNT, STK_DETAILS . '.plant', '=', UNT . '.id');

        $query->groupBy([
            CHE_SUP . '.id',
            CHE_SUP . '.supplier_un_id',
            CHE_SUP . '.company_name',
            CHE_SUP . '.phone_number',
            CHE_SUP . '.email_id',
            CHE_SUP . '.supplier_status',
            STK_DETAILS . '.id',
            STK_DETAILS . '.company_id',
            STK_DETAILS . '.location',
            STK_DETAILS . '.plant',
            STK_DETAILS . '.department',
            STK_DETAILS . '.created_at',

        ]);

        // Search filter
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(STK_DETAILS . '.id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%")
                    ->orWhere(CHE_SUP . '.company_name', 'LIKE', "%$search%");
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(STK_DETAILS . '.company_id', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(STK_DETAILS . '.plant', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(STK_DETAILS . '.location', decryptId($request->cont_location));
        }

        if (!empty($request->cont_dept)) {
            $query->where(STK_DETAILS . '.department', decryptId($request->cont_dept));
        }
        if (!empty($request->supplier_data)) {
            $query->where(STK_DETAILS . '.fk_supplier_id', ($request->supplier_data));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(STK_DETAILS . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(STK_DETAILS . '.created_at', '<=', $endDate);
        }

        // Application Status
        if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
            $query->where(STK_DETAILS . '.atar_app_status', $request->atar_app_status);
        }
        // Closed Status
        if ($request->has('main_status') && ($request->main_status || $request->main_status == '0')) {
            $query->where(STK_DETAILS . '.cron_sent_status', $request->main_status);
        }

        // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(STK_DETAILS . '.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(STK_DETAILS . '.plant', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(STK_DETAILS . '.location', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(STK_DETAILS . '.department', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(STK_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(STK_DETAILS.'.created_at', '<=', $endDate);
        }
         if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query->whereMonth(STK_DETAILS.'.created_at', $month);
        }
        $query->orderBy(STK_DETAILS . '.id', 'DESC');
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
    public function stock_exportdata()
    {
        try {
            $request = request();
            $search = '';
           $query = DB::table(STK_DETAILS)
            ->select(
                DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".id END as supplier_id"),
                DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".supplier_un_id END as supplier_un_id"),
                DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".company_name END as company_name"),
                DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".phone_number END as phone_number"),
                DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".email_id END as email_id"),
                STK_DETAILS . '.id as stock_id',
                STK_DETAILS . '.company_id',
                STK_DETAILS . '.location',
                STK_DETAILS . '.plant',
                STK_DETAILS . '.department',
                STK_DETAILS . '.created_at',
                DB::raw("MIN(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS mas_company_name"),
                DB::raw("MIN(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                DB::raw("MIN(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                DB::raw("MIN(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
            )
            ->where(STK_DETAILS . '.stock_status', 1);
        $query->leftJoin(CHE_SUP, STK_DETAILS . '.fk_supplier_id', '=', CHE_SUP . '.id');
        $query->leftJoin(COMP, STK_DETAILS . '.company_id', '=', COMP . '.id');
        $query->leftJoin(LOC, STK_DETAILS . '.location', '=', LOC . '.id');
        $query->leftJoin(DEPT, STK_DETAILS . '.department', '=', DEPT . '.id');
        $query->leftJoin(UNT, STK_DETAILS . '.plant', '=', UNT . '.id');

        $query->groupBy([
            CHE_SUP . '.id',
            CHE_SUP . '.supplier_un_id',
            CHE_SUP . '.company_name',
            CHE_SUP . '.phone_number',
            CHE_SUP . '.email_id',
            CHE_SUP . '.supplier_status',
            STK_DETAILS . '.id',
            STK_DETAILS . '.company_id',
            STK_DETAILS . '.location',
            STK_DETAILS . '.plant',
            STK_DETAILS . '.department',
            STK_DETAILS . '.created_at',
        ]);
            // Search filter
            if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(STK_DETAILS . '.id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC .'.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT .'.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT .'.department_name', 'LIKE', "%$search%")
                    ->orWhere(CHE_SUP . '.company_name', 'LIKE', "%$search%");
            });
        }

            if ($request->has('cont_company') && $request->cont_company) {
                $query->where(STK_DETAILS . '.company_id', decryptId($request->cont_company));
            }
            if (!empty($request->cont_unit)) {
                $query->where(STK_DETAILS . '.plant', decryptId($request->cont_unit));
            }
            if (!empty($request->cont_location)) {
                $query->where(STK_DETAILS . '.location', decryptId($request->cont_location));
            }

            if (!empty($request->cont_dept)) {
                $query->where(STK_DETAILS . '.department', decryptId($request->cont_dept));
            }
            if (!empty($request->supplier_data)) {
                $query->where(STK_DETAILS . '.fk_supplier_id', ($request->supplier_data));
            }

            if ($request->has('start_date') && !empty($request->start_date)) {
                $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
                $query->where(STK_DETAILS . '.created_at', '>=', $startDate);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
                $query->where(STK_DETAILS . '.created_at', '<=', $endDate);
            }
            if ($request->has('start_date') && $request->has('end_date') && !empty($request->start_date) && !empty($request->end_date)) {
                $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
                $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
                $query->whereBetween(STK_DETAILS . '.created_at', [$startDate, $endDate]);
            }

            // Application Status
            if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
                $query->where(STK_DETAILS . '.atar_app_status', $request->atar_app_status);
            }

            // Closed Status
            if ($request->has('main_status') && ($request->main_status || $request->main_status == '0')) {
                $query->where(STK_DETAILS . '.cron_sent_status', $request->main_status);
            }

            // Dashboard Filters
            if ($request->has('dashboard_comp') && $request->dashboard_comp) {
                $query->where(STK_DETAILS . '.company_id', decryptId($request->dashboard_comp));
            }
            if ($request->has('dashboard_unit') && $request->dashboard_unit) {
                $query->where(STK_DETAILS . '.plant', decryptId($request->dashboard_unit));
            }
            if ($request->has('dashboard_loc') && $request->dashboard_loc) {
                $query->where(STK_DETAILS . '.location', decryptId($request->dashboard_loc));
            }
            if ($request->has('dashboard_dept') && $request->dashboard_dept) {
                $query->where(STK_DETAILS . '.department', decryptId($request->dashboard_dept));
            }
             if ($request->filled('dashboard_start_date')) {
                $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                        ->startOfDay();   // 2026-02-11 00:00:00
                $query->where(STK_DETAILS.'.created_at', '>=', $startDate);
            }
            if ($request->filled('dashboard_end_date')) {

                 $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                        ->endOfDay();     // 2026-02-12 23:59:59

                $query->where(STK_DETAILS.'.created_at', '<=', $endDate);
            }
            if ($request->has('dashboard_month') && $request->dashboard_month) {
                $month = date('m', strtotime($request->dashboard_month));
                $query->whereMonth(STK_DETAILS . '.created_at', $month);
            }
            DB::enableQueryLog();


            $query->orderBy(CHE_SUP . '.id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }



    public function chemical_totalmonthwise()
    {
        $query = DB::table(CHE_SUP)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('supplier_status','!=', 0);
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
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CHE_SUP));
    }
}
