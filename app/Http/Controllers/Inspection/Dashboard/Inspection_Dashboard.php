<?php

namespace App\Http\Controllers\Inspection\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Inspection\Inspection_Model;
use App\Models\Inspection\Monthly\Monthly_items_model;


use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class Inspection_Dashboard extends Controller
{
    private $unit;
    private $location;
    private $company;
    private $inspection;

    private $inspection_items;


    public function __construct()
    {
        $this->unit = new Unit();
        $this->inspection = new Inspection_Model();
        $this->inspection_items = new Monthly_items_model();
        

        $this->company = new Company();
        $this->location = new Location();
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
                        'link' => 'monthly_inspection/list',
                        'name' => __('safety_inspection_management.inspection'),
                        'count' => gettotalCount('inspection'),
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
            return view('inspection.dashboard.dashboard', $data);
        }
    }

    public function InspectionDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');


            $InspectionStatus = $this->inspection->getInspectionCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );

            return response()->json([
                'InspectionStatus' => $InspectionStatus,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' =>  __('common.something_went_wrong')], 500);
        }
    }



    public function InspectionMonth(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');


            $rows = $this->inspection->Inspectionmonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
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
                        'name' => __('safety_inspection_management.inspection'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' =>  __('common.something_went_wrong')], 500);
        }
    }

        public function InspectionStatusCount(Request $request)
        {
            try {
                $company_id    = $request->input('company_id');
                $location_id   = $request->input('location_id');
                $unit_id       = $request->input('unit_id');
                $department_id = $request->input('department_id');
                $start_date      = $request->input('start_date');
                $end_date = $request->input('end_date');

                $statusData = $this->inspection->inspectionStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
        
            
                return response()->json([
                    'status_data' => $statusData
                ]);
            } catch (\Exception $ex) {
                dd($ex);
                return response()->json(['error' =>  __('common.something_went_wrong')], 500);
            }
        }
        public function InspectionATAROpenClosedStatusCount(Request $request)
        {
            try {
                $company_id    = $request->input('company_id');
                $location_id   = $request->input('location_id');
                $unit_id       = $request->input('unit_id');
                $department_id = $request->input('department_id');
                $start_date      = $request->input('start_date');
                $end_date = $request->input('end_date');

                $statusData = $this->inspection_items->inspectionataropenclosedStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
        
            
                return response()->json([
                    'status_data' => $statusData
                ]);
            } catch (\Exception $ex) {
                dd($ex);
                return response()->json(['error' =>  __('common.something_went_wrong')], 500);
            }
        }

        public function InspectionriskratingStatusCount(Request $request)
        {
            try {
                $company_id    = $request->input('company_id');
                $location_id   = $request->input('location_id');
                $unit_id       = $request->input('unit_id');
                $department_id = $request->input('department_id');
                $start_date      = $request->input('start_date');
                $end_date = $request->input('end_date');

                $statusData = $this->inspection_items->inspectionriskratingStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
        
            
                return response()->json([
                    'status_data' => $statusData
                ]);
            } catch (\Exception $ex) {
                dd($ex);
                return response()->json(['error' =>  __('common.something_went_wrong')], 500);
            }
        }

         public function InspectionatarStatusCount(Request $request)
        {
            try {
                $company_id    = $request->input('company_id');
                $location_id   = $request->input('location_id');
                $unit_id       = $request->input('unit_id');
                $department_id = $request->input('department_id');
                $start_date      = $request->input('start_date');
                $end_date = $request->input('end_date');

                $statusData = $this->inspection_items->inspectionatarStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
        
            
                return response()->json([
                    'status_data' => $statusData
                ]);
            } catch (\Exception $ex) {
                dd($ex);
                return response()->json(['error' =>  __('common.something_went_wrong')], 500);
            }
        }
}
