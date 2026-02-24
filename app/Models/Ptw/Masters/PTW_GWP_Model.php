<?php

namespace App\Models\Ptw\Masters;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;

class PTW_GWP_Model extends Model
{
    use HasFactory;


    protected $table = PTW_GTP;


    protected $fillable = [
        'precaution',
        'required_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'trash' => 'NO'
    ];

  
    public function list()
    {
        $request = request();

        $query = $this->select('*');

        $total_records = $query->count();

        $query->orderBy('id', 'DESC');

        if ($request->length != -1) {
            $query->offset($request->start)
                  ->limit($request->length);
        }

        return [
            'data' => $query->get(),
            'total_records' => $total_records,
            'filter_records' => $total_records,
        ];
    }


    public function store($data)
    {

        return $this->create($data);
    }

       public function updates($id, $data)
    {
        $data['updated_at'] = now();
        return $this->where('id', $id)->update($data);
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
                        ->orWhere('precaution', 'LIKE', '%' . $search . '%')
                        ->orWhereRaw("DATE_FORMAT(created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"]);
                });
            }
            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (\Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }

    
    public function deleterecord($id)
    {
        return $this->where('id', $id)->update([
            'trash' => 'YES',
            'updated_at' => now()
        ]);
    }

  
    public function checkUnique($precaution, $id = null)
    {
        $query = $this->where('precaution', $precaution);

        if ($id) {
            $query->where('id', '!=', $id);
        }

        return $query->exists();
    }

  
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_GTP));
    }
}
