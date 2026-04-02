<?php

namespace App\Http\Controllers\Carbon_Emission\Emission;

use App\Models\Carbon_Emission\Masters\Carbon_Sub_Category_Data;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use App\Models\Carbon_Emission\Masters\Carbon_Category_Master;
use App\Models\Carbon_Emission\Masters\Carbon_Subcat_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Particular_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Country_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Location_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Uom_Model;
use App\Models\Carbon_Emission\Carbon_Usage_Model;
use Illuminate\Http\JsonResponse;
use Shuchkin\SimpleXLSXGen;
use Illuminate\Support\Facades\DB;




use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;

class EmissionScope1 extends Controller
{
    private $carbon_subcatdata;
    private $carbon_cat;
    private $Carbon_Subcat;
    private $particular;
    private $carbon_country;
    private $carbon_location;
    private $carbon_uom;
    private $carbon_usage;


    public function __construct(
        Carbon_Sub_Category_Data $carbon_subcatdata,
        Carbon_Category_Master $carbon_cat,
        Carbon_Subcat_Model $Carbon_Subcat,
        Carbon_Particular_Model $particular,
        Carbon_Country_Model $carbon_country,
        Carbon_Location_Model $carbon_location,
        Carbon_Uom_Model $carbon_uom
    ) {
        $this->carbon_subcatdata = $carbon_subcatdata;
        $this->carbon_cat = $carbon_cat;
        $this->Carbon_Subcat = $Carbon_Subcat;
        $this->particular = $particular;
        $this->carbon_country = $carbon_country;
        $this->carbon_location = $carbon_location;
        $this->carbon_uom = $carbon_uom;
        $this->carbon_usage = new Carbon_Usage_Model;
    }
    public function index(Request $request)
    {
        $countryList  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
        $data = array(
            'countryList' => $countryList,
        );
        return view('carbon_emission.emission.scope1_list', $data);
    }
    public function getScope1EmissionIntensityData(Request $request)
    {
        try {
            $reportData = $this->carbon_usage->getOverallEmissionReport($request);
            return view(
                'carbon_emission.emission.scope1_report_data',
                compact('reportData')
            )->render();

        } catch (\Exception $error) {
            report($error);
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while fetching data.'
            ], 500);
        }
    }
}