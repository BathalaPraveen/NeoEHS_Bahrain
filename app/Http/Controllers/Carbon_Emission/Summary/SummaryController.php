<?php

namespace App\Http\Controllers\Carbon_Emission\Summary;

use App\Models\Carbon_Emission\Masters\Carbon_Sub_Category_Data;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Carbon_Emission\Masters\Carbon_Category_Master;
use App\Models\Carbon_Emission\Masters\Carbon_Subcat_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Particular_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Country_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Location_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Uom_Model;
use Illuminate\Http\JsonResponse;
use Shuchkin\SimpleXLSXGen;




use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;

class SummaryController extends Controller
{
    private $particular;
    private $carbon_country;
    private $carbon_location;

    public function __construct(

        Carbon_Particular_Model $particular,
        Carbon_Country_Model $carbon_country,
        Carbon_Location_Model $carbon_location,
    ) {
        $this->particular = $particular;
        $this->carbon_country = $carbon_country;
        $this->carbon_location = $carbon_location;
    }

    public function list(Request $request)
    {
        try {
            $summarydata = $this->particular->summarydata();
            // dd($summarydata);
            $data = [
                'scope1' => $summarydata['scope1'] ?? [],
                'scope1_location_wise' => $summarydata['scope1_location_wise'] ?? [],

                'scope2' => $summarydata['scope2'] ?? [],
                'scope2_location_wise' => $summarydata['scope2_location_wise'] ?? [],

                'scope3' => $summarydata['scope3'] ?? [],
                'scope3_location_wise' => $summarydata['scope3_location_wise'] ?? [],

                'years' => $summarydata['years'] ?? [],
                'years2' => $summarydata['years2'] ?? [],
                'years3' => $summarydata['years3'] ?? [],

                'overall_location_wise' => $summarydata['overall_location_wise'] ?? [],
                'overall_emissions' => $summarydata['overall_emissions'] ?? [],
                'total_emission' => $summarydata['total_emission'] ?? [],
                'overallYears' => $summarydata['overallYears'] ?? [],

                'location_wise_production' => $summarydata['location_wise_production'] ?? [],
                'production_years' => $summarydata['production_years'] ?? [],
                'all_productions' => $summarydata['all_productions'] ?? [],

                'emission_intensity_ratio' => $summarydata['emission_intensity_ratio'] ?? [],
            ];

            return view('carbon_emission.summary.list', $data);
        } catch (\Exception $error) {
            report($error);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while fetching summary data.'
            ], 500);
        }
    }
}
