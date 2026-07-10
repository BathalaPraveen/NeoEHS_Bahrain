<?php

namespace App\Http\Controllers\Admin\Hira_management;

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
use App\Models\Admin\Master\Project;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Project_Management\Project_Task_Model;
use App\Models\Admin\Hira_management\Hira_Model;
use App\Models\Admin\Hira_management\Hira_atar_flow;
use App\Models\Audit\Audit_CA_Model;
use App\Models\Admin\Hira_management\Hira_risk_flow;


class Hira_Dashboard_Controller extends Controller
{
    private $User;
    private $Employee;
    private $unit;
    private $pro_task;
    private $project;
    private $location;
    private $company;
    private $hira;
    private $atar;
    private $Hira_risk_flow;

    public function __construct()
    {
        $this->User = new User();
        $this->Employee = new Employee();
        $this->unit = new Unit();
        $this->pro_task = new Project_Task_Model();
        $this->project = new Project();
        $this->company = new Company();
        $this->location = new Location();
        $this->hira = new Hira_Model();
        $this->atar = new Hira_atar_flow();
        $this->Hira_risk_flow = new Hira_risk_flow();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $data = [];

            $masterLink = [
                [
                    'link' => 'hira/list',
                    'name' => __('hira.hira_management'),
                    'count' => gettotalCount('hira'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
                [
                    'link' => 'hira_atar/list',
                    'name' => __('hira.atar_management'),
                    'count' => gettotalCount('hira_atar'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
            ];

                $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
                $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
                $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
                $ProjectList  = $this->project->ProjectList();
                $data = [
                    'masterLink' => $masterLink,
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                    'ProjectList' => $ProjectList,
                ];

            return view('admin.hira_management.dashboard.dashboard', $data);
        }
    }

    public function HiraDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $fk_project_id = $request->input('fk_project_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');

            $HiraCard = $this->hira->getHiraCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$fk_project_id,$start_date,$end_date
            );

            $HiraAtarCard = $this->atar->getHiraAtarCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );

            return response()->json([
                'HiraCard'    => $HiraCard,
                'HiraAtarCard'    => $HiraAtarCard
            ]);

        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('hira.something_went_wrong')], 500);
        }
    }
    public function hiraMonthwise(Request $request)
    {
        try {
            $company_id     = $request->company_id;
            $location_id    = $request->location_id;
            $unit_id        = $request->unit_id;
            $department_id  = $request->department_id;
            $fk_project_id  = $request->fk_project_id;
            $start_date     = $request->input('start_date');
            $end_date       = $request->input('end_date');

            $rows = $this->hira->gethiramonthwise($company_id, $location_id, $unit_id,$department_id, $fk_project_id , $start_date , $end_date )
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
                        'name' => __('hira.hira_count'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('hira.something_went_wrong')], 500);
        }
    }

    public function HiraStatusCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id       = $request->department_id;
             $fk_project_id       = $request->fk_project_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;

            $statusData = $this->hira->HiraStatusCount($company_id,$location_id,$unit_id,$department_id,$fk_project_id, $start_date , $end_date);
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);

        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('hira.something_went_wrong')], 500);
        }
    }
    public function hiraReportLikelihood(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id       = $request->department_id;
            $fk_project_id       = $request->fk_project_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;

            $statusData = $this->Hira_risk_flow->hiraReportLikelihood($company_id,  $location_id, $unit_id,$department_id,$fk_project_id, $start_date , $end_date );
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);

        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('hira.something_went_wrong')], 500);
        }
    }
    public function hiraReportSeverity(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id       = $request->department_id;
            $fk_project_id       = $request->fk_project_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;

            $statusData = $this->Hira_risk_flow->hiraReportSeverity($company_id,  $location_id, $unit_id,$department_id,$fk_project_id, $start_date , $end_date );
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);

        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('hira.something_went_wrong')], 500);
        }
    }
  public function HiraRiskMatrixChart(Request $request)
{
    try {
        $company_id     = $request->company_id;
        $location_id    = $request->location_id;
        $unit_id        = $request->unit_id;
        $department_id  = $request->department_id;
        $fk_project_id  = $request->fk_project_id;
        $start_date     = $request->start_date;
        $end_date       = $request->end_date;

        $data = $this->Hira_risk_flow->hiraRiskMatrix(
            $company_id,
            $location_id,
            $unit_id,
            $department_id,
            $fk_project_id,
            $start_date,
            $end_date
        );

        return response()->json([
            'xaxis'  => $data['xaxis'] ?? [],
            'series' => $data['series'] ?? []
        ]);

    } catch (\Exception $ex) {
        report($ex);

        return response()->json([
            'xaxis'  => [],
            'series' => [],
            'error'  => __('hira.something_went_wrong')
        ], 500);
    }
}


    public function HiraAtarMonthchart(Request $request)
    {
        try {
            $company_id     = $request->company_id;
            $location_id    = $request->location_id;
            $unit_id        = $request->unit_id;
            $department_id  = $request->department_id;
            $fk_project_id  = $request->fk_project_id;
            $start_date     = $request->start_date;
            $end_date       = $request->end_date;

            $rows = $this->atar->getatarmonthwise(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $fk_project_id,
                $start_date,
                $end_date )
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
                        'name' => __('hira.atar_count'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('hira.something_went_wrong')], 500);
        }
    }
public function AtarStatusCount(Request $request)
    {
        try {
            $company_id     = $request->company_id;
            $location_id    = $request->location_id;
            $unit_id        = $request->unit_id;
            $department_id  = $request->department_id;
            $fk_project_id  = $request->fk_project_id;
            $start_date     = $request->start_date;
            $end_date       = $request->end_date;

            $statusData = $this->atar->AtarStatusCount(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $fk_project_id,
                $start_date,
                $end_date
            );
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);

        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['error' => __('hira.something_went_wrong')], 500);
        }
    }

}
