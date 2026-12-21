<?php
namespace App\Http\Controllers\Machinery_Management;
use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Master\Location;
use App\Models\Audit\Audit_Plan_Model;
use App\Models\Audit\Audit_CA_Model;
use App\Models\Machinery_Management\Mach_Machinery_Model;
use App\Models\Machinery_Management\Mach_Schedule_Model;
class Machinery_Dashboard_Controller extends Controller
{
    private $User;
    private $unit;
    private $location;
    private $company;
    private $audit_plan;
    private $atar;
    private $machine;
    private $schedule;
    public function __construct()
    {
        $this->User = new User();
        $this->company = new Company();
        $this->location = new Location();
        $this->audit_plan = new Audit_Plan_Model();
        $this->atar = new Audit_CA_Model();
        $this->machine = new Mach_Machinery_Model();
        $this->schedule = new Mach_Schedule_Model();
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
                in_array(ROLE_APPROVAL, getUserRoleId(Auth::id())) ||
                in_array(ROLE_DEPT_HEAD, getUserRoleId(Auth::id())) ||
                in_array(ROLE_REVIEWER, getUserRoleId(Auth::id()))
            ) {
                $masterLink = [
                    [
                        'link' => 'machinary/machine',
                        'name' => __('machinery.machine'),
                        'count' => gettotalCount('machine'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'machinary/schedule',
                        'name' => __('machinery.schedule'),
                        'count' => gettotalCount('schedule'),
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
            return view('machinery_management.dashboard.dashboard', $data);
        }
    }
    public function ScheDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $MachineCard = $this->machine->getscheCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            $ScheduleCard = $this->schedule->getScheduleCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            return response()->json([
                'MachineCard' => $MachineCard,
                'ScheduleCard'    => $ScheduleCard,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
        }
    }
    public function AuditPlanMonth(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id       = $request->department_id;
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->machine->getmachinemonthwise($company_id, $location_id, $unit_id,$department_id, $start_date , $end_date )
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
                        'name' => __('machinery.machine'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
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
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
        }
    }
    public function ScheduleMonthCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;
            $rows = $this->schedule
                ->getscheByMonth($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date  )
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
                        'name' => __('machinery.schedule'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
        }
    }
    public function ScheduleStatus(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;
            $statusData = $this->schedule->getScheStatusCount(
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
                'error' => __('common.something_went_wrong')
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
            return response()->json(['error' => __('common.something_went_wrong')], 500);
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
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
        }
    }
}