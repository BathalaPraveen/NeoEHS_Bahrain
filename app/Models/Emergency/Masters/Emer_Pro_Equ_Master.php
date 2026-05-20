<?php
namespace App\Models\Emergency\Masters;
use App\Scopes\TrashScope;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Emer_Pro_Equ_Master extends Model
{
    use  HasFactory;
    protected $table = EMG_PRO_EQU;
    protected $primaryKey = 'id';
    protected $fillable = [
        'typeof_disasters_id',
        'equipment_type_id',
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

        $query = DB::table(EMG_PRO_EQU)
            ->join(
                EMG_TYP_DISA,
                EMG_PRO_EQU . '.typeof_disasters_id',
                '=',
                EMG_TYP_DISA . '.id'
            )
            ->join(
                EMG_EQU_TYP,
                EMG_PRO_EQU . '.equipment_type_id',
                '=',
                EMG_EQU_TYP . '.id'
            )
            ->where(EMG_EQU_TYP . '.status', 1)
            ->where(EMG_TYP_DISA . '.status', 1)
            ->where(EMG_PRO_EQU . '.status', 1)
            ->select(
                EMG_TYP_DISA . '.id as dis_id',
                EMG_TYP_DISA . '.typeof_disasters',
                EMG_EQU_TYP . '.id as equ_id',
                EMG_PRO_EQU . '.id as pro_id',
                EMG_EQU_TYP . '.equipment_type',
                DB::raw('MAX(' . EMG_PRO_EQU . '.created_at) as created_at')
            )
            ->groupBy(
                EMG_TYP_DISA . '.id',
                EMG_TYP_DISA . '.typeof_disasters',
                EMG_EQU_TYP . '.id',
                EMG_PRO_EQU . '.id',
                EMG_EQU_TYP . '.equipment_type'
            )
            ->orderBy(EMG_EQU_TYP . '.id', 'DESC');

        // Total count before pagination
        $totalRecords = (clone $query)->get()->count();

        // Pagination
        if ($request->length != -1) {
            $query->offset($request->start)
                ->limit($request->length);
        }

        $data = $query->get();

        return [
            'data' => $data,
            'total_records' => $totalRecords,
            'filter_records' => $totalRecords,
        ];
    }
    public function store()
    {
        $request = request();
        $insert_array = array(
            'equipment_type_id' => decryptId($request->equipment_type_id),
            'typeof_disasters_id' => decryptId($request->typ_disaster_id),
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }
    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'equipment_type_id' => decryptId($request->edit_equipment_type_id),
            'typeof_disasters_id' => decryptId($request->edit_typ_disaster_id),
            'updated_by' => Auth::id()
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
            $query = DB::table(EMG_PRO_EQU)
            ->join(
                EMG_TYP_DISA,
                EMG_PRO_EQU . '.typeof_disasters_id',
                '=',
                EMG_TYP_DISA . '.id'
            )
            ->join(
                EMG_EQU_TYP,
                EMG_PRO_EQU . '.equipment_type_id',
                '=',
                EMG_EQU_TYP . '.id'
            )
            ->where(EMG_EQU_TYP . '.status', 1)
            ->where(EMG_TYP_DISA . '.status', 1)
            ->where(EMG_PRO_EQU . '.status', 1)
            ->select(
                EMG_TYP_DISA . '.id as dis_id',
                EMG_TYP_DISA . '.typeof_disasters',
                EMG_EQU_TYP . '.id as equ_id',
                EMG_PRO_EQU . '.id as pro_id',
                EMG_EQU_TYP . '.equipment_type',
                DB::raw('MAX(' . EMG_PRO_EQU . '.created_at) as created_at')
            )
            ->groupBy(
                EMG_TYP_DISA . '.id',
                EMG_TYP_DISA . '.typeof_disasters',
                EMG_EQU_TYP . '.id',
                EMG_PRO_EQU . '.id',
                EMG_EQU_TYP . '.equipment_type'
            )->orderBy(EMG_PRO_EQU . '.id', 'DESC');

            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public function UniqueCheck($typ_disaster_id, $equipment_type_id)
    {
        return $this->where('typeof_disasters_id', $typ_disaster_id)
            ->where('equipment_type_id', $equipment_type_id)
            ->where('status', 1)
            ->get();
    }

    public function ExistuniqueCheck($typ_disaster_id,$equipment_type_id,$id)
    {
        return $this->where('typeof_disasters_id', $typ_disaster_id)
            ->where('equipment_type_id', $equipment_type_id)
            ->where('id', '!=', $id)
            ->where('status', 1)
            ->get();
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(EMG_PRO_EQU));
    }
}
