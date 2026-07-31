<?php

namespace App\Models\Emergency\Masters;

use App\Scopes\TrashScope;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Emer_Contact_Master extends Model
{
    use  HasFactory;
    protected $table = EMG_CONT;
    protected $primaryKey = 'id';
    protected $fillable = [
        'emp_name',
        'contact_no',
        'disaster_type',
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

        $query = DB::table(EMG_CONT)

            ->join(
                EMG_TYP_DISA,
                EMG_CONT . '.disaster_type',
                '=',
                EMG_TYP_DISA . '.id'
            )

            ->where(EMG_CONT . '.status', 1)
            ->where(EMG_TYP_DISA . '.status', 1)

            ->select(
                EMG_CONT . '.*',
                EMG_TYP_DISA . '.typeof_disasters'
            )

            ->orderBy(EMG_CONT . '.id', 'DESC');

        // SEARCH
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($q) use ($search) {
                $q->where(
                    EMG_TYP_DISA . '.typeof_disasters',
                    'LIKE',
                    "%{$search}%"
                )
                    ->orWhere(
                        EMG_CONT . '.emp_name',
                        'LIKE',
                        "%{$search}%"
                    )
                    ->orWhere(
                        EMG_CONT . '.contact_no',
                        'LIKE',
                        "%{$search}%"
                    )
                    ->orWhereDate(
                        EMG_CONT . '.created_at',
                        $search
                    );
            });
        }

        // TOTAL COUNT
        $totalRecords = (clone $query)->count();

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

            $query = DB::table(EMG_CONT)

                ->join(
                    EMG_TYP_DISA,
                    EMG_CONT . '.disaster_type',
                    '=',
                    EMG_TYP_DISA . '.id'
                )

                ->where(EMG_CONT . '.status', 1)
                ->where(EMG_TYP_DISA . '.status', 1)

                ->select(
                    EMG_CONT . '.*',
                    EMG_TYP_DISA . '.typeof_disasters'
                );

            // SEARCH
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(
                        EMG_TYP_DISA . '.typeof_disasters',
                        'LIKE',
                        "%{$search}%"
                    )
                        ->orWhere(
                            EMG_CONT . '.emp_name',
                            'LIKE',
                            "%{$search}%"
                        )
                        ->orWhere(
                            EMG_CONT . '.contact_no',
                            'LIKE',
                            "%{$search}%"
                        )
                        ->orWhereDate(
                            EMG_CONT . '.created_at',
                            $search
                        );
                });
            }

            $query->orderBy(
                EMG_CONT . '.id',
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

    public function getcontacts($disasterId)
    {
        $contacts = $this->where('disaster_type', $disasterId)
            ->where('status', '1')
            ->get();

        return $contacts;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(EMG_CONT));
    }
}
