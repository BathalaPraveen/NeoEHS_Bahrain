<?php

namespace App\Models\Training_Management\Master;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class PPE extends Model
{
    use  HasFactory;
    protected $table = TRNG_PPE_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'ppe',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    protected $attributes = [
        'ppe_status' => '1',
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
        $query->orderBy('id', 'DESC');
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
    }
    public function store()
    {
        $request = request();
        $insert_array = array(
            'ppe' => $request->ppe,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'ppe' => $request->ppe,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($update_array);
    }

       public function UniqueCheck($data)
    {
        return $this->where('ppe',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('ppe',  $data)
            ->where('id', '!=', $id)
            ->get();
    }
   

    public function deleterecord($id)
    {
        $update_data = array(
            'ppe_status' => '0',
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
                 $dbDate = DBdateformat($search);
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere('ppe', 'LIKE', '%' . $search . '%');
                         if (!empty($dbDate)) {
                        $query->orWhereDate('created_at', $dbDate);
                    }
                });
            }
            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (\Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(TRNG_PPE_MAS));
    }
}
