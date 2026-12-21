<?php

namespace App\Models\Safety_Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;
class Safety_Ppe_Supplier_Model extends Model
{
    use  HasFactory;
    protected $table = PPE_SUP;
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
        $query = $this->select('*');
        $org_total =  $query;
        $org_total_counts = $org_total->count();
        $data_count = $query;
        $total_records = $data_count->count();
        $query->orderBy(PPE_SUP. '.id', 'DESC');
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
        $inspidUniq = getsequence('supplier');
        $insert_array = [
            'supplier_un_id'   => $inspidUniq,
            'company_name' => $request->company_name,
            'contact_person' => $request->contact_person,
            'mobile_number' => $request->mobile_number,
            'phone_number' => $request->phone_number,
            'email_id' => $request->email,
            'address_1' => $request->address1,
            'address_2' => $request->address2,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'zip_code' => $request->zip_code,
            'created_by' => Auth::id(),
        ];
        $this->create($insert_array);
    }
     public function updates($id)
    {
        $request = request();
        $id = decryptId($id);
        $update_array = [
            'company_name' => $request->company_name,
            'contact_person' => $request->contact_person,
            'mobile_number' => $request->mobile_number,
            'phone_number' => $request->phone_number,
            'email_id' => $request->email,
            'address_1' => $request->address1,
            'address_2' => $request->address2,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'zip_code' => $request->zip_code,
            'updated_by' => Auth::id(),
        ];
        return $this->where('id', $id)->update($update_array);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'supplier_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function exportdata()
    {
        try {
            $request = request();
            $search = '';
            $query = $this->select('*');
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere(PPE_SUP. 'supplier_un_id', 'LIKE', '%' . $search . '%')
                        ->orWhere(PPE_SUP. '.company_name', 'LIKE', '%' . $search . '%')
                        ->orWhere(PPE_SUP. '.contact_person', 'LIKE', '%' . $search . '%')
                        ->orWhere(PPE_SUP. '.email_id', 'LIKE', '%' . $search . '%')
                        ->orWhere(PPE_SUP. 'created_at', 'LIKE', '%' . $search . '%');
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
        $query = DB::table(STOCK_DETAILS)
        ->select(
            DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".id END as supplier_id"),
            DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".supplier_un_id END as supplier_un_id"),
            DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".company_name END as company_name"),
            DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".phone_number END as phone_number"),
            DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".email_id END as email_id"),
            STOCK_DETAILS.'.id as stock_id',
            STOCK_DETAILS.'.company',
            STOCK_DETAILS.'.location',
            STOCK_DETAILS.'.plant',
            STOCK_DETAILS.'.department',
            STOCK_DETAILS.'.created_at',
            DB::raw("MIN(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS mas_company_name"),
            DB::raw("MIN(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
            DB::raw("MIN(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
            DB::raw("MIN(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name")
        )

        ->where(STOCK_DETAILS.'.stock_status', 1)
        ->leftJoin(PPE_SUP, STOCK_DETAILS.'.fk_supplier_id', '=', PPE_SUP.'.id')
        ->leftJoin(COMP, STOCK_DETAILS . '.company', '=', COMP . '.id')
        ->leftJoin(LOC, STOCK_DETAILS . '.location', '=', LOC . '.id')
        ->leftJoin(DEPT, STOCK_DETAILS . '.department', '=', DEPT . '.id')
        ->leftJoin(UNT, STOCK_DETAILS . '.plant', '=', UNT . '.id')
        ->groupBy([
            PPE_SUP.'.id',
            PPE_SUP.'.supplier_un_id',
            PPE_SUP.'.company_name',
            PPE_SUP.'.phone_number',
            PPE_SUP.'.email_id',
            PPE_SUP.'.supplier_status',
            STOCK_DETAILS.'.id',
            STOCK_DETAILS.'.company',
            STOCK_DETAILS.'.location',
            STOCK_DETAILS.'.plant',
            STOCK_DETAILS.'.department',
            STOCK_DETAILS.'.department',
            STOCK_DETAILS.'.created_at',

        ]);
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(STOCK_DETAILS . '.id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                    ->orWhere(PPE_SUP . '.supplier_un_id', 'LIKE', "%$search%")
                    ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%")
                    ->orWhere(PPE_SUP . '.company_name', 'LIKE', "%$search%");
            });
        }
        if (!empty($request->cont_company)) {
            $query->where(STOCK_DETAILS.'.company', decryptId($request->cont_company));
        }
        if (!empty($request->cont_unit)) {
            $query->where(STOCK_DETAILS.'.plant', decryptId($request->cont_unit));
        }
        if (!empty($request->cont_location)) {
            $query->where(STOCK_DETAILS.'.location', decryptId($request->cont_location));
        }

        if (!empty($request->cont_dept)) {
            $query->where(STOCK_DETAILS.'.department', decryptId($request->cont_dept));
        }
        if (!empty($request->supplier_data)) {
            $query->where(STOCK_DETAILS.'.fk_supplier_id', ($request->supplier_data));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(STOCK_DETAILS . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(STOCK_DETAILS . '.created_at', '<=', $endDate);
        }
        // Application Status
        if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
            $query->where(STOCK_DETAILS.'.atar_app_status', $request->atar_app_status);
        }
        // Closed Status
        if ($request->has('main_status') && ($request->main_status || $request->main_status == '0')) {
            $query->where(STOCK_DETAILS.'.cron_sent_status', $request->main_status);
        }

        // Dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(STOCK_DETAILS.'.company', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(STOCK_DETAILS.'.plant', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(STOCK_DETAILS.'.location', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(STOCK_DETAILS.'.department', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00
            $query->where(STOCK_DETAILS.'.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(STOCK_DETAILS.'.created_at', '<=', $endDate);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query->whereMonth(STOCK_DETAILS.'.created_at', $month);
        }
        $query->orderBy(STOCK_DETAILS.'.id', 'DESC');

        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }
        $data = $query->get();
        $count = $data->count();

        foreach ($data as $row) {
            $row->status_text = getAtarStatus($row->atar_app_status ?? null);
        }

        return [
            'data' => $data,
            'total_records' => $count,
            'filter_records' => $count,
        ];
    }

   public function stock_exportdata()
    {
        try {
            $request = request();
            $search = '';
            $query = DB::table(STOCK_DETAILS)
            ->select(
                DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".id END as supplier_id"),
                DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".supplier_un_id END as supplier_un_id"),
                DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".company_name END as company_name"),
                DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".phone_number END as phone_number"),
                DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".email_id END as email_id"),
                STOCK_DETAILS.'.id as stock_id',
                STOCK_DETAILS.'.company',
                STOCK_DETAILS.'.location',
                STOCK_DETAILS.'.plant',
                STOCK_DETAILS.'.department',
                STOCK_DETAILS.'.created_at',
                DB::raw("MIN(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS mas_company_name"),
                DB::raw("MIN(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                DB::raw("MIN(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                DB::raw("MIN(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name")
            )

            ->where(STOCK_DETAILS.'.stock_status', 1)
            ->leftJoin(PPE_SUP, STOCK_DETAILS.'.fk_supplier_id', '=', PPE_SUP.'.id')
            ->leftJoin(COMP, STOCK_DETAILS . '.company', '=', COMP . '.id')
            ->leftJoin(LOC, STOCK_DETAILS . '.location', '=', LOC . '.id')
            ->leftJoin(DEPT, STOCK_DETAILS . '.department', '=', DEPT . '.id')
            ->leftJoin(UNT, STOCK_DETAILS . '.plant', '=', UNT . '.id')
            ->groupBy([
                PPE_SUP.'.id',
                PPE_SUP.'.supplier_un_id',
                PPE_SUP.'.company_name',
                PPE_SUP.'.phone_number',
                PPE_SUP.'.email_id',
                PPE_SUP.'.supplier_status',
                STOCK_DETAILS.'.id',
                STOCK_DETAILS.'.company',
                STOCK_DETAILS.'.location',
                STOCK_DETAILS.'.plant',
                STOCK_DETAILS.'.department',
                STOCK_DETAILS.'.department',
                STOCK_DETAILS.'.created_at',

            ]);
            // Search filter
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query->orWhere(PPE_SUP . '.supplier_un_id', 'LIKE', "%$search%")
                        ->orWhere(PPE_SUP . '.supplier_un_id', 'LIKE', "%$search%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%")
                        ->orWhere(PPE_SUP . '.company_name', 'LIKE', "%$search%");
                });
            }
            if (!empty($request->cont_company)) {
                $query->where(STOCK_DETAILS.'.company', decryptId($request->cont_company));
            }
            if (!empty($request->cont_unit)) {
                $query->where(STOCK_DETAILS.'.plant', decryptId($request->cont_unit));
            }
            if (!empty($request->cont_location)) {
                $query->where(STOCK_DETAILS.'.location', decryptId($request->cont_location));
            }
            if (!empty($request->cont_dept)) {
                $query->where(STOCK_DETAILS.'.department', decryptId($request->cont_dept));
            }
            if (!empty($request->supplier_data)) {
                $query->where(STOCK_DETAILS.'.fk_supplier_id', ($request->supplier_data));
            }
            if ($request->has('start_date') && !empty($request->start_date)) {
                $startDate = Carbon::parse( $request->start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');
                $query->where(STOCK_DETAILS . '.created_at', '>=', $startDate);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $endDate = Carbon::parse( $request->end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');
                $query->where(STOCK_DETAILS . '.created_at', '<=', $endDate);
            }
            // Application Status
            if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
                $query->where(STOCK_DETAILS.'.atar_app_status', $request->atar_app_status);
            }
            // Closed Status
            if ($request->has('main_status') && ($request->main_status || $request->main_status == '0')) {
                $query->where(STOCK_DETAILS.'.cron_sent_status', $request->main_status);
            }
            // Dashboard Filters
            if ($request->has('dashboard_comp') && $request->dashboard_comp) {
                $query->where(STOCK_DETAILS.'.company', decryptId($request->dashboard_comp));
            }
            if ($request->has('dashboard_unit') && $request->dashboard_unit) {
                $query->where(STOCK_DETAILS.'.plant', decryptId($request->dashboard_unit));
            }
            if ($request->has('dashboard_loc') && $request->dashboard_loc) {
                $query->where(STOCK_DETAILS.'.location', decryptId($request->dashboard_loc));
            }
            if ($request->has('dashboard_dept') && $request->dashboard_dept) {
                $query->where(STOCK_DETAILS.'.department', decryptId($request->dashboard_dept));
            }
            if ($request->filled('dashboard_start_date')) {

                $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                    ->startOfDay();   // 2026-02-11 00:00:00
                $query->where(STOCK_DETAILS.'.created_at', '>=', $startDate);
            }
            if ($request->filled('dashboard_end_date')) {

                $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                    ->endOfDay();     // 2026-02-12 23:59:59

                $query->where(STOCK_DETAILS.'.created_at', '<=', $endDate);
            }
            if ($request->has('dashboard_month') && $request->dashboard_month) {
                $month = (int) $request->dashboard_month;
                $query->whereMonth(STOCK_DETAILS.'.created_at', $month);
            }
            $query->orderBy(PPE_SUP.'.id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public function UniqueCheck($data)
    {
        if ($data) {
            return $this->where('company_name', $data)->exists();
        }
    }
    public function view($id)
    {
        $query = DB::table(PPE_SUP)
            ->where(PPE_SUP.'.supplier_status', '=', '1')
            ->where(PPE_SUP.'.id', '=', $id)
            ->select(
                PPE_SUP.'.*',
            )
            ->orderBy(PPE_SUP.'.id', 'DESC');
        $data = $query->first();
        return $data;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PPE_SUP));
    }
}
