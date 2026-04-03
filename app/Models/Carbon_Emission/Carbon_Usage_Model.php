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
                $query->orWhere(CAR_CAT_MAS . '.category', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_SUBCAT_MAS . '.subcategory', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_SUBDATA_MAS . '.subcategorydata', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_CONTR_MAS . '.country', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_LOC_MAS . '.location', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_PAT_MAS . '.particular', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_USA_MAIN . '.usage_number', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_USA_MAIN . '.ef_value', 'LIKE', '%' . $search . '%');
            });
            $query->orWhereDate(CAR_USA_MAIN . '.created_at', DBdatetimeformat($search));
        }
        if (!empty($request->country)) {
            $query->where(CAR_USA_MAIN . '.country_id', decryptId($request->country));
        }
        if (!empty($request->carbon_location)) {
            $query->where(CAR_USA_MAIN . '.state_id', decryptId($request->carbon_location));
        }
        if (!empty($request->category)) {
            $query->where(CAR_USA_MAIN . '.category_id', decryptId($request->category));
        }
        if (!empty($request->subcategory)) {
            $query->where(CAR_USA_MAIN . '.subcategory_id', decryptId($request->subcategory));
        }
        if (!empty($request->subcategorydata)) {
            $query->where(CAR_USA_MAIN . '.subcategorydata_id', decryptId($request->subcategorydata));
        }
        if (!empty($request->dashboard_year)) {
            $query->whereRaw("SUBSTRING_INDEX(month, ' ', -1) = ?", [$request->dashboard_year]);
        }
        if (!empty($request->dashboard_category)) {
            $query->where(CAR_USA_MAIN . '.category_id', $request->dashboard_category);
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


    public function exportdata()
    {
        try {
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
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                        $query->orWhere(CAR_CAT_MAS . '.category', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_SUBCAT_MAS . '.subcategory', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_SUBDATA_MAS . '.subcategorydata', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_CONTR_MAS . '.country', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_LOC_MAS . '.location', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_PAT_MAS . '.particular', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_USA_MAIN . '.usage_number', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_USA_MAIN . '.ef_value', 'LIKE', '%' . $search . '%');
                });
                  $query->orWhereDate(CAR_USA_MAIN . '.created_at', DBdatetimeformat($search));
            }
            //FILTERS
            if (!empty($request->country)) {
                $query->where('country_id', decryptId($request->country));
            }
            if (!empty($request->carbon_location)) {
                $query->where('state_id', decryptId($request->carbon_location));
            }
            if (!empty($request->category)) {
                $query->where('category_id', decryptId($request->category));
            }
             if (!empty($request->subcategory)) {
                $query->where('subcategory_id', decryptId($request->subcategory));
            }
              if (!empty($request->subcategorydata)) {
                $query->where('subcategorydata_id', decryptId($request->subcategorydata));
            }
            if (!empty($request->dashboard_year)) {
                $query->whereRaw("SUBSTRING_INDEX(month, ' ', -1) = ?", [$request->dashboard_year]);
            }
            if (!empty($request->dashboard_category)) {
                $query->where(CAR_USA_MAIN . '.category_id', $request->dashboard_category);
            }
            $query->orderBy(CAR_USA_MAIN . '.id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
public function getEmissionYearwise($year = null)
{
    $query = self::query()
        ->where('status', '1')
        ->where('trash', 'NO');

    if (!empty($year)) {
        $query->whereRaw("SUBSTRING_INDEX(month, ' ', -1) = ?", [$year]);
    }

    return $query->select(
            DB::raw("SUBSTRING_INDEX(month, ' ', -1) as year"),
            DB::raw('SUM(overall_result) as total')
        )
        ->groupBy(DB::raw("SUBSTRING_INDEX(month, ' ', -1)"))
        ->orderBy(DB::raw("SUBSTRING_INDEX(month, ' ', -1)"))
        ->get();
}

public function getEmissionCategorywise($year = null)
{
    $table = self::getTable(); // carbon_usage_master

    $query = self::query()
        ->leftJoin(CAR_CAT_MAS, CAR_CAT_MAS . '.id', '=', $table . '.category_id')
        ->where($table . '.status', '1')
        ->where($table . '.trash', 'NO');

    // 👉 Filter by year from "March 2026"
    if (!empty($year)) {
        $query->whereRaw("SUBSTRING_INDEX($table.month, ' ', -1) = ?", [$year]);
    }

    return $query->select(
            CAR_CAT_MAS . '.id as category_id',
            CAR_CAT_MAS . '.category as category_name',
            DB::raw("SUM($table.overall_result) as total")
        )
        ->groupBy(CAR_CAT_MAS . '.id', CAR_CAT_MAS . '.category')
        ->orderBy(CAR_CAT_MAS . '.category')
        ->get();
}


public function getGHGTable($year = null)
{
    $table = self::getTable();

    $query = self::query()
        ->leftJoin(CAR_CAT_MAS, CAR_CAT_MAS . '.id', '=', $table . '.category_id')
        ->leftJoin(CAR_LOC_MAS, CAR_LOC_MAS . '.id', '=', $table . '.state_id')
        ->where($table . '.status', '1')
        ->where($table . '.trash', 'NO');

    // 👉 Year filter
    if (!empty($year)) {
        $query->whereRaw("SUBSTRING_INDEX($table.month, ' ', -1) = ?", [$year]);
    }

    return $query->select(
            CAR_CAT_MAS . '.category as category_name',
            CAR_LOC_MAS . '.location',
            DB::raw("SUM($table.overall_result) as total")
        )
        ->groupBy(CAR_CAT_MAS . '.category', CAR_LOC_MAS . '.location')
        ->orderBy(CAR_CAT_MAS . '.category')
        ->get();
}


public function getScopeWiseBreakdown($year = null)
{
    $table = self::getTable(); // carbon_usage_master

    $query = self::query()
        ->leftJoin(CAR_CAT_MAS, CAR_CAT_MAS . '.id', '=', $table . '.category_id')
        ->leftJoin(CAR_PAT_MAS, CAR_PAT_MAS . '.id', '=', $table . '.particular') // ✅ correct join
        ->where($table . '.status', '1')
        ->where($table . '.trash', 'NO');

    // 👉 Year filter from "March 2026"
    if (!empty($year)) {
        $query->whereRaw("SUBSTRING_INDEX($table.month, ' ', -1) = ?", [$year]);
    }

    return $query->select(
            CAR_CAT_MAS . '.category as scope',           // Scope 1,2,3
            CAR_PAT_MAS . '.particular as emission_source',     // ✅ Particular name
            DB::raw("'tCO2e' as unit"),
            DB::raw("SUM($table.overall_result) as total")
        )
        ->groupBy(
            CAR_CAT_MAS . '.category',
            CAR_PAT_MAS . '.particular'
        )
        ->orderBy(CAR_CAT_MAS . '.category')
        ->get();
}



public function getEmissionIntensity($year = null)
{
    $table = self::getTable();

    $query = self::query()
        ->leftJoin(CAR_LOC_MAS, CAR_LOC_MAS . '.id', '=', $table . '.state_id')
        ->leftJoin(CAR_PRO_MAS, CAR_PRO_MAS . '.location_id', '=', $table . '.state_id')
        ->where($table . '.status', '1')
        ->where($table . '.trash', 'NO')
        ->where(CAR_PRO_MAS . '.status', '1')
        ->where(CAR_PRO_MAS . '.trash', 'NO');

    // 👉 Year filter
    if (!empty($year)) {
        $query->whereRaw("SUBSTRING_INDEX($table.month, ' ', -1) = ?", [$year]);
        $query->where(CAR_PRO_MAS . '.year', $year);
    }

    return $query->select(
            CAR_LOC_MAS . '.location',

            // Scope 1 + 2
            DB::raw("SUM(CASE WHEN category_id IN (1,2) THEN $table.overall_result ELSE 0 END) as scope12"),

            // Scope 3
            DB::raw("SUM(CASE WHEN category_id = 3 THEN $table.overall_result ELSE 0 END) as scope3"),

            // Total emission
            DB::raw("SUM($table.overall_result) as total_emission"),

            // Production
            DB::raw("MAX(" . CAR_PRO_MAS . ".total_production) as production")
        )
        ->groupBy(CAR_LOC_MAS . '.location')
        ->get();
}

    public function getsubcatdata($subcat_id)
    {
        $subcatid = is_array($subcat_id) ? $subcat_id : [$subcat_id];
        return $this->whereIn('id', $subcatid)
                ->pluck('subcategory')
                ->unique()
                ->implode(', ');
    }

    public function getScope1EmissionReport($request)
    {
        try {

            $country_id  = $request->country;
            $state_value = $request->location;
            $year        = $request->start_date;

            $state_id = (empty($state_value) || $state_value == 'all') ? null : $state_value;

            $from_date_sql = null;
            $to_date_sql   = null;

            if (!empty($year) && $year != '1') {
                $from_date_sql = Carbon::createFromFormat('Y', $year)->setMonth(4)->setDay(1)->format('Y-m-d');
                $to_date_sql   = Carbon::createFromFormat('Y', $year + 1)->setMonth(3)->setDay(31)->format('Y-m-d');
            }

            $emissionQuery = $this->selectRaw('SUM(overall_result) as total_emission')
                ->where('status', '1')
                ->where('category_id', '1');

            if (!empty($country_id)) {
                $emissionQuery->where('country_id', $country_id);
            }

            if (!empty($state_id)) {
                $emissionQuery->where('state_id', $state_id);
            }

            if (!empty($from_date_sql)) {
                $emissionQuery->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(from_date, " to ", 1), "%d-%m-%Y") >= ?',
                    [$from_date_sql]
                );
            }

            if (!empty($to_date_sql)) {
                $emissionQuery->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(from_date, " to ", -1), "%d-%m-%Y") <= ?',
                    [$to_date_sql]
                );
            }

            $totalEmission = $emissionQuery->value('total_emission') ?? 0;

            $productionQuery = DB::table(CAR_PRO_MAS)
                ->selectRaw('SUM(total_production) as total_production')
                ->where('year', $year)
                ->where('status', '1');

            if (!empty($country_id)) {
                $productionQuery->where('country_id', $country_id);
            }
            if (!empty($state_id)) {
                $productionQuery->where('location_id', $state_id);
            }
            $totalProduction = $productionQuery->value('total_production') ?? 0;

            $intensity = ($totalProduction > 0)
                ? round($totalEmission / $totalProduction, 2)
                : 0;

            return [
                'net_emission'      => round($totalEmission, 0),
                'total_production'  => round($totalProduction, 0),
                'intensity'         => $intensity
            ];

        } catch (\Exception $e) {
            dd($e);
            \Log::error('Error in getOverallEmissionReport: ' . $e->getMessage());
            return [];
        }
    }
    public function getScope2EmissionReport($request)
    {
        try {

            $country_id  = $request->country;
            $state_value = $request->location;
            $year        = $request->start_date;

            $state_id = (empty($state_value) || $state_value == 'all') ? null : $state_value;

            $from_date_sql = null;
            $to_date_sql   = null;

            if (!empty($year) && $year != '1') {
                $from_date_sql = Carbon::createFromFormat('Y', $year)->setMonth(4)->setDay(1)->format('Y-m-d');
                $to_date_sql   = Carbon::createFromFormat('Y', $year + 1)->setMonth(3)->setDay(31)->format('Y-m-d');
            }

            $emissionQuery = $this->selectRaw('SUM(overall_result) as total_emission')
                ->where('status', '1')
                ->where('category_id', '2');

            if (!empty($country_id)) {
                $emissionQuery->where('country_id', $country_id);
            }

            if (!empty($state_id)) {
                $emissionQuery->where('state_id', $state_id);
            }

            if (!empty($from_date_sql)) {
                $emissionQuery->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(from_date, " to ", 1), "%d-%m-%Y") >= ?',
                    [$from_date_sql]
                );
            }

            if (!empty($to_date_sql)) {
                $emissionQuery->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(from_date, " to ", -1), "%d-%m-%Y") <= ?',
                    [$to_date_sql]
                );
            }

            $totalEmission = $emissionQuery->value('total_emission') ?? 0;

            $productionQuery = DB::table(CAR_PRO_MAS)
                ->selectRaw('SUM(total_production) as total_production')
                ->where('year', $year)
                ->where('status', '1');

            if (!empty($country_id)) {
                $productionQuery->where('country_id', $country_id);
            }
            if (!empty($state_id)) {
                $productionQuery->where('location_id', $state_id);
            }
            $totalProduction = $productionQuery->value('total_production') ?? 0;

            $intensity = ($totalProduction > 0)
                ? round($totalEmission / $totalProduction, 2)
                : 0;

            return [
                'net_emission'      => round($totalEmission, 0),
                'total_production'  => round($totalProduction, 0),
                'intensity'         => $intensity
            ];

        } catch (\Exception $e) {
            dd($e);
            \Log::error('Error in getOverallEmissionReport: ' . $e->getMessage());
            return [];
        }
    }
    public function getScope3EmissionReport($request)
    {
        try {

            $country_id  = $request->country;
            $state_value = $request->location;
            $year        = $request->start_date;

            $state_id = (empty($state_value) || $state_value == 'all') ? null : $state_value;

            $from_date_sql = null;
            $to_date_sql   = null;

            if (!empty($year) && $year != '1') {
                $from_date_sql = Carbon::createFromFormat('Y', $year)->setMonth(4)->setDay(1)->format('Y-m-d');
                $to_date_sql   = Carbon::createFromFormat('Y', $year + 1)->setMonth(3)->setDay(31)->format('Y-m-d');
            }

            $emissionQuery = $this->selectRaw('SUM(overall_result) as total_emission')
                ->where('status', '1')
                ->where('category_id', '3');

            if (!empty($country_id)) {
                $emissionQuery->where('country_id', $country_id);
            }

            if (!empty($state_id)) {
                $emissionQuery->where('state_id', $state_id);
            }

            if (!empty($from_date_sql)) {
                $emissionQuery->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(from_date, " to ", 1), "%d-%m-%Y") >= ?',
                    [$from_date_sql]
                );
            }

            if (!empty($to_date_sql)) {
                $emissionQuery->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(from_date, " to ", -1), "%d-%m-%Y") <= ?',
                    [$to_date_sql]
                );
            }

            $totalEmission = $emissionQuery->value('total_emission') ?? 0;

            $productionQuery = DB::table(CAR_PRO_MAS)
                ->selectRaw('SUM(total_production) as total_production')
                ->where('year', $year)
                ->where('status', '1');

            if (!empty($country_id)) {
                $productionQuery->where('country_id', $country_id);
            }
            if (!empty($state_id)) {
                $productionQuery->where('location_id', $state_id);
            }
            $totalProduction = $productionQuery->value('total_production') ?? 0;

            $intensity = ($totalProduction > 0)
                ? round($totalEmission / $totalProduction, 2)
                : 0;

            return [
                'net_emission'      => round($totalEmission, 0),
                'total_production'  => round($totalProduction, 0),
                'intensity'         => $intensity
            ];

        } catch (\Exception $e) {
            dd($e);
            \Log::error('Error in getOverallEmissionReport: ' . $e->getMessage());
            return [];
        }
    }
    public function getScope1and2EmissionReport($request)
    {
        try {

            $country_id  = $request->country;
            $state_value = $request->location;
            $year        = $request->start_date;

            $state_id = (empty($state_value) || $state_value == 'all') ? null : $state_value;

            $from_date_sql = null;
            $to_date_sql   = null;

            if (!empty($year) && $year != '1') {
                $from_date_sql = Carbon::createFromFormat('Y', $year)->setMonth(4)->setDay(1)->format('Y-m-d');
                $to_date_sql   = Carbon::createFromFormat('Y', $year + 1)->setMonth(3)->setDay(31)->format('Y-m-d');
            }

            $emissionQuery = $this->selectRaw('SUM(overall_result) as total_emission')
                ->where('status', '1')
                ->whereIn('category_id', [1, 2]);

            if (!empty($country_id)) {
                $emissionQuery->where('country_id', $country_id);
            }

            if (!empty($state_id)) {
                $emissionQuery->where('state_id', $state_id);
            }

            if (!empty($from_date_sql)) {
                $emissionQuery->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(from_date, " to ", 1), "%d-%m-%Y") >= ?',
                    [$from_date_sql]
                );
            }

            if (!empty($to_date_sql)) {
                $emissionQuery->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(from_date, " to ", -1), "%d-%m-%Y") <= ?',
                    [$to_date_sql]
                );
            }

            $totalEmission = $emissionQuery->value('total_emission') ?? 0;

            $productionQuery = DB::table(CAR_PRO_MAS)
                ->selectRaw('SUM(total_production) as total_production')
                ->where('year', $year)
                ->where('status', '1');

            if (!empty($country_id)) {
                $productionQuery->where('country_id', $country_id);
            }
            if (!empty($state_id)) {
                $productionQuery->where('location_id', $state_id);
            }
            $totalProduction = $productionQuery->value('total_production') ?? 0;

            $intensity = ($totalProduction > 0)
                ? round($totalEmission / $totalProduction, 2)
                : 0;

            return [
                'net_emission'      => round($totalEmission, 0),
                'total_production'  => round($totalProduction, 0),
                'intensity'         => $intensity
            ];

        } catch (\Exception $e) {
            dd($e);
            \Log::error('Error in getOverallEmissionReport: ' . $e->getMessage());
            return [];
        }
    }
    public function getScope1and2and3EmissionReport($request)
    {
        try {

            $country_id  = $request->country;
            $state_value = $request->location;
            $year        = $request->start_date;

            $state_id = (empty($state_value) || $state_value == 'all') ? null : $state_value;

            $from_date_sql = null;
            $to_date_sql   = null;

            if (!empty($year) && $year != '1') {
                $from_date_sql = Carbon::createFromFormat('Y', $year)->setMonth(4)->setDay(1)->format('Y-m-d');
                $to_date_sql   = Carbon::createFromFormat('Y', $year + 1)->setMonth(3)->setDay(31)->format('Y-m-d');
            }

            $emissionQuery = $this->selectRaw('SUM(overall_result) as total_emission')
                ->where('status', '1')
                ->whereIn('category_id', [1, 2, 3]);

            if (!empty($country_id)) {
                $emissionQuery->where('country_id', $country_id);
            }

            if (!empty($state_id)) {
                $emissionQuery->where('state_id', $state_id);
            }

            if (!empty($from_date_sql)) {
                $emissionQuery->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(from_date, " to ", 1), "%d-%m-%Y") >= ?',
                    [$from_date_sql]
                );
            }

            if (!empty($to_date_sql)) {
                $emissionQuery->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(from_date, " to ", -1), "%d-%m-%Y") <= ?',
                    [$to_date_sql]
                );
            }

            $totalEmission = $emissionQuery->value('total_emission') ?? 0;

            $productionQuery = DB::table(CAR_PRO_MAS)
                ->selectRaw('SUM(total_production) as total_production')
                ->where('year', $year)
                ->where('status', '1');

            if (!empty($country_id)) {
                $productionQuery->where('country_id', $country_id);
            }
            if (!empty($state_id)) {
                $productionQuery->where('location_id', $state_id);
            }
            $totalProduction = $productionQuery->value('total_production') ?? 0;

            $intensity = ($totalProduction > 0)
                ? round($totalEmission / $totalProduction, 2)
                : 0;

            return [
                'net_emission'      => round($totalEmission, 0),
                'total_production'  => round($totalProduction, 0),
                'intensity'         => $intensity
            ];

        } catch (\Exception $e) {
            dd($e);
            \Log::error('Error in getOverallEmissionReport: ' . $e->getMessage());
            return [];
        }
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CAR_USA_MAIN));
    }
}
