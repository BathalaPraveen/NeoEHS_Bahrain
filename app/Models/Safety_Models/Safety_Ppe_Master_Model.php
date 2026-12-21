<?php

namespace App\Models\Safety_Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;
class Safety_Ppe_Master_Model extends Model
{
    use  HasFactory;
    protected $table = PPE_CAT;
    protected $primaryKey = 'id';
    protected $fillable = [
        'category',
        'category_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'category_status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();
        $query = $this->select('*')
        ->where('category_status', 1);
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
            'category' => $request->category,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }
    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'category' => $request->edit_category,
        );
        return $this->where('id', $id)->update($update_array);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'category_status' => '0',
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
                        ->orWhere('category', 'LIKE', '%' . $search . '%')
                        ->orWhere('created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public function getcatdata($cat_id)
    {
        $catIds = is_array($cat_id) ? $cat_id : [$cat_id];
        return $this->whereIn('id', $catIds)
                ->pluck('category')
                ->unique()
                ->implode(',');
    }


    public function UniqueCheck($data)
    {
        return $this->where('category',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('category',  $data)
            ->where('id', '!=', $id)
            ->get();
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PPE_CAT));
    }
}
