<?php
namespace App\Models\Audit;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Audit_type_model extends Model
{
    use  HasFactory;
    protected $table = MAS_AUD_TYP;
    protected $primaryKey = 'audit_id';
    protected $fillable = [
        'audit_type',
        'audit_type_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'audit_type_status' => '1',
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
        $query->orderBy('audit_id', 'DESC');
        if ($request->filled('length') && (int) $request->length !== -1) {
            $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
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
            'audit_type' => $request->audit_type,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }
    public function updates($audt_id)
    {
        $request = request();
        $update_array = array(
            'audit_type' => $request->audit_type,
            'updated_by' => Auth::id()
        );
        return $this->where('audit_id', $audt_id)->update($update_array);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'audit_type_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('audit_id', $id)->update($update_data);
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
                        ->orWhere('audit_type', 'LIKE', '%' . $search . '%')
                        ->orWhere('created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy('audit_id', 'DESC');
            return $query->get();
        } catch (\Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
      public function UniqueCheck($data)
    {
        return $this->where('audit_type',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('audit_type',  $data)
            ->where('audit_id', '!=', $id)
            ->get();
    }
   protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MAS_AUD_TYP));
    }
}
