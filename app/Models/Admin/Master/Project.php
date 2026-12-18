<?php

namespace App\Models\Admin\Master;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use  HasFactory;

    protected $table = PRO;
    protected $primaryKey = 'id';
    protected $fillable = [
        'project_id',
        'project_name',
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
        $query = $this->select(PRO . '.*');
        $org_total =  $query;
        $org_total_counts = $org_total->count();
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere('project_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('project_name', 'LIKE', '%' . $search . '%');
            });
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
        $request = request();
        $search = '';
        $query = $this->select(PRO . '.*');
        if ($request->search != null || $request->search != '') {
            $search = $request->search;

            $query =  $query->Where(function ($query) use ($search) {
                $query->orWhere('project_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('project_name', 'LIKE', '%' . $search . '%');
            });
        }
        $query->orderBy('id', 'DESC');
        return  $query->get();
    }

    public function store()
    {
        $request = request();
        $insert_array = array(
            'project_id' => $request->project_id,
            'project_name' => $request->project_name,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }
    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'project_id' => $request->project_id,
            'project_name' => $request->project_name,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($update_array);
    }

    public function UniqueCheck($data)
    {
        return $this->where('project_name', $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('project_name',  $data)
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

    public function ProjectList()
    {

        // if (CheckUserRole(ROLE_SUPERADMIN) || CheckUserRole(ROLE_ADMIN)) {
        return Project::select('id', 'project_name')
            ->where('status', '1')
            ->get();
        // }

        //  return Project::select('id', 'project_name')
        // ->where('status', '1')
        // ->where('id', Auth::user()->company_id)
        // ->get();
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope('masters_project'));
    }
}
