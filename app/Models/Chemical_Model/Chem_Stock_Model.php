<?php

namespace App\Models\Chemical_Model;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Chem_Stock_Model extends Model
{
    use  HasFactory;
    protected $table = STK_DETAILS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'unique_id',
        'fk_supplier_id',
        'company_id',
        'plant',
        'location',
        'department',
        'reported_by',
        'reported_at',
        'stock_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',

    ];
    protected $attributes = [
        'stock_status' => '1',
    ];
    public function store()
    {
        $request = request();

        $supplier = $request->supplier;
        $company_id = decryptId($request->cont_company);
        $unit = decryptId($request->cont_unit);
        $location = decryptId($request->cont_location);
        $dept = decryptId($request->cont_dept);
        $reported_date = !empty($request->reported_date) ? DBdateformat($request->reported_date) : todayDbdate();
        $reported_by = $request->reported_by;
        $stockid = $request->stock_id;

        $existingStock = DB::table(STK_DETAILS)
            ->where('fk_supplier_id', $supplier)
            ->where('company_id', $company_id)
            ->where('plant', $unit)
            ->where('location', $location)
            ->where('department', $dept)
            ->first();
        if (!empty($existingStock)) {
            $uniqueId = $existingStock->unique_id;
            DB::table(STK_DETAILS)
                ->where('id', $existingStock->id)
                ->update([
                    'company_id' => $company_id,
                    'plant' => $unit,
                    'location' => $location,
                    'department' => $dept,
                    'updated_by' => Auth::id()

                ]);
                return $this->find($existingStock->id);
        } else {
            $uniqueId = $stockid;
             $insert_array = [
            'unique_id' => $uniqueId,
            'fk_supplier_id' => $supplier,
            'company_id' => $company_id,
            'plant' => $unit,
            'location' => $location,
            'department' => $dept,
            'reported_by' => $reported_by,
            'reported_at' => $reported_date,
            'created_by' => Auth::id()
        ];
        return $this->create($insert_array);
        }


    }

     public static function getStockcount($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {
        $query = self::query();


        if (!empty($company_id)) {
            $query->where(STK_DETAILS . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(STK_DETAILS . '.location', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(STK_DETAILS . '.plant', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(STK_DETAILS . '.department', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(STK_DETAILS . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(STK_DETAILS . '.created_at', '<=', $endDate);
        }

        $currentDate = date('Y-m-d');

        $baseQuery = (clone $query)
            ->where(STK_DETAILS . '.stock_status', 1);

        $StockTotal = (clone $baseQuery)->count();


        return [
            'stock_total' => $StockTotal,
        ];
    }

      public function Stockmonthwise( $company_id = null, $location_id = null,$unit_id = null,$department_id = null,$start_date= null,$end_date= null)
     {
        $query = self::query()
            ->where(STK_DETAILS . '.stock_status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(STK_DETAILS . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(STK_DETAILS . '.location', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(STK_DETAILS . '.plant', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(STK_DETAILS . '.department', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(STK_DETAILS . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(STK_DETAILS . '.created_at', '<=', $endDate);
        }
        return $query->select(
        DB::raw('MONTH(' . STK_DETAILS . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
        )
        ->groupBy(DB::raw('MONTH(' . STK_DETAILS . '.created_at)'))
        ->orderBy(DB::raw('MONTH(' . STK_DETAILS . '.created_at)'))
        ->get();
    }



    public function deleterecord($id)
    {
        $update_data = array(
            'stock_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(STK_DETAILS));
    }
}
