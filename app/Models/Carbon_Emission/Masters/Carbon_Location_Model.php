<?php

namespace App\Models\Carbon_Emission\Masters;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;

class Carbon_Location_Model extends Model
{
    use  HasFactory;
    protected $table = CAR_LOC_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_country_id',
        'location',
        'trash',
        'status',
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
        $query = DB::table(CAR_LOC_MAS)
            ->leftJoin(CAR_CONTR_MAS, CAR_LOC_MAS.'.fk_country_id', '=', CAR_CONTR_MAS.'.id')
            ->where(CAR_LOC_MAS.'.status', '1')
            ->select(
                CAR_LOC_MAS.'.location as location',

                DB::raw("
                    CASE
                        WHEN ".CAR_CONTR_MAS.".status = '1'
                        THEN ".CAR_CONTR_MAS.".country
                        ELSE ''
                    END as country
                "),

                CAR_LOC_MAS.'.created_at',
                CAR_LOC_MAS.'.id'
            )
            ->orderBy(CAR_LOC_MAS.'.id', 'DESC');

        $total_records = $query->count();

        if (isset($request->length) && $request->length != -1) {
            $query->offset($request->start ?? 0)->limit($request->length);
        }

        $data = $query->get();

        return [
            'data' => $data,
            'total_records' => $total_records,
            'filter_records' => $total_records
        ];
    }
    public function store()
    {
        $request = request();
        $country = decryptId($request->country);
        $location = $request->location;
        $insert_array = [
            'fk_country_id'   => $country,
            'location' => $location,
            'created_by'  => Auth::id(),
        ];
        $this->create($insert_array);
    }
    public function updates()
    {
        $request = request();
        $country = decryptId($request->country);
        $location = $request->location;
        $location_id = $request->location_id;
        if (!empty($location_id)) {
            $data = [
                'fk_country_id'=>$country,
                'location' => $location,
                'updated_by'  => Auth::id(),
            ];
            $this->where('id', $location_id)->update($data);
        }
        return response()->json(['status' => 'success']);
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function deletee($id)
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
            $query = DB::table(CAR_LOC_MAS)
            ->leftJoin(CAR_CONTR_MAS, CAR_LOC_MAS.'.fk_country_id', '=', CAR_CONTR_MAS.'.id')
            ->where(CAR_LOC_MAS.'.status', '1')
            ->select(
                CAR_LOC_MAS.'.location as location',

                DB::raw("
                    CASE
                        WHEN ".CAR_CONTR_MAS.".status = '1'
                        THEN ".CAR_CONTR_MAS.".country
                        ELSE ''
                    END as country
                "),

                CAR_LOC_MAS.'.created_at',
                CAR_LOC_MAS.'.id'
            )
            ->orderBy(CAR_LOC_MAS.'.id', 'DESC');
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere(CAR_CONTR_MAS . '.country', 'LIKE', '%' . $search . '%')
                        ->orWhere(CAR_LOC_MAS . '.location', 'LIKE', '%' . $search . '%')
                        ->orWhere(CAR_LOC_MAS . '.created_at', 'LIKE', '%' . $search . '%');
                });
            }
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public function getsubcatdata($subcat_id)
    {
        $subcatid = is_array($subcat_id) ? $subcat_id : [$subcat_id];
        return $this->whereIn('id', $subcatid)
                ->pluck('subcategory')
                ->unique()
                ->implode(', ');
    }
    public function ajaxList($country_id = '', $locationId ='')
    {
        $query = $this->select('id', 'location')
                    ->where('status', '1');

        if (!empty($country_id)) {
            $query->where('fk_country_id', decryptId($country_id));
        }

        if (!empty($country_id) && !empty($locationId)) {
            $query->orWhere(function ($q) use ($locationId, $country_id) {
                $q->where('fk_country_id', decryptId($country_id))
                ->where('id', $locationId);
            });
        }

        $datas = $query->get();
        $list = [];
        foreach ($datas as $data) {
            $list[] = [
                'id' => $data->id,
                'name' => $data->location
            ];
        }

        return $list;
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CAR_LOC_MAS));
    }
}
