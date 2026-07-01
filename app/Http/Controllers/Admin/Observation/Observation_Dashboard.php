<?php

namespace App\Http\Controllers\Admin\Observation;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Admin\Master\Unit;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Observation\Observation_Category_Model;
use App\Models\Admin\Observation\Observation_Model;

class Observation_Dashboard extends Controller
{
    private $unit;
    private $location;
    private $company;
    private $observation_category;
    private $observation;

    public function __construct()
    {
        $this->unit                 = new Unit();
        $this->company              = new Company();
        $this->location             = new Location();
        $this->observation_category = new Observation_Category_Model();
        $this->observation          = new Observation_Model();
    }

    
    public function index(Request $request)
    {
        if (Auth::check()) {
            $data = [];

            if (
                in_array(ROLE_SUPERADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_ADMIN,      getUserRoleId(Auth::id())) ||
                in_array(ROLE_NORMALUSER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_VERIFIER,   getUserRoleId(Auth::id())) ||
                in_array(ROLE_APPROVAL,   getUserRoleId(Auth::id()))
            ) {
                $masterLink = [
                    [
                        'link'       => 'observation/list',
                        // Fixed: was hardcoded 'Behavioral Based Safety System'
                        'name'       => __('observation.bbs'),
                        'count'      => gettotalCount('observation'),
                        'icon'       => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                ];

                $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
                $locationList = $this->location->select('id', 'location_name')->where('status', '1')->get();
                $unitList     = $this->unit->select('id', 'unit_name')->where('status', '1')->get();

                $data = [
                    'companyList'  => $companyList,
                    'locationList' => $locationList,
                    'unitList'     => $unitList,
                    'masterLink'   => $masterLink,
                ];
            }

            return view('admin.observation.dashboard', $data);
        }
    }

    public function ObservationDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date    = $request->input('start_date');
            $end_date      = $request->input('end_date');

            $ObservationStatus = $this->observation->getObservationcount(
                $company_id, $location_id, $unit_id, $department_id, $start_date, $end_date
            );

            return response()->json([
                'ObservationStatus' => $ObservationStatus,
            ]);

        } catch (\Exception $ex) {
            dd($ex);
            return response()->json([
                'error' => __('observation.something_went_wrong'),
            ], 500);
        }
    }

    public function ObservationMonthCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date    = $request->input('start_date');
            $end_date      = $request->input('end_date');

            $rows = $this->observation
                ->Observationmonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month');

            $categories = [];
            $data       = [];
            $months     = [];

            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[]     = $m;
                $data[]       = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }

            return response()->json([
                'categories' => $categories,
                'series'     => [
                    [
                        // Fixed: was hardcoded 'BBS'
                        'name' => __('observation.dashboard_bbs_series_name'),
                        'data' => $data,
                    ],
                ],
                'months' => $months,
            ]);

        } catch (\Exception $ex) {
            dd($ex);
            return response()->json([
                'error' => __('observation.something_went_wrong'),
            ], 500);
        }
    }
    public function ObservationStatusCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date    = $request->input('start_date');
            $end_date      = $request->input('end_date');

            $statusData = $this->observation->ObservationStatusCount(
                $company_id, $location_id, $unit_id, $department_id, $start_date, $end_date
            );

            return response()->json([
                'status_data' => $statusData,
            ]);

        } catch (\Exception $ex) {
            dd($ex);
            return response()->json([
                'error' => __('observation.something_went_wrong'),
            ], 500);
        }
    }

    public function ObservationCategoryMonthChart(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date    = $request->input('start_date');
            $end_date      = $request->input('end_date');

            $statusData = $this->observation->ObservationCategoryMonthChart(
                $company_id, $location_id, $unit_id, $department_id, $start_date, $end_date
            );

            return response()->json([
                'status_data' => $statusData,
            ]);

        } catch (\Exception $ex) {
            dd($ex);
            return response()->json([
                'error' => __('observation.something_went_wrong'),
            ], 500);
        }
    }
}