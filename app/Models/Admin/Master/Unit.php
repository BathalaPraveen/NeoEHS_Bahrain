<?php

namespace App\Models\Admin\Master;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Unit extends Model
{
    use  HasFactory;


    protected $table = UNT;
    protected $primaryKey = 'id';
    protected $fillable = [
        'unit_id',
        'location_id',
        'company_id',
        'unit_name',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];

    public function list()
    {
        $request = request();
        $search = '';
        $query = $this->select(
            'masters_unit.*',
            DB::raw("CASE WHEN company_management.status = '0' THEN NULL ELSE company_management.company_name END AS company_name"),
            DB::raw("CASE WHEN masters_location.status = '0' THEN NULL ELSE masters_location.location_name END AS location_name")
        );
        $query = $query->leftJoin('company_management', 'masters_unit.company_id', '=', 'company_management.id');
        $query = $query->leftJoin('masters_location', 'masters_unit.location_id', '=', 'masters_location.id');
        $org_total =  $query;
        $org_total_counts = $org_total->count();
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere('unit_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('company_management.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('masters_location.location_name', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('company_id') && $request->company_id) {
            $query = $query->where('masters_unit.company_id', decryptId($request->company_id));
        }
        if ($request->has('location_id') && $request->location_id) {
            $query = $query->where('masters_unit.location_id', decryptId($request->location_id));
        }
          //dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(UNT .'.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(UNT .'.location_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(UNT .'.id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(UNT . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(UNT . '.created_at', '<=', $endDate);
        }
        $data_count = $query;
        $total_records = $data_count->count();
        $query->orderBy('id', 'DESC');
        if (isset($request->length) && $request->length != -1) {
            $query->offset($request->start ?? 0)->limit($request->length);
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
        $insert_array = array(
            'unit_id' => $request->unit_id,
            'location_id' => decryptId($request->location_id),
            'company_id' => decryptId($request->company_id),
            'unit_name' => $request->unit_name,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'unit_id' => $request->unit_id,
            'location_id' => decryptId($request->location_id),
            'company_id' => decryptId($request->company_id),
            'unit_name' => $request->unit_name,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($update_array);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'status' => 0,
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

    public function UniqueCheck($unit_name, $location_id, $company_id)
    {
        return $this->where('unit_name',  $unit_name)->where('location_id', $location_id)->where('company_id', $company_id)->get();
    }

    public function ExistuniqueCheck($unit_name, $location_id, $company_id, $id)
    {
        return $this->where('unit_name',  $unit_name)->where('location_id', $location_id)->where('company_id', $company_id)
            ->where('id', '!=', $id)
            ->get();
    }

    public function exportdata()
    {
        $request = request();
        $search = '';
        $query = $this->select(
            'masters_unit.*',
            DB::raw("CASE WHEN company_management.status = '0' THEN NULL ELSE company_management.company_name END AS company_name"),
            DB::raw("CASE WHEN masters_location.status = '0' THEN NULL ELSE masters_location.location_name END AS location_name")
        );
        $query = $query->leftJoin('company_management', 'masters_unit.company_id', '=', 'company_management.id');
        $query = $query->leftJoin('masters_location', 'masters_unit.location_id', '=', 'masters_location.id');
        if ($request->search != null || $request->search != '') {
            $search = $request->search;

            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere('unit_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('company_management.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('masters_location.location_name', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('company_id') && $request->company_id) {
            $query = $query->where('masters_unit.company_id', decryptId($request->company_id));
        }
        if ($request->has('location_id') && $request->location_id) {
            $query = $query->where('masters_unit.location_id', decryptId($request->location_id));
        }
            //dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(UNT .'.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(UNT .'.location_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(UNT .'.id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(UNT . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(UNT . '.created_at', '<=', $endDate);
        }
        $query->orderBy('id', 'DESC');
        return  $query->get();
    }
    public function ajaxList($locationId = '',$unit_id = '')
    {
        $query = $this->select('id', 'unit_name')->where('status', 1);
        if ($locationId != '') {
            $query->where('location_id', $locationId);
        }
        if (!empty($locationId) && !empty($unit_id)) {
            $query = $query->where('location_id', $locationId)->where('status', 1)->orWhere(function ($query) use ($unit_id, $locationId) {
                $query->where('location_id', $locationId)->where('id', $unit_id);
            });
        }
        $datas = $query->get();
        $list = [];
        foreach ($datas as $data) {
            $listvalue = [];
            $listvalue['id'] = encryptId($data->id);
            $listvalue['name'] = $data->unit_name;
            $list[] = $listvalue;
        }
        return $list;
    }
    public function getunit()
    {
        return Unit::where('trash', 'NO')->where('status', '!=', 0)->get();
    }


      public static function getUnitCardStatus($company_id = null,$location_id=null,$unit_id =null,$start_date=null,$end_date=null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(UNT . '.company_id', decryptId($company_id));
        }
         if (!empty($location_id)) {
            $query->where(UNT . '.location_id', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(UNT . '.id', decryptId($unit_id));
        }
         if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(UNT . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(UNT . '.created_at', '<=', $endDate);
        }


    $baseQuery = (clone $query)
        ->where(UNT . '.status', 1);

    $UnitTotal = (clone $baseQuery)->count();

    return [
        'unit_total' => $UnitTotal
    ];

    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(UNT));

        static::created(function ($model) {

            $uniqueId = 'UNIT-' . str_pad($model->id, 5, '0', STR_PAD_LEFT);
            $model->update(['unit_id' => $uniqueId]);
        });
    }
}
