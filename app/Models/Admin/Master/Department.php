<?php

namespace App\Models\Admin\Master;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use  HasFactory;

    protected $table = DEPT;
    protected $primaryKey = 'id';
    protected $fillable = [
        'department_id',
        'location_id',
        'company_id',
        'unit_id',
        'department_name',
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
            'masters_department.*',
            DB::raw("CASE WHEN company_management.status = '0' THEN NULL ELSE company_management.company_name END AS company_name"),
            DB::raw("CASE WHEN masters_location.status = '0' THEN NULL ELSE masters_location.location_name END AS location_name"),
            DB::raw("CASE WHEN masters_unit.status = '0' THEN NULL ELSE masters_unit.unit_name END AS unit_name")
        );
        $query = $query->leftJoin('company_management', 'masters_department.company_id', '=', 'company_management.id');
        $query = $query->leftJoin('masters_location', 'masters_department.location_id', '=', 'masters_location.id');
        $query = $query->leftJoin('masters_unit', 'masters_department.unit_id', '=', 'masters_unit.id');
        $org_total =  $query;
        $org_total_counts = $org_total->count();
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere('department_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('company_management.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('masters_location.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('masters_unit.unit_name', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('company_id') && $request->company_id) {
            $query = $query->where('masters_department.company_id', decryptId($request->company_id));
        }
        if ($request->has('location_id') && $request->location_id) {
            $query = $query->where('masters_department.location_id', decryptId($request->location_id));
        }
        if ($request->has('unit_id') && $request->unit_id) {
            $query = $query->where('masters_department.unit_id', decryptId($request->unit_id));
        }
          //dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(DEPT .'.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(DEPT .'.location_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(DEPT .'.unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(DEPT .'.id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DEPT . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DEPT . '.created_at', '<=', $endDate);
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

    public function UniqueCheck($company_id, $location_id, $unit_id, $department_name)
    {
        return $this->where('company_id', $company_id)->where('location_id', $location_id)->where('unit_id', $unit_id)->where('department_name', $department_name)->get();
    }

    public function ExistuniqueCheck($company_id, $location_id, $unit_id, $department_name, $id)
    {
        return $this->where('company_id', $company_id)->where('location_id', $location_id)->where('unit_id', $unit_id)->where('department_name', $department_name)
            ->where('id', '!=', $id)
            ->get();
    }

    public function store()
    {
        $request = request();
        $insert_array = array(
            'department_id' => $request->department_id,
            'location_id' => decryptId($request->location_id),
            'company_id' => decryptId($request->company_id),
            'unit_id' => decryptId($request->unit_id),
            'department_name' => $request->department_name,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'department_id' => $request->department_id,
            'location_id' => decryptId($request->location_id),
            'company_id' => decryptId($request->company_id),
            'unit_id' => decryptId($request->unit_id),
            'department_name' => $request->department_name,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($update_array);
    }

    public function ajaxList($unitId = '',$department_id)
    {
        $query = $this->select('id', 'department_name')->where('status', 1);
        if ($unitId != '') {
            $query->where('unit_id', $unitId);
        }
        if (!empty($unitId) && !empty($department_id)) {
            $query = $query->where('unit_id', $unitId)->where('status', 1)->orWhere(function ($query) use ($department_id, $unitId) {
                $query->where('unit_id', $unitId)->where('id', $department_id);
            });
        }
        $datas = $query->get();
        $list = [];
        foreach ($datas as $data) {
            $listvalue = [];
            $listvalue['id'] = encryptId($data->id);
            $listvalue['name'] = $data->department_name;
            $list[] = $listvalue;
        }
        return $list;
    }
    public function statuschange($id)
    {
        $request = request();
        $type = $request->types;
        if ($type == 1) {
            $update_data = array(
                'status' => 0,
            );
        } else {
            $update_data = array(
                'status' => 1,
            );
        }
        return $this->where('id', $id)->update($update_data);
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => 0,
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function exportdata()
    {
        $request = request();
        $search = '';
        $query = $this->select(
            'masters_department.*',
            DB::raw("CASE WHEN company_management.status = '0' THEN NULL ELSE company_management.company_name END AS company_name"),
            DB::raw("CASE WHEN masters_location.status = '0' THEN NULL ELSE masters_location.location_name END AS location_name"),
            DB::raw("CASE WHEN masters_unit.status = '0' THEN NULL ELSE masters_unit.unit_name END AS unit_name")
        );
        $query = $query->leftJoin('company_management', 'masters_department.company_id', '=', 'company_management.id');
        $query = $query->leftJoin('masters_location', 'masters_department.location_id', '=', 'masters_location.id');
        $query = $query->leftJoin('masters_unit', 'masters_department.unit_id', '=', 'masters_unit.id');
        if ($request->search != null || $request->search != '') {
            $search = $request->search;

            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere('department_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('company_management.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('masters_location.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('masters_unit.unit_name', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('company_id') && $request->company_id) {
            $query = $query->where('masters_department.company_id', decryptId($request->company_id));
        }
        if ($request->has('location_id') && $request->location_id) {
            $query = $query->where('masters_department.location_id', decryptId($request->location_id));
        }
        if ($request->has('unit_id') && $request->unit_id) {
            $query = $query->where('masters_department.unit_id', decryptId($request->unit_id));
        }
         if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(DEPT .'.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(DEPT .'.location_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(DEPT .'.unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(DEPT .'.id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DEPT . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DEPT . '.created_at', '<=', $endDate);
        }
        $query->orderBy('id', 'DESC');
        return  $query->get();
    }

    public function selectOne($id)
    {
        $data = $this->select('masters_department.*', 'company_management.company_name',  'masters_location.location_name', 'masters_unit.unit_name')->leftJoin('company_management', 'masters_department.company_id', '=', 'company_management.id')->leftJoin('masters_location', 'masters_department.location_id', '=', 'masters_location.id')->leftJoin('masters_unit', 'masters_department.unit_id', '=', 'masters_unit.id')
            ->where('masters_department.id', $id)
            ->first();
        return $data;
    }

    public function getdepartment()
    {
        return Department::where('trash', 'NO')->where('status', '!=', 0)->get();
    }
    public function getunitDeparment($unitId)
    {
        return Department::select('id', 'department_name')->where('unit_id', $unitId)->where('status', 1)->where('trash', 'NO')->get();
    }
      public static function getDepartmentCardStatus($company_id = null,$location_id=null,$unit_id =null,$department_id=null,$start_date=null,$end_date=null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(DEPT . '.company_id', decryptId($company_id));
        }
         if (!empty($location_id)) {
            $query->where(DEPT . '.location_id', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(DEPT . '.unit_id', decryptId($unit_id));
        }
         if (!empty($department_id)) {
            $query->where(DEPT . '.id', decryptId($department_id));
        }
         if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DEPT . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DEPT . '.created_at', '<=', $endDate);
        }


    $baseQuery = (clone $query)
        ->where(DEPT . '.status', 1);

    $DepartmentTotal = (clone $baseQuery)->count();

    return [
        'department_total' => $DepartmentTotal
    ];
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(DEPT));
        static::created(function ($model) {
            $uniqueId = 'DEP-' . str_pad($model->id, 5, '0', STR_PAD_LEFT);
            $model->update(['department_id' => $uniqueId]);
        });
    }
}
