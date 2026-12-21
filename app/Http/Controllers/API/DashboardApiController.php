<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Department;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Contractor\Contractor;
use App\Models\Audit\Audit_Plan_Model;
use App\Models\Inspection\Inspection_Model;
use App\Models\Safety_Models\Safety_Ppe_Stock_Model;
use App\Models\Chemical_Model\Chem_Stock_Model;
use App\Models\Waste_Management\Waste_Management_Model;
use App\Models\Machinery_Management\Mach_Machinery_Model;
use App\Models\Admin\Hira_management\Hira_Model;
use App\Models\Document_management\Document_Manage_Model;
use App\Models\Admin\Incident\Notification\Incident_Notification;
use App\Models\Training_Management\HSEInduction;
use App\Models\Training_Management\Visitor;
use App\Models\Training_Management\Training;
use App\Models\Training_Management\ToolBox;

class DashboardApiController extends Controller
{
    private $company;
    private $location;
    private $unit;
    private $department;
    private $contractor;
    private $employee;
    private $audit_plan;
    private $inspection;
    private $stock;
    private $chem_stock;
    private $machine;
    private $hira;
    private $manage_document;
    private $inc_notif;
    private $hse_induction;
    private $visitor;
    private $training;
    private $tool;
    private $waste_management;

    public function __construct()
    {
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->employee = new Employee();
        $this->contractor = new Contractor();
        $this->audit_plan = new Audit_Plan_Model();
        $this->inspection = new Inspection_Model();
        $this->stock = new Safety_Ppe_Stock_Model();
        $this->chem_stock = new Chem_Stock_Model();
        $this->waste_management = new Waste_Management_Model();
        $this->machine = new Mach_Machinery_Model();
        $this->manage_document = new Document_Manage_Model();
        $this->hira = new Hira_Model();
        $this->inc_notif = new Incident_Notification();
        $this->hse_induction = new HSEInduction();
        $this->visitor = new Visitor();
        $this->training = new Training();
        $this->tool = new ToolBox();
    }

    public function index(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $summary = [
                'company_count' => gettotalCount('company'),
                'location_count' => gettotalCount('location'),
                'unit_count' => gettotalCount('unit'),
                'department_count' => gettotalCount('department'),
                'employee_count' => gettotalCount('employee'),
                'contractor_count' => gettotalCount('contractor'),
                'audit_plan_count' => gettotalCount('audit_plan'),
                'inspection_count' => gettotalCount('inspection'),
                'safety_stock_count' => gettotalCount('safety_stock'),
                'chemical_stock_count' => gettotalCount('chemical_stock'),
                'waste_count' => gettotalCount('waste'),
                'machine_count' => gettotalCount('machine'),
                'managedoc_count' => gettotalCount('managedoc'),
                'monthly_incident_count' => gettotalCount('Monthly Incident'),
            ];

            $companyList = $this->company->select('id', 'company_name')->where('status', '1')->get();

            return response()->json([
                'status' => true,
                'message' => 'Dashboard summary fetched successfully',
                'data' => [
                    'summary' => $summary,
                    'companyList' => $companyList,
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine()
            ], 500);
        }
    }

    public function cards(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $company_id = $request->input('company_id');
            $location_id = $request->input('location_id');
            $unit_id = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');

            $data = [
                'CompanyCard' => $this->company->getcompanyCardStatus($company_id, $start_date, $end_date),
                'LocationCard' => $this->location->getLocationCardStatus($company_id, $location_id, $start_date, $end_date),
                'UnitCard' => $this->unit->getUnitCardStatus($company_id, $location_id, $unit_id, $start_date, $end_date),
                'DepartmentCard' => $this->department->getDepartmentCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'EmployeeCard' => $this->employee->getEmployeeCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'ContractorCard' => $this->contractor->getContractorCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'AuditPlanStatus' => $this->audit_plan->getAuditPlanCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'InspectionStatus' => $this->inspection->getInspectionCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'HiraCard' => $this->hira->getHiraCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'StockStatus' => $this->stock->getStockcount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'ChemStockStatus' => $this->chem_stock->getStockcount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'WasteCard' => $this->waste_management->getWasteCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'MachineCard' => $this->machine->getscheCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'MangeDocCard' => $this->manage_document->getManDocCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'Incident_status' => $this->inc_notif->getIncidentCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'inductionCount' => $this->hse_induction->getInductionCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'visitorCount' => $this->visitor->getVisitorCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'trainingCount' => $this->training->getTrainingCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
                'toolCount' => $this->tool->getToolCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date),
            ];

            return response()->json([
                'status' => true,
                'message' => 'Dashboard card status fetched successfully',
                'data' => $data
            ], 200);
        } catch (Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine()
            ], 500);
        }
    }
}
