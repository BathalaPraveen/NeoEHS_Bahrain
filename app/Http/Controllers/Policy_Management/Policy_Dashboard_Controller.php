<?php
namespace App\Http\Controllers\Policy_Management;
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
class Policy_Dashboard_Controller extends Controller
{
    private $User;
    private $unit;
    private $location;
    private $company;
    private $policy;
    private $assignpolicy;
    public function __construct()
    {
        $this->User = new User();
        $this->company = new Company();
        $this->location = new Location();
        $this->policy = new Policy_Main_Model();
        $this->assignpolicy = new Policy_Assign_Model();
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
                in_array(ROLE_SUPERVISOR, getUserRoleId(Auth::id())) ||
                in_array(ROLE_VERIFIER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_APPROVAL, getUserRoleId(Auth::id()))
            ) {
                $masterLink = [
                    [
                        'link' => 'policy/policylist',
                        'name' => __('policy.policy'),
                        'count' => gettotalCount('policy'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'machinary/schedule',
                        'name' => __('policy.assign_policy'),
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
            return view('policy_management.dashboard.dashboard', $data);
        }
    }
    public function PolicyDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $PolicyCard = $this->policy->getPolicyCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            $AssignPolicyCard = $this->assignpolicy->getAssignPolicyCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            return response()->json([
                'PolicyCard' => $PolicyCard,
                'AssignPolicyCard' => $AssignPolicyCard,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('policy.something_wrong')], 500);
        }
    }
    public function PolicyMonthchart(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id       = $request->department_id;
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->policy->getpolicymonthwise($company_id, $location_id, $unit_id,$department_id, $start_date , $end_date )
                ->keyBy('month'); // important
            $categories = [];
            $data = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }
            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => 'Policy',
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('policy.something_wrong')], 500);
        }
    }
public function PolicyStatus(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;
            $statusData = $this->policy->getPolicyStatusCount(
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
                'error' => __('policy.something_wrong')
            ], 500);
        }
    }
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
            return response()->json(['error' => __('policy.something_wrong')], 500);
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
                'error' => __('policy.something_wrong')
            ], 500);
        }
    }
}
