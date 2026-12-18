<?php

namespace App\Models\Admin\Master;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    use  HasFactory;
    protected $table = COMP;
    protected $primaryKey = 'id';
    protected $fillable = [
        'company_id',
        'company_name',
        'short_name',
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
        $query = $this->select('company_management.*');
        $org_total =  $query;
        $org_total_counts = $org_total->count();
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere('company_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('short_name', 'LIKE', '%' . $search . '%');
            });
        }
        //dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(COMP . '.id', decryptId($request->dashboard_comp));
        }

        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse($request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(COMP . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse($request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(COMP . '.created_at', '<=', $endDate);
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

    public function UniqueCheck($data)
    {
        return $this->where('company_name',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('company_name',  $data)
            ->where('id', '!=', $id)
            ->get();
    }

    public function store()
    {
        $request = request();
        $insert_array = array(
            'company_id' => $request->company_id,
            'company_name' => $request->company_name,
            'short_name' => $request->short_name,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'company_id' => $request->company_id,
            'company_name' => $request->company_name,
            'short_name' => $request->short_name,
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

    public function exportdata()
    {
        $request = request();
        $search = '';
        $query = $this->select('company_management.*');
        if ($request->search != null || $request->search != '') {
            $search = $request->search;

            $query =  $query->Where(function ($query) use ($search) {
                $query->orWhere('company_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('company_name', 'LIKE', '%' . $search . '%');
            });
        }
        //dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(COMP . '.id', decryptId($request->dashboard_comp));
        }

        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse($request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(COMP . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse($request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(COMP . '.created_at', '<=', $endDate);
        }
        $query->orderBy('id', 'DESC');
        return  $query->get();
    }

    public function selectOne($id)
    {
        $data = $this->select(
            'company_management.*'
        )
            ->where('company_management.id', $id)
            ->first();

        return $data;
    }
    public function CompanyList()
    {

        if (CheckUserRole(ROLE_SUPERADMIN) || CheckUserRole(ROLE_ADMIN)) {
            return Company::select('id', 'company_name')
                ->where('status', '1')
                ->get();
        }

        return Company::select('id', 'company_name')
            ->where('status', '1')
            ->where('id', Auth::user()->company_id)
            ->get();
    }
    public function getcompany()
    {
        return Company::where('trash', 'NO')->where('status', '!=', 0)->get();
    }

    public static function getcompanyCardStatus($company_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(COMP . '.id', decryptId($company_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(COMP . '.created_at', '>=', $startDate);
        }
        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(COMP . '.created_at', '<=', $endDate);
        }
        $baseQuery = (clone $query)
            ->where(COMP . '.status', 1);
        $CompanyTotal = (clone $baseQuery)->count();
        return [
            'company_total' => $CompanyTotal
        ];
    }


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(COMP));
        static::created(function ($model) {
            $uniqueId = 'CMP-' . str_pad($model->id, 5, '0', STR_PAD_LEFT);
            $model->update(['company_id' => $uniqueId]);
        });
    }
}
