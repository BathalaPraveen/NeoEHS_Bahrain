<?php
namespace App\Http\Controllers\Audit;
use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Master\Unit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Master\Location;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;
use App\Models\Project_Management\Project_Model;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Project_Management\Project_Task_Model;
use App\Models\Audit\Audit_Plan_Model;
use App\Models\Audit\Audit_report\Audit_Report_Model;
use App\Models\Audit\Audit_CA_Model;
class Audit_Dashboard_Controller extends Controller
{
    private $User;
    private $Employee;
    private $unit;
    private $pro_task;
    private $projects;
    private $location;
    private $company;
    private $audit_plan;
    private $audit_report;
    private $atar;
    public function __construct()
    {
        $this->User = new User();
        $this->Employee = new Employee();
        $this->unit = new Unit();
        $this->pro_task = new Project_Task_Model();
        $this->projects = new Project_Model();
        $this->company = new Company();
        $this->location = new Location();
        $this->audit_plan = new Audit_Plan_Model();
        $this->audit_report= new Audit_Report_Model();
        $this->atar = new Audit_CA_Model();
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
                in_array(ROLE_DEPT_HEAD, getUserRoleId(Auth::id())) ||
                in_array(ROLE_REVIEWER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_VERIFIER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_APPROVAL, getUserRoleId(Auth::id()))
            ) {
                $masterLink = [
                    [
                        'link' => 'audit/audit_plan/list',
                        'name' => __('audit.audit_plan'),
                        'count' => gettotalCount('audit_plan'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                     [
                        'link' => 'audit/audit_report/list',
                        'name' => __('audit.audit_report_label'),
                        'count' => gettotalCount('audit_report'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                     [
                        'link' => 'audit/atar/list',
                        'name' => __('audit.audit_atar'),
                        'count' => gettotalCount('audit_atar'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                ];
                $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
                $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
                $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
                $data = [
                    'masterLink' => $masterLink,
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                ];
            }
            return view('audit_management.dashboard.dashboard', $data);
        }
    }
    public function AuditDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $AuditPlanStatus = $this->audit_plan->getAuditPlanCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            $AuditReportCard = $this->audit_report->getAuditReportCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            $AuditAtarCard = $this->atar->getAuditAtarCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            return response()->json([
                'AuditPlanStatus' => $AuditPlanStatus,
                'AuditReportCard'    => $AuditReportCard,
                'AuditAtarCard'    => $AuditAtarCard
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('audit.something_went_wrong_short')], 500);
        }
    }
    public function AuditPlanMonth(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->audit_plan->getauditplanmonthwise($company_id, $location_id, $unit_id, $start_date , $end_date )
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
                        'name' => __('audit.audit_plan'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('audit.something_went_wrong_short')], 500);
        }
    }
    public function AuditPlantStatusCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;
            $statusData = $this->audit_plan->getAuditPlanStatusCount(
                $company_id,
                $location_id,
                $unit_id, $start_date , $end_date
            );
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('audit.something_went_wrong_short')], 500);
        }
    }
    public function AuditReportMonthCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;
            $rows = $this->audit_report
                ->getTaskByMonth($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date  )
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
                        'name' => __('audit.audit_report'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['error' => __('audit.something_went_wrong_short')], 500);
        }
    }
    public function AuditReportStatus(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;
            $statusData = $this->audit_report->getautreportStatusCount(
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
                'error' => __('audit.something_went_wrong_short')
            ], 500);
        }
    }
    public function AtarMonthchart(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->atar->getatarmonthwise($company_id, $location_id, $unit_id, $start_date , $end_date )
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
                        'name' => __('audit.audit_atar'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('audit.something_went_wrong_short')], 500);
        }
    }
public function AtarStatusCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;
            $statusData = $this->atar->getAtarStatusCount(
                $company_id,
                $location_id,
                $unit_id, $start_date , $end_date
            );
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('audit.something_went_wrong_short')], 500);
        }
    }
}
