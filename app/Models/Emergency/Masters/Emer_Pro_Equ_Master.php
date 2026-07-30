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

            ->leftJoin(
                EMG_EQU_TYP,
                DB::raw(
                    'FIND_IN_SET(' .
                        EMG_EQU_TYP .
                        '.id,' .
                        EMG_PRO_EQU .
                        '.equipment_type_id)'
                ),
                '>',
                DB::raw('0')
            )

            ->where(EMG_TYP_DISA . '.status', 1)
            ->where(EMG_PRO_EQU . '.status', 1)

            ->select(
                EMG_TYP_DISA . '.id as dis_id',

                EMG_TYP_DISA . '.typeof_disasters',

                EMG_PRO_EQU . '.id as pro_id',

                DB::raw(
                    'GROUP_CONCAT(DISTINCT ' .
                        EMG_EQU_TYP .
                        '.equipment_type SEPARATOR ", ") as equipment_type'
                ),

                DB::raw(
                    'MAX(' .
                        EMG_PRO_EQU .
                        '.created_at) as created_at'
                )
            )

            ->groupBy(
                EMG_TYP_DISA . '.id',
                EMG_TYP_DISA . '.typeof_disasters',
                EMG_PRO_EQU . '.id'
            )

            ->orderBy(EMG_PRO_EQU . '.id', 'DESC');

        // SEARCH
        if (!empty($request->search['value'])) {

            $search = $request->search['value'];

            $query->havingRaw(
                "typeof_disasters LIKE ? 
                OR equipment_type LIKE ?",
                [
                    "%{$search}%",
                    "%{$search}%"
                ]
            );
        }

        // TOTAL COUNT
        $totalRecords = (clone $query)->get()->count();

        // PAGINATION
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

            $request = request();

            $query = DB::table(EMG_PRO_EQU)

                ->join(
                    EMG_TYP_DISA,
                    EMG_PRO_EQU . '.typeof_disasters_id',
                    '=',
                    EMG_TYP_DISA . '.id'
                )

                ->leftJoin(
                    EMG_EQU_TYP,
                    DB::raw(
                        'FIND_IN_SET(' .
                            EMG_EQU_TYP .
                            '.id,' .
                            EMG_PRO_EQU .
                            '.equipment_type_id)'
                    ),
                    '>',
                    DB::raw('0')
                )

                ->where(EMG_TYP_DISA . '.status', 1)
                ->where(EMG_PRO_EQU . '.status', 1)

                ->select(
                    EMG_TYP_DISA . '.id as dis_id',

                    EMG_TYP_DISA . '.typeof_disasters',

                    EMG_PRO_EQU . '.id as pro_id',

                    DB::raw(
                        'GROUP_CONCAT(DISTINCT ' .
                            EMG_EQU_TYP .
                            '.equipment_type SEPARATOR ", ") as equipment_type'
                    ),

                    DB::raw(
                        'MAX(' .
                            EMG_PRO_EQU .
                            '.created_at) as created_at'
                    )
                )

                ->groupBy(
                    EMG_TYP_DISA . '.id',
                    EMG_TYP_DISA . '.typeof_disasters',
                    EMG_PRO_EQU . '.id'
                );

            // SEARCH
            if (!empty($request->search)) {

                $search = $request->search;

                $query->havingRaw(
                    "typeof_disasters LIKE ? 
                    OR equipment_type LIKE ?",
                    [
                        "%{$search}%",
                        "%{$search}%"
                    ]
                );
            }

            $query->orderBy(
                EMG_PRO_EQU . '.id',
                'DESC'
            );

            return $query->get();
        } catch (Exception $e) {

            Log::error(
                'Error in exportdata method: ' .
                    $e->getMessage()
            );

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

    public function ExistuniqueCheck($typ_disaster_id, $equipment_type_id, $id)
    {
        return $this->where('typeof_disasters_id', $typ_disaster_id)
            ->where('equipment_type_id', $equipment_type_id)
            ->where('id', '!=', $id)
            ->where('status', 1)
            ->get();
    }
    public function getEqumentsDisasterBased($disasterId)
    {
        $equipment = DB::table(EMG_PRO_EQU . ' as pe')
            ->leftJoin(EMG_EQU_TYP . ' as et', function ($join) {
                $join->whereRaw("FIND_IN_SET(et.id, pe.equipment_type_id)");
            })
            ->where('pe.typeof_disasters_id', $disasterId)
            ->where('pe.status', '1')
            ->select(
                'et.id',
                'et.equipment_type'
            )
            ->distinct()
            ->get();

        return $equipment;
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(EMG_PRO_EQU));
    }
}
