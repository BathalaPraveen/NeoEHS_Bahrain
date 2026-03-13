<?php

namespace App\Models\Training_Management\Master;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class InductionDesignation extends Model
{
    use  HasFactory;
    protected $table = TRNG_EMP_DESIG_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'designation',
        'designation_status',
        'trash',
        'created_by',
        'updated_by',
    ];

    protected $attributes = [
        'designation_status' => '1',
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
            'designation' => $request->des,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'designation' => $request->des,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($update_array);
    }


    public function deleterecord($id)
    {
        $update_data = array(
            'designation_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
       public function UniqueCheck($data)
    {
        return $this->where('designation',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('designation',  $data)
            ->where('id', '!=', $id)
            ->get();
    }
    public function exportdata()
    {
        try {
            $request = request();
            $search = '';
            $query = $this->select('*');
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere('designation', 'LIKE', '%' . $search . '%')
                        ->orWhere('created_at', 'LIKE', '%' . $search . '%');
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
        static::addGlobalScope(new TrashScope(TRNG_EMP_DESIG_MAS));
    }
}
