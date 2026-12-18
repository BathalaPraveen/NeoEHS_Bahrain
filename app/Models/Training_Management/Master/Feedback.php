<?php

namespace App\Models\Training_Management\Master;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Feedback extends Model
{
    use  HasFactory;
    protected $table = TRNG_QUES_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'question',
        'question_status',
        'created_by',
        'updated_by',
        'trash'
    ];


    protected $attributes = [
        'question_status' => '1',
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
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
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
            'question' => $request->fed,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'question' => $request->fed,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($update_array);
    }

    
    public function UniqueCheck($data)
    {
        return $this->where('question',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('question',  $data)
            ->where('id', '!=', $id)
            ->get();
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'question_status' => '0',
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
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere('question', 'LIKE', '%' . $search . '%')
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
        static::addGlobalScope(new TrashScope(TRNG_QUES_MAS));
    }
}
