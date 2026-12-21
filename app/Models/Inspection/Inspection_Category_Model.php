<?php

namespace App\Models\Inspection;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Exception;
class Inspection_Category_Model extends Model
{
    use HasFactory;
    protected $table = INS_CAT;

    protected $fillable = [
        'id',
        'category',
        'file_name',
        'file_ext',
        'file_path',
        'category_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'category_status' => '1',
        'trash' => 'NO'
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

    public function store($data)
    {
        return $this->create($data);
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'category_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

    public function updates($insp_id, $data)
    {
        return $this->where('id', $insp_id)->update($data);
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
    public function checkUnique($category, $category_id = null)
    {
        $query = $this->where('category', $category);
        if ($category_id) {
            $query->where('id', '!=', $category_id);
        }
        return $query->exists();
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(INS_CAT));
    }
}
