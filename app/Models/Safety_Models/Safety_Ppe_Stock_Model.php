<?php

namespace App\Models\Safety_Models;

use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Safety_Ppe_Stock_Model extends Model
{
    use  HasFactory;
    protected $table = STOCK_DETAILS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'unique_id',
        'fk_supplier_id',
        'company',
        'plant',
        'location',
        'department',
        'reported_by',
        'reported_at',
        'stock_status',
        'trash',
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
        $company = decryptId($request->cont_company);
        $unit = decryptId($request->cont_unit);
        $location = decryptId($request->cont_location);
        $dept = decryptId($request->cont_dept);
        $reported_date = !empty($request->reported_date) ? DBdateformat($request->reported_date) : todayDbdate();
        $reported_by = $request->stock_report_id;
        $stockid = $request->stock_id;

        $existingStock = $this->where('fk_supplier_id', $supplier)
            ->where('company', $company)
            ->where('plant', $unit)
            ->where('location', $location)
            ->where('department', $dept)
            ->first();
        if (!empty($existingStock)) {
            $uniqueId = $existingStock->unique_id;
            $this->where('id', $existingStock->id)->update([
                'company' => $company,
                'plant' => $unit,
                'location' => $location,
                'department' => $dept,
                'updated_by' => Auth::id(),
            ]);
            return $this->find($existingStock->id);
        } else {
            $uniqueId = $stockid;
            $insert_array = [
                'unique_id' => $uniqueId,
                'fk_supplier_id' => $supplier,
                'company' => $company,
                'plant' => $unit,
                'location' => $location,
                'department' => $dept,
                'reported_by' => $reported_by,
                'reported_at' => $reported_date,
                'created_by' => Auth::id(),
            ];
            return $this->create($insert_array);
        }
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'stock_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

    public static function getStockcount($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(STOCK_DETAILS . '.company', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(STOCK_DETAILS . '.location', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(STOCK_DETAILS . '.plant', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(STOCK_DETAILS . '.department', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(STOCK_DETAILS . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(STOCK_DETAILS . '.created_at', '<=', $endDate);
        }

        $currentDate = date('Y-m-d');

        $baseQuery = (clone $query)
            ->where(STOCK_DETAILS . '.stock_status', 1);

        $StockTotal = (clone $baseQuery)->count();


        return [
            'stock_total' => $StockTotal,
        ];
    }

    public function Stockmonthwise( $company_id = null, $location_id = null,$unit_id = null,$department_id = null,$start_date= null,$end_date= null)
    {

        $query = self::query()
            ->where(STOCK_DETAILS . '.stock_status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(STOCK_DETAILS . '.company', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(STOCK_DETAILS . '.location', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(STOCK_DETAILS . '.plant', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(STOCK_DETAILS . '.department', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(STOCK_DETAILS . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(STOCK_DETAILS . '.created_at', '<=', $endDate);
        }
        return $query->select(
        DB::raw('MONTH(' . STOCK_DETAILS . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
        )
        ->groupBy(DB::raw('MONTH(' . STOCK_DETAILS . '.created_at)'))
        ->orderBy(DB::raw('MONTH(' . STOCK_DETAILS . '.created_at)'))
        ->get();
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(STOCK_DETAILS));
    }
}
