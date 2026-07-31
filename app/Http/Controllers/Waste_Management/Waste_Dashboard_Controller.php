<?php
namespace App\Http\Controllers\Waste_Management;
use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\Auth;
use App\Models\Waste_Management\Waste_Management_Model;
use App\Models\Waste_Management\Waste_Management_Report_Model;
class Waste_Dashboard_Controller extends Controller
{
    private $User;
    private $company;
    private $waste_management;
    private $waste_report;
    public function __construct()
    {
        $this->User = new User();
        $this->company = new Company();
        $this->waste_management = new Waste_Management_Model();
        $this->waste_report = new Waste_Management_Report_Model();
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
                        'link' => 'waste_management/disposal',
                        'name' => __('waste_management.waste_management_link_name'),
                        'count' => gettotalCount('waste'),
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
            return view('waste_management.dashboard.dashboard', $data);
        }
    }
    public function WasteDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $WasteCard = $this->waste_management->getWasteCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'WasteCard' => $WasteCard
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('common.something_went_wrong_short')], 500);
        }
    }
    public function WasteStokeMonthBarchat(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id       = $request->department_id;
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->waste_management->getwastestokemonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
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
                        'name' => __('waste_management.chart_waste_stoke'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('common.something_went_wrong_short')], 500);
        }
    }
    public function WasteReportMonthCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;
            $rows = $this->waste_report
                ->getreportByMonth($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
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
                        'name' => __('waste_management.chart_waste_report'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['error' => __('common.something_went_wrong_short')], 500);
        }
    }
}
