<?php
namespace App\Http\Controllers\Safety_Management;
use App\Http\Controllers\Controller;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Safety_Models\Safety_Ppe_Eq_Details_Model;
use App\Models\Safety_Models\Safety_Ppe_Issue_Model;
use App\Models\Safety_Models\Safety_Ppe_Return_Model;
use App\Models\Safety_Models\Safety_Ppe_Stock_Model;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
class Safety_Dashboard extends Controller
{
    private $User;
    private $Employee;
    private $unit;
    private $task_meeting;
    private $meeting;
    private $location;
    private $company;
    private $stock;
    private $issue_details;
    private $return_details;
    private $equip_details;
    public function __construct()
    {
        $this->User = new User();
        $this->Employee = new Employee();
        $this->unit = new Unit();
        $this->company = new Company();
        $this->location = new Location();
        $this->stock = new Safety_Ppe_Stock_Model();
        $this->issue_details = new Safety_Ppe_Issue_Model();
        $this->return_details = new Safety_Ppe_Return_Model();
        $this->equip_details = new Safety_Ppe_Eq_Details_Model();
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
                        'link' => 'safety/ppe/stock',
                        'name' => __('safety_ppe.safety_equipment_stock'),
                        'count' => gettotalCount('safety_stock'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'safety/issue/list',
                        'name' => __('safety_ppe.safety_equipment_issue'),
                        'count' => gettotalCount('safety_issue'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'safety/return/list',
                        'name' => __('safety_ppe.safety_equipment_return'),
                        'count' => gettotalCount('safety_return'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'safety/usable/list',
                        'name' => __('safety_ppe.safety_equipment_unusable'),
                        'count' => gettotalCount('safety_unusable'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                ];
                $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
                $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
                $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
                $data = [
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                    'masterLink' => $masterLink,
                ];
            }
            return view('safety/dashboard.dashboard', $data);
        }
    }
    public function StockDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $StockStatus = $this->stock->getStockcount(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            return response()->json([
                'StockStatus' => $StockStatus,
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('common.something_went_wrong_short')], 500);
        }
    }
    public function IssueDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $IssueStatus = $this->issue_details->getIssuecount(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            return response()->json([
                'IssueStatus' => $IssueStatus,
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('common.something_went_wrong_short')], 500);
        }
    }
    public function ReturnDisplayDashboardCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $ReturnStatus = $this->return_details->getReturncount(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            return response()->json([
                'ReturnStatus' => $ReturnStatus,
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('common.something_went_wrong_short')], 500);
        }
    }
    public function UnusableDisplayDashboardCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $UnusableStatus = $this->return_details->getUnusablecount(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            return response()->json([
                'UnusableStatus' => $UnusableStatus,
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('common.something_went_wrong_short')], 500);
        }
    }
    public function CategoryStatusCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $statusData = $this->equip_details->EquipmentCategoryStatusCount($company_id, $location_id, $unit_id, $department_id,$start_date,$end_date);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('common.something_went_wrong_short')], 500);
        }
    }
    public function SubcategoryStatusCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $statusData = $this->equip_details->EquipmentSubcategoryStatusCount($company_id, $location_id, $unit_id, $department_id,$start_date,$end_date);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('common.something_went_wrong_short')], 500);
        }
    }
    public function StockMonthCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->stock->Stockmonthwise($company_id, $location_id, $unit_id, $department_id,$start_date,$end_date)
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
                        'name' => __('safety_ppe.equipment_stock_chart_series'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('common.something_went_wrong_short')], 500);
        }
    }
}