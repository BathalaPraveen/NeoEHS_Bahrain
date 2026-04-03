<?php

namespace App\Http\Controllers\Carbon_Emission\Dashboard;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Master\Location;
use App\Models\Policy_Management\Policy\Policy_Main_Model;
use App\Models\Policy_Management\Policy\Policy_Assign_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Production_Model;
use App\Models\Carbon_Emission\Carbon_Usage_Model;
class Carbon_Dashboard_Controller extends Controller
{
    private $User;
    private $unit;
    private $location;
    private $company;

    private $policy;
    private $assignpolicy;
    private $carbonproduction;
    private $usage;

    public function __construct()
    {
        $this->User = new User();
        $this->company = new Company();
        $this->location = new Location();
        $this->policy = new Policy_Main_Model();
        $this->assignpolicy = new Policy_Assign_Model();
        $this->carbonproduction = new Carbon_Production_Model();
        $this->usage = new Carbon_Usage_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $data = [];
            if (
                in_array(ROLE_SUPERADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_ADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_NORMALUSER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_VERIFIER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_APPROVAL, getUserRoleId(Auth::id()))

            ) {
                $masterLink = [
                    [
                        'link' => 'carbon/production/list',
                        'name' => 'total production',
                        'count' => gettotalCount('carbonproduction'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'machinary/schedule',
                        'name' => 'assign policy',
                        'count' => gettotalCount('assignpolicy'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ]
                ];

                $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();

                $data = [
                    'masterLink' => $masterLink,
                    'companyList' => $companyList,

                ];
            }
            return view('carbon_emission.dashboard.dashboard', $data);
        }
    }

    public function carbonDisplayCardDashboard(Request $request)
    {
        try {

            $year    = $request->input('year');
            // dd($request);
            // $location_id   = $request->input('location_id');
            // $unit_id       = $request->input('unit_id');
            // $department_id = $request->input('department_id');
            // $start_date = $request->input('start_date');
            // $end_date = $request->input('end_date');
            $ProductCard = $this->carbonproduction->getProductCardStatus(
                $year
            );
            // dd( $year);
            // $AssignPolicyCard = $this->assignpolicy->getAssignPolicyCardStatus(
            //     $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            // );

            return response()->json([
                'ProductCard' => $ProductCard,
                // 'AssignPolicyCard' => $AssignPolicyCard,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
    public function ProductYearchart(Request $request)
{
    try {
        $year = $request->year;
        $rows = $this->carbonproduction->getProductYearwise($year);

        $categories = [];
        $data = [];

        foreach ($rows as $row) {
            $categories[] = $row->year . '-' . ($row->year + 1); // 👈 updated
            $data[] = (float) $row->total;
        }

        return response()->json([
            'categories' => $categories,
            'series' => [
                [
                    'name' => 'Total Production',
                    'data' => $data
                ]
            ]
        ]);
    } catch (\Exception $ex) {
        report($ex);
        return response()->json(['error' => 'Something went wrong'], 500);
    }
}
public function EmissionYearchart(Request $request)
{
    try {
        $year = $request->year;

        $rows = $this->usage->getEmissionYearwise($year);

        $categories = [];
        $data = [];

        foreach ($rows as $row) {
            $categories[] = $row->year . '-' . ($row->year + 1);
            $data[] = (float) $row->total;
        }

        return response()->json([
            'categories' => $categories,
            'series' => [
                [
                    'name' => 'Total Emission',
                    'data' => $data
                ]
            ]
        ]);
    } catch (\Exception $ex) {
        report($ex);
        dd($ex);
        return response()->json(['error' => 'Something went wrong'], 500);
    }
}

public function EmissionCategoryChart(Request $request)
{
    try {
        $year = $request->year;

        $rows = $this->usage->getEmissionCategorywise($year);

        $labels = [];
        $data = [];
        $ids = [];
        foreach ($rows as $row) {
            $labels[] = $row->category_name ?? 'Unknown';
            $data[] = (float) $row->total;
            $ids[] = $row->category_id;
        }

        return response()->json([
            'labels' => $labels,
            'series' => $data,
            'ids' => $ids
        ]);

    } catch (\Exception $ex) {
        report($ex);
        dd($ex);
        return response()->json(['error' => 'Something went wrong'], 500);
    }
}

public function GHGTable(Request $request)
{
    $year = $request->year;

    $rows = $this->usage->getGHGTable($year);

    $categories = [];
    $locations = [];
    $data = [];

    foreach ($rows as $row) {
        $cat = $row->category_name ?? 'Unknown';
        $loc = $row->location?? 'Unknown';

        $categories[$cat] = $cat;
        $locations[$loc] = $loc;

        $data[$cat][$loc] = (float) $row->total;
    }

    return response()->json([
        'categories' => array_values($categories),
        'locations' => array_values($locations),
        'data' => $data
    ]);
}

public function ScopeBreakdownTable(Request $request)
{
    try {
        $year = $request->year;

        $rows = $this->usage->getScopeWiseBreakdown($year);

        return response()->json($rows);

    } catch (\Exception $ex) {
        report($ex);
        return response()->json(['error' => 'Something went wrong'], 500);
    }
}

public function EmissionIntensityTable(Request $request)
{
    $year = $request->year;

    $rows = $this->usage->getEmissionIntensity($year);

    $result = [];

    foreach ($rows as $row) {

        $production = (float) $row->production;

        $scope12 = $production > 0 ? $row->scope12 / $production : 0;
        $scope3  = $production > 0 ? $row->scope3 / $production : 0;
        $overall = $production > 0 ? $row->total_emission / $production : 0;

        $result[] = [
            'location' => $row->location,
            'scope12' => round($scope12, 2),
            'scope3' => round($scope3, 2),
            'overall' => round($overall, 2),
        ];
    }

    return response()->json($result);
}
// public function PolicyStatus(Request $request)
//     {
//         try {
//             $company_id    = $request->company_id;
//             $location_id   = $request->location_id;
//             $unit_id       = $request->unit_id;
//             $department_id = $request->department_id;
//             $start_date       = $request->start_date;
//             $end_date       = $request->end_date;

//             $statusData = $this->policy->getPolicyStatusCount(
//                 $company_id,
//                 $location_id,
//                 $unit_id,
//                 $department_id,$start_date, $end_date
//             );

//             return response()->json([
//                 'status_data' => $statusData
//             ]);

//         } catch (\Exception $ex) {
//             report($ex);
//             return response()->json([
//                 'error' => 'Something went wrong'
//             ], 500);
//         }
//     }
  public function AssignMonthCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;


            $rows = $this->assignpolicy
                ->getassignpolicyByMonth($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date  )
                ->keyBy('month');

            $categories = [];
            $data = [];
            $months = [];

            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int)$rows[$m]->count : 0;
            }

            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => 'Assign Policy',
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }


   public function AssignStatus(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;

            $statusData = $this->assignpolicy->getAssignStatusCount(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,$start_date, $end_date
            );

            return response()->json([
                'status_data' => $statusData
            ]);

        } catch (\Exception $ex) {
            report($ex);
            return response()->json([
                'error' => 'Something went wrong'
            ], 500);
        }
    }

}
