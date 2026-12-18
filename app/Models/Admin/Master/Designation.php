<?php

namespace App\Models\Admin\Master;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    use  HasFactory;

    protected $table = 'masters_designation';
    protected $primaryKey = 'id';
    protected $fillable = [
        'designation_id',
        'designation_name',
        'role',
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
            'masters_designation.*',
            DB::raw("CASE WHEN template_user_role.status = '0' THEN NULL ELSE template_user_role.role_name END AS role_name")
        );
        $query = $query->leftJoin('template_user_role', 'masters_designation.role', '=', 'template_user_role.id');
        $org_total =  $query;
        $org_total_counts = $org_total->count();
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $formattedDate = null;
                try {
                    $formattedDate = Carbon::createFromFormat('d-m-Y', $search)->format('Y-m-d');
                } catch (\Exception $e) {
                }
                $query
                    ->orWhere('designation_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('designation_name', '=', $search)
                    ->orWhere(DES . '.created_at', '=', $search) // FIXED
                    ->orWhere('template_user_role.role_name', 'LIKE', '%' . $search . '%');

                if ($formattedDate) {
                    $query->orWhere(DES . '.created_at', 'LIKE', "$formattedDate%");
                }
            });
        }
        if ($request->has('user_role') && $request->user_role) {
            $query = $query->where('masters_designation.role', decryptId($request->user_role));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where('masters_designation.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where('masters_designation.created_at', '<=', $endDate);
        }
        if ($request->has('start_date') && !empty($request->start_date) && $request->has('end_date') && !empty($request->end_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween('masters_designation.created_at', [$startDate, $endDate]);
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

    public function exportdata()
    {
        try {
            $request = request();
            $search = '';
            $query = $this->select(
                DES . '.*',
                DB::raw("CASE WHEN " . USR_ROLE . ".status = '0' THEN NULL ELSE " . USR_ROLE . ".role_name END AS role_name")
            );
            $query = $query->leftJoin(USR_ROLE, DES . '.role', '=', USR_ROLE . '.id');
            if ($request->search != null || $request->search != '') {
                $search = $request->search;
                $query =  $query->Where(function ($query) use ($search) {
                    $query
                        ->orWhere(DES . '.designation_id', 'LIKE', '%' . $search . '%')
                        ->orWhere(DES . '.designation_name', '=', $search)
                        ->orWhere(DES . '.created_at', '=', $search)
                        ->orWhere('template_user_role.role_name', 'LIKE', '%' . $search . '%');
                });
            }

            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (\Exception $e) {
            \Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public function store()
    {
        $request = request();
        $insert_array = array(
            'designation_id' => $request->designation_id,
            'designation_name' => $request->designation_name,
            'role' => decryptId($request->user_role),
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }
    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'designation_id' => $request->designation_id,
            'role' => decryptId($request->user_role),
            'designation_name' => $request->designation_name,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($update_array);
    }

    public function UniqueCheck($data)
    {
        return $this->where('designation_name',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('designation_name',  $data)
            ->where('id', '!=', $id)
            ->get();
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'status' => 0,
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function ajaxList($roleId = '', $designationId ='')
    {
        $query = $this->select('id', 'designation_name')->where('status', 1);
        if ($roleId != '') {
            $query->where('role', $roleId);
        }
        if (!empty($roleId) && !empty($designationId)) {
            $query = $query->where('role', $roleId)->where('status', 1)->orWhere(function ($query) use ($designationId, $roleId) {
                $query->where('role', $roleId)->where('id', $designationId);
            });
        }
        $datas = $query->get();
        $list = [];
        foreach ($datas as $data) {
            $listvalue = [];
            $listvalue['id'] = encryptId($data->id);
            $listvalue['name'] = $data->designation_name;
            $list[] = $listvalue;
        }
        return $list;
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope('masters_designation'));
    }
}
