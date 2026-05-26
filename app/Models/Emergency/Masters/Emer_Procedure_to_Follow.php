<?php
namespace App\Models\Emergency\Masters;
use App\Scopes\TrashScope;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Emer_Procedure_to_Follow extends Model
{
    use  HasFactory;
    protected $table = EMG_PRO_FOL;
    protected $primaryKey = 'id';
    protected $fillable = [
        'disaster_type',
        'procedures',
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
        $query = DB::table(EMG_PRO_FOL)
            ->leftJoin(EMG_TYP_DISA, EMG_PRO_FOL . '.disaster_type', '=', EMG_TYP_DISA . '.id')
            ->where(EMG_PRO_FOL . '.status', '=', '1')
            ->select(
                DB::raw("CASE WHEN " . EMG_TYP_DISA . ".status = '0' THEN NULL ELSE " . EMG_TYP_DISA . ".typeof_disasters END AS typeof_disasters"),
                DB::raw("GROUP_CONCAT(" . EMG_PRO_FOL . ".procedures ORDER BY " . EMG_PRO_FOL . ".id SEPARATOR ', ') as procedures"),
                DB::raw("MAX(" . EMG_PRO_FOL . ".created_at) as created_at"),
                DB::raw(EMG_TYP_DISA . ".id as id")
            )
            ->groupBy(EMG_TYP_DISA . '.typeof_disasters', EMG_TYP_DISA . '.id', EMG_TYP_DISA . '.status')
            ->orderBy(EMG_TYP_DISA . '.id', 'DESC');

        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        $org_total_counts = $data->count();
        $total_records = $data->count();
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
        $disaster_type = decryptId($request->disaster_type);
        foreach ($request->procedures as $steps) {
            $insert_array = [
                'disaster_type'   => $disaster_type,
                'procedures' => $steps,
                'created_by'  => Auth::id(),
            ];
            $this->create($insert_array);
        }
    }
    public function updates()
    {
        $request = request();
        $disaster_type = decryptId($request->disaster_type);
        $procedures = $request->procedures;
        $ids = $request->procedures_id;
        foreach ($procedures as $key => $steps) {
            $step_id = $ids[$key] ?? null;
            if (!empty($step_id)) {
                $data = [
                    'disaster_type' => $disaster_type,
                    'procedures' => $steps,
                    'updated_by' => Auth::id(),
                ];
                $this->where('id', $step_id)->update($data);

            } else {
                $insert_array = [
                    'disaster_type' => $disaster_type,
                    'procedures' => $steps,
                    'created_by' => Auth::id(),
                ];
                $this->create($insert_array);
            }
        }
        return response()->json([
            'status' => 'success'
        ]);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('disaster_type', $id)->update($update_data);
    }
    public function exportdata()
    {
        try {
            $request = request();
            $search = '';
            $query = DB::table(EMG_PRO_FOL)
                ->leftJoin(EMG_TYP_DISA, EMG_PRO_FOL . '.disaster_type', '=', EMG_TYP_DISA . '.id')
                ->where(EMG_PRO_FOL . '.status', '=', '1')
                ->select(
                    DB::raw("CASE WHEN " . EMG_TYP_DISA . ".status = '0' THEN NULL ELSE " . EMG_TYP_DISA . ".typeof_disasters END AS typeof_disasters"),
                    DB::raw("GROUP_CONCAT(" . EMG_PRO_FOL . ".procedures ORDER BY " . EMG_PRO_FOL . ".id SEPARATOR ', ') as procedures"),
                    DB::raw("MAX(" . EMG_PRO_FOL . ".created_at) as created_at"),
                    DB::raw(EMG_TYP_DISA . ".id as id")
                )
                ->groupBy(EMG_TYP_DISA . '.typeof_disasters', EMG_TYP_DISA . '.id', EMG_TYP_DISA . '.status');

            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere(EMG_TYP_DISA . '.typeof_disasters', 'LIKE', '%' . $search . '%')
                        ->orWhere(EMG_PRO_FOL . '.procedures', 'LIKE', '%' . $search . '%')
                        ->orWhere(EMG_PRO_FOL . '.created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }

    public function getprocedures($disasterId)
    {
        $procedures = $this->where('disaster_type', $disasterId)
            ->where('status', '1')
            ->get();
        
        return $procedures;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(EMG_PRO_FOL));
    }
}
