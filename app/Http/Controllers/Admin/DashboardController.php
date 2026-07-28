<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

use App\Models\User;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Department;
use App\Models\Contractor\Contractor;
use App\Models\Audit\Audit_Plan_Model;
use App\Models\Inspection\Inspection_Model;
use App\Models\Policy_Management\Policy\Policy_Main_Model;
use App\Models\Safety_Models\Safety_Ppe_Stock_Model;
use App\Models\Chemical_Model\Chem_Stock_Model;
use App\Models\Waste_Management\Waste_Management_Model;
use App\Models\Machinery_Management\Mach_Machinery_Model;
use App\Models\Legal_Compliance\Legal_Compliance_Model;
use App\Models\Admin\Hira_management\Hira_Model;

use App\Models\Document_management\Document_Manage_Model;
use App\Models\safety_meeting\Meeting_Model;
use App\Models\Ptw\Permit\Ptw_General_Permit;
use Illuminate\Support\Facades\Crypt;
use App\Models\Admin\Observation\Observation_Model;
use App\Models\Admin\Incident\Notification\Incident_Notification;
use App\Models\Training_Management\HSEInduction;
use App\Models\Training_Management\Visitor;
use App\Models\Training_Management\Training;
use App\Models\Training_Management\ToolBox;
use App\Models\Emergency\Emergency_Alert_Model;


class DashboardController extends Controller
{
    private $User;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $contractor;
    private $employee;
    private $audit_plan;
    private $inspection;
    private $policy;
    private $stock;
    private $chem_stock;
    private $machine;
    private $legal;
    private $hira;
    private $manage_document;
    private $meeting;
    private $ptw_general_permit;
    private $observation;
    private $projects;
    private $inc_notif;
    private $hse_induction;
    private $visitor;
    private $training;
    private $tool;
    private $waste_management;
    private $supplier;
    private $emergency_alert;


    public function __construct()
    {
        $this->User = new User();
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->employee = new Employee();
        $this->contractor = new Contractor();
        $this->audit_plan = new Audit_Plan_Model();
        $this->inspection = new Inspection_Model();
        $this->policy = new Policy_Main_Model();
        $this->stock = new Safety_Ppe_Stock_Model();
        $this->chem_stock = new Chem_Stock_Model();
        $this->waste_management = new Waste_Management_Model();
        $this->machine = new Mach_Machinery_Model();
        $this->legal = new Legal_Compliance_Model();
        $this->manage_document = new Document_Manage_Model();
        $this->meeting = new Meeting_Model();
        $this->hira = new Hira_Model();
        $this->ptw_general_permit = new Ptw_General_Permit();
        $this->observation = new Observation_Model();
        $this->inc_notif = new Incident_Notification();
        $this->hse_induction = new HSEInduction();
        $this->visitor = new Visitor();
        $this->training = new Training();
        $this->tool = new ToolBox();
        $this->emergency_alert = new Emergency_Alert_Model();
    }

    public function indexDashboard(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $data = [];
            if (
                in_array(ROLE_SUPERADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_ADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_NORMALUSER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_VERIFIER, getUserRoleId(Auth::id()))||
                in_array(ROLE_REVIEWER, getUserRoleId(Auth::id()))||
                in_array(ROLE_APPROVAL, getUserRoleId(Auth::id()))||
                in_array(ROLE_DEPT_HEAD, getUserRoleId(Auth::id()))

            ) {
            $masterLink = [
                [
                    'link' => 'company/list',
                    'name' => __('dashboard.dashboard_company_link'),
                    'count' => gettotalCount('company'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
                 [
                    'link' => 'location/list',
                    'name' => __('dashboard.dashboard_location_link'),
                    'count' => gettotalCount('location'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
                [
                    'link' => 'unit/list',
                    'name' => __('dashboard.dashboard_unit_link'),
                    'count' => gettotalCount('unit'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
                 [
                    'link' => 'department/list',
                    'name' => __('dashboard.dashboard_department_link'),
                    'count' => gettotalCount('department'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
                [
                    'link' => 'employee/list',
                    'name' => __('dashboard.dashboard_employee_link'),
                    'count' => gettotalCount('employee'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
                 [
                    'link' => 'contractor/list',
                    'name' => __('dashboard.dashboard_contractor_link'),
                    'count' => gettotalCount('contractor'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
                 [
                        'link' => 'observation/list',
                        'name' => __('dashboard.dashboard_observation_link'),
                        'count' => gettotalCount('observation'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                      [
                        'link' => 'meeting/list',
                        'name' => __('dashboard.dashboard_safety_meeting_link'),
                        'count' => gettotalCount('meeting'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                 [
                    'link' => 'audit/audit_plan/list',
                    'name' => __('dashboard.dashboard_audit_plan_link'),
                    'count' => gettotalCount('audit_plan'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
                [
                    'link' => 'monthly_inspection/list',
                    'name' => __('dashboard.dashboard_inspection_link'),
                    'count' => gettotalCount('inspection'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
                [
                        'link' => 'ptw/general_work_permit_list',
                        'name' => __('dashboard.dashboard_general_permit_link'),
                        'count' => gettotalCount('general'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                [
                    'link' => 'policy/policylist',
                    'name' => __('dashboard.dashboard_policy_link'),
                    'count' => gettotalCount('policy'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
                 [
                    'link' => 'safety/ppe/stock',
                    'name' => __('dashboard.dashboard_safety_equipment_stock_link'),
                    'count' => gettotalCount('safety_stock'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],
                [
                        'link' => 'chemical/stock',
                        'name' => __('dashboard.dashboard_chemical_stock_link'),
                        'count' => gettotalCount('chemical_stock'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                ],
                [
                    'link' => 'waste_management/disposal',
                    'name' => __('dashboard.dashboard_waste_management_link'),
                    'count' => gettotalCount('waste'),
                    'icon' => 'bx bx-message-square-detail',
                    'icon_color' => 'text-primary',
                ],

                  [
                        'link' => 'machinary/machine',
                        'name' => __('dashboard.dashboard_machine_link'),
                        'count' => gettotalCount('machine'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                     [
                        'link' => 'legal_compliance/list',
                        'name' => __('dashboard.dashboard_legal_compliance_link'),
                        'count' => gettotalCount('legal'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],

                     [
                        'link' => 'manage_document/list',
                        'name' => __('dashboard.dashboard_document_link'),
                        'count' => gettotalCount('managedoc'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],

                    [
                        'link' => 'incident/reporting/list',
                        'name' => __('dashboard.dashboard_monthly_incident_link'),
                        'count' => gettotalCount('Monthly Incident'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],

            ];

            $companyList  = $this->company->where('status', '1')->get();


            $data = [
                'masterLink' => $masterLink,
                'companyList' => $companyList,

            ];
        }
        return view('admin.dashboard.dashboard', $data);
    }
    }

    public function AdminDisplayCardDashboard(Request $request)
    {
        try {

            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $CompanyCard = $this->company->getcompanyCardStatus(
                $company_id,$start_date,$end_date
            );
            $LocationCard = $this->location->getLocationCardStatus(
                $company_id,  $location_id,$start_date,$end_date
            );
            $UnitCard = $this->unit->getUnitCardStatus(
                $company_id, $location_id,$unit_id ,$start_date,$end_date
            );
            $DepartmentCard = $this->department->getDepartmentCardStatus(
                $company_id, $location_id,$unit_id,$department_id,$start_date,$end_date
            );
            $EmployeeCard = $this->employee->getEmployeeCardStatus(
                $company_id, $location_id,$unit_id,$department_id,$start_date,$end_date
            );
            $ContractorCard = $this->contractor->getContractorCardStatus(
                $company_id, $location_id,$unit_id,$department_id,$start_date,$end_date
            );
            $AuditPlanStatus = $this->audit_plan->getAuditPlanCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
             $InspectionStatus = $this->inspection->getInspectionCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
              $GeneralStatus = $this->ptw_general_permit->getGeneralCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
             $PolicyCard = $this->policy->getPolicyCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            $StockStatus = $this->stock->getStockcount(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            $ChemStockStatus = $this->chem_stock->getStockcount(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            $WasteCard = $this->waste_management->getWasteCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
             $MeetingStatus = $this->meeting->getMeetingcount(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
             $MachineCard = $this->machine->getscheCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
             $LegalCard = $this->legal->getLegalCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            $HiraCard = $this->hira->getHiraCardStatus(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
             $MangeDocCard = $this->manage_document->getManDocCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
             $ObservationStatus = $this->observation->getObservationcount(
                $company_id, $location_id, $unit_id, $department_id,$start_date,$end_date
            );
            $inductionCount = $this->hse_induction->getInductionCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            $visitorCount = $this->visitor->getVisitorCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            $IncidentStatus = $this->inc_notif->getIncidentCardStatus($company_id, $location_id, $unit_id, $department_id,$start_date,$end_date);
            $trainingCount = $this->training->getTrainingCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            $toolCount = $this->tool->getToolCardStatus($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            $EmergencyStatus = $this->emergency_alert->getEmergencyCardStatus($company_id, $location_id, $unit_id, $department_id,$start_date,$end_date);

            return response()->json([
                'CompanyCard' => $CompanyCard,
                'LocationCard' => $LocationCard,
                'UnitCard' => $UnitCard,
                'DepartmentCard' => $DepartmentCard,
                'EmployeeCard' => $EmployeeCard,
                'ContractorCard' => $ContractorCard,
                'AuditPlanStatus' => $AuditPlanStatus,
                'InspectionStatus' => $InspectionStatus,
                'GeneralStatus' => $GeneralStatus,
                'PolicyCard' => $PolicyCard,
                'HiraCard' => $HiraCard,
                'StockStatus' => $StockStatus,
                'ChemStockStatus' => $ChemStockStatus,
                'WasteCard' => $WasteCard,
                'MeetingStatus' => $MeetingStatus,
                'MachineCard' => $MachineCard,
                'LegalCard' => $LegalCard,
                'MangeDocCard' => $MangeDocCard,
                'ObservationStatus' => $ObservationStatus,
                'Incident_status' => $IncidentStatus,
                'inductionCount' => $inductionCount,
                'visitorCount' => $visitorCount,
                'trainingCount' => $trainingCount,
                'toolCount' => $toolCount,
                'EmergencyStatus' => $EmergencyStatus,

            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('common.something_went_wrong_short')], 500);
        }
    }

}