<?php

use App\Http\Controllers\API\InspectionApiController;
use App\Http\Controllers\API\IncidentApiController;
use App\Http\Controllers\API\AuditApiController;
use App\Http\Controllers\API\LoginController;
use App\Http\Controllers\API\Risk\RiskApiController;
use App\Http\Controllers\API\DashboardApiController;
use App\Http\Controllers\API\Admin\MasterApiController;
use App\Http\Controllers\API\Admin\AdminApiController;
use App\Http\Controllers\API\TaskApiController;
use App\Http\Controllers\API\TrainingApiController;
use App\Http\Controllers\API\SafetyApiController;
use App\Http\Controllers\API\ChemicalApiController;
use App\Http\Controllers\API\WasteApiController;
use App\Http\Controllers\API\MachineryApiController;
use App\Http\Controllers\API\DocumentApiController;
use App\Http\Controllers\API\CarbonApiController;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    //     Route::post('login', [LoginController::class, 'login']);
    //     Route::post('password/forgot', [LoginController::class, 'forgotPassword']);
    //     Route::post('password/otp', [LoginController::class, 'passwordOtp']);
    //     Route::post('password/change', [LoginController::class, 'passwordChange']);

    Route::post('/login', [LoginController::class, 'login']);
    Route::middleware('auth:api')->group(function () {

        Route::get('/profile', function () {
            return auth()->user();
        });


        Route::get('/inspection/add-data', [InspectionApiController::class, 'add']);
        Route::post('monthly-inspection/store', [InspectionApiController::class, 'storeInspection']);
        Route::get('/monthly-inspection/list', [InspectionApiController::class, 'InspectionList']);
        Route::post('monthly-inspection/delete', [InspectionApiController::class, 'deleteInspection']);
        Route::get('monthly-inspection/edit/{ins_auto_id}', [InspectionApiController::class, 'edit']);
        Route::post('monthly-inspection/update/{ins_auto_id}', [InspectionApiController::class, 'update']);
        Route::get('monthly-inspection/view/{id}', [InspectionApiController::class, 'inspectionView']);

        Route::get('incident/add', [IncidentApiController::class, 'addIncident']);
        Route::post('incident/store', [IncidentApiController::class, 'storeIncident']);
        Route::get('/incident/list', [IncidentApiController::class, 'IncidentList']);
        Route::get('incident/view/{id}', [IncidentApiController::class, 'incidentView']);
        Route::post('incident/delete', [IncidentApiController::class, 'deleteIncident']);
        Route::get('incident/edit/{id}', [IncidentApiController::class, 'editIncident']);
        Route::post('incident/update/{id}', [IncidentApiController::class, 'updateIncident']);

        Route::get('audit/add', [AuditApiController::class, 'addAudit']);
        Route::post('audit/store', [AuditApiController::class, 'storeAudit']);
        Route::get('audit/list', [AuditApiController::class, 'AuditList']);
        Route::post('audit/delete', [AuditApiController::class, 'deleteAudit']);
        Route::get('audit/view/{id}', [AuditApiController::class, 'viewAudit']);
        Route::get('audit/edit/{id}', [AuditApiController::class, 'editAudit']);
        Route::post('audit/update/{id}', [AuditApiController::class, 'updateAudit']);
        Route::get('audit/ca-report/{id}', [AuditApiController::class, 'caReport']);
        Route::post('audit/ca-report/store', [AuditApiController::class, 'storereport']);
        Route::get('audit/report-view/{id}', [AuditApiController::class, 'reportview']);
        Route::post('audit/report/delete', [AuditApiController::class, 'deleteAuditReport']);
        Route::get('audit/ca-report-edit/{id}', [AuditApiController::class, 'caReportEdit']);
        Route::post('audit/report-edit/update', [AuditApiController::class, 'auditReportUpdate']);
        Route::get('auditreport/list', [AuditApiController::class, 'AuditReportList']);

        

        Route::get('risk/add', [RiskApiController::class, 'Add']);
        Route::post('risk/store', [RiskApiController::class, 'store']);
        Route::get('risk/list', [RiskApiController::class, 'hiraList']);
        Route::get('risk/edit/{id}', [RiskApiController::class, 'edit']);
        Route::post('risk/update/{id}', [RiskApiController::class, 'update']);
        Route::post('risk/delete', [RiskApiController::class, 'deleteHira']);
        Route::get('risk/view/{id}', [RiskApiController::class, 'viewHira']);
        Route::post('risk/saveca', [RiskApiController::class, 'saveCADetails']);
        Route::get('risk/matrix/list', [RiskApiController::class, 'riskMatrixList']);

        // Dashboards
        Route::get('dashboard', [DashboardApiController::class, 'index']);
        Route::get('dashboard/cards', [DashboardApiController::class, 'cards']);

        // Administration - Masters
        Route::get('admin/company/list', [MasterApiController::class, 'companyList']);
        Route::post('admin/company/store', [MasterApiController::class, 'companyStore']);
        Route::get('admin/company/view/{id}', [MasterApiController::class, 'companyView']);
        Route::post('admin/company/update/{id}', [MasterApiController::class, 'companyUpdate']);
        Route::post('admin/company/delete', [MasterApiController::class, 'companyDelete']);

        Route::get('admin/location/list', [MasterApiController::class, 'locationList']);
        Route::post('admin/location/store', [MasterApiController::class, 'locationStore']);
        Route::get('admin/location/view/{id}', [MasterApiController::class, 'locationView']);
        Route::post('admin/location/update/{id}', [MasterApiController::class, 'locationUpdate']);
        Route::post('admin/location/delete', [MasterApiController::class, 'locationDelete']);

        Route::get('admin/unit/list', [MasterApiController::class, 'unitList']);
        Route::post('admin/unit/store', [MasterApiController::class, 'unitStore']);
        Route::get('admin/unit/view/{id}', [MasterApiController::class, 'unitView']);
        Route::post('admin/unit/update/{id}', [MasterApiController::class, 'unitUpdate']);
        Route::post('admin/unit/delete', [MasterApiController::class, 'unitDelete']);

        Route::get('admin/department/list', [MasterApiController::class, 'departmentList']);
        Route::post('admin/department/store', [MasterApiController::class, 'departmentStore']);
        Route::get('admin/department/view/{id}', [MasterApiController::class, 'departmentView']);
        Route::post('admin/department/update/{id}', [MasterApiController::class, 'departmentUpdate']);
        Route::post('admin/department/delete', [MasterApiController::class, 'departmentDelete']);

        Route::get('admin/designation/list', [MasterApiController::class, 'designationList']);
        Route::post('admin/designation/store', [MasterApiController::class, 'designationStore']);
        Route::get('admin/designation/view/{id}', [MasterApiController::class, 'designationView']);
        Route::post('admin/designation/update/{id}', [MasterApiController::class, 'designationUpdate']);
        Route::post('admin/designation/delete', [MasterApiController::class, 'designationDelete']);

        Route::get('admin/project-master/list', [MasterApiController::class, 'projectList']);
        Route::post('admin/project-master/store', [MasterApiController::class, 'projectStore']);
        Route::get('admin/project-master/view/{id}', [MasterApiController::class, 'projectView']);
        Route::post('admin/project-master/update/{id}', [MasterApiController::class, 'projectUpdate']);
        Route::post('admin/project-master/delete', [MasterApiController::class, 'projectDelete']);

        // Administration - Employees, Contractors, Roles & Notifications
        Route::get('admin/employee/add', [AdminApiController::class, 'employeeAdd']);
        Route::get('admin/employee/list', [AdminApiController::class, 'employeeList']);
        Route::post('admin/employee/store', [AdminApiController::class, 'employeeStore']);
        Route::get('admin/employee/view/{id}', [AdminApiController::class, 'employeeView']);
        Route::post('admin/employee/update/{id}', [AdminApiController::class, 'employeeUpdate']);
        Route::post('admin/employee/delete', [AdminApiController::class, 'employeeDelete']);

        Route::get('admin/contractor/list', [AdminApiController::class, 'contractorList']);
        Route::post('admin/contractor/store', [AdminApiController::class, 'contractorStore']);
        Route::get('admin/contractor/view/{id}', [AdminApiController::class, 'contractorView']);
        Route::post('admin/contractor/update/{id}', [AdminApiController::class, 'contractorUpdate']);
        Route::post('admin/contractor/delete', [AdminApiController::class, 'contractorDelete']);

        Route::get('admin/role/list', [AdminApiController::class, 'roleList']);
        Route::get('admin/notification/list', [AdminApiController::class, 'notificationList']);

        // Project Management & Tasks
        Route::get('project/add', [TaskApiController::class, 'projectAdd']);
        Route::post('project/store', [TaskApiController::class, 'projectStore']);
        Route::get('project/list', [TaskApiController::class, 'projectList']);
        Route::get('project/view/{id}', [TaskApiController::class, 'projectView']);
        Route::post('project/update/{id}', [TaskApiController::class, 'projectUpdate']);
        Route::post('project/delete', [TaskApiController::class, 'projectDelete']);
        Route::get('project/assigntask', [TaskApiController::class, 'assigntask']);
        Route::post('task/store', [TaskApiController::class, 'task_store']);
        Route::get('task/list', [TaskApiController::class, 'taskList']);
        Route::get('task/view/{id}', [TaskApiController::class, 'taskView']);
        Route::post('task/update/{id}', [TaskApiController::class, 'taskUpdate']);
        Route::post('task/delete', [TaskApiController::class, 'taskDelete']);
        Route::post('task/saveca', [TaskApiController::class, 'taskSaveCa']);
        Route::post('task/reassign', [TaskApiController::class, 'taskReassign']);

        // Certificate Management
        Route::get('training/add', [TrainingApiController::class, 'add']);
        Route::post('training/store', [TrainingApiController::class, 'store']);
        Route::get('training/list', [TrainingApiController::class, 'list']);
        Route::get('training/view/{tr_auto_id}', [TrainingApiController::class, 'view']);
        Route::get('training/edit/{id}', [TrainingApiController::class, 'edit']);
        Route::post('training/update/{id}', [TrainingApiController::class, 'update']);
        Route::post('training/delete', [TrainingApiController::class, 'delete']);

        Route::get('training/induction/add', [TrainingApiController::class, 'inductionAdd']);
        Route::get('training/induction/list', [TrainingApiController::class, 'inductionList']);
        Route::post('training/induction/store', [TrainingApiController::class, 'inductionStore']);
        Route::get('training/induction/view/{id}', [TrainingApiController::class, 'inductionView']);
        Route::get('training/induction/edit/{id}', [TrainingApiController::class, 'inductionEdit']);
        Route::post('training/induction/update/{id}', [TrainingApiController::class, 'inductionUpdate']);
        Route::post('training/induction/delete', [TrainingApiController::class, 'inductionDelete']);

        Route::get('training/toolbox/add', [TrainingApiController::class, 'toolboxAdd']);
        Route::get('training/toolbox/list', [TrainingApiController::class, 'toolboxList']);
        Route::post('training/toolbox/store', [TrainingApiController::class, 'toolboxStore']);
        Route::get('training/toolbox/view/{id}', [TrainingApiController::class, 'toolboxView']);
        Route::get('training/toolbox/edit/{id}', [TrainingApiController::class, 'toolboxEdit']);
        Route::post('training/toolbox/update/{id}', [TrainingApiController::class, 'toolboxUpdate']);
        Route::post('training/toolbox/delete', [TrainingApiController::class, 'toolboxDelete']);

        Route::get('training/visitor/add', [TrainingApiController::class, 'visitorAdd']);
        Route::get('training/visitor/list', [TrainingApiController::class, 'visitorList']);
        Route::post('training/visitor/store', [TrainingApiController::class, 'visitorStore']);
        Route::get('training/visitor/view/{id}', [TrainingApiController::class, 'visitorView']);
        Route::get('training/visitor/edit/{id}', [TrainingApiController::class, 'visitorEdit']);
        Route::post('training/visitor/update/{id}', [TrainingApiController::class, 'visitorUpdate']);
        Route::post('training/visitor/delete', [TrainingApiController::class, 'visitorDelete']);

        // Equipment Management (Stock & Handling)
        Route::get('safety/stock/add', [SafetyApiController::class, 'stockAdd']);
        Route::get('safety/stock/list', [SafetyApiController::class, 'stockList']);
        Route::get('safety/stock/equip-list', [SafetyApiController::class, 'equipList']);
        Route::post('safety/stock/store', [SafetyApiController::class, 'stockStore']);
        Route::get('safety/stock/view/{id}', [SafetyApiController::class, 'stockView']);
        Route::get('safety/stock/edit/{id}', [SafetyApiController::class, 'stockEdit']);
        Route::post('safety/stock/update/{id}', [SafetyApiController::class, 'stockUpdate']);
        Route::post('safety/stock/delete', [SafetyApiController::class, 'stockDelete']);

        Route::get('safety/issue/add', [SafetyApiController::class, 'issueAdd']);
        Route::get('safety/issue/list', [SafetyApiController::class, 'issueList']);
        Route::post('safety/issue/store', [SafetyApiController::class, 'issueStore']);
        Route::get('safety/issue/view/{id}', [SafetyApiController::class, 'issueView']);
        Route::post('safety/issue/delete', [SafetyApiController::class, 'issueDelete']);

        Route::get('safety/return/add', [SafetyApiController::class, 'returnAdd']);
        Route::get('safety/return/list', [SafetyApiController::class, 'returnList']);
        Route::post('safety/return/store', [SafetyApiController::class, 'returnStore']);
        Route::get('safety/return/view/{id}', [SafetyApiController::class, 'returnView']);
        Route::post('safety/return/delete', [SafetyApiController::class, 'returnDelete']);
        Route::get('safety/usable/list', [SafetyApiController::class, 'unusableList']);
        Route::get('safety/usable/view/{emp_id}', [SafetyApiController::class, 'unusableView']);

        // Chemical Management (Stock & Handling)
        Route::get('chemical/stock/add', [ChemicalApiController::class, 'stockAdd']);
        Route::get('chemical/stock/list', [ChemicalApiController::class, 'stockList']);
        Route::get('chemical/stock/chem-list', [ChemicalApiController::class, 'chemList']);
        Route::post('chemical/stock/store', [ChemicalApiController::class, 'stockStore']);
        Route::get('chemical/stock/view/{id}', [ChemicalApiController::class, 'stockView']);
        Route::get('chemical/stock/edit/{id}', [ChemicalApiController::class, 'stockEdit']);
        Route::post('chemical/stock/update/{id}', [ChemicalApiController::class, 'stockUpdate']);
        Route::post('chemical/stock/delete', [ChemicalApiController::class, 'stockDelete']);

        Route::get('chemical/issue/add', [ChemicalApiController::class, 'issueAdd']);
        Route::get('chemical/issue/list', [ChemicalApiController::class, 'issueList']);
        Route::post('chemical/issue/store', [ChemicalApiController::class, 'issueStore']);
        Route::get('chemical/issue/view/{id}', [ChemicalApiController::class, 'issueView']);
        Route::post('chemical/issue/delete', [ChemicalApiController::class, 'issueDelete']);

        Route::get('chemical/return/add', [ChemicalApiController::class, 'returnAdd']);
        Route::get('chemical/return/list', [ChemicalApiController::class, 'returnList']);
        Route::post('chemical/return/store', [ChemicalApiController::class, 'returnStore']);
        Route::get('chemical/return/view/{id}', [ChemicalApiController::class, 'returnView']);
        Route::post('chemical/return/delete', [ChemicalApiController::class, 'returnDelete']);
        Route::get('chemical/usable/list', [ChemicalApiController::class, 'unusableList']);
        Route::get('chemical/usable/view/{emp_id}', [ChemicalApiController::class, 'unusableView']);

        // Waste Management
        Route::get('waste/masters', [WasteApiController::class, 'masterData']);
        Route::post('waste/category/store', [WasteApiController::class, 'categoryStore']);
        Route::post('waste/subcategory/store', [WasteApiController::class, 'subcategoryStore']);
        Route::post('waste/type/store', [WasteApiController::class, 'wasteTypeStore']);
        Route::post('waste/uom/store', [WasteApiController::class, 'uomStore']);
        Route::post('waste/vendor/store', [WasteApiController::class, 'vendorStore']);
        Route::get('waste/add', [WasteApiController::class, 'add']);
        Route::get('waste/list', [WasteApiController::class, 'list']);
        Route::post('waste/store', [WasteApiController::class, 'store']);
        Route::get('waste/view/{id}', [WasteApiController::class, 'view']);
        Route::post('waste/update/{id}', [WasteApiController::class, 'update']);
        Route::post('waste/delete', [WasteApiController::class, 'delete']);
        Route::get('waste/report/list', [WasteApiController::class, 'reportList']);
        Route::post('waste/report/store', [WasteApiController::class, 'reportStore']);
        Route::post('waste/report/delete', [WasteApiController::class, 'reportDelete']);

        // Machinery Management
        Route::get('machinery/masters', [MachineryApiController::class, 'masterData']);
        Route::get('machinery/add', [MachineryApiController::class, 'machineAdd']);
        Route::get('machinery/list', [MachineryApiController::class, 'machineList']);
        Route::post('machinery/store', [MachineryApiController::class, 'machineStore']);
        Route::get('machinery/view/{id}', [MachineryApiController::class, 'machineView']);
        Route::post('machinery/update/{id}', [MachineryApiController::class, 'machineUpdate']);
        Route::post('machinery/delete', [MachineryApiController::class, 'machineDelete']);
        Route::get('machinery/schedule/add', [MachineryApiController::class, 'scheduleAdd']);
        Route::get('machinery/schedule/list', [MachineryApiController::class, 'scheduleList']);
        Route::post('machinery/schedule/store', [MachineryApiController::class, 'scheduleStore']);
        Route::get('machinery/schedule/view/{id}', [MachineryApiController::class, 'scheduleView']);
        Route::post('machinery/schedule/update/{id}', [MachineryApiController::class, 'scheduleUpdate']);
        Route::post('machinery/schedule/delete', [MachineryApiController::class, 'scheduleDelete']);

        // Document Management
        Route::get('document/type/list', [DocumentApiController::class, 'typeList']);
        Route::post('document/type/store', [DocumentApiController::class, 'typeStore']);
        Route::post('document/type/delete', [DocumentApiController::class, 'typeDelete']);
        Route::get('document/add', [DocumentApiController::class, 'add']);
        Route::get('document/list', [DocumentApiController::class, 'list']);
        Route::post('document/store', [DocumentApiController::class, 'store']);
        Route::get('document/view/{id}', [DocumentApiController::class, 'view']);
        Route::post('document/update/{id}', [DocumentApiController::class, 'update']);
        Route::post('document/delete', [DocumentApiController::class, 'delete']);
        Route::get('document/assign/add', [DocumentApiController::class, 'assignAdd']);
        Route::get('document/assign/list', [DocumentApiController::class, 'assignList']);
        Route::post('document/assign/store', [DocumentApiController::class, 'assignStore']);
        Route::get('document/assign/view/{id}', [DocumentApiController::class, 'assignView']);
        Route::post('document/assign/delete', [DocumentApiController::class, 'assignDelete']);

        // Carbon Footprint
        Route::get('carbon/masters', [CarbonApiController::class, 'masterData']);
        Route::get('carbon/usage/add', [CarbonApiController::class, 'usageAdd']);
        Route::get('carbon/usage/list', [CarbonApiController::class, 'usageList']);
        Route::post('carbon/usage/store', [CarbonApiController::class, 'usageStore']);
        Route::get('carbon/usage/view/{id}', [CarbonApiController::class, 'usageView']);
        Route::post('carbon/usage/update/{id}', [CarbonApiController::class, 'usageUpdate']);
        Route::post('carbon/usage/delete', [CarbonApiController::class, 'usageDelete']);
        Route::get('carbon/lca-report/list', [CarbonApiController::class, 'lcaReportList']);
        Route::post('carbon/lca-report/store', [CarbonApiController::class, 'lcaReportStore']);
        Route::get('carbon/summary', [CarbonApiController::class, 'summary']);
    });
});
