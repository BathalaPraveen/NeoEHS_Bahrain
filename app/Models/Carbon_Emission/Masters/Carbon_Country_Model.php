<?php
namespace App\Models\Carbon_Emission\Masters;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;
class Carbon_Country_Model extends Model
{
    use  HasFactory;
    protected $table = CAR_CONTR_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'country',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();
        $query = $this->select('*')
        ->where('status', 1);
        $org_total =  $query;
        $org_total_counts = $org_total->count();
        $data_count = $query;
        $total_records = $data_count->count();
        $query->orderBy('id', 'DESC');
        if (isset($request->length) && $request->length != -1) {
            $query->offset($request->start ?? 0)->limit($request->length);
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
            'country' => $request->country,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }
    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'country' => $request->edit_country,
        );
        return $this->where('id', $id)->update($update_array);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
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
                        ->orWhere('country', 'LIKE', '%' . $search . '%')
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
     public function UniqueCheck($data)
    {
        return $this->where('country',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('country',  $data)
            ->where('id', '!=', $id)
            ->get();
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CAR_CONTR_MAS));
    }
}
