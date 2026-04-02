<?php

namespace App\Models\Carbon_Emission;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;

class Carbon_Usage_Model extends Model
{
    use  HasFactory;
    protected $table = CAR_USA_MAIN;
    protected $primaryKey = 'id';
    protected $fillable = [
        'category_id',
        'subcategory_id',
        'subcategorydata_id',
        'country_id',
        'state_id',
        'particular',
        'month',
        'uom',
        'ef_value',
        'mt_value',
        'gj_value',
        'usd_value',
        'db_value',
        'activity_value',
        'description',
        'usage_number',
        'overall_result',
        'co2_result',
        'ch4_result',
        'n2o_result',
        'reported',
        'ch_ef_value',
        'n_ef_value',
        'date',
        'from_date',
        'to_date',
        'created_by',
        'updated_by',
        'status',
        'trash'
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
   public function list()
    {
        $request = request();
        $search = '';
        $query = $this->select(
            CAR_USA_MAIN . '.*',
            DB::raw("CASE WHEN " . CAR_CAT_MAS . ".status = '0' THEN NULL ELSE " . CAR_CAT_MAS . ".category END AS category"),
            DB::raw("CASE WHEN " . CAR_SUBCAT_MAS . ".subcategory_status = '0' THEN NULL ELSE " . CAR_SUBCAT_MAS . ".subcategory END AS subcategory"),
            DB::raw("CASE WHEN " . CAR_SUBDATA_MAS . ".subcategorydata_status = '0' THEN NULL ELSE " . CAR_SUBDATA_MAS . ".subcategorydata END AS subcategorydata"),
            DB::raw("CASE WHEN " . CAR_CONTR_MAS . ".status = '0' THEN NULL ELSE " . CAR_CONTR_MAS . ".country END AS country"),
            DB::raw("CASE WHEN " . CAR_LOC_MAS . ".status = '0' THEN NULL ELSE " . CAR_LOC_MAS . ".location END AS location"),
            DB::raw("CASE WHEN " . CAR_PAT_MAS . ".status = '0' THEN NULL ELSE " . CAR_PAT_MAS . ".particular END AS particular"),
        );
        $query = $query->leftJoin(CAR_CAT_MAS, CAR_USA_MAIN . '.category_id', '=', CAR_CAT_MAS . '.id');
        $query = $query->leftJoin(CAR_SUBCAT_MAS, CAR_USA_MAIN . '.subcategory_id', '=', CAR_SUBCAT_MAS . '.id');
        $query = $query->leftJoin(CAR_SUBDATA_MAS, CAR_USA_MAIN . '.subcategorydata_id', '=', CAR_SUBDATA_MAS . '.id');
        $query = $query->leftJoin(CAR_CONTR_MAS, CAR_USA_MAIN . '.country_id', '=', CAR_CONTR_MAS . '.id');
        $query = $query->leftJoin(CAR_LOC_MAS, CAR_USA_MAIN . '.state_id', '=', CAR_LOC_MAS . '.id');
        $query = $query->leftJoin(CAR_PAT_MAS, CAR_USA_MAIN . '.particular', '=', CAR_PAT_MAS . '.id');
        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                // $query->orWhere(CAR_LCA_PRO_MAS . '.product', 'LIKE', '%' . $search . '%')
                //     ->orWhere(CAR_LCA_UOM_MAS . '.uom', 'LIKE', '%' . $search . '%')
                //     ->orWhere(CAR_LCA_REP . '.footprint', 'LIKE', '%' . $search . '%')
                //    ->orWhere(CAR_LCA_REP . '.year', (int) filter_var($search, FILTER_SANITIZE_NUMBER_INT));
            });
            $query->orWhereDate(CAR_USA_MAIN . '.created_at', DBdatetimeformat($search));
        }
        $org_total_counts = $query->count();
        $query->orderBy(CAR_USA_MAIN . '.id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }

    public function store()
    {
        $request = request();

        $monthYear = $request->monthPicker;
        $date = Carbon::createFromFormat('F Y', $monthYear);
        // Format both dates
        $from_date = $date->copy()->startOfMonth()->format('d-m-Y');
        $to_date = $date->copy()->endOfMonth()->format('d-m-Y');
        $from_to = $from_date . ' to ' . $to_date;
        $insert_array = [
            'date'   => DBdatetimeformat($request->reported_date),
            'reported' => $request->reported_id,
            'reported' => $request->reported_id,
            'category_id' => $request->category,
            'subcategory_id' => $request->subcategory,
            'subcategorydata_id' => $request->subcategorydata,
            'country_id' => decryptId($request->country),
            'state_id' => decryptId($request->carbon_location),
            'particular' => $request->carbon_particular,
            'uom' => $request->uom,
            'mt_value' => $request->mt_value,
            'gj_value' => $request->gj_value,
            'usd_value' => $request->usd_value,
            'ef_value' => $request->ef_value,
            'ch_ef_value' => $request->ch_ef_value,
            'n_ef_value' => $request->n_ef_value,
            'db_value' => $request->db_value,
            'activity_value' => $request->activity_value,
            'description' => $request->description,
            'usage_number' => $request->usage_qty,
            'co2_result' => $request->co2_result,
            'ch4_result' => $request->ch4_result,
            'n2o_result' => $request->n2o_result,
            'overall_result' => $request->total_emission,
            'month' => $request->monthPicker,
            'from_date' => $from_to,
            'created_by'  => Auth::id(),
        ];
        $this->create($insert_array);
    }
    // public function updates()
    // {
    //     $request = request();
    //     $country = decryptId($request->country);
    //     $location = decryptId($request->carbon_location);
    //     $production_id = $request->production_id;
    //     if (!empty($production_id)) {
    //         $insert_array = [
    //             'country_id'   => $country,
    //             'location_id' => $location,
    //             'year' => $request->year,
    //             'total_production' => $request->production,
    //             'created_by'  => Auth::id(),
    //         ];
    //         $this->where('id', $production_id)->update($insert_array);
    //     }
    //     return response()->json(['status' => 'success']);
    // }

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
            $query = DB::table(CAR_PRO_MAS)
                ->leftJoin(CAR_CONTR_MAS, CAR_PRO_MAS.'.country_id', '=', CAR_CONTR_MAS.'.id')
                ->leftJoin(CAR_LOC_MAS, CAR_PRO_MAS.'.location_id', '=', CAR_LOC_MAS.'.id')
                ->where(CAR_PRO_MAS.'.status', '1')
                ->select(
                    CAR_PRO_MAS.'.year as year',
                    CAR_PRO_MAS.'.total_production as production',

                    DB::raw("
                        CASE
                            WHEN ".CAR_CONTR_MAS.".status = '1'
                            THEN ".CAR_CONTR_MAS.".country
                            ELSE ''
                        END as country
                    "),

                    DB::raw("
                        CASE
                            WHEN ".CAR_LOC_MAS.".status = '1'
                            THEN ".CAR_LOC_MAS.".location
                            ELSE ''
                        END as location
                    "),

                    CAR_PRO_MAS.'.created_at',
                    CAR_PRO_MAS.'.id'
                )
                ->orderBy(CAR_PRO_MAS.'.id', 'DESC');
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere(CAR_CONTR_MAS . '.country', 'LIKE', '%' . $search . '%')
                        ->orWhere(CAR_LOC_MAS . '.location', 'LIKE', '%' . $search . '%')
                        ->orWhere(CAR_PRO_MAS . '.year', 'LIKE', '%' . $search . '%')
                        ->orWhere(CAR_PRO_MAS . '.total_production', 'LIKE', '%' . $search . '%');
                });
            }
            //FILTERS
            if (!empty($request->country)) {
                $query->where('country_id', decryptId($request->country));
            }
            if (!empty($request->carbon_location)) {
                $query->where('location_id', decryptId($request->carbon_location));
            }
            if (!empty($request->year)) {
                $query->where('year', decryptId($request->year));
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
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CAR_USA_MAIN));
    }
}
