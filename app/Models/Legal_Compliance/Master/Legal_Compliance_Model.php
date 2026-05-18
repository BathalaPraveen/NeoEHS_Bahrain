<?php

namespace App\Models\Legal_Compliance\Master;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Legal_Compliance_Model extends Model
{
    use  HasFactory;
    protected $table = LEG_TYP_MAS;
    protected $primaryKey = 'haz_type_auto_id ';
    protected $fillable = [
        'haz_type_auto_id',
        'haz_type_name',
        'haz_type_status',
        'trash',
        'created_on',
        'updated_on'
    ];
    protected $attributes = [
        'haz_type_status' => '1',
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
        $query->orderBy('haz_type_auto_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        );
        return $datas;
        // dd($datas);
    }
    public function store()
    {
        $request = request();
        $insert_array = array(
            'haz_type_name' => $request->type_com,
            // 'hse_cat_desc' => $request->hse_cat_desc,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }
    public function updates($id)
    {
        $request = request();
        // dd($request);
        $update_array = array(
            'haz_type_name' => $request->edit_type_com,
        );
        return $this->where('haz_type_auto_id', $id)->update($update_array);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'haz_type_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('haz_type_auto_id', $id)->update($update_data);
    }
    public function exportdata()
    {
        // \DB::enableQueryLog();

        try {
            $request = request();
            $search = '';
            $query = $this->select('*');
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query

                        ->orWhere('haz_type_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy('haz_type_auto_id', 'DESC');

            $data = $query->get();
            return $data;
        } catch (\Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public function UniqueCheck($data)
    {
        return $this->where('haz_type_name',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('haz_type_name',  $data)
            ->where('haz_type_auto_id', '!=', $id)
            ->get();
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(LEG_TYP_MAS));
    }
}
