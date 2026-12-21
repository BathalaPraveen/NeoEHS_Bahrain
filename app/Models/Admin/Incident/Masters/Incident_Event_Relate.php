<?php
namespace App\Models\Admin\Incident\Masters;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Incident_Event_Relate extends Model
{
    use  HasFactory;
    protected $table = MAS_EVN_RELT;
    protected $primaryKey = 'incident_event_id';
    protected $fillable = [
        'incident_event_name',
        'incident_event_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'incident_event_status' => '1',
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
        $query->orderBy('incident_event_id', 'DESC');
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
            'incident_event_name' => $request->event_name,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function updates($incident_event_id)
    {
        $request = request();
        $update_array = array(
            'incident_event_name' => $request->event_name,
            'updated_by' => Auth::id()
        );
        return $this->where('incident_event_id', $incident_event_id)->update($update_array);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'incident_event_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('incident_event_id', $id)->update($update_data);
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
                        ->orWhere('incident_event_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy('incident_event_id', 'DESC');
            return $query->get();
        } catch (\Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public function checkUnique($event_name, $edit_id = null)
    {
        $query = $this->where('incident_event_name', $event_name);
        if ($edit_id) {
            $query->where('incident_event_id', '!=', $edit_id);
        }
        return $query->exists();
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MAS_EVN_RELT));
    }
}
?>
