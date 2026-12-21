<?php

namespace App\Models\Carbon_Emission\Masters;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;

class Carbon_Production_Model extends Model
{
    use  HasFactory;
    protected $table = CAR_PRO_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'country_id',
        'location_id',
        'year',
        'total_production',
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
        // dd( $request);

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

        //SEARCH (DATATABLE)
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];

            $query->where(function ($q) use ($search) {
                $q->where(CAR_PRO_MAS.'.total_production', 'LIKE', "%$search%")
                ->orWhere(CAR_CONTR_MAS.'.country', 'LIKE', "%$search%")
                ->orWhere(CAR_PRO_MAS . '.year', (int) filter_var($search, FILTER_SANITIZE_NUMBER_INT))
                ->orWhere(CAR_LOC_MAS.'.location', 'LIKE', "%$search%");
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
            $query->where('year', $request->year);
        }
         if (!empty($request->dashboard_year)) {
            $query->where('year', $request->dashboard_year);
        }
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
        $location = decryptId($request->carbon_location);
        $insert_array = [
            'country_id'   => $country,
            'location_id' => $location,
            'year' => $request->year,
            'total_production' => $request->production,
            'created_by'  => Auth::id(),
        ];
        $this->create($insert_array);
    }
    public function updates()
    {
        $request = request();
        $country = decryptId($request->country);
        $location = decryptId($request->carbon_location);
        $production_id = $request->production_id;
        if (!empty($production_id)) {
            $insert_array = [
                'country_id'   => $country,
                'location_id' => $location,
                'year' => $request->year,
                'total_production' => $request->production,
                'created_by'  => Auth::id(),
            ];
            $this->where('id', $production_id)->update($insert_array);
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
                        ->orWhere(CAR_PRO_MAS . '.year', (int) filter_var($search, FILTER_SANITIZE_NUMBER_INT))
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
                $query->where('year', $request->year);
            }
            if (!empty($request->dashboard_year)) {
                $query->where('year', $request->dashboard_year);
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

       public static function getProductCardStatus($year = null)
    {
        $query = self::query();
        if (!empty($year)) {
            $query->where(CAR_PRO_MAS . '.year', $year);
        }

        $baseQuery = (clone $query)
            ->where(CAR_PRO_MAS . '.status', '1');

        $ProductTotal = (clone $baseQuery)->sum('total_production');

        return [
            'product_total' => $ProductTotal,
        ];
    }
   public function getProductYearwise($year = null)
{
    $query = self::query()
        ->where('status', '1')
        ->where('trash', 'NO');

    // 👉 Apply filter only if year is selected
    if (!empty($year)) {
        $query->where('year', $year);
    }

    return $query->select(
            'year',
            DB::raw('SUM(total_production) as total')
        )
        ->groupBy('year')
        ->orderBy('year')
        ->get();
}
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CAR_PRO_MAS));
    }
}
