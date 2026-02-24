<?php

namespace App\Http\Controllers\Admin\LegalRegister;

use Illuminate\Http\Request;
use App\Models\Admin\Master\Line;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Department;
use Yajra\DataTables\Exceptions\Exception;
use App\Models\Admin\LegalRegister\LegalRegister;
use App\Models\Admin\Master\BusinessUnitManagement;
use App\Models\Admin\LegalRegister\LegalRegisterAct;
use App\Models\Admin\LegalRegister\Legalregistercar;

class LegalRegisterDashboardController extends Controller
{
    private $LegalRegister;
    private $line;
    private $business_unit;
    private $location;
    private $department;
    private $legalRegisterAct;
    private $legalRegisterCar;




    public function __construct()
    {
        $this->LegalRegister = new LegalRegister();
        $this->business_unit = new BusinessUnitManagement();
        $this->line = new Line();
        $this->location = new Location();
        $this->department = new Department();
        $this->legalRegisterAct = new LegalRegisterAct();
        $this->legalRegisterCar = new Legalregistercar();
    }


    public function indexDashboard()
    {
        try {

            $business_unit = $this->business_unit->getAllBusinessUnit();
            $locations = $this->location->getAllLocations();
            $departments = $this->department->getAllDepartment();
            $line = $this->line->getAllLine();
            $legal_register_act_name = $this->legalRegisterAct->getLegalRegisterActName();

            $data = array(
                'business_unit' => $business_unit,
                'locations' => $locations,
                'departments' => $departments,
                'lineData' => $line,
                'legal_register_act_name' => $legal_register_act_name,

            );

            return view('admin.legal_register.legal_register_act.dashboard', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }


    public function DisplayLegalRegisterFormStatus(Request $request)
    {
        try {
            $legal_act_status = $this->legalRegisterAct->DisplayLegalRegisterFormStatus();
            $data = array(
                'legal_act_status' => $legal_act_status,
            );
            return response()->json($data);
        } catch (Exception $ex) {
            report($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }


    public function DisplayLegalRegisterOpenClose(Request $request)
    {
        try {
            $statusData = $this->legalRegisterAct->DisplayLegalRegisterOpenCloseReport();

            $formattedData = [
                'series' => array_values($statusData),
                'labels' => array_keys($statusData)
            ];

            return view('admin.legal_register.dashboard_chart.legal_register_open_close', compact('formattedData'));
        } catch (Exception $ex) {
            report($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }

    public function DisplayLegalRegisterStatusWise(Request $request)
    {
        try {

            $statusData = $this->legalRegisterAct->DisplayLegalRegisterStatusWiseReport();

            $formattedData = [
                'labels' => array_keys($statusData),
                'series' => array_values($statusData)
            ];
            return view('admin.legal_register.dashboard_chart.legal_register_status_wise', compact('formattedData'));
        } catch (Exception $ex) {
            report($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }

    public function DisplayLegalRegisterMonthWiseCount(Request $request)
    {
        try {

            $legal_form_month_wise = $this->legalRegisterAct->DisplayLegalRegisterMonthWiseCount();

            $data = array(
                'legal_form_month_wise' => $legal_form_month_wise
            );

            return view('admin.legal_register.dashboard_chart.legal_register_status_month_wise', $data);
        } catch (Exception $ex) {
            report($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }


    // legal car
    public function DisplayLegalRegisterCarCardStatus()
    {
        try {
            $legal_car_status = $this->legalRegisterCar->DisplayLegalRegisterCarCardStatus();

            $data = array(
                'legal_car_status' => $legal_car_status,
            );
            return response()->json($data);
        } catch (Exception $ex) {
            report($ex);
            return response()->json(['error' => 'somethings went wong'], 500);
        }
    }


    public function DisplayBusinessMonthiWiseStatus(Request $request)
    {
        try {

            $businessUnits = DB::table('master_businees_unit_management')
                ->where('status', 1)
                ->pluck('id', 'businees_unit_name');
            $monthWiseData = [];


            foreach ($businessUnits as $unitName => $buId) {
                $monthWiseData[$unitName] = [
                    'data' => $this->legalRegisterCar->DisplayBusinessMonthiWiseStatus($buId),
                    'encrypted_id' => ($buId)
                ];
            }

            $chartData = [
                'series' => [],
                'categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
            ];

            foreach ($monthWiseData as $unitName => $data) {
                $chartData['series'][] = [
                    'name' => $unitName,
                    'data' => $data['data'],
                    'encrypted_id' => $data['encrypted_id']
                ];
            }


            return view('admin.legal_register.dashboard_chart.legal_register_car_month_wise', compact('chartData'));
        } catch (Exception $e) {
            report($e);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }


    public function DisplayLegalRegisterCarStatusWise()
    {
        try {

            $legal_car_status_wise = $this->legalRegisterCar->DisplayLegalCarStatusWise();

            $formattedData = [
                'labels' => array_keys($legal_car_status_wise),
                'series' => array_values($legal_car_status_wise)
            ];


            return view('admin.legal_register.dashboard_chart.legal_register_car_status_wise', compact('formattedData'));
        } catch (Exception $ex) {
            report($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }


    public function DisplayLegalRegisterCarOpenClose()
    {
        try {
            $legal_car_oprn_close = $this->legalRegisterCar->DisplayLegalCarOpenClose();

            $formattedData = [
                'series' => array_values($legal_car_oprn_close),
                'labels' => array_keys($legal_car_oprn_close)
            ];


            return view('admin.legal_register.dashboard_chart.legal_register_car_open_close', compact('formattedData'));
        } catch (Exception $ex) {
            report($ex);
            return response()->json(['error', 'Something went wrong'], 500);
        }
    }


    public function DisplayLegalRegisterCarAgingStatus(Request $request)
    {
        try {
            $fromDate = $request->input('Fromdate');
            $toDate = $request->input('Todate');

            $action_status = $this->legalRegisterCar->getLegalCarAgingStatus($fromDate, $toDate);
            $url = admin_url('legal-register/legal-register-car/list');

            return view('admin.legal_register.dashboard_chart.legal_register_car_aging_status', [
                'action_status' => $action_status,
                'url' => $url
            ]);
        } catch (Exception $ex) {
            report($ex);
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
}
