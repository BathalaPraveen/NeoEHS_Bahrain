<?php
namespace App\Models\Admin\Incident\Masters;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Incident_Event_Type extends Model
{
use  HasFactory;
    protected $table = MAS_EVN_TYP;
    protected $primaryKey = 'event_type_id';
    protected $fillable = [
        'event_type_name',
        'event_type_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'event_type_status' => '1',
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
        $query->orderBy('event_type_id', 'DESC');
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
            'event_type_name' => $request->event_type,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }
    public function updates($audt_id)
    {
        $request = request();
        $update_array = array(
            'event_type_name' => $request->event_type,
            'updated_by' => Auth::id()
        );
        return $this->where('event_type_id', $audt_id)->update($update_array);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'event_type_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('event_type_id', $id)->update($update_data);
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
                        ->orWhere('event_type_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy('event_type_id', 'DESC');
            return $query->get();
        } catch (\Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public function checkUnique($event_type, $event_type_id = null)
    {
        $query = $this->where('event_type_name', $event_type);
        if ($event_type_id) {
            $query->where('event_type_id', '!=', $event_type_id);
        }
        return $query->exists();
    }
   protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MAS_EVN_TYP));
    }
}
?>
