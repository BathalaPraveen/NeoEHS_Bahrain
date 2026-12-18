<?php

namespace App\Models\Admin\EmployeeManagement;

use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Yajra\DataTables\Exceptions\Exception;

class PositionModel extends Model
{
    protected $table = 'master_position';
    protected $primaryKey = 'id';

    protected $fillable = [
        'position_auto_id',
        'position_name',
        'description',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'status',
        'trash',
    ];

    public function list()
    {
        $request = request();

        $query = $this->select('master_position.*');

        $org_total =  $query;
        $org_total_counts = $org_total->count();

        if ($request->has('position_auto_id') && $request->position_auto_id) {
            $query = $query->where('position_auto_id', 'LIKE', '%' . $request->position_auto_id . '%');
        }

        if ($request->has('position_name') && $request->position_name) {
            $query = $query->where('position_name', 'LIKE', '%' . $request->position_name . '%');
        }
        if ($request->has('status') && $request->status) {

            $query = $query->where('status', decryptId($request->status));
        }
        if ($request->has('datepickersearch') && !empty($request->datepickersearch)) {
            $datepickersearch = DBdateformat($request->datepickersearch);

            $query->where(function ($query) use ($datepickersearch) {
                $query->whereDate('created_at', '>=', $datepickersearch);
            });
        }

        if ($request->has('enddatepickersearch') && !empty($request->enddatepickersearch)) {
            $enddatepickersearch = DBdateformat($request->enddatepickersearch);

            $query->where(function ($query) use ($enddatepickersearch) {
                $query->whereDate('created_at', '<=', $enddatepickersearch);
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

    public function store()
    {
        $request = request();

        $insert_array = array(
            'position_auto_id' => getsequence('PositionAutoGenId'),
            'position_name' => $request->position_name,
            'description' => $request->description,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }


    public function updates($id)
    {

        $request = request();

        $update_array = array(
            'position_name' => $request->position_name,
            'description' => $request->description,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($update_array);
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

    public function selectOne($id)
    {

        $data = $this->select(
            'master_position.*'
        )
            ->where('master_position.id', $id)
            ->first();

        return $data;
    }

    public function selectPositionIds(){
        try{
            $data = $this->select('position_auto_id')->get();
            return $data;
        }catch(Exception $ex){
            report($ex);
        }
    }

    public function UniqueCheck($position_name)
    {

        return $this->where('position_name', $position_name);
    }

    public function ExistuniqueCheck($position_name, $id)
    {

        return $this->where('position_name', $position_name)
            ->where('id', '!=', $id);
    }

    public function exportdata()
    {
        $request = request();
        $query = $this->select('master_position.*');

        $org_total =  $query;
        $org_total_counts = $org_total->count();

        if ($request->has('position_name') && $request->position_name) {
            $query = $query->where('position_name', 'LIKE', '%' . $request->position_name . '%');
        }
        if ($request->has('position_auto_id') && $request->position_auto_id) {
            $query = $query->where('position_auto_id', 'LIKE', '%' . $request->position_auto_id . '%');
        }
        if ($request->has('description') && $request->description) {
            $query = $query->where('description', 'LIKE', '%' . $request->description . '%');
        }
        if ($request->has('status') && $request->status) {

            $query = $query->where('status', decryptId($request->status));
        }
        if ($request->has('datepickersearch') && !empty($request->datepickersearch)) {
            $datepickersearch = DBdateformat($request->datepickersearch);

            $query->where(function ($query) use ($datepickersearch) {
                $query->where('created_at', '>=', $datepickersearch);
            });
        }

        if ($request->has('enddatepickersearch') && !empty($request->enddatepickersearch)) {
            $enddatepickersearch = DBdateformat($request->enddatepickersearch);

            $query->where(function ($query) use ($enddatepickersearch) {
                $query->where('created_at', '<=', $enddatepickersearch);
            });
        }
        $data_count = $query;
        $total_records = $data_count->count();

        $query->orderBy('id', 'DESC');

        return  $query->get();
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope('master_position'));
    }

    public function getPositionList(){
        return $this->where('status',1)->get();
    }
}
