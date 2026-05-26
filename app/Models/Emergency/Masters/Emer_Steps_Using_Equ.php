<?php

namespace App\Models\Emergency\Masters;

use App\Scopes\TrashScope;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Emer_Steps_Using_Equ extends Model
{
    use  HasFactory;
    protected $table = EMG_USE_EQU;
    protected $primaryKey = 'id';
    protected $fillable = [
        'equipment_type',
        'equipment_steps',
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
        $query = DB::table(EMG_USE_EQU)
            ->leftJoin(EMG_EQU_TYP, EMG_USE_EQU . '.equipment_type', '=', EMG_EQU_TYP . '.id')
            ->where(EMG_USE_EQU . '.status', '=', '1')
            ->select(
                DB::raw("CASE WHEN " . EMG_EQU_TYP . ".status = '0' THEN NULL ELSE " . EMG_EQU_TYP . ".equipment_type END AS equipment_type"),
                DB::raw("GROUP_CONCAT(" . EMG_USE_EQU . ".equipment_steps ORDER BY " . EMG_USE_EQU . ".id SEPARATOR ', ') as equipment_steps"),
                DB::raw("MAX(" . EMG_USE_EQU . ".created_at) as created_at"),
                DB::raw(EMG_EQU_TYP . ".id as id")
            )
            ->groupBy(EMG_EQU_TYP . '.equipment_type', EMG_EQU_TYP . '.id', EMG_EQU_TYP . '.status')
            ->orderBy(EMG_EQU_TYP . '.id', 'DESC');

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
        $equipment_type = decryptId($request->equipment_type);
        foreach ($request->equipment_steps as $steps) {
            $insert_array = [
                'equipment_type'   => $equipment_type,
                'equipment_steps' => $steps,
                'created_by'  => Auth::id(),
            ];
            $this->create($insert_array);
        }
    }
    public function updates()
    {
        $request = request();
        $equipment_type = decryptId($request->equipment_type);
        $equipment_steps = $request->equipment_steps;
        $ids = $request->equipment_steps_id;
        foreach ($equipment_steps as $key => $steps) {
            $step_id = $ids[$key] ?? null;
            if (!empty($step_id)) {
                $data = [
                    'equipment_type' => $equipment_type,
                    'equipment_steps' => $steps,
                    'updated_by' => Auth::id(),
                ];
                $this->where('id', $step_id)->update($data);
            } else {
                $insert_array = [
                    'equipment_type' => $equipment_type,
                    'equipment_steps' => $steps,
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
        return $this->where('equipment_type', $id)->update($update_data);
    }
    public function exportdata()
    {
        try {
            $request = request();
            $search = '';
            $query = DB::table(EMG_USE_EQU)
                ->leftJoin(EMG_EQU_TYP, EMG_USE_EQU . '.equipment_type', '=', EMG_EQU_TYP . '.id')
                ->where(EMG_USE_EQU . '.status', '=', '1')
                ->select(
                    DB::raw("CASE WHEN " . EMG_EQU_TYP . ".status = '0' THEN NULL ELSE " . EMG_EQU_TYP . ".equipment_type END AS equipment_type"),
                    DB::raw("GROUP_CONCAT(" . EMG_USE_EQU . ".equipment_steps ORDER BY " . EMG_USE_EQU . ".id SEPARATOR ', ') as equipment_steps"),
                    DB::raw("MAX(" . EMG_USE_EQU . ".created_at) as created_at"),
                    DB::raw(EMG_EQU_TYP . ".id as id")
                )
                ->groupBy(EMG_EQU_TYP . '.equipment_type', EMG_EQU_TYP . '.id', EMG_EQU_TYP . '.status');

            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere(EMG_EQU_TYP . '.equipment_type', 'LIKE', '%' . $search . '%')
                        ->orWhere(EMG_USE_EQU . '.equipment_steps', 'LIKE', '%' . $search . '%')
                        ->orWhere(EMG_USE_EQU . '.created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }

    public function getEqumentsUsages($equipmentIds)
    {
        $equipmentUsage =  DB::table(EMG_USE_EQU . ' as eu')
            ->leftJoin(EMG_EQU_TYP . ' as et', 'et.id', '=', 'eu.equipment_type')
            ->whereIn('eu.equipment_type', $equipmentIds)
            ->where('eu.status', '1')
            ->select(
                'et.id as equipment_id',
                'et.equipment_type',
                'eu.equipment_steps'
            )
            ->get()
            ->groupBy('equipment_id');

        return $equipmentUsage;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(EMG_USE_EQU));
    }
}
