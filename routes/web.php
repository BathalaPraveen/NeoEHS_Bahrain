<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Cron\{CronController};
use App\Http\Controllers\Admin\EmployeeManagement\EmployeeController;
use App\Http\Controllers\Admin\ContractorManagement\ContractorController;
use App\Http\Controllers\Admin\{LoginController, NotificationController, AdminController, AdminSettingsController, DashboardController, HomePageImageController, SettingsController, LocalizationController, LoginPageImagesController, ProfileController, UserLogController, UserPermissionController, UserRoleController, UploadLogController, TestController, UserLoginDetailsController};
use App\Http\Controllers\Admin\Master\{CompanyController, LocationController, UnitController, DepartmentController, DesignationController, ProjectController};
use App\Http\Controllers\Admin\Observation\{Observation_Category, Observation_Activities_Controller, Observation_Controller, Observation_Dashboard};
use App\Http\Controllers\Machinery_Management\{Machinery_Master_Controller, Machinery_Schedule_Controller, Machinery_Dashboard_Controller};
use App\Http\Controllers\Policy_Management\{Policy_Category_Controller, Policy_Type_Controller, Policy_Version_Controller, Policy_Controller, Policy_Assign_Controller, Policy_Dashboard_Controller};

use App\Http\Controllers\Inspection\Inspection_Category;
use App\Http\Controllers\Inspection\Inspection_SubCategory;
use App\Http\Controllers\Inspection\Inspection_SubCategoryData;
use App\Http\Controllers\Inspection\Monthly_Controller;
use App\Http\Controllers\Inspection\Dashboard\Inspection_Dashboard;

use App\Http\Controllers\Admin\Incident\{Event_Relate, Event_Type, FishboneAnalysis};
use App\Http\Controllers\Admin\Hira_management\{RiskmatrixController, Hira_Controller, Hira_Atar_Controller, Hira_Dashboard_Controller};
use App\Http\Controllers\Waste_Management\{Waste_Category, Waste_Management_Controller, Waste_SubCategory, Waste_Uom, Waste_Vendor, Waste_Wastetype, Waste_Dashboard_Controller};
use App\Http\Controllers\Document_management\{Document_Type, Document_Manage_Controller, Document_Assign_Controller, Document_Dashboard_Controller};
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\Incident\Incident_Reporting;
use App\Http\Controllers\Admin\Incident\Investigation;
use App\Http\Controllers\Admin\Incident\Atar_Incident;
use App\Http\Controllers\Admin\Incident\Incident_Dashboard;
use App\Http\Controllers\Project_Management\Project_Controller;
use App\Http\Controllers\Project_Management\Project_Dashboard;
use App\Http\Controllers\Project_Management\Project_Task;
use App\Http\Controllers\Training_Management\MasterController;
use App\Http\Controllers\Training_Management\{VisitorController, HSEInductionController, ToolController, TrainingController, TrngDashboardController};
use App\Http\Controllers\safety_meeting\Meeting_Controller;
use App\Http\Controllers\safety_meeting\Meeting_Dashboard;
use App\Http\Controllers\Legal_Compliance\{Master, LegalCompliance_Controller, Legal_Dashboard_Controller};
use App\Http\Controllers\Audit\{Audit_type, Audit_Plan_Controller, Audit_Report_Controller, Audit_Atar_Controller, Audit_Dashboard_Controller};
use App\Http\Controllers\Chemicals\{Chem_Master_Controller, Chem_Main_Controller, Chem_Issue_Controller, Chem_Return_Controller};

use App\Http\Controllers\Safety_Management\Safety_Dashboard;
use App\Http\Controllers\Chemicals\Chemical_Dashboard;
use App\Http\Controllers\Safety_Management\Safety_Ppe_Master_Controller;
use App\Http\Controllers\Safety_Management\Safety_Ppe_Main_Controller;
use App\Http\Controllers\Safety_Management\Safety_Ppe_Issue_Controller;
use App\Http\Controllers\Safety_Management\Safety_Ppe_Return_Controller;
use App\Http\Controllers\Ptw\Masters\Ptw_Exc_Category;
use App\Http\Controllers\Ptw\Masters\Ptw_Check_Points;
use App\Http\Controllers\Ptw\Permit\Ptw_General;
use App\Http\Controllers\Ptw\Permit\Ptw_Hot_Permit;
use App\Http\Controllers\Ptw\Permit\Ptw_Height_Permit;
use App\Http\Controllers\Ptw\Permit\Ptw_Lifting_Permit;
use App\Http\Controllers\Ptw\Permit\Ptw_Excavation_Permit;
use App\Http\Controllers\Ptw\Permit\Ptw_Night_Permit;
use App\Http\Controllers\Ptw\Masters\Ptw_Gtw;
use App\Http\Controllers\Ptw\Masters\Ptw_Hwp;
use App\Http\Controllers\Ptw\Masters\Ptw_Hiwt;
use App\Http\Controllers\Ptw\Masters\Ptw_Lwt;
use App\Http\Controllers\Ptw\Masters\Ptw_Hira;
use App\Http\Controllers\Ptw\Dashboard\Ptw_Dashboard;
use App\Http\Controllers\Carbon_Emission\MonthlyReport\{Montly_Report_Controller};
use App\Http\Controllers\Carbon_Emission\LCA\Master\{Carbon_LcaUom_Controller, ProductController, LCA_Report_Controller};
use App\Http\Controllers\Carbon_Emission\Masters\{Carbon_Category_Controller, Carbon_SubCategory_Controller, Carbon_Country_Controller, Carbon_Location_Controller, Carbon_Uom_Controller, Carbon_Particulars_Controller, Carbon_SubCategory_Data_Controller, Carbon_Production_Controller};
use App\Http\Controllers\Carbon_Emission\{Carbon_Usage_Controller};
use App\Http\Controllers\Carbon_Emission\YearlyReport\Yearly_Report_Controller;
use App\Http\Controllers\Carbon_Emission\Summary\SummaryController;
use App\Http\Controllers\Carbon_Emission\Dashboard\{Carbon_Dashboard_Controller};
use App\Http\Controllers\Carbon_Emission\Emission\{EmissionScope1, EmissionScope2, EmissionScope3, EmissionScope1and2, EmissionScope1and2and3};
use App\Http\Controllers\Emergency\Masters\{Emgcy_Disaster_Controller, Emgcy_Equipment_Controller, Emgcy_Protective_Controller, Emer_Steps_Using_Equ_Controller, Emer_Procedure_Follow_Controller,Emgcy_Contact_Controller};
use App\Http\Controllers\Emergency\{Emergency_Alert_Controller, Emergency_Dashboard_Controller};

Route::get('cache', function () {
    Artisan::call('optimize:clear');
    return 'Routes cache cleared';
});

Route::get('migrate', function () {
    Artisan::call('migrate');
    return 'Table migrated';
});

Route::get('/seed', function () {
    Artisan::call('db:seed');
    return 'Seeding completed';
});

Route::get('/seed/{className}', function ($className) {
    Artisan::call('db:seed', ['--class' => $className]);
    return 'Seeding completed for ' . $className;
});


/**
 * Cron Job List
 */

Route::GET('check/pdf', [TestController::class, 'TestPDF']);
Route::GET('pdf', [TestController::class, 'PreliminaryPDF']);
Route::GET('partial/pdf', [TestController::class, 'PreliminaryPartPDF']);

Route::get('queuehigh', [CronController::class, 'queueHigh']);
Route::get('queuedefault', [CronController::class, 'queueDefault']);
Route::get('queueemail', [CronController::class, 'queueEmail']);
Route::get('cron/master/employee/all-details-temp', [CronController::class, 'employeeMasterTempAllDetails']);
Route::get('cron/master/employee_save', [CronController::class, 'EmployeeSave']);
Route::get('cron/master/remove_employee_not_in_api', [CronController::class, 'RemoveEmployeeNotInAPI']);
Route::get('cron/update_role_from_user_table', [CronController::class, 'UpdateRoleFromUser']);

Route::get('cron/legal_register/LegalOneYearcalate', [CronController::class, 'LegalOneYearcalate']);
Route::get('cron/auditee-form/acknowledge', [CronController::class, 'AuditeeAcknowledge']);

Route::get('cron/update_password', [CronController::class, 'update_password']);

Route::get('/login/keycloak', [AuthController::class, 'redirectToKeycloak']);
Route::get('/login/keycloak/callback', [AuthController::class, 'handleKeycloakCallback']); // must match REDIRECT_URI

Route::middleware(['securityheader'])->group(function () {


    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Auth::routes();


    Route::middleware(['userlog'])->group(function () {
        /**
         * Localization
         */
        Route::get('lang/change/{lang}/{lang_id}', [LocalizationController::class, 'lang_change'])->name('changeLang');
        Route::get('theme/change', [SettingsController::class, 'theme_change'])->name('changetheme');

        Route::get('Account_Activate/{token}', [LoginController::class, 'Account_Activate']);
        Route::post('SubmitAccountActivate', [LoginController::class, 'SubmitAccountActivate']);

        Route::get('login', [LoginController::class, 'showLoginForm']);
        Route::post('logintry', [LoginController::class, 'authenticate']);
        Route::post('logout', [LoginController::class, 'logout']);
        Route::get('reset-password', [LoginController::class, 'showResetForm'])->name('password.reset.form');
        Route::post('reset-password/store', [LoginController::class, 'resetPassword'])->name('password.reset.store');
        Route::post('password/resend-otp', [LoginController::class, 'resendOTP'])->name('password.resend.otp');
        Route::get('password/forgot', [LoginController::class, 'forgotPassword']);
        Route::get('visitor/registration', [LoginController::class, 'visitorRegistration']);
        Route::post('password/forgot/submit', [LoginController::class, 'sendOTP'])->name('resetpasswordSend');
        Route::get('password/otp', [LoginController::class, 'passwordOTP'])->name('otp.page');
        Route::post('password/otp/submit', [LoginController::class, 'passwordOTPSubmit']);
        Route::get('password/finalreset/form', [LoginController::class, 'passwordReset']);
        Route::post('password/reset-password/submit', [LoginController::class, 'passwordResetSubmit']);

        Route::get('verify_two_fa_page', [LoginController::class, 'verifyTwoFactorPage'])->name('verify_two_fa_page');
        Route::post('twofactor/submit', [LoginController::class, 'verifyTwoFactorCode']);
        Route::get('twofactor/resend', [LoginController::class, 'TwoFactorCodeResend']);



        // Route::middleware(['twofa'])->group(function () {
        Route::middleware(['islogin', 'language'])->group(function () {
            Route::get('home', [HomePageImageController::class, 'index'])->name('home');
            Route::get('profile', [ProfileController::class, 'index']);
            Route::post('profile/update-twofa', [ProfileController::class, 'updateTwoFactor']);
            Route::post('profile/image/update', [AdminController::class, 'profileUpdate']);
            Route::post('update', [AdminController::class, 'Update']);
            Route::post('profile/password/update', [AdminController::class, 'changeProfilePassword']);
            Route::post('admin_settings/security/update/submit', [AdminSettingsController::class, 'updateSecurity']);
            //Admin dashboard
            Route::get('dashboard', [DashboardController::class, 'indexDashboard']);
            Route::get('dashboard/AdminDisplayCardDashboard', [DashboardController::class, 'AdminDisplayCardDashboard']);


            Route::group(['prefix' => 'admin/login_slider/'], function () {
                Route::get('add', [LoginPageImagesController::class, 'add']);
                Route::post('add/submit', [LoginPageImagesController::class, 'store']);
                Route::get('edit', [LoginPageImagesController::class, 'edit']);
                Route::post('edit/submit', [LoginPageImagesController::class, 'update']);
            });

            Route::group(['prefix' => 'admin/home_slider/'], function () {
                Route::get('add', [HomePageImageController::class, 'add']);
                Route::post('add/submit', [HomePageImageController::class, 'store']);
                Route::get('edit', [HomePageImageController::class, 'edit']);
                Route::post('edit/submit', [HomePageImageController::class, 'update']);
            });

            Route::group(['prefix' => 'admin/'], function () {
                Route::get('profile', [ProfileController::class, 'index']);
            });

            Route::group(['prefix' => 'administration/'], function () {
                Route::group(['prefix' => 'master/'], function () {
                    Route::group(['prefix' => 'userlog/'], function () {
                        Route::get('list', [UserLogController::class, 'index']);
                        Route::post('list', [UserLogController::class, 'index']);
                        Route::get('export/excel', [UserLogController::class, 'ExportExcel']);
                    });
                });
                Route::group(['prefix' => 'permission/'], function () {
                    Route::get('list', [UserPermissionController::class, 'index']);
                    Route::post('get', [UserPermissionController::class, 'getUserPermission']);
                    Route::post('update', [UserPermissionController::class, 'updateUserPermission']);
                });
                Route::group(['prefix' => 'role/'], function () {
                    Route::get('list', [UserRoleController::class, 'index']);
                    Route::post('list', [UserRoleController::class, 'index']);
                    Route::post('status', [UserRoleController::class, 'StatusChange']);
                    Route::get('add', [UserRoleController::class, 'add']);
                    Route::post('add/submit',  [UserRoleController::class, 'store']);
                    Route::get('view/{id}', [UserRoleController::class, 'view']);
                    Route::get('edit/{id}',  [UserRoleController::class, 'edit']);
                    Route::post('edit/submit', [UserRoleController::class, 'update']);
                    Route::post('unique', [UserRoleController::class, 'uniqueCheck']);
                    Route::post('status', [UserRoleController::class, 'statusChange']);
                    Route::post('delete',  [UserRoleController::class, 'delete']);
                    Route::get('export/excel', [UserRoleController::class, 'exportExcel']);
                    Route::get('export/pdf', [UserRoleController::class, 'exportPdf']);
                    Route::get('import', [UserRoleController::class, 'import']);
                    Route::post('import/submit', [UserRoleController::class, 'importSubmit']);
                    Route::get('list/{companyId}', [UserRoleController::class, 'list']);
                    Route::get('sampledownload', [UserRoleController::class, 'DownloadSample']);
                });
                Route::post('admin_settings/security/update/submit/', [AdminSettingsController::class, 'updateSecurity']);
                Route::post('admin_settings/update/submit', [AdminSettingsController::class, 'updateAdminSettings']);

                Route::group(['prefix' => 'uploadlog'], function () {
                    Route::get('/list', [UploadLogController::class, 'index']);
                    Route::post('/list', [UploadLogController::class, 'index']);
                    Route::get('/list/{logid}', [UploadLogController::class, 'view']);
                    Route::post('/list/{logid}', [UploadLogController::class, 'view']);
                    Route::get('/download/{logid}', [UploadLogController::class, 'download']);
                    Route::get('/export/excel/{logid}', [UploadLogController::class, 'ExportExcel']);
                });


                Route::group(['prefix' => 'notification/'], function () {
                    Route::get('list', [NotificationController::class, 'notificationList']);
                    Route::post('list', [NotificationController::class, 'notificationList']);
                    Route::get('read/{id}', [NotificationController::class, 'notificationRead']);
                    Route::get('readall', [NotificationController::class, 'notificationAllRead']);
                    Route::get('view/{id}', [NotificationController::class, 'notificationView']);
                });
            });

            Route::group(['prefix' => 'admin/'], function () {
                Route::get('setting', [SettingsController::class, 'index']);
                Route::post('settings/update-twofa', [SettingsController::class, 'updateTwoFactor'])->name('settings.updateTwoFactor');
            });
            Route::get('log_device/list', [UserLoginDetailsController::class, 'index']);
            Route::post('log_device/list', [UserLoginDetailsController::class, 'index']);
            Route::post('log_device/logout', [UserLoginDetailsController::class, 'logoutDevice']);

            Route::post('log_device/logout_form_all_device', [UserLoginDetailsController::class, 'logoutFromAllDevices']);
            Route::post('log_device/admin/logout_form_all_device', [UserLoginDetailsController::class, 'AdminlogoutFromAllDevices']);


            //  Designation Master
            Route::group(['prefix' => 'designation'], function () {
                Route::get('/list', [DesignationController::class, 'index']);
                Route::post('/list', [DesignationController::class, 'index']);
                Route::get('/add', [DesignationController::class, 'add']);
                Route::post('/add/submit', [DesignationController::class, 'store']);
                Route::get('/edit/{id}', [DesignationController::class, 'edit']);
                Route::post('/edit/submit', [DesignationController::class, 'update']);
                Route::post('/delete', [DesignationController::class, 'delete']);
                Route::get('/import', [DesignationController::class, 'import']);
                Route::get('/export/excel', [DesignationController::class, 'exportExcel']);
                Route::get('/export/pdf', [DesignationController::class, 'exportPdf']);
                Route::post('/unique', [DesignationController::class, 'Uniquecheck']);
                Route::get('/sampledownload', [DesignationController::class, 'DownloadSample']);
                Route::post('import/submit', [DesignationController::class, 'importSubmit']);
                Route::get('/ajax-list/{roleId}/{id}', [DesignationController::class, 'list']);
            });

            // employee master

            Route::group(['prefix' => 'employee'], function () {
                Route::get('/list', [EmployeeController::class, 'index']);
                Route::post('/list', [EmployeeController::class, 'index']);
                Route::get('/add', [EmployeeController::class, 'add']);
                Route::post('/add/submit', [EmployeeController::class, 'store']);
                Route::get('/edit/{id}', [EmployeeController::class, 'edit']);
                Route::post('/edit/submit', [EmployeeController::class, 'update']);
                Route::get('/view/{id}', [EmployeeController::class, 'view']);
                Route::get('/export/excel', [EmployeeController::class, 'exportExcel']);
                Route::get('/export/pdf', [EmployeeController::class, 'exportPdf']);
                Route::post('/unique', [EmployeeController::class, 'Uniquecheck']);
                Route::post('/delete', [EmployeeController::class, 'delete']);
                Route::post('/getEmployee', [EmployeeController::class, 'getEmployee']);
                Route::get('/getDeptHead/{id}', [EmployeeController::class, 'getDeptHead']);
                Route::get('/getReviewer/{id}', [EmployeeController::class, 'getReviewer']);
                Route::post('/activate', [EmployeeController::class, 'employeeActivate']);
                Route::post('/Deactivate', [EmployeeController::class, 'employeedeActivate']);
                Route::post('/password', [EmployeeController::class, 'passwordstore']);
            });


            /**
             * company master
             */
            Route::group(['prefix' => 'company'], function () {
                Route::get('/list', [CompanyController::class, 'index']);
                Route::post('/list', [CompanyController::class, 'index']);
                Route::get('/add', [CompanyController::class, 'add'])->middleware('role:company,add');
                Route::post('/add/submit', [CompanyController::class, 'store']);
                Route::get('/edit/{id}', [CompanyController::class, 'edit'])->middleware('role:company,edit');
                Route::post('/edit/submit', [CompanyController::class, 'update']);
                Route::post('/delete', [CompanyController::class, 'delete'])->middleware('role:company,delete');
                Route::get('/export/excel', [CompanyController::class, 'exportExcel']);
                Route::get('/export/pdf', [CompanyController::class, 'exportPdf']);
                Route::get('/sampledownload', [CompanyController::class, 'DownloadSample']);
                Route::get('/import', [CompanyController::class, 'import']);
                Route::post('/import/submit', [CompanyController::class, 'importSubmit']);
                Route::post('/unique', [CompanyController::class, 'Uniquecheck']);
            });


            /**
             * Location Master
             */
            Route::get('location/list', [LocationController::class, 'index'])->middleware('role:location,view');
            Route::post('location/list', [LocationController::class, 'index'])->middleware('role:location,view');
            Route::get('location/add', [LocationController::class, 'add'])->middleware('role:location,add');
            Route::post('location/add/submit',  [LocationController::class, 'store']);
            Route::get('location/edit/{id}',  [LocationController::class, 'edit'])->middleware('role:location,edit');
            Route::post('location/edit/submit', [LocationController::class, 'update']);
            Route::post('location/unique', [LocationController::class, 'uniqueCheck']);
            Route::post('location/delete',  [LocationController::class, 'delete'])->middleware('role:location,delete');
            Route::get('location/export/excel', [LocationController::class, 'exportExcel']);
            Route::get('location/export/pdf', [LocationController::class, 'exportPdf']);
            Route::get('location/import', [LocationController::class, 'import']);
            Route::post('location/import/submit', [LocationController::class, 'importSubmit']);
            Route::get('location/ajax-list/{companyId}/{id}', [LocationController::class, 'list']);
            Route::get('location/sampledownload', [LocationController::class, 'DownloadSample']);



            /**
             * unit master
             */
            Route::group(['prefix' => 'unit'], function () {
                Route::get('/list', [UnitController::class, 'index'])->middleware('role:unit,view');
                Route::post('/list', [UnitController::class, 'index'])->middleware('role:unit,view');
                Route::get('/add', [UnitController::class, 'add'])->middleware('role:unit,add');
                Route::post('/add/submit', [UnitController::class, 'store']);
                Route::get('/edit/{id}', [UnitController::class, 'edit'])->middleware('role:unit,edit');
                Route::post('/edit/submit', [UnitController::class, 'update']);
                Route::post('/delete', [UnitController::class, 'delete'])->middleware('role:unit,delete');
                Route::get('/export/excel', [UnitController::class, 'exportExcel']);
                Route::get('/export/pdf', [UnitController::class, 'exportPdf']);
                Route::get('/sampledownload', [UnitController::class, 'DownloadSample']);
                Route::get('/import', [UnitController::class, 'import']);
                Route::post('/import/submit', [UnitController::class, 'importSubmit']);
                Route::post('/unique', [UnitController::class, 'Uniquecheck']);
                Route::get('/ajax-list/{locationId}/{id}', [UnitController::class, 'list']);
            });



            /**
             *  Department master
             */
            Route::group(['prefix' => 'department'], function () {
                Route::get('/list', [DepartmentController::class, 'index']);
                Route::post('/list', [DepartmentController::class, 'index']);
                Route::get('/add', [DepartmentController::class, 'add'])->middleware('role:department,add');
                Route::post('/add/submit', [DepartmentController::class, 'store']);
                Route::get('/edit/{id}', [DepartmentController::class, 'edit'])->middleware('role:department,edit');
                Route::post('/edit/submit', [DepartmentController::class, 'update']);
                Route::post('/delete', [DepartmentController::class, 'delete'])->middleware('role:department,delete');
                Route::get('/export/excel', [DepartmentController::class, 'exportExcel']);
                Route::get('/export/pdf', [DepartmentController::class, 'exportPdf']);
                Route::get('/sampledownload', [DepartmentController::class, 'DownloadSample']);
                Route::get('/import', [DepartmentController::class, 'import']);
                Route::post('/import/submit', [DepartmentController::class, 'importSubmit']);
                Route::post('/unique', [DepartmentController::class, 'Uniquecheck']);
                Route::get('/ajax-list/{unit_id}/{id}', [DepartmentController::class, 'list']);
            });




            Route::group(['prefix' => 'project'], function () {
                Route::get('/list', [ProjectController::class, 'index']);
                Route::post('/list', [ProjectController::class, 'index']);
                Route::get('/add', [ProjectController::class, 'add'])->middleware('role:project,add');
                Route::post('/add/submit', [ProjectController::class, 'store']);
                Route::get('/edit/{id}', [ProjectController::class, 'edit'])->middleware('role:project,edit');
                Route::post('/edit/submit', [ProjectController::class, 'update']);
                Route::post('/delete', [ProjectController::class, 'delete'])->middleware('role:project,delete');
                Route::get('/import', [ProjectController::class, 'import']);
                Route::get('/export/excel', [ProjectController::class, 'exportExcel']);
                Route::get('/export/pdf', [ProjectController::class, 'exportPdf']);
                Route::post('/unique', [ProjectController::class, 'Uniquecheck']);
                Route::get('/sampledownload', [ProjectController::class, 'DownloadSample']);
                Route::post('import/submit', [ProjectController::class, 'importSubmit']);
            });





            /**
             * Observation Module
             */


            /**
             * Observation Category Master
             */
            Route::group(['prefix' => 'observation_category'], function () {
                Route::get('/list', [Observation_Category::class, 'index'])->middleware('role:observation_category,view');
                Route::post('/list', [Observation_Category::class, 'index'])->middleware('role:observation_category,view');
                Route::post('/add/submit', [Observation_Category::class, 'store']);
                Route::get('/edit/{id}', [Observation_Category::class, 'edit']);
                Route::post('/update', [Observation_Category::class, 'update']);
                Route::post('/delete', [Observation_Category::class, 'delete'])->middleware('role:observation_category,delete');
                Route::get('/export/excel', [Observation_Category::class, 'exportExcel']);
                Route::get('/export/pdf', [Observation_Category::class, 'exportPdf']);
                Route::post('/unique', [Observation_Category::class, 'Uniquecheck']);
            });


            Route::group(['prefix' => 'contractor'], function () {
                Route::get('/list', [ContractorController::class, 'index']);
                Route::post('/list', [ContractorController::class, 'index']);
                Route::get('/add', [ContractorController::class, 'add']);
                Route::post('add/submit', [ContractorController::class, 'store']);
                Route::post('/unique', [ContractorController::class, 'Uniquecheck']);
                Route::get('/edit/{id}', [ContractorController::class, 'edit']);
                Route::post('/edit/submit', [ContractorController::class, 'update']);
                Route::get('/view/{id}', [ContractorController::class, 'view']);
                Route::post('/deleteone', [ContractorController::class, 'deleteone']);
                Route::post('/deleteall', [ContractorController::class, 'deleteall']);
                Route::get('/export/excel', [ContractorController::class, 'exportExcel']);
                Route::get('/export/pdf', [ContractorController::class, 'ExportPdf']);
                Route::get('view', [ContractorController::class, 'view']);
                Route::post('/getContractor', [ContractorController::class, 'getContractor']);
                Route::post('/activate', [ContractorController::class, 'contractorActivate']);
                Route::post('/Deactivate', [ContractorController::class, 'contractorDeActivate']);
                Route::post('/password', [ContractorController::class, 'passwordstore']);
            });



            /**
             * Observation Activities Master
             */
            Route::group(['prefix' => 'type_of_activities'], function () {
                Route::get('/list', [Observation_Activities_Controller::class, 'index'])->middleware('role:type_of_activities,view');
                Route::post('/list', [Observation_Activities_Controller::class, 'index'])->middleware('role:type_of_activities,view');
                Route::post('/add/submit', [Observation_Activities_Controller::class, 'store']);
                Route::get('/edit/{id}', [Observation_Activities_Controller::class, 'edit']);
                Route::post('/update', [Observation_Activities_Controller::class, 'update']);
                Route::post('/delete', [Observation_Activities_Controller::class, 'delete'])->middleware('role:type_of_activities,delete');
                Route::get('/export/excel', [Observation_Activities_Controller::class, 'exportExcel']);
                Route::get('/export/pdf', [Observation_Activities_Controller::class, 'exportPdf']);
                Route::post('/unique', [Observation_Activities_Controller::class, 'Uniquecheck']);
            });
            /**
             * Observation
             */
            Route::group(['prefix' => 'observation'], function () {

                //dashoboard
                Route::get('/dashboard', [Observation_Dashboard::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/ObservationDisplayCardDashboard', [Observation_Dashboard::class, 'ObservationDisplayCardDashboard']);
                Route::get('dashboard/ObservationMonthCount', [Observation_Dashboard::class, 'ObservationMonthCount']);
                Route::get('dashboard/ObservationStatusCount', [Observation_Dashboard::class, 'ObservationStatusCount']);
                Route::get('dashboard/ObservationCategoryMonthChart', [Observation_Dashboard::class, 'ObservationCategoryMonthChart']);

                Route::get('/list', [Observation_Controller::class, 'index']);
                Route::post('/list', [Observation_Controller::class, 'index']);
                Route::get('/add', [Observation_Controller::class, 'add']);
                Route::get('/edit/{obs_auto_id}', [Observation_Controller::class, 'edit']);
                Route::post('/edit/submit', [Observation_Controller::class, 'update']);
                Route::post('/add/submit', [Observation_Controller::class, 'store']);
                Route::post('/delete', [Observation_Controller::class, 'delete']);
                Route::get('/export/excel', [Observation_Controller::class, 'exportExcel']);
                Route::get('/export/pdf', [Observation_Controller::class, 'exportPdf']);
                Route::get('/view/{obs_auto_id}', [Observation_Controller::class, 'view']);
                Route::get('/pdf/{obs_auto_id}', [Observation_Controller::class, 'Pdf']);
                Route::post('/add/saveStatus', [Observation_Controller::class, 'saveStatus']);
                Route::post('/add/action', [Observation_Controller::class, 'saveCADetails']);
                Route::post('/add/saveApproveDetails', [Observation_Controller::class, 'saveApproveDetails']);
                Route::post('/add/saveFinalApproveDetails', [Observation_Controller::class, 'saveFinalApproveDetails']);
                Route::get('/cron_update', [Observation_Controller::class, 'task_overdue_status_update']);
            });

            Route::group(['prefix' => 'incident'], function () {
                //Event Relete
                Route::get('event_relate/list', [Event_Relate::class, 'index']);
                Route::post('event_relate/list', [Event_Relate::class, 'index']);
                Route::post('event_relate/add/submit', [Event_Relate::class, 'store']);
                Route::get('event_relate/edit/{id}', [Event_Relate::class, 'edit']);
                Route::post('event_relate/update', [Event_Relate::class, 'update']);
                Route::post('event_relate/delete', [Event_Relate::class, 'delete']);
                Route::get('event_relate/export/excel', [Event_Relate::class, 'exportExcel']);
                Route::get('event_relate/export/pdf', [Event_Relate::class, 'exportPdf']);
                Route::post('event_relate/check_unique', [Event_Relate::class, 'checkUnique']);
                //Event Type
                Route::get('event_type/list', [Event_Type::class, 'index']);
                Route::post('event_type/list', [Event_Type::class, 'index']);
                Route::post('event_type/add/submit', [Event_Type::class, 'store']);
                Route::get('event_type/edit/{id}', [Event_Type::class, 'edit']);
                Route::post('event_type/update', [Event_Type::class, 'update']);
                Route::post('event_type/delete', [Event_Type::class, 'delete']);
                Route::get('event_type/export/excel', [Event_Type::class, 'exportExcel']);
                Route::get('event_type/export/pdf', [Event_Type::class, 'exportPdf']);
                Route::post('event_type/check_unique', [Event_Type::class, 'checkUnique']);

                //Incident Investigation
                Route::get('investigation/list', [Investigation::class, 'index']);
                Route::post('investigation/list', [Investigation::class, 'index']);
                Route::get('investigation/export/excel', [Investigation::class, 'ExportExcel']);
                Route::get('investigation/export/pdf', [Investigation::class, 'exportPdf']);
                Route::get('investigation/investigate/{incident_investigation_id}', [Investigation::class, 'investigate']);
                Route::get('investigation/investigate_approve/{incident_investigation_id}', [Investigation::class, 'investigate_approve']);
                Route::post('investigation/SendToATARDetails', [Investigation::class, 'SendToATARDetails']);
                Route::post('investigation/investSave', [Investigation::class, 'investSave']);
                Route::post('investigation/investUpdate', [Investigation::class, 'investUpdate']);
                Route::post('investigation/investSaveReview', [Investigation::class, 'investSaveReview']);
                Route::post('investigation/sup_deleteone', [Investigation::class, 'sup_deleteone']);
                Route::post('investigation/inv_deleteone', [Investigation::class, 'inv_deleteone']);
                Route::post('investigation/ass_deleteone', [Investigation::class, 'ass_deleteone']);
                Route::post('investigation/per_emp_deleteone', [Investigation::class, 'per_emp_deleteone']);
                Route::post('investigation/per_con_deleteone', [Investigation::class, 'per_con_deleteone']);
                Route::post('investigation/cir_deleteone', [Investigation::class, 'cir_deleteone']);
                Route::post('investigation/act_deleteone', [Investigation::class, 'act_deleteone']);
                Route::post('investigation/attach_deleteone', [Investigation::class, 'attach_deleteone']);
                Route::get('investigation/view/{incident_investigation_id}', [Investigation::class, 'View']);
                Route::get('investigation/pdf/{incident_investigation_id}', [Investigation::class, 'Pdf']);
                Route::post('investigation/addInjury', [Investigation::class, 'addInjury']);
                Route::post('investigation/getEmpdetails', [Investigation::class, 'getEmpdetails']);
                //Incident Reporting
                Route::get('reporting/list', [Incident_Reporting::class, 'index']);
                Route::post('reporting/list', [Incident_Reporting::class, 'index']);
                Route::get('reporting/add', [Incident_Reporting::class, 'add']);
                Route::post('reporting/add/submit', [Incident_Reporting::class, 'store']);
                Route::post('reporting/delete', [Incident_Reporting::class, 'delete']);
                Route::get('reporting/edit/{incident_id}', [Incident_Reporting::class, 'edit']);
                Route::post('reporting/edit/submit', [Incident_Reporting::class, 'update']);
                Route::get('reporting/view/{incident_id}', [Incident_Reporting::class, 'view']);
                Route::get('reporting/export/excel', [Incident_Reporting::class, 'exportExcel']);
                Route::get('reporting/export/pdf', [Incident_Reporting::class, 'exportPdf']);
                Route::post('reporting/getEmpdetails', [Incident_Reporting::class, 'getEmpdetails']);
                Route::post('reporting/addInjury', [Incident_Reporting::class, 'addInjury']);
                Route::post('reporting/empwithtoe/submit', [Incident_Reporting::class, 'empwithtoe']);
                Route::get('reporting/pdf/{incident_id}', [Incident_Reporting::class, 'Pdf']);
                Route::get('reporting/employee/ajax-list', [Incident_Reporting::class, 'getEmployees']);


                Route::get('fishbone', [FishboneAnalysis::class, 'fishbonepage']);
                Route::post('fishbone', [FishboneAnalysis::class, 'fishbonepage']);
                Route::post('fishbone/submit', [FishboneAnalysis::class, 'store']);

                //Incident ATAR
                Route::get('atar/list', [Atar_Incident::class, 'index']);
                Route::post('atar/list', [Atar_Incident::class, 'index']);
                Route::get('atar/export/pdf', [Atar_Incident::class, 'exportPdf']);
                Route::get('atar/export/excel', [Atar_Incident::class, 'exportExcel']);
                Route::get('atar/view/{atar_auto_id}', [Atar_Incident::class, 'View']);
                Route::post('atar/saveStatus', [Atar_Incident::class, 'saveStatus']);
                Route::post('atar/saveCADetails', [Atar_Incident::class, 'saveCADetails']);
                Route::post('atar/saveApproveDetails', [Atar_Incident::class, 'saveApproveDetails']);
                Route::post('atar/delete', [Atar_Incident::class, 'Delete']);
                Route::get('atar/pdf/{atar_auto_id}', [Atar_Incident::class, 'Pdf']);

                //Incident Dashboard
                Route::get('/dashboard', [Incident_Dashboard::class, 'index'])->middleware('role:dashboard,view');
                Route::get('/incidentMonthCount', [Incident_Dashboard::class, 'incidentMonthCount'])->middleware('role:dashboard,view');
                Route::get('/incidentatarstatus', [Incident_Dashboard::class, 'incidentatarstatus'])->middleware('role:dashboard,view');
                Route::get('/incidentMonthstatusCount', [Incident_Dashboard::class, 'incidentmonthstatus'])->middleware('role:dashboard,view');
                Route::get('/incidentEventCount', [Incident_Dashboard::class, 'incidentEventCount'])->middleware('role:dashboard,view');
                Route::get('/incidentCount', [Incident_Dashboard::class, 'incidentCount'])->middleware('role:dashboard,view');
                Route::post('incident_dashboard/filter', [Incident_Dashboard::class, 'filter']);
            });


              //New Inspection Category Master

            /**
             * Inspection Category Master
             */
            Route::group(['prefix' => 'inspection_category'], function () {
                Route::get('/list', [Inspection_Category::class, 'index']);
                Route::post('/list', [Inspection_Category::class, 'index']);
                Route::post('/add/submit', [Inspection_Category::class, 'store']);
                Route::get('/edit/{id}', [Inspection_Category::class, 'edit']);
                Route::post('/update', [Inspection_Category::class, 'update']);
                Route::post('/delete', [Inspection_Category::class, 'delete']);
                Route::get('/export/excel', [Inspection_Category::class, 'exportExcel']);
                Route::get('/export/pdf', [Inspection_Category::class, 'exportPdf']);
                Route::post('/check_unique', [Inspection_Category::class, 'checkUnique']);
            });

            /**
             * Inspection Sub Category Master
             */
            Route::group(['prefix' => 'inspection_subcategory'], function () {
                Route::get('/list', [Inspection_SubCategory::class, 'index']);
                Route::post('/list', [Inspection_SubCategory::class, 'index']);
                Route::get('/add', [Inspection_SubCategory::class, 'add']);
                Route::post('/add/submit', [Inspection_SubCategory::class, 'store']);
                Route::get('/edit/{id}', [Inspection_SubCategory::class, 'edit']);
                Route::post('/update', [Inspection_SubCategory::class, 'update']);
                Route::post('/delete', [Inspection_SubCategory::class, 'delete']);
                Route::post('/delete_subcategory', [Inspection_SubCategory::class, 'delete_subcategory']);
                Route::get('/export/excel', [Inspection_SubCategory::class, 'exportExcel']);
                Route::get('/export/pdf', [Inspection_SubCategory::class, 'exportPdf']);
                Route::get('/ajax-list/{categoryId}', [Inspection_SubCategory::class, 'getSubcategories']);
                Route::post('/unique', [Inspection_SubCategory::class, 'SubuniqueCheck']);
            });

            /**
             * Inspection Sub Category Data Master
             */
            Route::group(['prefix' => 'inspection_subcategorydata'], function () {
                Route::get('/list', [Inspection_SubCategoryData::class, 'index']);
                Route::post('/list', [Inspection_SubCategoryData::class, 'index']);
                Route::get('/add', [Inspection_SubCategoryData::class, 'add']);
                Route::post('/add/submit', [Inspection_SubCategoryData::class, 'store']);
                Route::get('/edit/{id}', [Inspection_SubCategoryData::class, 'edit']);
                Route::post('/update', [Inspection_SubCategoryData::class, 'update']);
                Route::post('/delete', [Inspection_SubCategoryData::class, 'delete']);
                Route::post('/delete_subcategorydata', [Inspection_SubCategoryData::class, 'delete_subcategorydata']);
                Route::get('/export/excel', [Inspection_SubCategoryData::class, 'exportExcel']);
                Route::get('/export/pdf', [Inspection_SubCategoryData::class, 'exportPdf']);
                Route::post('/subcat_data_unique', [Inspection_SubCategoryData::class, 'SubDataUnique']);
            });

            Route::group(['prefix' => 'monthly_inspection'], function () {
                Route::get('/list', [Monthly_Controller::class, 'index']);
                Route::post('/list', [Monthly_Controller::class, 'index']);
                Route::get('/add', [Monthly_Controller::class, 'add']);
                Route::get('/edit/{ins_auto_id}', [Monthly_Controller::class, 'edit']);
                Route::post('/edit/submit', [Monthly_Controller::class, 'update']);
                Route::post('/add/submit', [Monthly_Controller::class, 'store']);
                Route::post('/delete', [Monthly_Controller::class, 'Delete']);
                Route::post('/fetch_category_data', [Monthly_Controller::class, 'fetchCategoryDetails']);
                Route::get('/export/excel', [Monthly_Controller::class, 'exportExcel']);
                Route::get('/export/pdf', [Monthly_Controller::class, 'exportPdf']);
                Route::get('/view/{ins_auto_id}', [Monthly_Controller::class, 'view']);
                Route::get('/pdf/{ins_auto_id}', [Monthly_Controller::class, 'Pdf']);
                Route::post('/delete_evidence', [Monthly_Controller::class, 'delete_evidence']);
                // Atar
                Route::get('/atar', [Monthly_Controller::class, 'atar_list']);
                Route::post('/atar', [Monthly_Controller::class, 'atar_list']);
                Route::get('/atar_view/{insp_item_auto_id}', [Monthly_Controller::class, 'atar_view']);
                Route::get('/atar_pdf/{insp_item_auto_id}', [Monthly_Controller::class, 'atar_pdf']);
                Route::post('/add/saveStatus', [Monthly_Controller::class, 'saveStatus']);
                Route::post('/atar_delete', [Monthly_Controller::class, 'delete_atar']);
                Route::post('/add/action', [Monthly_Controller::class, 'saveCADetails']);
                Route::post('/add/saveApproveDetails', [Monthly_Controller::class, 'saveApproveDetails']);
                Route::get('/atar_export/excel', [Monthly_Controller::class, 'atar_exportExcel']);
                Route::get('/atar_export/pdf', [Monthly_Controller::class, 'atar_exportPdf']);
            });
            Route::group(['prefix' => 'inspection'], routes: function () {
                //Dashboard
                Route::get('/dashboard', [Inspection_Dashboard::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/InspectionDisplayCardDashboard', [Inspection_Dashboard::class, 'InspectionDisplayCardDashboard']);
                Route::get('dashboard/InspectionMonth', [Inspection_Dashboard::class, 'InspectionMonth']);
                Route::get('dashboard/InspectionStatusCount', [Inspection_Dashboard::class, 'InspectionStatusCount']);
                Route::get('dashboard/InspectionATAROpenClosedStatusCount', [Inspection_Dashboard::class, 'InspectionATAROpenClosedStatusCount']);
                Route::get('dashboard/InspectionriskratingStatusCount', [Inspection_Dashboard::class, 'InspectionriskratingStatusCount']);
                Route::get('dashboard/InspectionATARStatusCount', [Inspection_Dashboard::class, 'InspectionATARStatusCount']);
            });

            //Project Management
            Route::group(['prefix' => 'project_management'], function () {
                //Project Management Dashboard
                Route::get('/dashboard', [Project_Dashboard::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/ProjectDisplayCardDashboard', [Project_Dashboard::class, 'ProjectDisplayCardDashboard']);
                Route::get('dashboard/ProjectMonthCount', [Project_Dashboard::class, 'ProjectMonthCount']);
                Route::get('dashboard/ProjectStatusCount', [Project_Dashboard::class, 'ProjectStatusCount']);
                Route::get('dashboard/TaskMonthCount', [Project_Dashboard::class, 'TaskMonthCount']);
                Route::get('dashboard/TaskStatusCount', [Project_Dashboard::class, 'TaskStatusCount']);
                Route::get('dashboard/ProjectCalendar', [Project_Dashboard::class, 'ProjectCalendar']);




                Route::post('project_dashboard/filter', [Project_Dashboard::class, 'filter']);

                Route::get('project_dashboard/calendarFilter', [Project_Dashboard::class, 'calendarFilter'])->name('project.calendar.filter');

                // Project
                Route::get('project/list', [Project_Controller::class, 'index']);
                Route::post('project/list', [Project_Controller::class, 'index']);
                Route::get('/add', [Project_Controller::class, 'Add_Project']);
                Route::post('/add/submit', [Project_Controller::class, 'Store']);
                Route::post('/actionTaken/submit', [Project_Controller::class, 'action_taken']);
                Route::get('/export/pdf', [Project_Controller::class, 'project_exportPdf']);
                Route::get('/export/excel', [Project_Controller::class, 'project_ExportExcel']);
                Route::get('/assigntask/{project_id}', [Project_Controller::class, 'assigntask']);
                Route::post('/assigntask/submit', [Project_Controller::class, 'task_store']);

                Route::get('/edit/{project_id}', [Project_Controller::class, 'edit']);
                Route::get('/view/{project_id}', [Project_Controller::class, 'view']);
                Route::get('/pdf/{project_id}', [Project_Controller::class, 'pdf']);
                Route::get('/addAttendance/{project_id}', [Project_Controller::class, 'attendance']);
                Route::get('/view/{project_id}', [Project_Controller::class, 'view']);
                Route::post('/delete',  [Project_Controller::class, 'project_delete']);
                Route::post('/taskdata/delete',  [Project_Controller::class, 'taskdata_delete']);

                Route::post('/update', [Project_Controller::class, 'update']);
                Route::post('/cat/delete',  [Project_Controller::class, 'delete']);
                Route::get('/cat/export/pdf', [Project_Controller::class, 'exportPdf']);
                Route::get('/cat/export/excel', [Project_Controller::class, 'ExportExcel']);
                Route::get('/getEmployee', [Project_Controller::class, 'getEmployee']);
                Route::get('/getmultemp', [Project_Controller::class, 'getMultEmp'])->name('project_management.getmultemp');
                //Task
                Route::get('task/list', [Project_Task::class, 'index']);
                Route::post('task/list', [Project_Task::class, 'index']);
                Route::get('task/view/{task_id}', [Project_Task::class, 'View']);
                Route::post('task/saveCADetails', [Project_Task::class, 'saveCADetails']);
                Route::post('task/savePlantHeadApprove', [Project_Task::class, 'savePlantHeadApprove']);
                Route::post('task/saveReassignDetails', [Project_Task::class, 'saveReassignDetails']);
                Route::get('task/export/excel', [Project_Task::class, 'exportExcel']);
                Route::get('task/export/pdf', [Project_Task::class, 'exportPdf']);
                Route::post('task/delete', [Project_Task::class, 'delete']);
                Route::get('task/pdf/{task_id}', [Project_Task::class, 'Pdf']);
            });

            // Safety Meeting
            Route::group(['prefix' => 'meeting'], function () {
                Route::get('/dashboard', [Meeting_Dashboard::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/MeetingDisplayCardDashboard', [Meeting_Dashboard::class, 'MeetingDisplayCardDashboard']);
                Route::get('dashboard/TaskDisplayCardDashboard', [Meeting_Dashboard::class, 'TaskDisplayCardDashboard']);
                Route::get('dashboard/MeetingCalendar', [Meeting_Dashboard::class, 'MeetingCalendar']);
                Route::get('dashboard/MeetingMonthCount', [Meeting_Dashboard::class, 'MeetingMonthCount']);
                Route::get('dashboard/TaskStatusCount', [Meeting_Dashboard::class, 'TaskStatusCount']);
                Route::get('dashboard/MeetingStatusCount', [Meeting_Dashboard::class, 'MeetingStatusCount']);
                Route::get('dashboard/TaskMonthCount', [Meeting_Dashboard::class, 'TaskMonthCount']);



                Route::get('/list', [Meeting_Controller::class, 'index']);
                Route::post('/list', [Meeting_Controller::class, 'index']);
                Route::get('/add', [Meeting_Controller::class, 'Add_Meetig']);
                Route::post('/add/submit', [Meeting_Controller::class, 'Store']);
                Route::post('/actionTaken/submit', [Meeting_Controller::class, 'actionTaken']);
                Route::get('/export/pdf', [Meeting_Controller::class, 'meeting_exportPdf']);
                Route::get('/export/excel', [Meeting_Controller::class, 'meeting_ExportExcel']);
                Route::get('/getmultemp', [Meeting_Controller::class, 'getMultEmp'])->name('meeting.getmultemp');

                Route::get('/edit/{meeting_id}', [Meeting_Controller::class, 'edit']);
                Route::get('/view/{meeting_id}', [Meeting_Controller::class, 'view']);
                Route::get('/pdf/{meeting_id}', [Meeting_Controller::class, 'pdf']);
                Route::get('/addAttendance/{meeting_id}', [Meeting_Controller::class, 'attendance']);
                Route::post('/attendence/submit', [Meeting_Controller::class, 'att_store']);
                Route::get('/view/{meeting_id}', [Meeting_Controller::class, 'view']);
                Route::post('/delete',  [Meeting_Controller::class, 'meeting_delete']);

                Route::post('/update', [Meeting_Controller::class, 'update']);
                Route::post('/cat/delete',  [Meeting_Controller::class, 'delete']);
                Route::get('/cat/export/pdf', [Meeting_Controller::class, 'exportPdf']);
                Route::get('/cat/export/excel', [Meeting_Controller::class, 'ExportExcel']);
                Route::get('/getEmployee', [Meeting_Controller::class, 'getEmployee']);

                // task
                Route::get('/task_list', [Meeting_Controller::class, 'task_list']);
                Route::post('/task_list', [Meeting_Controller::class, 'task_list']);
                Route::get('/assigntask/{meeting_id}', [Meeting_Controller::class, 'assigntask']);
                Route::post('/assigntask/submit', [Meeting_Controller::class, 'task_store']);
                Route::post('/task/saveApproveDetails', [Meeting_Controller::class, 'saveApproveDetails']);
                Route::post('/saveReassignDetails', [Meeting_Controller::class, 'saveReassignDetails']);
                Route::get('/task_view/{task_id}', [Meeting_Controller::class, 'task_view']);
                Route::get('/task_pdf/{task_id}', [Meeting_Controller::class, 'task_pdf']);
                Route::post('task/delete', [Meeting_Controller::class, 'task_delete']);
                Route::get('/task_pdf', [Meeting_Controller::class, 'task_exportPdf']);
                Route::get('/task_excel', [Meeting_Controller::class, 'task_ExportExcel']);
                Route::post('/task_event/delete',  [Meeting_Controller::class, 'taskevent_delete']);
                Route::post('/taskdata/delete',  [Meeting_Controller::class, 'taskdata_delete']);
            });

            /**
             * Waste Management
             */

            Route::group(['prefix' => 'waste_management'], function () {
                Route::get('/disposal', [Waste_Management_Controller::class, 'index']);
                Route::post('/disposal', [Waste_Management_Controller::class, 'index']);
                Route::get('/report', [Waste_Management_Controller::class, 'report_list']);
                Route::post('/report', [Waste_Management_Controller::class, 'report_list']);
                Route::get('/getwastetypes', [Waste_Management_Controller::class, 'getwastetypes']);
                Route::get('/add_disposal', [Waste_Management_Controller::class, 'add']);
                Route::get('/get-disposal-details/{disposal_auto_id}', [Waste_Management_Controller::class, 'edit']);
                Route::post('/edit/submit', [Waste_Management_Controller::class, 'update']);
                Route::post('/add/submit', [Waste_Management_Controller::class, 'store']);
                Route::post('/dispose/submit', [Waste_Management_Controller::class, 'disreport_store']);
                Route::post('/delete', [Waste_Management_Controller::class, 'delete']);
                Route::get('/export/excel', [Waste_Management_Controller::class, 'exportExcel']);
                Route::get('/export/pdf', [Waste_Management_Controller::class, 'exportPdf']);
                Route::get('/getsubcat/{cat_id}', [Waste_Management_Controller::class, 'getsubcategory']);
                Route::get('/getwastetype/{cat_id}/{subcat_id}', [Waste_Management_Controller::class, 'getwastetype']);
                Route::get('/report/export/excel', [Waste_Management_Controller::class, 'report_exportExcel']);
                Route::get('/report/export/pdf', [Waste_Management_Controller::class, 'report_exportPdf']);
            });


            //  Training Management

            Route::group(['prefix' => 'trng'], function () {
                // assessment
                Route::get('question/list', [MasterController::class, 'index']);
                Route::post('question/list', [MasterController::class, 'index']);
                Route::get('question/add', [MasterController::class, 'Add']);
                Route::get('trng/question/image/add/{id}', [MasterController::class, 'add_image'])->name('trng.question.image.add');
                Route::post('question/upload', [MasterController::class, 'uploadImage']);
                Route::post('question/image/delete', [MasterController::class, 'imagedelete']);
                Route::post('/question/add/submit', [MasterController::class, 'Store']);
                Route::get('question/question_edit/{id}', [MasterController::class, 'question_edit']);
                Route::post('question/edit/submit', [MasterController::class, 'update']);
                Route::post('question/delete', [MasterController::class, 'Delete']);
                Route::get('question/export/excel', [MasterController::class, 'exportExcel']);
                Route::get('question/export/pdf', [MasterController::class, 'exportPdf']);
                // ppe
                Route::get('ppe/list', [MasterController::class, 'ppe_list']);
                Route::post('ppe/list', [MasterController::class, 'ppe_list']);
                Route::get('question/add', [MasterController::class, 'Add']);
                Route::post('/ppe/add/submit', [MasterController::class, 'ppe_store']);
                Route::get('/ppe/edit/{id}', [MasterController::class, 'edit']);
                Route::post('ppe/update', [MasterController::class, 'ppe_update']);
                Route::post('ppe/delete', [MasterController::class, 'ppe_delete']);
                Route::get('ppe/excel', [MasterController::class, 'ppe_exportExcel']);
                Route::get('ppe/pdf', [MasterController::class, 'ppe_exportPdf']);
                Route::post('ppe/unique', [MasterController::class, 'ppe_uniquecheck']);


                // visitor schedule induction
                Route::get('/visitor/list', [VisitorController::class, 'index']);
                Route::post('/visitor/list', [VisitorController::class, 'index']);
                Route::get('/visitor/add', [VisitorController::class, 'add']);
                Route::post('/visitor/add/submit', [VisitorController::class, 'store']);
                Route::get('/visitor/edit/{vst_auto_id}', [VisitorController::class, 'edit']);
                Route::post('/visitor/edit/submit', [VisitorController::class, 'update']);
                Route::get('/visitor/view/{vst_auto_id}', [VisitorController::class, 'view']);
                Route::get('/visitor/assignview/{vst_auto_id}', [VisitorController::class, 'assignview']);
                Route::post('/visitor/assignview/{vst_auto_id}', [VisitorController::class, 'assignview']);
                Route::get('/visitor/pdf/{vst_auto_id}', [VisitorController::class, 'pdf']);
                Route::post('visitor/delete', [VisitorController::class, 'delete']);
                Route::get('/visitor/assignee/list', [VisitorController::class, 'visitor_list']);
                Route::post('/visitor/assignee/list', [VisitorController::class, 'visitor_list']);
                Route::get('visitor/export/excel', [VisitorController::class, 'ExportExcel']);
                Route::get('visitor/export/pdf', [VisitorController::class, 'ExportPdf']);
                Route::get('visitor/uniqueassignee/export/excel', [VisitorController::class, 'UniqueAssignee_ExportExcel']);
                Route::get('visitor/uniqueassignee/export/pdf', [VisitorController::class, 'UniqueAssignee_ExportPdf']);

                Route::get('visitor/assignee/export/excel', [VisitorController::class, 'Assignee_ExportExcel']);
                Route::get('visitor/assignee/export/pdf', [VisitorController::class, 'Assignee_ExportPdf']);


                //  HSE induction
                // designataion

                Route::get('des/list', [MasterController::class, 'des_list']);
                Route::post('des/list', [MasterController::class, 'des_list']);
                Route::post('/des/add/submit', [MasterController::class, 'des_store']);
                Route::get('/des/edit/{id}', [MasterController::class, 'des_edit']);
                Route::post('des/update', [MasterController::class, 'des_update']);
                Route::post('des/delete', [MasterController::class, 'des_delete']);
                Route::get('des/export/excel', [MasterController::class, 'des_ExportExcel']);
                Route::get('des/export/pdf', [MasterController::class, 'des_ExportPdf']);
                Route::post('des/unique', [MasterController::class, 'des_uniquecheck']);



                // employee

                Route::get('emp/list', [MasterController::class, 'employee_list']);
                Route::post('emp/list', [MasterController::class, 'employee_list']);
                Route::get('/emp/add', [MasterController::class, 'employee_add']);
                Route::post('/emp/add/submit', [MasterController::class, 'employee_store']);
                Route::get('/emp/edit/{id}', [MasterController::class, 'employee_edit']);
                Route::post('/emp/edit/submit', [MasterController::class, 'employee_update']);
                Route::post('emp/delete', [MasterController::class, 'employee_delete']);
                Route::post('emp/unique', [MasterController::class, 'emp_uniquecheck']);
                Route::get('hse/employee/export/excel', [MasterController::class, 'employee_ExportExcel']);
                Route::get('hse/employee/export/pdf', [MasterController::class, 'employee_ExportPdf']);


                // schedule hse induction

                Route::get('/hse/list', [HSEInductionController::class, 'index']);
                Route::post('/hse/list', [HSEInductionController::class, 'index']);
                Route::get('/hse/add', [HSEInductionController::class, 'add']);
                Route::post('/hse/getempdetails', [HSEInductionController::class, 'getempdetails']);
                Route::post('/hse/add/submit', [HSEInductionController::class, 'store']);
                Route::get('/hse/edit/{tr_auto_id}', [HSEInductionController::class, 'edit']);
                Route::post('/hse/edit/submit', [HSEInductionController::class, 'update']);
                Route::get('/hse/view/{tr_auto_id}', [HSEInductionController::class, 'view']);
                Route::get('/hse/assignview/{tr_auto_id}', [HSEInductionController::class, 'assignview']);
                Route::post('/hse/assignview/{tr_auto_id}', [HSEInductionController::class, 'assignview']);
                Route::get('/hse/pdf/{tr_auto_id}', [HSEInductionController::class, 'pdf']);
                Route::post('hse/delete', [HSEInductionController::class, 'delete']);
                Route::get('/hse/assignee/list', [HSEInductionController::class, 'hse_list']);
                Route::post('/hse/assignee/list', [HSEInductionController::class, 'hse_list']);

                Route::get('/hse/attendenceview/{tr_auto_id}', [HSEInductionController::class, 'Addattendence']);
                Route::post('/hse/saveattendence', [HSEInductionController::class, 'saveAttendence']);
                Route::get('/login/training/{fk_employee_id}/{main_id}', [LoginController::class, 'Training']);
                Route::post('/hse/savetraining', [LoginController::class, 'saveTraining']);
                Route::get('/certificate/download/{fk_employee_id}/{fk_training_id}', [LoginController::class, 'download']);
                Route::get('assessment/retest/{fk_employee_id}/{fk_training_id}', [LoginController::class, 'retest']);
                Route::get('/induction/add_assessment_image/{employee_id}/{training_id}', [HSEInductionController::class, 'addAssessmentImage']);
                Route::post('hse/save_assessment_image', [HSEInductionController::class, 'SaveAssessmentImgae']);
                Route::get('hse/assessment_pdf/{employee_id}/{training_id}', [HSEInductionController::class, 'AssessmentPdf']);

                // report
                Route::get('/hse/report_list', [HSEInductionController::class, 'Report']);
                Route::post('/hse/report_list', [HSEInductionController::class, 'Report']);
                Route::get('hse/assignlist', [HSEInductionController::class, 'Visitor_list']);
                Route::post('hse/assignlist', [HSEInductionController::class, 'Visitor_list']);

                Route::get('fed/list', [MasterController::class, 'fed_list']);
                Route::post('fed/list', [MasterController::class, 'fed_list']);
                Route::post('/fed/add/submit', [MasterController::class, 'fed_store']);
                Route::get('/fed/edit/{id}', [MasterController::class, 'fed_edit']);
                Route::post('fed/update', [MasterController::class, 'fed_update']);
                Route::post('fed/delete', [MasterController::class, 'fed_delete']);
                Route::get('fed/export/excel', [MasterController::class, 'fed_exportExcel']);
                Route::get('fed/export/pdf', [MasterController::class, 'fed_exportPdf']);
                Route::post('fed/unique', [MasterController::class, 'fed_uniquecheck']);


                Route::get('hse/export/excel', [HSEInductionController::class, 'ExportExcel']);
                Route::get('hse/export/pdf', [HSEInductionController::class, 'ExportPdf']);
                Route::get('hse/uniqueassignee/export/excel', [HSEInductionController::class, 'UniqueAssignee_ExportExcel']);
                Route::get('hse/uniqueassignee/export/pdf', [HSEInductionController::class, 'UniqueAssignee_ExportPdf']);
                Route::get('hse/assignee/export/excel', [HSEInductionController::class, 'Assignee_ExportExcel']);
                Route::get('hse/assignee/export/pdf', [HSEInductionController::class, 'Assignee_ExportPdf']);
                Route::get('hse/report/export/excel', [HSEInductionController::class, 'report_exportExcel']);
                Route::get('hse/report/export/pdf', [HSEInductionController::class, 'report_exportPdf']);


                // training induction
                Route::get('/training/list', [TrainingController::class, 'index']);
                Route::post('/training/list', [TrainingController::class, 'index']);
                Route::get('/training/add', [TrainingController::class, 'add']);
                Route::post('/training/add/submit', [TrainingController::class, 'store']);
                Route::get('/training/edit/{tr_auto_id}', [TrainingController::class, 'edit']);
                Route::post('/training/edit/submit', [TrainingController::class, 'update']);
                Route::post('training/delete', [TrainingController::class, 'delete']);
                Route::get('/training/view/{tr_auto_id}', [TrainingController::class, 'view']);
                Route::get('/training/pdf/{tr_auto_id}', [TrainingController::class, 'pdf']);
                Route::post('/training/getempdetails', [TrainingController::class, 'getempdetails']);
                Route::get('/training/attendenceview/{tr_auto_id}', [TrainingController::class, 'Addattendence']);
                Route::post('/training/saveattendence', [TrainingController::class, 'saveAttendence']);
                Route::get('/training/assignview/{tr_auto_id}', [TrainingController::class, 'assignview']);
                Route::post('/training/assignview/{tr_auto_id}', [TrainingController::class, 'assignview']);
                Route::post('training/save_feedback_image', [TrainingController::class, 'SaveFeedbackImgae']);
                Route::get('/training/add_assessment_image/{training_id}/{employee_id}', [TrainingController::class, 'addAssessmentImage']);
                Route::post('training/save_assessment_image', [TrainingController::class, 'SaveAssessmentImgae']);
                Route::get('/training/add_feedback_form/{training_id}/{employee_id}', [TrainingController::class, 'AddFeedback']);
                Route::get('/training/add_feedback_image/{training_id}/{employee_id}', [TrainingController::class, 'addFeedbackImage']);
                Route::post('/training/savefeedbackform', [TrainingController::class, 'saveFeedbackForm']);
                Route::get('/training/otheremp/{tr_auto_id}', [TrainingController::class, 'OtherAssignEmployeeList']);
                Route::post('/training/otheremp/{tr_auto_id}', [TrainingController::class, 'OtherAssignEmployeeList']);
                Route::get('/training/assigneelist', [TrainingController::class, 'AssignneList']);
                Route::post('/training/assigneelist', [TrainingController::class, 'AssignneList']);

                Route::get('training/export/excel', [TrainingController::class, 'ExportExcel']);
                Route::get('training/export/pdf', [TrainingController::class, 'ExportPdf']);
                Route::get('training/uniqueassignee/export/excel', [TrainingController::class, 'UniqueAssignee_ExportExcel']);
                Route::get('training/uniqueassignee/export/pdf', [TrainingController::class, 'UniqueAssignee_ExportPdf']);
                Route::get('training/otherassignee/export/excel', [TrainingController::class, 'OtherAssignee_ExportExcel']);
                Route::get('training/otherassignee/export/pdf', [TrainingController::class, 'OtherAssignee_ExportPdf']);
                Route::get('training/assignee/export/excel', [TrainingController::class, 'Assignee_ExportExcel']);
                Route::get('training/assignee/export/pdf', [TrainingController::class, 'Assignee_ExportPdf']);




                // toolboxtalk meeting
                Route::get('/tool/list', [ToolController::class, 'index']);
                Route::post('/tool/list', [ToolController::class, 'index']);
                Route::get('/tool/add', [ToolController::class, 'add']);
                Route::get('/tool/getempdetails', [ToolController::class, 'getempdetails']);
                Route::post('/tool/add/submit', [ToolController::class, 'store']);
                Route::get('/tool/edit/{tr_auto_id}', [ToolController::class, 'edit']);
                Route::post('/tool/edit/submit', [ToolController::class, 'update']);
                Route::post('tool/delete', [ToolController::class, 'delete']);
                Route::get('/tool/view/{tr_auto_id}', [ToolController::class, 'view']);
                Route::get('/tool/pdf/{tr_auto_id}', [ToolController::class, 'pdf']);
                Route::get('/tool/attendenceview/{tr_auto_id}', [toolController::class, 'Addattendence']);
                Route::post('/tool/saveattendence', [ToolController::class, 'saveAttendence']);
                Route::post('/tool/saveattendence', [ToolController::class, 'saveAttendence']);
                Route::get('/tool/assignview/{tr_auto_id}', [ToolController::class, 'assignview']);
                Route::post('/tool/assignview/{tr_auto_id}', [ToolController::class, 'assignview']);
                Route::get('/tool/otheremp/{tr_auto_id}', [ToolController::class, 'OtherAssignEmployeeList']);
                Route::post('/tool/otheremp/{tr_auto_id}', [ToolController::class, 'OtherAssignEmployeeList']);
                Route::get('/tool/assigneelist', [ToolController::class, 'AssignneList']);
                Route::post('/tool/assigneelist', [ToolController::class, 'AssignneList']);
                Route::get('tool/export/excel', [ToolController::class, 'ExportExcel']);
                Route::get('tool/export/pdf', [ToolController::class, 'ExportPdf']);
                Route::get('tool/uniqueassignee/export/excel', [ToolController::class, 'UniqueAssignee_ExportExcel']);
                Route::get('tool/uniqueassignee/export/pdf', [ToolController::class, 'UniqueAssignee_ExportPdf']);
                Route::get('tool/other/export/excel', [ToolController::class, 'OtherAssignee_ExportExcel']);
                Route::get('tool/other/export/pdf', [ToolController::class, 'OtherAssignee_ExportPdf']);

                Route::get('tool/assignee/export/excel', [ToolController::class, 'Assignee_ExportExcel']);
                Route::get('tool/assignee/export/pdf', [ToolController::class, 'Assignee_ExportPdf']);


                // dashboard
                Route::get('/dashboard', [TrngDashboardController::class, 'indexDashboard']);
                Route::get('/hse/inductionCount', [TrngDashboardController::class, 'InductionDisplayCardDashboard']);
                Route::get('/hse/assigneeCount', [TrngDashboardController::class, 'HseAssigneeDisplayCardDashboard']);
                Route::get('visitor/visitorCount', [TrngDashboardController::class, 'VisitorDisplayCardDashboard']);
                Route::get('visitor/assigneeCount', [TrngDashboardController::class, 'VisitorAssigneeDisplayCardDashboard']);
                Route::get('training/trainingCount', [TrngDashboardController::class, 'TrainingDisplayCardDashboard']);
                Route::get('training/assigneeCount', [TrngDashboardController::class, 'TrainingAssigneeDisplayCardDashboard']);
                Route::get('tool/toolCount', [TrngDashboardController::class, 'ToolDisplayCardDashboard']);
                Route::get('tool/assigneeCount', [TrngDashboardController::class, 'ToolAssigneeDisplayCardDashboard']);
                Route::get('hse/inductionMonthCount', [TrngDashboardController::class, 'inductionMonthCount']);
                Route::get('visitor/visitorMonthCount', [TrngDashboardController::class, 'visitorMonthCount']);
                Route::get('training/trainingMonthCount', [TrngDashboardController::class, 'trainingMonthCount']);
                Route::get('tool/toolMonthCount', [TrngDashboardController::class, 'toolMonthCount']);
                Route::get('hse/inductionstatus', [TrngDashboardController::class, 'inductionStatusCount']);
                Route::get('visitor/visitorstatus', [TrngDashboardController::class, 'visitorStatusCount']);
                Route::get('training/trainingstatus', [TrngDashboardController::class, 'trainingStatusCount']);
                Route::get('tool/toolstatus', [TrngDashboardController::class, 'toolStatusCount']);
                Route::get('dashboard/TrainingCalendar', [TrngDashboardController::class, 'TrainingCalendar']);
            });


            Route::group(['prefix' => 'waste_category'], function () {
                Route::get('/list', [Waste_Category::class, 'index']);
                Route::post('/list', [Waste_Category::class, 'index']);
                Route::get('/edit/{was_main_cat_id}', [Waste_Category::class, 'edit']);
                Route::post('/edit/submit', [Waste_Category::class, 'update']);
                Route::post('/add/submit', [Waste_Category::class, 'store']);
                Route::post('/delete', [Waste_Category::class, 'delete']);
                Route::get('/export/excel', [Waste_Category::class, 'exportExcel']);
                Route::get('/export/pdf', [Waste_Category::class, 'exportPdf']);
                Route::post('/unique', [Waste_Category::class, 'Uniquecheck']);
            });




            Route::group(['prefix' => 'waste_subcategory'], function () {
                Route::get('/list', [Waste_SubCategory::class, 'index']);
                Route::post('/list', [Waste_SubCategory::class, 'index']);
                Route::get('/add', [Waste_SubCategory::class, 'add']);
                Route::get('/edit/{was_sub_cat_id}', [Waste_SubCategory::class, 'edit']);
                Route::post('/edit/submit', [Waste_SubCategory::class, 'update']);
                Route::post('/add/submit', [Waste_SubCategory::class, 'store']);
                Route::post('/delete', [Waste_SubCategory::class, 'delete']);
                Route::post('/delete_sub', [Waste_SubCategory::class, 'delete_sub']);
                Route::get('/export/excel', [Waste_SubCategory::class, 'exportExcel']);
                Route::get('/export/pdf', [Waste_SubCategory::class, 'exportPdf']);
                Route::post('/SubCategoryUniqueCheck', [Waste_SubCategory::class, 'SubCategoryUniqueCheck']);
            });

            Route::group(['prefix' => 'waste_was_type'], function () {
                Route::get('/list', [Waste_Wastetype::class, 'index']);
                Route::post('/list', [Waste_Wastetype::class, 'index']);
                Route::get('/add', [Waste_Wastetype::class, 'add']);
                Route::get('/waste_sub_dropdown', [Waste_Wastetype::class, 'get_dropdown']);
                Route::get('/edit/{mainCatId}/{subCatId}', [Waste_Wastetype::class, 'edit']);
                Route::post('/edit/submit', [Waste_Wastetype::class, 'update']);
                Route::post('/add/submit', [Waste_Wastetype::class, 'store']);
                Route::post('/delete', [Waste_Wastetype::class, 'delete']);
                Route::post('/delete_sub', [Waste_Wastetype::class, 'delete_sub']);
                Route::get('/export/excel', [Waste_Wastetype::class, 'exportExcel']);
                Route::get('/export/pdf', [Waste_Wastetype::class, 'exportPdf']);
                Route::post('/delete_wastetyp', [Waste_Wastetype::class, 'delete_wastetyp']);
            });

            Route::group(['prefix' => 'waste_uom'], function () {
                Route::get('/list', [Waste_Uom::class, 'index']);
                Route::post('/list', [Waste_Uom::class, 'index']);
                Route::get('/edit/{was_uom_id}', [Waste_Uom::class, 'edit']);
                Route::post('/edit/submit', [Waste_Uom::class, 'update']);
                Route::post('/add/submit', [Waste_Uom::class, 'store']);
                Route::post('/delete', [Waste_Uom::class, 'delete']);
                Route::get('/export/excel', [Waste_Uom::class, 'exportExcel']);
                Route::get('/export/pdf', [Waste_Uom::class, 'exportPdf']);
            });

            Route::group(['prefix' => 'waste_vendor'], function () {
                Route::get('/list', [Waste_Vendor::class, 'index']);
                Route::post('/list', [Waste_Vendor::class, 'index']);
                Route::get('/add', [Waste_Vendor::class, 'add']);
                Route::get('/edit/{vendor_auto_id}', [Waste_Vendor::class, 'edit']);
                Route::post('/edit/submit', [Waste_Vendor::class, 'update']);
                Route::post('/add/submit', [Waste_Vendor::class, 'store']);
                Route::post('/delete', [Waste_Vendor::class, 'delete']);
                Route::get('/export/excel', [Waste_Vendor::class, 'exportExcel']);
                Route::get('/export/pdf', [Waste_Vendor::class, 'exportPdf']);
            });
            Route::group(['prefix' => 'waste'], function () {
                Route::get('dashboard', [Waste_Dashboard_Controller::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/WasteDisplayCardDashboard', [Waste_Dashboard_Controller::class, 'WasteDisplayCardDashboard']);
                Route::get('dashboard/WasteStokeMonthBarchat', [Waste_Dashboard_Controller::class, 'WasteStokeMonthBarchat']);
                Route::get('dashboard/WasteReportMonthCount', [Waste_Dashboard_Controller::class, 'WasteReportMonthCount']);
            });
            /**
             * Document Type Master
             */
            Route::group(['prefix' => 'document_type'], function () {
                Route::get('/list', [Document_Type::class, 'index']);
                Route::post('/list', [Document_Type::class, 'index']);
                Route::post('/add/submit', [Document_Type::class, 'store']);
                Route::get('/edit/{id}', [Document_Type::class, 'edit']);
                Route::post('/update', [Document_Type::class, 'update']);
                Route::post('/delete', [Document_Type::class, 'delete']);
                Route::get('/export/excel', [Document_Type::class, 'exportExcel']);
                Route::get('/export/pdf', [Document_Type::class, 'exportPdf']);
                Route::post('/unique', [Document_Type::class, 'Uniquecheck']);
            });
            /**
             * Manage Document
             */
            Route::group(['prefix' => 'manage_document'], function () {
                Route::get('/list', [Document_Manage_Controller::class, 'index']);
                Route::post('/list', [Document_Manage_Controller::class, 'index']);
                Route::get('/add', [Document_Manage_Controller::class, 'add']);
                Route::get('/edit/{document_auto_id}', [Document_Manage_Controller::class, 'edit']);
                Route::post('/edit/submit', [Document_Manage_Controller::class, 'update']);
                Route::post('/add/submit', [Document_Manage_Controller::class, 'store']);
                Route::post('/delete', [Document_Manage_Controller::class, 'delete']);
                Route::get('/export/excel', [Document_Manage_Controller::class, 'exportExcel']);
                Route::get('/export/pdf', [Document_Manage_Controller::class, 'exportPdf']);
                Route::get('/view/{document_auto_id}', [Document_Manage_Controller::class, 'view']);
                Route::get('/pdf/{document_auto_id}', [Document_Manage_Controller::class, 'Pdf']);
                Route::post('/add/saveApproveStatus', [Document_Manage_Controller::class, 'saveApproveStatus']);
            });

            /**
             * Assign Document
             */
            Route::group(['prefix' => 'assign_document'], function () {
                Route::get('/list', [Document_Assign_Controller::class, 'index']);
                Route::post('/list', [Document_Assign_Controller::class, 'index']);
                Route::get('/add', [Document_Assign_Controller::class, 'add']);
                Route::get('/edit/{doc_assign_auto_id}', [Document_Assign_Controller::class, 'edit']);
                Route::post('/edit/submit', [Document_Assign_Controller::class, 'update']);
                Route::post('/add/submit', [Document_Assign_Controller::class, 'store']);
                Route::post('/delete', [Document_Assign_Controller::class, 'delete']);
                Route::get('/export/excel', [Document_Assign_Controller::class, 'exportExcel']);
                Route::get('/export/pdf', [Document_Assign_Controller::class, 'exportPdf']);
                Route::get('/view/{doc_assign_auto_id}', [Document_Assign_Controller::class, 'view']);
                Route::get('/pdf/{doc_assign_auto_id}', [Document_Assign_Controller::class, 'Pdf']);
                Route::get('/getEmployee', [Document_Assign_Controller::class, 'getEmployee']);
            });
            Route::get('document/dashboard', [Document_Dashboard_Controller::class, 'index'])->middleware('role:dashboard,view');
            Route::get('document/dashboard/DocumentDisplayCardDashboard', [Document_Dashboard_Controller::class, 'DocumentDisplayCardDashboard']);
            Route::get('document/dashboard/DocumentMonthBarchat', [Document_Dashboard_Controller::class, 'DocumentMonthchart']);
            Route::get('document/dashboard/documentpiechart', [Document_Dashboard_Controller::class, 'DocumentStatus']);
            Route::get('document/dashboard/AssignMonthCount', [Document_Dashboard_Controller::class, 'AssignMonthCount']);
            Route::get('document/dashboard/assignpiechart', [Document_Dashboard_Controller::class, 'AssignStatus']);



            /**
             * Risk Matrix Master
             */
            Route::group(['prefix' => 'risk_matrix'], function () {
                Route::get('/list', [RiskmatrixController::class, 'index']);
                Route::post('/list', [RiskmatrixController::class, 'index']);
                Route::post('/add/submit', [RiskmatrixController::class, 'store']);
                Route::post('/edit/submit', [RiskmatrixController::class, 'update']);
                Route::get('/edit/{id}', [RiskmatrixController::class, 'edit']);
                Route::post('/update', [RiskmatrixController::class, 'update']);
                Route::post('/delete', [RiskmatrixController::class, 'delete']);
                Route::get('/export/excel', [RiskmatrixController::class, 'exportExcel']);
                Route::get('/export/pdf', [RiskmatrixController::class, 'exportPdf']);
                Route::post('/unique', [RiskmatrixController::class, 'uniqueCheck']);
            });


            /**
             * HIRA Management
             */

            Route::group(['prefix' => 'hira'], function () {
                Route::get('/list', [Hira_Controller::class, 'index']);
                Route::post('/list', [Hira_Controller::class, 'index']);
                Route::get('/add', [Hira_Controller::class, 'add']);
                Route::get('/edit/{main_auto_id}', [Hira_Controller::class, 'edit']);
                Route::post('/edit/submit', [Hira_Controller::class, 'update']);
                Route::post('/add/submit', [Hira_Controller::class, 'store']);
                Route::post('/delete', [Hira_Controller::class, 'delete']);
                Route::get('/export/excel', [Hira_Controller::class, 'exportExcel']);
                Route::get('/export/pdf', [Hira_Controller::class, 'exportPdf']);
                Route::get('/view/{main_auto_id}', [Hira_Controller::class, 'view']);
                Route::get('/pdf/{main_auto_id}', [Hira_Controller::class, 'Pdf']);
                Route::post('/add/saveStatus', [Hira_Controller::class, 'saveStatus']);
                Route::post('/add/action', [Hira_Controller::class, 'saveCADetails']);
                Route::post('/add/saveApproveDetails', [Hira_Controller::class, 'saveApproveDetails']);
                Route::post('/add/saveFinalApproveDetails', [Hira_Controller::class, 'saveFinalApproveDetails']);
                Route::post('/getRiskMatrixColor', [Hira_Controller::class, 'getRiskMatrixColor']);
                Route::post('/risk_delete', [Hira_Controller::class, 'deleteRiskRow']);
                Route::post('/hazard_delete', [Hira_Controller::class, 'DeleteHazard']);
                Route::post('/latest_action_delete', [Hira_Controller::class, 'DeleteLatestReq']);
                Route::post('/req_action_delete', [Hira_Controller::class, 'DeleteReqAction']);

                //  Hira Dashboard
                Route::get('/dashboard', [Hira_Dashboard_Controller::class, 'index'])->middleware('role:dashboard,view');
                Route::get('/dashboard/hiraMonthwise', [Hira_Dashboard_Controller::class, 'hiraMonthwise']);
                Route::get('/dashboard/HiraDisplayCardDashboard', [Hira_Dashboard_Controller::class, 'HiraDisplayCardDashboard']);
                Route::get('/dashboard/HiraStatusCount', [Hira_Dashboard_Controller::class, 'HiraStatusCount']);
                Route::get('/dashboard/hiraReportLikelihood', [Hira_Dashboard_Controller::class, 'hiraReportLikelihood']);
                Route::get('/dashboard/hiraReportSeverity', [Hira_Dashboard_Controller::class, 'hiraReportSeverity']);
                Route::get('/dashboard/HiraRiskMatrixChart', [Hira_Dashboard_Controller::class, 'HiraRiskMatrixChart']);
                Route::get('/dashboard/HiraAtarMonthchart', [Hira_Dashboard_Controller::class, 'HiraAtarMonthchart']);
                Route::get('/dashboard/AtarStatusCount', [Hira_Dashboard_Controller::class, 'AtarStatusCount']);
            });

            Route::group(['prefix' => 'hira_atar'], function () {
                Route::get('/list', [Hira_Atar_Controller::class, 'index']);
                Route::post('/list', [Hira_Atar_Controller::class, 'index']);
                Route::post('/delete', [Hira_Atar_Controller::class, 'delete']);
                Route::get('/export/excel', [Hira_Atar_Controller::class, 'exportExcel']);
                Route::get('/export/pdf', [Hira_Atar_Controller::class, 'exportPdf']);
                Route::get('/view/{atar_auto_id}', [Hira_Atar_Controller::class, 'view']);
                Route::get('/pdf/{atar_auto_id}', [Hira_Atar_Controller::class, 'Pdf']);

                Route::post('/add/saveStatus', [Hira_Atar_Controller::class, 'saveStatus']);
                Route::post('/add/action', [Hira_Atar_Controller::class, 'saveCADetails']);
                Route::post('/add/saveApproveDetails', [Hira_Atar_Controller::class, 'saveApproveDetails']);
            });

            /**
             * Legal Compliance
             */
            Route::group(['prefix' => 'legal_compliance'], function () {
                Route::get('/list', [LegalCompliance_Controller::class, 'index']);
                Route::post('/list', [LegalCompliance_Controller::class, 'index']);
                Route::get('/add', [LegalCompliance_Controller::class, 'add']);
                Route::get('/edit/{atar_auto_id}', [LegalCompliance_Controller::class, 'edit']);
                Route::post('/edit/submit', [LegalCompliance_Controller::class, 'update']);
                Route::post('/add/submit', [LegalCompliance_Controller::class, 'store']);
                Route::post('/delete', [LegalCompliance_Controller::class, 'delete']);
                Route::get('/export/excel', [LegalCompliance_Controller::class, 'exportExcel']);
                Route::get('/export/pdf', [LegalCompliance_Controller::class, 'exportPdf']);
                Route::get('/view/{atar_auto_id}', [LegalCompliance_Controller::class, 'view']);
                Route::get('/pdf/{atar_auto_id}', [LegalCompliance_Controller::class, 'Pdf']);
                Route::post('/add/saveStatus', [LegalCompliance_Controller::class, 'saveStatus']);
                Route::post('/add/action', [LegalCompliance_Controller::class, 'saveCADetails']);
                Route::post('/add/saveFinalApproveDetails', [LegalCompliance_Controller::class, 'saveFinalApproveDetails']);
            });
            //   master
            Route::get('legal/master', [Master::class, 'index']);
            Route::post('legal/master', [Master::class, 'index']);
            Route::post('legal/add/submit', [Master::class, 'store']);
            Route::get('/legal/master/edit/{id}', [Master::class, 'edit']);
            Route::post('legal/master/update', [Master::class, 'update']);
            Route::post('legal/master/delete',  [Master::class, 'delete']);
            Route::get('legal/master/export/pdf', [Master::class, 'exportPdf']);
            Route::get('legal/master/export/excel', [Master::class, 'ExportExcel']);
            Route::post('legal/unique', [Master::class, 'Uniquecheck']);

            Route::get('legal/dashboard', [Legal_Dashboard_Controller::class, 'index'])->middleware('role:dashboard,view');
            Route::get('legal/dashboard/LegalDisplayCardDashboard', [Legal_Dashboard_Controller::class, 'LegalDisplayCardDashboard']);
            Route::get('legal/dashboard/LegalMonthBarchat', [Legal_Dashboard_Controller::class, 'LegalMonthchart']);
            Route::get('legal/dashboard/legalpiechart', [Legal_Dashboard_Controller::class, 'LegalStatus']);
            /**
             * Audut Type Master
             */
            Route::group(['prefix' => 'audit_type'], function () {
                Route::get('/list', [Audit_type::class, 'index']);
                Route::post('/list', [Audit_type::class, 'index']);
                Route::post('/add/submit', [Audit_type::class, 'store']);
                Route::get('/edit/{id}', [Audit_type::class, 'edit']);
                Route::post('/update', [Audit_type::class, 'update']);
                Route::post('/delete', [Audit_type::class, 'delete']);
                Route::get('/export/excel', [Audit_type::class, 'exportExcel']);
                Route::get('/export/pdf', [Audit_type::class, 'exportPdf']);
                Route::post('/unique', [Audit_type::class, 'CatUniquecheck']);
            });
            /**
             * Audit Management
             */
            Route::group(['prefix' => 'audit'], function () {
                Route::get('audit_plan/list', [Audit_Plan_Controller::class, 'index']);
                Route::post('audit_plan/list', [Audit_Plan_Controller::class, 'index']);
                Route::get('/add', [Audit_Plan_Controller::class, 'add']);
                Route::get('/edit/{audit_auto_id}', [Audit_Plan_Controller::class, 'edit']);
                Route::get('/edit_reject/{audit_auto_id}', [Audit_Plan_Controller::class, 'edit_reject']);
                Route::post('/edit/submit', [Audit_Plan_Controller::class, 'update']);
                Route::post('/add/submit', [Audit_Plan_Controller::class, 'store']);
                Route::post('/deleteone', [Audit_Plan_Controller::class, 'deleteone']);
                Route::post('audit_plan/list', [Audit_Plan_Controller::class, 'index']);
                Route::post('/delete', [Audit_Plan_Controller::class, 'delete']);
                Route::get('/view/{audit_auto_id}', [Audit_Plan_Controller::class, 'view']);
                Route::get('/pdf/{audit_auto_id}', [Audit_Plan_Controller::class, 'Pdf']);
                Route::get('audit_plan/export/excel', [Audit_Plan_Controller::class, 'exportExcel']);
                Route::get('audit_plan/export/pdf', [Audit_Plan_Controller::class, 'exportPdf']);



                Route::get('audit_report/list', [Audit_Report_Controller::class, 'index']);
                Route::post('audit_report/list', [Audit_Report_Controller::class, 'index']);
                Route::post('audit_report/delete', [Audit_Report_Controller::class, 'delete']);
                Route::get('audit_report/export/excel', [Audit_Report_Controller::class, 'exportExcel']);
                Route::get('audit_report/export/pdf', [Audit_Report_Controller::class, 'exportPdf']);
                Route::get('/report/{audit_plan_auto_id}', [Audit_Report_Controller::class, 'ReportApprovals']);
                Route::post('/add/saveStatus', [Audit_Report_Controller::class, 'saveStatus']);
                Route::post('/add/approve_rechedule', [Audit_Report_Controller::class, 'approveRechedule']);
                Route::post('/recheduling_reject', [Audit_Report_Controller::class, 'recheduling_reject']);
                Route::get('/ca_report/{audit_plan_auto_id}', [Audit_Report_Controller::class, 'CaReport']);
                Route::post('/add/saveDeptHeadDetails', [Audit_Report_Controller::class, 'saveDeptHeadDetails']);
                Route::get('/ca_report_edit/{audit_plan_auto_id}', [Audit_Report_Controller::class, 'CaReport_edit']);
                Route::post('/getAuditreport', [Audit_Report_Controller::class, 'getAuditreport']);
                Route::post('/add/saveFinalApproveDetails', [Audit_Report_Controller::class, 'savePlantHeadApprove']);
                Route::get('/report/pdf/{audit_plan_auto_id}', [Audit_Report_Controller::class, 'Pdf']);
                Route::post('/getAuditreport_edit', [Audit_Report_Controller::class, 'getAuditreport_edit']);
                Route::post('/ca_deleteone', [Audit_Report_Controller::class, 'ca_deleteone']);
                Route::post('/recmd_deleteone', [Audit_Report_Controller::class, 'recmd_deleteone']);

                Route::get('atar/list', [Audit_Atar_Controller::class, 'index']);
                Route::post('atar/list', [Audit_Atar_Controller::class, 'index']);
                Route::get('atar/export/excel', [Audit_Atar_Controller::class, 'exportExcel']);
                Route::get('atar/export/pdf', [Audit_Atar_Controller::class, 'exportPdf']);
                Route::get('atar/report/{nc_id}', [Audit_Atar_Controller::class, 'AtarApprovals']);
                Route::get('atar/pdf/{nc_id}', [Audit_Atar_Controller::class, 'Pdf']);
                Route::post('/add/saveCaAProveDetails', [Audit_Atar_Controller::class, 'saveCADetails']);
                Route::post('/add/Final_Approve', [Audit_Atar_Controller::class, 'savePlantHeadApprove']);
                Route::post('/add/overdue_update', [Audit_Atar_Controller::class, 'overdue_update']);
                Route::get('dashboard', [Audit_Dashboard_Controller::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/AuditPlanMonth', [Audit_Dashboard_Controller::class, 'AuditPlanMonth']);
                Route::get('dashboard/AuditPlanStatusCount', [Audit_Dashboard_Controller::class, 'AuditPlantStatusCount']);
                Route::get('dashboard/AuditReportMonthCount', [Audit_Dashboard_Controller::class, 'AuditReportMonthCount']);
                Route::get('dashboard/AuditReportStatus', [Audit_Dashboard_Controller::class, 'AuditReportStatus']);
                Route::get('dashboard/AuditDisplayCardDashboard', [Audit_Dashboard_Controller::class, 'AuditDisplayCardDashboard']);
                Route::get('dashboard/AtarMonthchart', [Audit_Dashboard_Controller::class, 'AtarMonthchart']);
                Route::get('dashboard/AtarStatusCount', [Audit_Dashboard_Controller::class, 'AtarStatusCount']);
            });


            // chemical  Management
            Route::group(['prefix' => 'chemical'], function () {

                //dashboard
                Route::get('/dashboard', [Chemical_Dashboard::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/StockDisplayCardDashboard', [Chemical_Dashboard::class, 'StockDisplayCardDashboard']);
                Route::get('dashboard/IssueDisplayCardDashboard', [Chemical_Dashboard::class, 'IssueDisplayCardDashboard']);
                Route::get('dashboard/ReturnDisplayDashboardCount', [Chemical_Dashboard::class, 'ReturnDisplayDashboardCount']);
                Route::get('dashboard/UnusableDisplayDashboardCount', [Chemical_Dashboard::class, 'UnusableDisplayDashboardCount']);
                Route::get('dashboard/CategoryStatusCount', [Chemical_Dashboard::class, 'CategoryStatusCount']);
                Route::get('dashboard/SubcategoryStatusCount', [Chemical_Dashboard::class, 'SubcategoryStatusCount']);
                Route::get('dashboard/StockMonthCount', [Chemical_Dashboard::class, 'StockMonthCount']);


                Route::get('/cat', [Chem_Master_Controller::class, 'index']);
                Route::post('/cat', [Chem_Master_Controller::class, 'index']);
                Route::post('/add/submit', [Chem_Master_Controller::class, 'Store']);
                Route::get('/cat/edit/{id}', [Chem_Master_Controller::class, 'edit']);
                Route::post('/cat/update', [Chem_Master_Controller::class, 'update']);
                Route::post('/cat/delete',  [Chem_Master_Controller::class, 'delete']);
                Route::get('/cat/export/pdf', [Chem_Master_Controller::class, 'exportPdf']);
                Route::get('/cat/export/excel', [Chem_Master_Controller::class, 'ExportExcel']);
                Route::post('/cat/unique', [Chem_Master_Controller::class, 'CatUniquecheck']);

                Route::get('/subcat', [Chem_Master_Controller::class, 'subcat_list']);
                Route::post('/subcat', [Chem_Master_Controller::class, 'subcat_list']);
                Route::get('/subcat/add', [Chem_Master_Controller::class, 'Sub_Add']);
                Route::post('/add_subcat/submit', [Chem_Master_Controller::class, 'sub_store']);
                Route::get('/subcat/edit/{id}', [Chem_Master_Controller::class, 'sub_edit']);
                Route::post('/subcat/update', [Chem_Master_Controller::class, 'sub_update']);
                Route::post('/subcat/delete',  [Chem_Master_Controller::class, 'sub_delete']);
                Route::post('/subcat/deletee',  [Chem_Master_Controller::class, 'subcat_delete']);
                Route::get('/subcat/export/pdf', [Chem_Master_Controller::class, 'sub_exportPdf']);
                Route::get('/subcat/export/excel', [Chem_Master_Controller::class, 'sub_ExportExcel']);
                Route::post('/subcat/unique', [Chem_Master_Controller::class, 'SubuniqueCheck']);

                //  chemical master
                Route::get('/chemical', [Chem_Master_Controller::class, 'chemical_list']);
                Route::post('/chemical', [Chem_Master_Controller::class, 'chemical_list']);
                Route::get('/chemical/add', [Chem_Master_Controller::class, 'chemical_Add']);
                Route::get('/chemical/getsub', [Chem_Master_Controller::class, 'getsubcatdata']);
                Route::post('/add_chemical/submit', [Chem_Master_Controller::class, 'chemical_store']);
                Route::get('/chemical/edit/{id}', [Chem_Master_Controller::class, 'chemical_edit']);
                Route::post('/chemical/update', [Chem_Master_Controller::class, 'chemical_update']);
                Route::post('/chem/delete',  [Chem_Master_Controller::class, 'chemical_delete']);
                Route::post('/update_delete',  [Chem_Master_Controller::class, 'update_delete']);
                Route::get('/export/pdf', [Chem_Master_Controller::class, 'chemical_exportPdf']);
                Route::get('/export/excel', [Chem_Master_Controller::class, 'chemical_ExportExcel']);
                Route::post('/chem/unique', [Chem_Master_Controller::class, 'chemicalUnique']);

                // sipplier equipment master
                Route::get('/supplier', [Chem_Master_Controller::class, 'supplier_list']);
                Route::post('/supplier', [Chem_Master_Controller::class, 'supplier_list']);
                Route::get('/supplier/add', [Chem_Master_Controller::class, 'supplier_Add']);
                Route::get('/supplier/getsub', [Chem_Master_Controller::class, 'getsubcatdata']);
                Route::post('/add_supplier/submit', [Chem_Master_Controller::class, 'supplier_store']);
                Route::get('/supplier/edit/{id}', [Chem_Master_Controller::class, 'supplier_edit']);
                Route::post('/supplier/update', [Chem_Master_Controller::class, 'supplier_update']);
                Route::post('/supplier/delete',  [Chem_Master_Controller::class, 'supplier_delete']);
                Route::get('/supplier/view/{id}', [Chem_Master_Controller::class, 'supplier_view']);
                Route::get('/supplier/export/pdf', [Chem_Master_Controller::class, 'supplier_exportPdf']);
                Route::get('/supplier/export/excel', [Chem_Master_Controller::class, 'supplier_ExportExcel']);
                Route::post('/supplier/unique', [Chem_Master_Controller::class, 'Uniquecheck']);

                // stock
                Route::get('/stock', [Chem_Main_Controller::class, 'stock_list']);
                Route::post('/stock', [Chem_Main_Controller::class, 'stock_list']);
                Route::get('/stock/add', [Chem_Main_Controller::class, 'stock_Add']);
                Route::get('/stock/getsub', [Chem_Main_Controller::class, 'getsubcatdata']);
                Route::get('/stock/getchem', [Chem_Main_Controller::class, 'getechemdata']);
                Route::post('/add_stock/submit', [Chem_Main_Controller::class, 'stock_store']);
                Route::get('/stock/edit/{id}', [Chem_Main_Controller::class, 'stock_edit']);
                Route::post('/stock/update', [Chem_Main_Controller::class, 'stock_update']);
                Route::post('stock/delete',  [Chem_Main_Controller::class, 'stock_delete']);
                Route::post('/delete',  [Chem_Main_Controller::class, 'update_delete']);
                Route::get('/stock/view/{id}',  [Chem_Main_Controller::class, 'view_stock']);
                Route::get('/chem_list',  [Chem_Main_Controller::class, 'chem_list']);
                Route::post('/chem_list',  [Chem_Main_Controller::class, 'chem_list']);
                Route::get('stock/export/pdf', [Chem_Main_Controller::class, 'stock_exportPdf']);
                Route::get('stock/export/excel', [Chem_Main_Controller::class, 'stock_ExportExcel']);
                Route::get('chem/export/pdf', [Chem_Main_Controller::class, 'chem_exportPdf']);
                Route::get('chem/export/excel', [Chem_Main_Controller::class, 'chem_ExportExcel']);
                // issue
                Route::get('/issue/list', [Chem_Issue_Controller::class, 'issue_list']);
                Route::post('/issue/list', [Chem_Issue_Controller::class, 'issue_list']);
                Route::get('/issue/add', [Chem_Issue_Controller::class, 'issue_Add']);
                Route::post('/issue/submit', [Chem_Issue_Controller::class, 'issue_store']);
                Route::get('/issue/getchemdataall', [Chem_Issue_Controller::class, 'getchemdataall']);
                Route::get('/issue/export/pdf', [Chem_Issue_Controller::class, 'exportPdf']);
                Route::get('/issue/export/excel', [Chem_Issue_Controller::class, 'ExportExcel']);
                Route::get('/issue/getEmployee', [Chem_Issue_Controller::class, 'getEmployee']);
                Route::get('/issue/view/{emp_id}', [Chem_Issue_Controller::class, 'view']);
                Route::get('/issue/pdf/{emp_id}', [Chem_Issue_Controller::class, 'pdf']);
                // return
                Route::get('/return/list', [Chem_Return_Controller::class, 'return_list']);
                Route::post('/return/list', [Chem_Return_Controller::class, 'return_list']);
                Route::get('/return/add', [Chem_Return_Controller::class, 'return_Add']);
                Route::post('/return/submit', [Chem_Return_Controller::class, 'return_store']);
                Route::get('/return/getReturnData', [Chem_Return_Controller::class, 'getReturnData']);
                Route::get('/return/export/pdf', [Chem_Return_Controller::class, 'exportPdf']);
                Route::get('/return/getEmployee', [Chem_Return_Controller::class, 'getEmployee']);
                Route::get('/return/view/{emp_id}', [Chem_Return_Controller::class, 'view']);
                Route::get('/return/pdf/{emp_id}', [Chem_Return_Controller::class, 'pdf']);
                Route::get('/return/export/excel', [Chem_Return_Controller::class, 'ExportExcel']);
                // usable
                Route::get('/usable/list', [Chem_Return_Controller::class, 'usable_list']);
                Route::post('usable/list', [Chem_Return_Controller::class, 'usable_list']);
                Route::get('/return/usable_view/{emp_id}', [Chem_Return_Controller::class, 'usable_view']);
                Route::get('/return/usable_pdf/{emp_id}', [Chem_Return_Controller::class, 'usable_pdf']);
                Route::get('/unusable/export/excel', [Chem_Return_Controller::class, 'unusable_ExportExcel']);
                Route::get('/unusable/export/pdf', [Chem_Return_Controller::class, 'unusable_exportPdf']);
            });
            // Safety PPE
            Route::group(['prefix' => 'safety'], function () {
                //dashboard
                Route::get('/dashboard', [Safety_Dashboard::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/StockDisplayCardDashboard', [Safety_Dashboard::class, 'StockDisplayCardDashboard']);
                Route::get('dashboard/IssueDisplayCardDashboard', [Safety_Dashboard::class, 'IssueDisplayCardDashboard']);
                Route::get('dashboard/ReturnDisplayDashboardCount', [Safety_Dashboard::class, 'ReturnDisplayDashboardCount']);
                Route::get('dashboard/UnusableDisplayDashboardCount', [Safety_Dashboard::class, 'UnusableDisplayDashboardCount']);
                Route::get('dashboard/CategoryStatusCount', [Safety_Dashboard::class, 'CategoryStatusCount']);
                Route::get('dashboard/SubcategoryStatusCount', [Safety_Dashboard::class, 'SubcategoryStatusCount']);
                Route::get('dashboard/StockMonthCount', [Safety_Dashboard::class, 'StockMonthCount']);

                Route::get('/ppe/cat', [Safety_Ppe_Master_Controller::class, 'index']);
                Route::post('/ppe/cat', [Safety_Ppe_Master_Controller::class, 'index']);
                Route::post('/ppe/unique', [Safety_Ppe_Master_Controller::class, 'CatUniquecheck']);
                Route::post('/ppe/add/submit', [Safety_Ppe_Master_Controller::class, 'Store']);
                Route::get('/ppe/cat/edit/{id}', [Safety_Ppe_Master_Controller::class, 'edit']);
                Route::post('/ppe/cat/update', [Safety_Ppe_Master_Controller::class, 'update']);
                Route::post('ppe/cat/delete',  [Safety_Ppe_Master_Controller::class, 'delete']);
                Route::get('ppe/cat/export/pdf', [Safety_Ppe_Master_Controller::class, 'exportPdf']);
                Route::get('ppe/cat/export/excel', [Safety_Ppe_Master_Controller::class, 'ExportExcel']);

                Route::get('/ppe/subcat', [Safety_Ppe_Master_Controller::class, 'subcat_list']);
                Route::post('/ppe/subcat', [Safety_Ppe_Master_Controller::class, 'subcat_list']);
                Route::get('/ppe/subcat/add', [Safety_Ppe_Master_Controller::class, 'Sub_Add']);
                Route::post('/ppe/add_subcat/submit', [Safety_Ppe_Master_Controller::class, 'sub_store']);
                Route::get('/ppe/subcat/edit/{id}', [Safety_Ppe_Master_Controller::class, 'sub_edit']);
                Route::post('/ppe/subcat/update', [Safety_Ppe_Master_Controller::class, 'sub_update']);
                Route::post('ppe/subcat/delete',  [Safety_Ppe_Master_Controller::class, 'sub_delete']);
                Route::post('/subcat/delete',  [Safety_Ppe_Master_Controller::class, 'subcat_delete']);
                Route::get('ppe/subcat/export/pdf', [Safety_Ppe_Master_Controller::class, 'sub_exportPdf']);
                Route::get('ppe/subcat/export/excel', [Safety_Ppe_Master_Controller::class, 'sub_ExportExcel']);
                Route::post('ppe/subcat/unique', [Safety_Ppe_Master_Controller::class, 'SubuniqueCheck']);

                //PPE Equipment master
                Route::get('/ppe/equipment', [Safety_Ppe_Master_Controller::class, 'equipment_list']);
                Route::post('/ppe/equipment', [Safety_Ppe_Master_Controller::class, 'equipment_list']);
                Route::get('/ppe/equipment/add', [Safety_Ppe_Master_Controller::class, 'equipment_Add']);
                Route::get('/ppe/equipment/getsub', [Safety_Ppe_Master_Controller::class, 'getsubcatdata']);
                Route::post('/ppe/add_equipment/submit', [Safety_Ppe_Master_Controller::class, 'equipment_store']);
                Route::get('/ppe/equipment/edit/{id}', [Safety_Ppe_Master_Controller::class, 'equipment_edit']);
                Route::post('/ppe/equipment/update', [Safety_Ppe_Master_Controller::class, 'equipment_update']);
                Route::post('ppe/equipment/delete',  [Safety_Ppe_Master_Controller::class, 'equipment_delete']);
                Route::post('/equipment/delete',  [Safety_Ppe_Master_Controller::class, 'update_delete']);
                Route::get('ppe/equipment/export/pdf', [Safety_Ppe_Master_Controller::class, 'equipment_exportPdf']);
                Route::get('ppe/equipment/export/excel', [Safety_Ppe_Master_Controller::class, 'equipment_ExportExcel']);
                Route::post('ppe/equipment/unique',  [Safety_Ppe_Master_Controller::class, 'EquipuniqueCheck']);

                //PPE Supplier master
                Route::get('/ppe/supplier', [Safety_Ppe_Master_Controller::class, 'supplier_list']);
                Route::post('/ppe/supplier', [Safety_Ppe_Master_Controller::class, 'supplier_list']);
                Route::get('/ppe/supplier/add', [Safety_Ppe_Master_Controller::class, 'supplier_Add']);
                Route::get('/ppe/supplier/getsub', [Safety_Ppe_Master_Controller::class, 'getsubcatdata']);
                Route::post('/ppe/add_supplier/submit', [Safety_Ppe_Master_Controller::class, 'supplier_store']);
                Route::get('/ppe/supplier/edit/{id}', [Safety_Ppe_Master_Controller::class, 'supplier_edit']);
                Route::post('/ppe/supplier/update', [Safety_Ppe_Master_Controller::class, 'supplier_update']);
                Route::post('ppe/supplier/delete',  [Safety_Ppe_Master_Controller::class, 'supplier_delete']);
                Route::get('/ppe/supplier/view/{id}', [Safety_Ppe_Master_Controller::class, 'supplier_view']);
                Route::get('ppe/supplier/export/pdf', [Safety_Ppe_Master_Controller::class, 'supplier_exportPdf']);
                Route::get('/ppe/supplier/export/excel', [Safety_Ppe_Master_Controller::class, 'supplier_ExportExcel']);
                Route::post('/ppe/supplier/unique', [Safety_Ppe_Master_Controller::class, 'Uniquecheck']);
                // stock
                Route::get('/ppe/stock', [Safety_Ppe_Main_Controller::class, 'stock_list']);
                Route::post('/ppe/stock', [Safety_Ppe_Main_Controller::class, 'stock_list']);
                Route::get('/ppe/stock/add', [Safety_Ppe_Main_Controller::class, 'stock_Add']);
                Route::get('/ppe/stock/getsub', [Safety_Ppe_Main_Controller::class, 'getsubcatdata']);
                Route::get('/ppe/stock/getequip', [Safety_Ppe_Main_Controller::class, 'getequipdata']);
                Route::post('/ppe/add_stock/submit', [Safety_Ppe_Main_Controller::class, 'stock_store']);
                Route::get('/ppe/stock/edit/{id}', [Safety_Ppe_Main_Controller::class, 'stock_edit']);
                Route::post('/ppe/stock/update', [Safety_Ppe_Main_Controller::class, 'stock_update']);
                Route::post('ppe/stock/delete',  [Safety_Ppe_Main_Controller::class, 'stock_delete']);
                Route::post('/stock/delete',  [Safety_Ppe_Main_Controller::class, 'update_delete']);
                Route::get('/ppe/stock/view/{id}',  [Safety_Ppe_Main_Controller::class, 'view_stock']);
                Route::get('/ppe/chem_list',  [Safety_Ppe_Main_Controller::class, 'chem_list']);
                Route::post('/ppe/chem_list',  [Safety_Ppe_Main_Controller::class, 'chem_list']);
                Route::get('ppe/stock/export/pdf', [Safety_Ppe_Main_Controller::class, 'stock_exportPdf']);
                Route::get('ppe/stock/export/excel', [Safety_Ppe_Main_Controller::class, 'stock_ExportExcel']);
                Route::get('ppe/equip/export/pdf', [Safety_Ppe_Main_Controller::class, 'equip_exportPdf']);
                Route::get('ppe/equip/export/excel', [Safety_Ppe_Main_Controller::class, 'equip_ExportExcel']);
                Route::get('/ppe/equip_list', [Safety_Ppe_Main_Controller::class, 'equip_list']);
                Route::post('/ppe/equip_list', [Safety_Ppe_Main_Controller::class, 'equip_list']);
                // issue
                Route::get('/issue/list', [Safety_Ppe_Issue_Controller::class, 'issue_list']);
                Route::post('/issue/list', [Safety_Ppe_Issue_Controller::class, 'issue_list']);
                Route::get('/issue/add', [Safety_Ppe_Issue_Controller::class, 'issue_Add']);
                Route::post('/issue/submit', [Safety_Ppe_Issue_Controller::class, 'issue_store']);
                Route::get('/issue/getequipdataall', [Safety_Ppe_Issue_Controller::class, 'getequipdataall']);
                Route::get('/issue/export/pdf', [Safety_Ppe_Issue_Controller::class, 'exportPdf']);
                Route::get('/issue/export/excel', [Safety_Ppe_Issue_Controller::class, 'ExportExcel']);
                Route::get('/issue/getEmployee', [Safety_Ppe_Issue_Controller::class, 'getEmployee']);
                Route::get('/issue/view/{emp_id}', [Safety_Ppe_Issue_Controller::class, 'view']);
                Route::get('/issue/pdf/{emp_id}', [Safety_Ppe_Issue_Controller::class, 'pdf']);
                // return
                Route::get('/return/list', [Safety_Ppe_Return_Controller::class, 'return_list']);
                Route::post('/return/list', [Safety_Ppe_Return_Controller::class, 'return_list']);
                Route::get('/return/add', [Safety_Ppe_Return_Controller::class, 'return_Add']);
                Route::post('/return/submit', [Safety_Ppe_Return_Controller::class, 'return_store']);
                Route::get('/return/getReturnData', [Safety_Ppe_Return_Controller::class, 'getReturnData']);
                Route::get('/return/export/pdf', [Safety_Ppe_Return_Controller::class, 'exportPdf']);
                Route::get('/return/getEmployee', [Safety_Ppe_Return_Controller::class, 'getEmployee']);
                Route::get('/return/view/{emp_id}', [Safety_Ppe_Return_Controller::class, 'view']);
                Route::get('/return/pdf/{emp_id}', [Safety_Ppe_Return_Controller::class, 'pdf']);
                Route::get('/return/export/excel', [Safety_Ppe_Return_Controller::class, 'ExportExcel']);
                // usable
                Route::get('/usable/list', [Safety_Ppe_Return_Controller::class, 'usable_list']);
                Route::post('usable/list', [Safety_Ppe_Return_Controller::class, 'usable_list']);
                Route::get('/return/usable_view/{emp_id}', [Safety_Ppe_Return_Controller::class, 'usable_view']);
                Route::get('/return/usable_pdf/{emp_id}', [Safety_Ppe_Return_Controller::class, 'usable_pdf']);
                Route::get('/unusable/export/excel', [Safety_Ppe_Return_Controller::class, 'unusable_ExportExcel']);
                Route::get('/unusable/export/pdf', [Safety_Ppe_Return_Controller::class, 'unusable_exportPdf']);
            });

            //Machinery Mangement

            Route::group(['prefix' => 'machinary'], function () {
                Route::get('/maintenance_type', [Machinery_Master_Controller::class, 'index']);
                Route::post('/maintenance_type', [Machinery_Master_Controller::class, 'index']);
                Route::post('/maintenance_type/add/submit', [Machinery_Master_Controller::class, 'Store']);
                Route::get('/maintenance_type/edit/{id}', [Machinery_Master_Controller::class, 'edit']);
                Route::post('/maintenance_type/update', [Machinery_Master_Controller::class, 'update']);
                Route::post('/maintenance_type/delete',  [Machinery_Master_Controller::class, 'delete']);
                Route::get('/maintenance_type/export/pdf', [Machinery_Master_Controller::class, 'exportPdf']);
                Route::get('/maintenance_type/export/excel', [Machinery_Master_Controller::class, 'ExportExcel']);
                Route::post('maintenance_type/unique', [Machinery_Master_Controller::class, 'MachineryUniquecheck']);

                Route::get('/spare_parts', [Machinery_Master_Controller::class, 'spare_parts_list']);
                Route::post('/spare_parts', [Machinery_Master_Controller::class, 'spare_parts_list']);
                Route::post('/spare_parts/add/submit', [Machinery_Master_Controller::class, 'Spare_Parts_Store']);
                Route::get('/spare_parts/edit/{id}', [Machinery_Master_Controller::class, 'Spare_Parts_edit']);
                Route::post('/spare_parts/update', [Machinery_Master_Controller::class, 'Spare_Parts_update']);
                Route::post('/spare_parts/delete',  [Machinery_Master_Controller::class, 'Spare_Parts_delete']);
                Route::get('/spare_parts/export/pdf', [Machinery_Master_Controller::class, 'Spare_Parts_exportPdf']);
                Route::get('/spare_parts/export/excel', [Machinery_Master_Controller::class, 'Spare_Parts_ExportExcel']);
                Route::post('spare_parts/unique', [Machinery_Master_Controller::class, 'Spare_PartsUniquecheck']);

                Route::get('/supplier', [Machinery_Master_Controller::class, 'supplier_list']);
                Route::post('/supplier', [Machinery_Master_Controller::class, 'supplier_list']);
                Route::get('/supplier/add', [Machinery_Master_Controller::class, 'supplier_Add']);
                Route::get('/supplier/getsub', [Machinery_Master_Controller::class, 'getsubcatdata']);
                Route::post('/add_supplier/submit', [Machinery_Master_Controller::class, 'supplier_store']);
                Route::get('/supplier/edit/{id}', [Machinery_Master_Controller::class, 'supplier_edit']);
                Route::post('/supplier/update', [Machinery_Master_Controller::class, 'supplier_update']);
                Route::post('/supplier/delete',  [Machinery_Master_Controller::class, 'supplier_delete']);
                Route::get('/supplier/view/{id}', [Machinery_Master_Controller::class, 'supplier_view']);
                Route::get('/supplier/export/pdf', [Machinery_Master_Controller::class, 'supplier_exportPdf']);
                Route::get('/supplier/export/excel', [Machinery_Master_Controller::class, 'supplier_ExportExcel']);
                Route::post('supplier/unique', [Machinery_Master_Controller::class, 'SupplierUniquecheck']);

                Route::get('/machine', [Machinery_Master_Controller::class, 'machine_list']);
                Route::post('/machine', [Machinery_Master_Controller::class, 'machine_list']);
                Route::get('/machine/add', [Machinery_Master_Controller::class, 'machine_Add']);
                Route::post('/machine/add/submit', [Machinery_Master_Controller::class, 'Machine_Store']);
                Route::get('/machine/edit/{id}', [Machinery_Master_Controller::class, 'machine_edit']);
                Route::post('/machine/update', [Machinery_Master_Controller::class, 'machine_update']);
                Route::get('/machine/export/pdf', [Machinery_Master_Controller::class, 'machine_exportPdf']);
                Route::get('/machine/export/excel', [Machinery_Master_Controller::class, 'machine_ExportExcel']);
                Route::post('/machine/delete',  [Machinery_Master_Controller::class, 'machine_delete']);
                Route::get('/machine/view/{id}', [Machinery_Master_Controller::class, 'machine_view']);

                Route::get('/schedule', [Machinery_Schedule_Controller::class, 'index']);
                Route::post('/schedule', [Machinery_Schedule_Controller::class, 'index']);
                Route::get('/schedule/add', [Machinery_Schedule_Controller::class, 'Add']);
                Route::post('/schedule/add/submit', [Machinery_Schedule_Controller::class, 'Store']);
                Route::get('/schedule/export/pdf', [Machinery_Schedule_Controller::class, 'exportPdf']);
                Route::get('/schedule/export/excel', [Machinery_Schedule_Controller::class, 'ExportExcel']);
                Route::post('/schedule/delete',  [Machinery_Schedule_Controller::class, 'delete']);
                Route::get('/schedule/view/{id}', [Machinery_Schedule_Controller::class, 'view']);
                Route::post('/schedule/report/submit', [Machinery_Schedule_Controller::class, 'Report']);
                Route::post('/schedule/reportupdate', [Machinery_Schedule_Controller::class, 'ReportUpdate']);
                Route::post('/schedule/approve', [Machinery_Schedule_Controller::class, 'Approve']);
                Route::get('/schedule/edit/{id}', [Machinery_Schedule_Controller::class, 'edit']);
                Route::post('/schedule/update', [Machinery_Schedule_Controller::class, 'update']);
                Route::get('/report', [Machinery_Schedule_Controller::class, 'reportlist']);
                Route::post('/report', [Machinery_Schedule_Controller::class, 'reportlist']);
                Route::get('/report/export/pdf', [Machinery_Schedule_Controller::class, 'reportexportPdf']);
                Route::get('/report/export/excel', [Machinery_Schedule_Controller::class, 'reportExportExcel']);

                Route::get('dashboard', [Machinery_Dashboard_Controller::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/ScheDisplayCardDashboard', [Machinery_Dashboard_Controller::class, 'ScheDisplayCardDashboard']);
                Route::get('dashboard/MachineMonthBarchat', [Machinery_Dashboard_Controller::class, 'AuditPlanMonth']);
                Route::get('dashboard/ScheduleMonthCount', [Machinery_Dashboard_Controller::class, 'ScheduleMonthCount']);
                Route::get('dashboard/schepiechart', [Machinery_Dashboard_Controller::class, 'ScheduleStatus']);
            });

            //Policy Mangement

            Route::group(['prefix' => 'policy'], function () {
                Route::get('/category', [Policy_Category_Controller::class, 'index']);
                Route::post('/category', [Policy_Category_Controller::class, 'index']);
                Route::post('/category/add/submit', [Policy_Category_Controller::class, 'Store']);
                Route::get('/category/edit/{id}', [Policy_Category_Controller::class, 'edit']);
                Route::post('/category/update', [Policy_Category_Controller::class, 'update']);
                Route::post('/category/delete',  [Policy_Category_Controller::class, 'delete']);
                Route::get('/category/export/pdf', [Policy_Category_Controller::class, 'exportPdf']);
                Route::get('/category/export/excel', [Policy_Category_Controller::class, 'ExportExcel']);
                Route::post('/unique', [Policy_Category_Controller::class, 'Uniquecheck']);

                Route::get('/policy_type', [Policy_Type_Controller::class, 'index']);
                Route::post('/policy_type', [Policy_Type_Controller::class, 'index']);
                Route::get('policy_type/add', [Policy_Type_Controller::class, 'add']);
                Route::post('policy_type/unique', [Policy_Type_Controller::class, 'uniqueCheck']);
                Route::post('/policy_type/add/submit', [Policy_Type_Controller::class, 'Store']);
                Route::get('/policy_type/edit/{id}', [Policy_Type_Controller::class, 'edit']);
                Route::post('/policy_type/update', [Policy_Type_Controller::class, 'update']);
                Route::post('/policy_type/delete',  [Policy_Type_Controller::class, 'delete']);
                Route::get('/policy_type/export/pdf', [Policy_Type_Controller::class, 'exportPdf']);
                Route::get('/policy_type/export/excel', [Policy_Type_Controller::class, 'ExportExcel']);
                Route::get('policylist/ajax-list/{categoryId}/{id}', [Policy_Type_Controller::class, 'list']);

                Route::get('/version', [Policy_Version_Controller::class, 'index']);
                Route::post('/version', [Policy_Version_Controller::class, 'index']);
                Route::post('/version/add/submit', [Policy_Version_Controller::class, 'Store']);
                Route::get('/version/edit/{id}', [Policy_Version_Controller::class, 'edit']);
                Route::post('/version/update', [Policy_Version_Controller::class, 'update']);
                Route::post('/version/delete',  [Policy_Version_Controller::class, 'delete']);
                Route::get('/version/export/pdf', [Policy_Version_Controller::class, 'exportPdf']);
                Route::get('/version/export/excel', [Policy_Version_Controller::class, 'ExportExcel']);
                Route::post('/version/unique', [Policy_Version_Controller::class, 'uniqueCheck']);

                Route::get('/policylist', [Policy_Controller::class, 'index']);
                Route::post('/policylist', [Policy_Controller::class, 'index']);
                Route::get('policylist/add', [Policy_Controller::class, 'add']);
                Route::post('/policylist/add/submit', [Policy_Controller::class, 'Store']);
                Route::get('/policylist/edit/{id}', [Policy_Controller::class, 'edit']);
                Route::post('/policylist/update', [Policy_Controller::class, 'update']);
                Route::post('/policylist/delete',  [Policy_Controller::class, 'delete']);
                Route::get('/policylist/export/pdf', [Policy_Controller::class, 'exportPdf']);
                Route::get('/policylist/export/excel', [Policy_Controller::class, 'ExportExcel']);
                Route::get('/policylist/view/{id}', [Policy_Controller::class, 'view']);
                Route::post('/policylist/report/submit', [Policy_Controller::class, 'Approval']);

                Route::get('/assignpolicy', [Policy_Assign_Controller::class, 'index']);
                Route::post('/assignpolicy', [Policy_Assign_Controller::class, 'index']);
                Route::get('/assignpolicy/add', [Policy_Assign_Controller::class, 'add']);
                Route::post('/assignpolicy/add/submit', [Policy_Assign_Controller::class, 'Store']);
                Route::post('/assignpolicy/delete',  [Policy_Assign_Controller::class, 'delete']);
                Route::get('/assignpolicy/export/pdf', [Policy_Assign_Controller::class, 'exportPdf']);
                Route::get('/assignpolicy/export/excel', [Policy_Assign_Controller::class, 'ExportExcel']);
                Route::get('/assignpolicy/view/{id}', [Policy_Assign_Controller::class, 'view']);
                Route::get('/assignpolicy/edit/{id}', [Policy_Assign_Controller::class, 'edit']);
                Route::post('/assignpolicy/update', [Policy_Assign_Controller::class, 'update']);
                Route::get('dashboard', [Policy_Dashboard_Controller::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/PolicyDisplayCardDashboard', [Policy_Dashboard_Controller::class, 'PolicyDisplayCardDashboard']);
                Route::get('dashboard/PolicyMonthBarchat', [Policy_Dashboard_Controller::class, 'PolicyMonthchart']);
                Route::get('dashboard/AssignMonthCount', [Policy_Dashboard_Controller::class, 'AssignMonthCount']);
                Route::get('dashboard/policypiechart', [Policy_Dashboard_Controller::class, 'PolicyStatus']);
                Route::get('dashboard/assignpiechart', [Policy_Dashboard_Controller::class, 'AssignStatus']);
            });
            /**
             * PTW
             */
            Route::group(['prefix' => 'ptw'], function () {

                //Dashboard
                Route::get('/dashboard', [Ptw_Dashboard::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/GeneralDisplayCardDashboard', [Ptw_Dashboard::class, 'GeneralDisplayCardDashboard']);
                Route::get('dashboard/HotDisplayCardDashboard', [Ptw_Dashboard::class, 'HotDisplayCardDashboard']);
                Route::get('dashboard/HeightDisplayCardDashboard', [Ptw_Dashboard::class, 'HeightDisplayCardDashboard']);
                Route::get('dashboard/LiftingDisplayCardDashboard', [Ptw_Dashboard::class, 'LiftingDisplayCardDashboard']);
                Route::get('dashboard/NightDisplayCardDashboard', [Ptw_Dashboard::class, 'NightDisplayCardDashboard']);
                Route::get('dashboard/ExcavationDisplayCardDashboard', [Ptw_Dashboard::class, 'ExcavationDisplayCardDashboard']);
                Route::get('dashboard/GeneralPermitMonth', [Ptw_Dashboard::class, 'GeneralPermitMonth']);
                Route::get('dashboard/GeneralStatusCount', [Ptw_Dashboard::class, 'GeneralStatusCount']);
                Route::get('dashboard/HotPermitMonth', [Ptw_Dashboard::class, 'HotPermitMonth']);
                Route::get('dashboard/HotStatusCount', [Ptw_Dashboard::class, 'HotStatusCount']);
                Route::get('dashboard/HeightPermitMonth', [Ptw_Dashboard::class, 'HeightPermitMonth']);
                Route::get('dashboard/HeightStatusCount', [Ptw_Dashboard::class, 'HeightStatusCount']);
                Route::get('dashboard/LiftingPermitMonth', [Ptw_Dashboard::class, 'LiftingPermitMonth']);
                Route::get('dashboard/LiftingStatusCount', [Ptw_Dashboard::class, 'LiftingStatusCount']);
                Route::get('dashboard/NightPermitMonth', [Ptw_Dashboard::class, 'NightPermitMonth']);
                Route::get('dashboard/NightStatusCount', [Ptw_Dashboard::class, 'NightStatusCount']);
                Route::get('dashboard/ExcavationPermitMonth', [Ptw_Dashboard::class, 'ExcavationPermitMonth']);
                Route::get('dashboard/ExcavationStatusCount', [Ptw_Dashboard::class, 'ExcavationStatusCount']);


                Route::get('/exc_category_list', [Ptw_Exc_Category::class, 'index']);
                Route::post('/exc_category_list', [Ptw_Exc_Category::class, 'index']);
                Route::post('/category_add/submit', [Ptw_Exc_Category::class, 'Store']);
                Route::post('/category/check_unique', [Ptw_Exc_Category::class, 'checkUnique']);
                Route::get('/category/edit/{id}', [Ptw_Exc_Category::class, 'edit']);
                Route::post('/category/update', [Ptw_Exc_Category::class, 'update']);
                Route::post('/category/delete', [Ptw_Exc_Category::class, 'Delete']);
                Route::get('/category/export/pdf', [Ptw_Exc_Category::class, 'exportPdf']);
                Route::get('/category/export/excel', [Ptw_Exc_Category::class, 'ExportExcel']);

                //Check Points
                Route::get('/exc_checkpoints_list', [Ptw_Check_Points::class, 'index']);
                Route::post('/exc_checkpoints_list', [Ptw_Check_Points::class, 'index']);
                Route::get('/check_point/add', [Ptw_Check_Points::class, 'add']);
                Route::post('/check_point/add/submit', [Ptw_Check_Points::class, 'Store']);
                Route::get('/check_point/edit/{id}', [Ptw_Check_Points::class, 'edit']);
                Route::post('/check_point/edit/submit', [Ptw_Check_Points::class, 'Update']);
                Route::post('/check_point/delete_one', [Ptw_Check_Points::class, 'Delete_check_point_data']);
                Route::post('/check_point/delete', [Ptw_Check_Points::class, 'Delete']);
                Route::get('/check_point/export/pdf', [Ptw_Check_Points::class, 'exportPdf']);
                Route::get('/check_point/export/excel', [Ptw_Check_Points::class, 'ExportExcel']);
                Route::post('/check_point/unique', [Ptw_Check_Points::class, 'uniqueCheckpoint']);

                // GWP Master
                Route::get('/gwt_list', [Ptw_Gtw::class, 'index']);
                Route::post('/gwt_list', [Ptw_Gtw::class, 'index']);
                Route::get('/gwt_add', [Ptw_Gtw::class, 'add']);
                Route::post('/gwt_submit', [Ptw_Gtw::class, 'store']);
                Route::get('export/gwt_excel', [Ptw_Gtw::class, 'ExportExcel']);
                Route::get('export/gwt_pdf', [Ptw_Gtw::class, 'exportPdf']);
                Route::get('/gwt_edit/{id}', [Ptw_Gtw::class, 'edit']);
                Route::post('edit/gwt_submit', [Ptw_Gtw::class, 'update']);
                Route::post('/gwt_delete',  [Ptw_Gtw::class, 'delete']);


                // HWP Master
                Route::get('/hwp_list', [Ptw_Hwp::class, 'index']);
                Route::post('/hwp_list', [Ptw_Hwp::class, 'index']);
                Route::get('/hwp_add', [Ptw_Hwp::class, 'add']);
                Route::post('/hwp_submit', [Ptw_Hwp::class, 'store']);
                Route::get('export/hwp_excel', [Ptw_Hwp::class, 'ExportExcel']);
                Route::get('export/hwp_pdf', [Ptw_Hwp::class, 'exportPdf']);
                Route::get('/hwp_edit/{id}', [Ptw_Hwp::class, 'edit']);
                Route::post('edit/hwp_submit', [Ptw_Hwp::class, 'update']);
                Route::post('/hwp_delete',  [Ptw_Hwp::class, 'delete']);


                // HIWT Master
                Route::get('/hiwt_list', [Ptw_Hiwt::class, 'index']);
                Route::post('/hiwt_list', [Ptw_Hiwt::class, 'index']);
                Route::get('/hiwt_add', [Ptw_Hiwt::class, 'add']);
                Route::post('/hiwt_submit', [Ptw_Hiwt::class, 'store']);
                Route::get('export/hiwt_excel', [Ptw_Hiwt::class, 'ExportExcel']);
                Route::get('export/hiwt_pdf', [Ptw_Hiwt::class, 'exportPdf']);
                Route::get('/hiwt_edit/{id}', [Ptw_Hiwt::class, 'edit']);
                Route::post('edit/hiwt_submit', [Ptw_Hiwt::class, 'update']);
                Route::post('/hiwt_delete',  [Ptw_Hiwt::class, 'delete']);

                // LWT Master
                Route::get('/lwt_list', [Ptw_Lwt::class, 'index']);
                Route::post('/lwt_list', [Ptw_Lwt::class, 'index']);
                Route::get('/lwt_add', [Ptw_Lwt::class, 'add']);
                Route::post('/lwt_submit', [Ptw_Lwt::class, 'store']);
                Route::get('export/lwt_excel', [Ptw_Lwt::class, 'ExportExcel']);
                Route::get('export/lwt_pdf', [Ptw_Lwt::class, 'exportPdf']);
                Route::get('/lwt_edit/{id}', [Ptw_Lwt::class, 'edit']);
                Route::post('edit/lwt_submit', [Ptw_Lwt::class, 'update']);
                Route::post('/lwt_delete',  [Ptw_Lwt::class, 'delete']);

                // Hira Master
                Route::get('/hira_list', [Ptw_Hira::class, 'index']);
                Route::post('/hira_list', [Ptw_Hira::class, 'index']);
                Route::get('/hira_add', [Ptw_Hira::class, 'add']);
                Route::get('/hira_view/{id}', [Ptw_Hira::class, 'view']);

                Route::post('/hira_submit', [Ptw_Hira::class, 'store']);
                Route::get('export/hira_excel', [Ptw_Hira::class, 'ExportExcel']);
                Route::get('export/hira_pdf', [Ptw_Hira::class, 'exportPdf']);
                Route::get('/hira_edit/{id}', [Ptw_Hira::class, 'edit']);
                Route::post('edit/hira_submit', [Ptw_Hira::class, 'update']);
                Route::post('/hira_delete',  [Ptw_Hira::class, 'delete']);

                Route::post('/hira/approve', [Ptw_Hira::class, 'saveFinalApproveDetails']);

                //Generl Work Permit
                Route::get('/general_work_permit_list', [Ptw_General::class, 'index']);
                Route::post('/general_work_permit_list', [Ptw_General::class, 'index']);
                Route::get('/general/add', [Ptw_General::class, 'Add_General']);
                Route::post('/general/add/submit', [Ptw_General::class, 'Store']);
                Route::get('/general/edit/{id}', [Ptw_General::class, 'Edit_General']);
                Route::post('/general/evidence/delete_one', [Ptw_General::class, 'deleteEvidence']);
                Route::post('/general/other/delete_one', [Ptw_General::class, 'deleteOtherImage']);
                Route::post('/general/update', [Ptw_General::class, 'Update']);
                Route::get('/general/view/{id}', [Ptw_General::class, 'View_General']);
                Route::post('/general/permit_review_approval', [Ptw_General::class, 'permit_review_approval']);
                Route::post('/general/permit_approver_approval', [Ptw_General::class, 'permit_approver_approval']);
                Route::post('/general/permit_final_approval', [Ptw_General::class, 'permit_final_approval']);
                Route::get('/general/pdf/{id}', [Ptw_General::class, 'Pdf']);
                Route::get('/general/export/excel', [Ptw_General::class, 'ExportExcel']);
                Route::get('/general/export/pdf', [Ptw_General::class, 'ExportPdf']);
                Route::post('/general/general_delete/', [Ptw_General::class, 'general_delete']);

                //Hot Work Permit
                Route::get('/hot_work_permit_list', [Ptw_Hot_Permit::class, 'index']);
                Route::post('/hot_work_permit_list', [Ptw_Hot_Permit::class, 'index']);
                Route::get('/hot/add', [Ptw_Hot_Permit::class, 'Add_Hot']);
                Route::post('/hot/add/submit', [Ptw_Hot_Permit::class, 'Store']);
                Route::get('/hot/edit/{id}', [Ptw_Hot_Permit::class, 'Edit_Hot']);
                Route::post('/hot/evidence/delete_one', [Ptw_Hot_Permit::class, 'deleteEvidence']);
                Route::post('/hot/other/delete_one', [Ptw_Hot_Permit::class, 'deleteOtherImage']);
                Route::post('/hot/update', [Ptw_Hot_Permit::class, 'Update']);
                Route::get('/hot/view/{id}', [Ptw_Hot_Permit::class, 'View_Hot']);
                Route::post('/hot/permit_review_approval', [Ptw_Hot_Permit::class, 'permit_review_approval']);
                Route::post('/hot/permit_approver_approval', [Ptw_Hot_Permit::class, 'permit_approver_approval']);
                Route::post('/hot/permit_final_approval', [Ptw_Hot_Permit::class, 'permit_final_approval']);
                Route::get('/hot/pdf/{id}', [Ptw_Hot_Permit::class, 'Pdf']);
                Route::get('/hot/export/excel', [Ptw_Hot_Permit::class, 'ExportExcel']);
                Route::get('/hot/export/pdf', [Ptw_Hot_Permit::class, 'ExportPdf']);
                Route::post('/hot/hot_delete/', [Ptw_Hot_Permit::class, 'hot_delete']);

                //Height Work Permit
                Route::get('/height_work_permit_list', [Ptw_Height_Permit::class, 'index']);
                Route::post('/height_work_permit_list', [Ptw_Height_Permit::class, 'index']);
                Route::get('/height/add', [Ptw_Height_Permit::class, 'Add_Height']);
                Route::post('/height/add/submit', [Ptw_Height_Permit::class, 'Store']);
                Route::get('/height/edit/{id}', [Ptw_Height_Permit::class, 'Edit_Height']);
                Route::post('/height/evidence/delete_one', [Ptw_Height_Permit::class, 'deleteEvidence']);
                Route::post('/height/other/delete_one', [Ptw_Height_Permit::class, 'deleteOtherImage']);
                Route::post('/height/update', [Ptw_Height_Permit::class, 'Update']);
                Route::get('/height/view/{id}', [Ptw_Height_Permit::class, 'View_Height']);
                Route::post('/height/permit_review_approval', [Ptw_Height_Permit::class, 'permit_review_approval']);
                Route::post('/height/permit_approver_approval', [Ptw_Height_Permit::class, 'permit_approver_approval']);
                Route::post('/height/permit_final_approval', [Ptw_Height_Permit::class, 'permit_final_approval']);
                Route::get('/height/pdf/{id}', [Ptw_Height_Permit::class, 'Pdf']);
                Route::get('/height/export/excel', [Ptw_Height_Permit::class, 'ExportExcel']);
                Route::get('/height/export/pdf', [Ptw_Height_Permit::class, 'ExportPdf']);
                Route::post('/height/height_delete/', [Ptw_Height_Permit::class, 'height_delete']);

                //Lifting Work Permit
                Route::get('/lifting_work_permit_list', [Ptw_Lifting_Permit::class, 'index']);
                Route::post('/lifting_work_permit_list', [Ptw_Lifting_Permit::class, 'index']);
                Route::get('/lifting/add', [Ptw_Lifting_Permit::class, 'Add_Lifting']);
                Route::post('/lifting/add/submit', [Ptw_Lifting_Permit::class, 'Store']);
                Route::get('/lifting/edit/{id}', [Ptw_Lifting_Permit::class, 'Edit_Lifting']);
                Route::post('/lifting/evidence/delete_one', [Ptw_Lifting_Permit::class, 'deleteEvidence']);
                Route::post('/lifting/other/delete_one', [Ptw_Lifting_Permit::class, 'deleteOtherImage']);
                Route::post('/lifting/update', [Ptw_Lifting_Permit::class, 'Update']);
                Route::get('/lifting/view/{id}', [Ptw_Lifting_Permit::class, 'View_Lifting']);
                Route::post('/lifting/permit_review_approval', [Ptw_Lifting_Permit::class, 'permit_review_approval']);
                Route::post('/lifting/permit_approver_approval', [Ptw_Lifting_Permit::class, 'permit_approver_approval']);
                Route::post('/lifting/permit_final_approval', [Ptw_Lifting_Permit::class, 'permit_final_approval']);
                Route::get('/lifting/pdf/{id}', [Ptw_Lifting_Permit::class, 'Pdf']);
                Route::get('/lifting/export/excel', [Ptw_Lifting_Permit::class, 'ExportExcel']);
                Route::get('/lifting/export/pdf', [Ptw_Lifting_Permit::class, 'ExportPdf']);
                Route::post('/lifting/lifting_delete/', [Ptw_Lifting_Permit::class, 'lifting_delete']);

                //Excavation Work Permit
                Route::get('/excavation_work_permit_list', [Ptw_Excavation_Permit::class, 'index']);
                Route::post('/excavation_work_permit_list', [Ptw_Excavation_Permit::class, 'index']);
                Route::get('/excavation/add', [Ptw_Excavation_Permit::class, 'Add_Excavation']);
                Route::post('/excavation/add/submit', [Ptw_Excavation_Permit::class, 'Store']);
                Route::get('/excavation/edit/{id}', [Ptw_Excavation_Permit::class, 'Edit_Excavation']);
                Route::post('/excavation/work/delete_one', [Ptw_Excavation_Permit::class, 'deleteWork']);
                Route::post('/excavation/other/delete_one', [Ptw_Excavation_Permit::class, 'deleteOtherImage']);
                Route::post('/excavation/update', [Ptw_Excavation_Permit::class, 'Update']);
                Route::get('/excavation/view/{id}', [Ptw_Excavation_Permit::class, 'View_Excavation']);
                Route::post('/excavation/permit_review_approval', [Ptw_Excavation_Permit::class, 'permit_review_approval']);
                Route::post('/excavation/permit_approver_approval', [Ptw_Excavation_Permit::class, 'permit_approver_approval']);
                Route::post('/excavation/permit_final_approval', [Ptw_Excavation_Permit::class, 'permit_final_approval']);
                Route::get('/excavation/pdf/{id}', [Ptw_Excavation_Permit::class, 'Pdf']);
                Route::get('/excavation/export/excel', [Ptw_Excavation_Permit::class, 'ExportExcel']);
                Route::get('/excavation/export/pdf', [Ptw_Excavation_Permit::class, 'ExportPdf']);
                Route::post('/excavation/excavation_delete/', [Ptw_Excavation_Permit::class, 'excavation_delete']);
                //Night Work Permit
                Route::get('/night_work_permit_list', [Ptw_Night_Permit::class, 'index']);
                Route::post('/night_work_permit_list', [Ptw_Night_Permit::class, 'index']);
                Route::get('/night/add', [Ptw_Night_Permit::class, 'Add_night']);
                Route::post('/night/add/submit', [Ptw_Night_Permit::class, 'Store']);
                Route::get('/night/edit/{id}', [Ptw_Night_Permit::class, 'Edit_Night']);
                Route::post('/night/evidence/delete_one', [Ptw_Night_Permit::class, 'deleteEvidence']);
                Route::post('/night/other/delete_one', [Ptw_Night_Permit::class, 'deleteOtherImage']);
                Route::post('/night/update', [Ptw_Night_Permit::class, 'Update']);
                Route::get('/night/view/{id}', [Ptw_Night_Permit::class, 'View_Night']);
                Route::post('/night/permit_review_approval', [Ptw_Night_Permit::class, 'permit_review_approval']);
                Route::post('/night/permit_approver_approval', [Ptw_Night_Permit::class, 'permit_approver_approval']);
                Route::post('/night/permit_final_approval', [Ptw_Night_Permit::class, 'permit_final_approval']);
                Route::get('/night/pdf/{id}', [Ptw_Night_Permit::class, 'Pdf']);
                Route::get('/night/export/excel', [Ptw_Night_Permit::class, 'ExportExcel']);
                Route::get('/night/export/pdf', [Ptw_Night_Permit::class, 'ExportPdf']);
                Route::post('/night/night_delete/', [Ptw_Night_Permit::class, 'night_delete']);
            });

            /**
             * Carbon Emission
             */

            Route::group(['prefix' => 'carbon'], function () {
                //get Carbon Masters
                Route::get('location/ajax-list/{country_id}/{id}', [Carbon_Location_Controller::class, 'list']);


                Route::get('/category/list', [Carbon_Category_Controller::class, 'index']);
                Route::post('/category/list', [Carbon_Category_Controller::class, 'index']);
                Route::post('/category/add/submit', [Carbon_Category_Controller::class, 'Store']);
                Route::get('/category/edit/{id}', [Carbon_Category_Controller::class, 'edit']);
                Route::post('/category/update', [Carbon_Category_Controller::class, 'update']);
                Route::post('/category/delete',  [Carbon_Category_Controller::class, 'delete']);
                Route::get('/category/export/pdf', [Carbon_Category_Controller::class, 'exportPdf']);
                Route::get('/category/export/excel', [Carbon_Category_Controller::class, 'ExportExcel']);
                Route::post('/category/unique', [Carbon_Category_Controller::class, 'Uniquecheck']);

                Route::get('/subcatdata/list', [Carbon_SubCategory_Data_Controller::class, 'index']);
                Route::post('/subcatdata/list', [Carbon_SubCategory_Data_Controller::class, 'index']);
                Route::get('subcatdata/add', [Carbon_SubCategory_Data_Controller::class, 'add']);
                Route::post('/subcatdata/add/submit', [Carbon_SubCategory_Data_Controller::class, 'Store']);
                Route::get('/subcatdata/edit/{id}', [Carbon_SubCategory_Data_Controller::class, 'edit']);
                Route::post('/subcatdata/update', [Carbon_SubCategory_Data_Controller::class, 'update']);
                Route::post('/delete_subcategorydata', [Carbon_SubCategory_Data_Controller::class, 'delete_subcategorydata']);
                Route::post('/subcatdata/delete',  [Carbon_SubCategory_Data_Controller::class, 'delete']);
                Route::get('/subcatdata/export/pdf', [Carbon_SubCategory_Data_Controller::class, 'exportPdf']);
                Route::get('/subcatdata/export/excel', [Carbon_SubCategory_Data_Controller::class, 'ExportExcel']);
                Route::post('subcatdata/unique', [Carbon_SubCategory_Data_Controller::class, 'Uniquecheck']);
                Route::get('/ajax-list/{categoryId}', [Carbon_SubCategory_Data_Controller::class, 'getSubcategories']);

                Route::get('/subcat/list', [Carbon_SubCategory_Controller::class, 'index']);
                Route::post('/subcat/list', [Carbon_SubCategory_Controller::class, 'index']);
                Route::get('/subcat/add', [Carbon_SubCategory_Controller::class, 'Sub_Add']);
                Route::post('subcat/add_subcat/submit', [Carbon_SubCategory_Controller::class, 'Sub_Store']);
                Route::get('/subcat/edit/{id}', [Carbon_SubCategory_Controller::class, 'Sub_Edit']);
                Route::post('subcat/update', [Carbon_SubCategory_Controller::class, 'Sub_Update']);
                Route::post('/subcat/delete',  [Carbon_SubCategory_Controller::class, 'Sub_Delete']);
                Route::post('/subcat/row_delete',  [Carbon_SubCategory_Controller::class, 'SubRow_Delete']);
                Route::post('/subcat/unique', [Carbon_SubCategory_Controller::class, 'SubuniqueCheck']);
                Route::get('/subcat/export/excel', [Carbon_SubCategory_Controller::class, 'Sub_ExportExcel']);
                Route::get('/subcat/export/pdf', [Carbon_SubCategory_Controller::class, 'Sub_ExportPdf']);

                //country
                Route::get('/country/list', [Carbon_Country_Controller::class, 'index']);
                Route::post('/country/list', [Carbon_Country_Controller::class, 'index']);
                Route::post('/country/add/submit', [Carbon_Country_Controller::class, 'Store']);
                Route::get('/country/edit/{id}', [Carbon_Country_Controller::class, 'edit']);
                Route::post('/country/update', [Carbon_Country_Controller::class, 'update']);
                Route::post('/country/delete',  [Carbon_Country_Controller::class, 'delete']);
                Route::get('/country/export/pdf', [Carbon_Country_Controller::class, 'exportPdf']);
                Route::get('/country/export/excel', [Carbon_Country_Controller::class, 'ExportExcel']);
                Route::post('/country/unique', [Carbon_Country_Controller::class, 'Uniquecheck']);

                //location
                Route::get('/location/list', [Carbon_Location_Controller::class, 'index']);
                Route::post('/location/list', [Carbon_Location_Controller::class, 'index']);
                Route::get('/location/add', [Carbon_Location_Controller::class, 'Location_Add']);
                Route::post('/location/add_location/submit', [Carbon_Location_Controller::class, 'Location_Store']);
                Route::get('/location/edit/{id}', [Carbon_Location_Controller::class, 'Location_Edit']);
                Route::post('/location/update', [Carbon_Location_Controller::class, 'Location_Update']);
                Route::post('/location/delete',  [Carbon_Location_Controller::class, 'Location_Delete']);
                Route::get('/location/export/pdf', [Carbon_Location_Controller::class, 'Location_ExportPdf']);
                Route::get('/location/export/excel', [Carbon_Location_Controller::class, 'Location_ExportExcel']);
                Route::post('/location/unique', [Carbon_Location_Controller::class, 'SubuniqueCheck']);
                Route::get('location/getparticulardata/{carbonlocationId}/{subcategorydataId}', [Carbon_Particulars_Controller::class, 'getparticulardata']);
                //uom
                Route::get('/uom/list', [Carbon_Uom_Controller::class, 'index']);
                Route::post('/uom/list', [Carbon_Uom_Controller::class, 'index']);
                Route::post('/uom/add/submit', [Carbon_Uom_Controller::class, 'Store']);
                Route::get('/uom/edit/{id}', [Carbon_Uom_Controller::class, 'edit']);
                Route::post('/uom/update', [Carbon_Uom_Controller::class, 'update']);
                Route::post('/uom/delete',  [Carbon_Uom_Controller::class, 'delete']);
                Route::get('/uom/export/pdf', [Carbon_Uom_Controller::class, 'exportPdf']);
                Route::get('/uom/export/excel', [Carbon_Uom_Controller::class, 'ExportExcel']);
                Route::post('/uom/unique', [Carbon_Uom_Controller::class, 'Uniquecheck']);

                //production
                Route::get('/production/list', [Carbon_Production_Controller::class, 'index']);
                Route::post('/production/list', [Carbon_Production_Controller::class, 'index']);
                Route::get('/production/add', [Carbon_Production_Controller::class, 'Production_Add']);
                Route::post('/production/add_production/submit', [Carbon_Production_Controller::class, 'Production_Store']);
                Route::get('/production/edit/{id}', [Carbon_Production_Controller::class, 'Production_Edit']);
                Route::post('/production/update', [Carbon_Production_Controller::class, 'Production_Update']);
                Route::post('/production/delete',  [Carbon_Production_Controller::class, 'Production_Delete']);
                Route::get('/production/export/pdf', [Carbon_Production_Controller::class, 'Production_ExportPdf']);
                Route::get('/production/export/excel', [Carbon_Production_Controller::class, 'Production_ExportExcel']);
                Route::post('production/check-unique', [Carbon_Production_Controller::class, 'checkProductionUnique']);

                //LCA
                Route::get('/lca/uom/list', [Carbon_LcaUom_Controller::class, 'index']);
                Route::post('/lca/uom/list', [Carbon_LcaUom_Controller::class, 'index']);
                Route::post('/lca/uom/add/submit', [Carbon_LcaUom_Controller::class, 'Store']);
                Route::get('/lca/uom/edit/{id}', [Carbon_LcaUom_Controller::class, 'edit']);
                Route::post('/lca/uom/update', [Carbon_LcaUom_Controller::class, 'update']);
                Route::post('/lca/uom/delete',  [Carbon_LcaUom_Controller::class, 'delete']);
                Route::get('/lca/uom/export/pdf', [Carbon_LcaUom_Controller::class, 'exportPdf']);
                Route::get('/lca/uom/export/excel', [Carbon_LcaUom_Controller::class, 'ExportExcel']);
                Route::post('/lca/uom/unique', [Carbon_LcaUom_Controller::class, 'Uniquecheck']);

                Route::get('/lca/product/list', [ProductController::class, 'index']);
                Route::post('/lca/product/list', [ProductController::class, 'index']);
                Route::get('/lca/product/add', [ProductController::class, 'add'])->middleware('role:location,add');
                Route::post('/lca/product/add/submit',  [ProductController::class, 'store']);
                Route::get('/lca/product/edit/{id}',  [ProductController::class, 'edit'])->middleware('role:location,edit');
                Route::post('/lca/product/edit/submit', [ProductController::class, 'update']);
                Route::post('/lca/product/unique', [ProductController::class, 'uniqueCheck']);
                Route::post('/lca/product/delete',  [ProductController::class, 'delete'])->middleware('role:location,delete');
                Route::get('/lca/product/export/excel', [ProductController::class, 'exportExcel']);
                Route::get('/lca/product/export/pdf', [ProductController::class, 'exportPdf']);
                Route::get('/lca/product/ajax-list/{uomId}/{id}', [ProductController::class, 'list']);


                Route::get('/lca/report/list', [LCA_Report_Controller::class, 'index']);
                Route::post('/lca/report/list', [LCA_Report_Controller::class, 'index']);
                Route::get('lca/report/pdf/{id}', [LCA_Report_Controller::class, 'Pdf']);
                Route::post('/lca/report/delete',  [LCA_Report_Controller::class, 'delete']);
                Route::get('/lca/report/export/excel', [LCA_Report_Controller::class, 'exportExcel']);
                Route::get('/lca/report/export/pdf', [LCA_Report_Controller::class, 'exportPdf']);
                Route::get('/lca/report/add', [LCA_Report_Controller::class, 'add']);
                Route::post('/lca/report/add/submit',  [LCA_Report_Controller::class, 'store']);
                Route::get('/lca/report/edit/{id}',  [LCA_Report_Controller::class, 'edit']);
                Route::post('/lca/report/edit/submit', [LCA_Report_Controller::class, 'update']);




                // particulars
                Route::get('/particulars/list', [Carbon_Particulars_Controller::class, 'index']);
                Route::post('/particulars/list', [Carbon_Particulars_Controller::class, 'index']);
                Route::get('particulars/add', [Carbon_Particulars_Controller::class, 'add']);
                Route::get('/getsubcatdata/{subcategoryId}', [Carbon_Particulars_Controller::class, 'getSubcategoriesdata']);
                Route::get('/getstatelocation/{country}', [Carbon_Particulars_Controller::class, 'getstatelocation']);
                Route::post('/particulars/add/submit', [Carbon_Particulars_Controller::class, 'Store']);
                Route::get('/particulars/edit/{id}', [Carbon_Particulars_Controller::class, 'edit']);
                Route::post('/particulars/update/', [Carbon_Particulars_Controller::class, 'Update']);
                Route::post('/particulars/delete/', [Carbon_Particulars_Controller::class, 'Delete']);
                Route::get('/particulars/export/excel', [Carbon_Particulars_Controller::class, 'ExportExcel']);
                Route::get('/particulars/export/pdf', [Carbon_Particulars_Controller::class, 'exportPdf']);
                Route::get('/getparticulardetails/{id}', [Carbon_Particulars_Controller::class, 'getparticulardetails']);
                Route::post('/particular/unique', [Carbon_Particulars_Controller::class, 'Uniquecheck']);


                Route::get('/usage/list', [Carbon_Usage_Controller::class, 'index']);
                Route::post('/usage/list', [Carbon_Usage_Controller::class, 'index']);
                Route::get('/usage/add', [Carbon_Usage_Controller::class, 'add']);
                Route::post('/usage/add/submit',  [Carbon_Usage_Controller::class, 'store']);
                Route::get('/usage/edit/{id}', [Carbon_Usage_Controller::class, 'edit']);
                Route::post('/usage/update/', [Carbon_Usage_Controller::class, 'Update']);
                Route::get('/usage/view/{id}', [Carbon_Usage_Controller::class, 'view']);
                Route::get('/usage/export/excel', [Carbon_Usage_Controller::class, 'ExportExcel']);
                Route::get('/usage/export/pdf', [Carbon_Usage_Controller::class, 'exportPdf']);
                Route::post('/usage/delete/', [Carbon_Usage_Controller::class, 'Delete']);

                // monthly report

                Route::get('monthly/report/scope1/list', [Montly_Report_Controller::class, 'index']);
                Route::get('/monthly/getscope1data', [Montly_Report_Controller::class, 'getscope1data']);
                Route::post('/monthly/scope1_generate_report', [Montly_Report_Controller::class, 'generate_report']);
                Route::post('/monthly/scope1printPdf', [Montly_Report_Controller::class, 'scope1MonthlyPdf']);

                Route::get('monthly/report/scope2/list', [Montly_Report_Controller::class, 'scope2list']);
                Route::get('/monthly/getscope2data', [Montly_Report_Controller::class, 'getscope2data']);
                Route::post('/monthly/scope2_generate_report', [Montly_Report_Controller::class, 'scope2_generate_report']);
                Route::post('/monthly/scope2printPdf', [Montly_Report_Controller::class, 'scope2MonthlyPdf']);

                // scope 3
                Route::get('monthly/report/scope3/list', [Montly_Report_Controller::class, 'scope3list']);
                Route::get('/monthly/getscope3data', [Montly_Report_Controller::class, 'getscope3data']);
                Route::post('/monthly/scope3_generate_report', [Montly_Report_Controller::class, 'scope3_generate_report']);
                Route::post('/monthly/scope3printPdf', [Montly_Report_Controller::class, 'scope3MonthlyPdf']);


                // Yearly Report
                // scope1
                Route::get('yearly/report/scope1/list', [Yearly_Report_Controller::class, 'index']);
                Route::get('/yearly/getscope1data', [Yearly_Report_Controller::class, 'getscope1data']);
                Route::post('/yearly/scope1_generate_report', [Yearly_Report_Controller::class, 'generate_report']);
                Route::post('/yearly/scope1printPdf', [Yearly_Report_Controller::class, 'scope1YearlyPdf']);

                // scope 2
                Route::get('yearly/report/scope2/list', [Yearly_Report_Controller::class, 'scope2list']);
                Route::get('/yearly/getscope2data', [Yearly_Report_Controller::class, 'getscope2data']);
                Route::post('/yearly/scope2_generate_report', [Yearly_Report_Controller::class, 'scope2_generate_report']);
                Route::post('/yearly/scope2printPdf', [Yearly_Report_Controller::class, 'scope2YearlyPdf']);

                // scope3

                Route::get('yearly/report/scope3/list', [Yearly_Report_Controller::class, 'scope3list']);
                Route::get('/yearly/getscope3data', [Yearly_Report_Controller::class, 'getscope3data']);
                Route::post('/yearly/scope3_generate_report', [Yearly_Report_Controller::class, 'scope3_generate_report']);
                Route::post('/yearly/scope3printPdf', [Yearly_Report_Controller::class, 'scope3YearlyPdf']);


                // summary
                Route::get('summary/list', [SummaryController::class, 'list']);
                Route::get('/dashboard', [Carbon_Dashboard_Controller::class, 'index'])->middleware('role:dashboard,view');
                Route::get('/dashboard/CarbonDisplayCardDashboard', [Carbon_Dashboard_Controller::class, 'carbonDisplayCardDashboard']);
                Route::get('/dashboard/ProductYearBarchat', [Carbon_Dashboard_Controller::class, 'ProductYearchart']);
                Route::get('/dashboard/EmissionYearBarchat', [Carbon_Dashboard_Controller::class, 'EmissionYearchart']);
                Route::get('/dashboard/EmissionCategoryChart', [Carbon_Dashboard_Controller::class, 'EmissionCategoryChart']);
                Route::get('/dashboard/GHGTable', [Carbon_Dashboard_Controller::class, 'GHGTable']);
                Route::get('/dashboard/ScopeBreakdownTable', [Carbon_Dashboard_Controller::class, 'ScopeBreakdownTable']);
                Route::get('/dashboard/EmissionIntensityTable', [Carbon_Dashboard_Controller::class, 'EmissionIntensityTable']);
                Route::get('/dashboard/LocationCategoryChart', [Carbon_Dashboard_Controller::class, 'LocationCategoryChart']);
                Route::get('/dashboard/EmissionVsProductionChart', [Carbon_Dashboard_Controller::class, 'EmissionVsProductionChart']);
                Route::get('/dashboard/EmissionIntensityChart', [Carbon_Dashboard_Controller::class, 'EmissionIntensityChart']);

                //Emission
                //Scope1
                Route::get('emission/scope1/list', [EmissionScope1::class, 'index']);
                Route::get('emission/getScope1EmissionIntensityData', [EmissionScope1::class, 'getScope1EmissionIntensityData']);
                Route::post('emission/getScope1EmissionIntensityPDF', [EmissionScope1::class, 'getScope1EmissionIntensityPDF']);
                Route::post('emission/getScope1EmissionIntensityExcel', [EmissionScope1::class, 'getScope1EmissionIntensityExcel']);
                //Scope2
                Route::get('emission/scope2/list', [EmissionScope2::class, 'index']);
                Route::get('emission/getScope2EmissionIntensityData', [EmissionScope2::class, 'getScope2EmissionIntensityData']);
                Route::post('emission/getScope2EmissionIntensityPDF', [EmissionScope2::class, 'getScope2EmissionIntensityPDF']);
                Route::post('emission/getScope2EmissionIntensityExcel', [EmissionScope2::class, 'getScope2EmissionIntensityExcel']);
                //Scope3
                Route::get('emission/scope3/list', [EmissionScope3::class, 'index']);
                Route::get('emission/getScope3EmissionIntensityData', [EmissionScope3::class, 'getScope3EmissionIntensityData']);
                Route::post('emission/getScope3EmissionIntensityPDF', [EmissionScope3::class, 'getScope3EmissionIntensityPDF']);
                Route::post('emission/getScope3EmissionIntensityExcel', [EmissionScope3::class, 'getScope3EmissionIntensityExcel']);
                //Scope1and2
                Route::get('emission/scope1and2/list', [EmissionScope1and2::class, 'index']);
                Route::get('emission/getScope1and2EmissionIntensityData', [EmissionScope1and2::class, 'getScope1and2EmissionIntensityData']);
                Route::post('emission/getScope1and2EmissionIntensityPDF', [EmissionScope1and2::class, 'getScope1and2EmissionIntensityPDF']);
                Route::post('emission/getScope1and2EmissionIntensityExcel', [EmissionScope1and2::class, 'getScope1and2EmissionIntensityExcel']);
                //Scope1and2and3
                Route::get('emission/scope1and2and3/list', [EmissionScope1and2and3::class, 'index']);
                Route::get('emission/getScope1and2and3EmissionIntensityData', [EmissionScope1and2and3::class, 'getScope1and2and3EmissionIntensityData']);
                Route::post('emission/getScope1and2and3EmissionIntensityPDF', [EmissionScope1and2and3::class, 'getScope1and2and3EmissionIntensityPDF']);
                Route::post('emission/getScope1and2and3EmissionIntensityExcel', [EmissionScope1and2and3::class, 'getScope1and2and3EmissionIntensityExcel']);
            });

            //Emergency
            Route::group(['prefix' => 'emergency'], function () {
                Route::get('/typeof_disasters', [Emgcy_Disaster_Controller::class, 'index']);
                Route::post('/typeof_disasters', [Emgcy_Disaster_Controller::class, 'index']);
                Route::post('/typeof_disasters/add/submit', [Emgcy_Disaster_Controller::class, 'Store']);
                Route::get('/typeof_disasters/edit/{id}', [Emgcy_Disaster_Controller::class, 'edit']);
                Route::post('/typeof_disasters/update', [Emgcy_Disaster_Controller::class, 'update']);
                Route::post('/typeof_disasters/delete',  [Emgcy_Disaster_Controller::class, 'delete']);
                Route::get('/typeof_disasters/export/pdf', [Emgcy_Disaster_Controller::class, 'exportPdf']);
                Route::get('/typeof_disasters/export/excel', [Emgcy_Disaster_Controller::class, 'ExportExcel']);
                Route::post('/typeof_disasters/unique', [Emgcy_Disaster_Controller::class, 'Uniquecheck']);
              
                //Equipment Type
                Route::get('/equipmenttype', [Emgcy_Equipment_Controller::class, 'index']);
                Route::post('/equipmenttype', [Emgcy_Equipment_Controller::class, 'index']);
                Route::post('/equipmenttype/add/submit', [Emgcy_Equipment_Controller::class, 'Store']);
                Route::post('/equipmenttype/unique', [Emgcy_Equipment_Controller::class, 'Uniquecheck']);
                Route::get('/equipmenttype/edit/{id}', [Emgcy_Equipment_Controller::class, 'edit']);
                Route::post('/equipmenttype/update', [Emgcy_Equipment_Controller::class, 'update']);
                Route::post('/equipmenttype/delete',  [Emgcy_Equipment_Controller::class, 'delete']);
                Route::get('/equipmenttype/export/pdf', [Emgcy_Equipment_Controller::class, 'exportPdf']);
                Route::get('/equipmenttype/export/excel', [Emgcy_Equipment_Controller::class, 'ExportExcel']);

                //Protective Equipment
                Route::get('/protective_equipment', [Emgcy_Protective_Controller::class, 'index']);
                Route::post('/protective_equipment', [Emgcy_Protective_Controller::class, 'index']);
                Route::post('/protective_equipment/add/submit', [Emgcy_Protective_Controller::class, 'Store']);
                Route::post('/protective_equipment/unique', [Emgcy_Protective_Controller::class, 'Uniquecheck']);
                Route::get('/protective_equipment/edit/{id}', [Emgcy_Protective_Controller::class, 'edit']);
                Route::post('/protective_equipment/update', [Emgcy_Protective_Controller::class, 'update']);
                Route::post('/protective_equipment/delete',  [Emgcy_Protective_Controller::class, 'delete']);
                Route::get('/protective_equipment/export/pdf', [Emgcy_Protective_Controller::class, 'exportPdf']);
                Route::get('/protective_equipment/export/excel', [Emgcy_Protective_Controller::class, 'ExportExcel']);

                //Equipment Using Steps
                Route::get('/steps_equipment', [Emer_Steps_Using_Equ_Controller::class, 'index']);
                Route::post('/steps_equipment', [Emer_Steps_Using_Equ_Controller::class, 'index']);
                Route::get('/steps_equipment/add', [Emer_Steps_Using_Equ_Controller::class, 'Add']);
                Route::post('/steps_equipment/add/submit', [Emer_Steps_Using_Equ_Controller::class, 'Store']);
                Route::post('/steps_equipment/unique', [Emer_Steps_Using_Equ_Controller::class, 'UniqueCheck']);
                Route::get('/steps_equipment/edit/{id}', [Emer_Steps_Using_Equ_Controller::class, 'edit']);
                Route::post('/steps_equipment/update', [Emer_Steps_Using_Equ_Controller::class, 'update']);
                Route::post('/steps_equipment/delete',  [Emer_Steps_Using_Equ_Controller::class, 'delete']);
                Route::get('/steps_equipment/export/pdf', [Emer_Steps_Using_Equ_Controller::class, 'exportPdf']);
                Route::get('/steps_equipment/export/excel', [Emer_Steps_Using_Equ_Controller::class, 'ExportExcel']);

                //Disaster Procedures
                Route::get('/proceduretofollow', [Emer_Procedure_Follow_Controller::class, 'index']);
                Route::post('/proceduretofollow', [Emer_Procedure_Follow_Controller::class, 'index']);
                Route::get('/proceduretofollow/add', [Emer_Procedure_Follow_Controller::class, 'Add']);
                Route::post('/proceduretofollow/add/submit', [Emer_Procedure_Follow_Controller::class, 'Store']);
                Route::post('/proceduretofollow/unique', [Emer_Procedure_Follow_Controller::class, 'UniqueCheck']);
                Route::get('/proceduretofollow/edit/{id}', [Emer_Procedure_Follow_Controller::class, 'edit']);
                Route::post('/proceduretofollow/update', [Emer_Procedure_Follow_Controller::class, 'update']);
                Route::post('/proceduretofollow/delete',  [Emer_Procedure_Follow_Controller::class, 'delete']);
                Route::get('/proceduretofollow/export/pdf', [Emer_Procedure_Follow_Controller::class, 'exportPdf']);
                Route::get('/proceduretofollow/export/excel', [Emer_Procedure_Follow_Controller::class, 'ExportExcel']);

                //Emergency Contact 
                Route::get('/emergency_contact', [Emgcy_Contact_Controller::class, 'index']);
                Route::post('/emergency_contact', [Emgcy_Contact_Controller::class, 'index']);
                Route::post('/emergency_contact/add/submit', [Emgcy_Contact_Controller::class, 'Store']);
                Route::post('/emergency_contact/uniquecheck', [Emgcy_Contact_Controller::class, 'Uniquecheck']);
                Route::get('/emergency_contact/edit/{id}', [Emgcy_Contact_Controller::class, 'edit']);
                Route::post('/emergency_contact/update', [Emgcy_Contact_Controller::class, 'update']);
                Route::post('/emergency_contact/delete',  [Emgcy_Contact_Controller::class, 'delete']);
                Route::get('/emergency_contact/export/pdf', [Emgcy_Contact_Controller::class, 'exportPdf']);
                Route::get('/emergency_contact/export/excel', [Emgcy_Contact_Controller::class, 'ExportExcel']);

                //Emergency Aler
                Route::get('/alert', [Emergency_Alert_Controller::class, 'index']);
                Route::post('/alert', [Emergency_Alert_Controller::class, 'index']);
                Route::get('/alert/add', [Emergency_Alert_Controller::class, 'Add']);
                Route::post('/alert/store', [Emergency_Alert_Controller::class, 'Store']);
                Route::get('/alert/getmultemp', [Emergency_Alert_Controller::class, 'getMultEmp'])->name('emergency.alert.getmultemp');
                Route::get('/alert/edit/{id}', [Emergency_Alert_Controller::class, 'edit']);
                Route::post('/alert/update', [Emergency_Alert_Controller::class, 'update']);
                Route::get('/alert/view/{id}', [Emergency_Alert_Controller::class, 'view']);
                Route::get('/alert/pdf/{id}', [Emergency_Alert_Controller::class, 'pdf']);
                Route::post('alert/delete',  [Emergency_Alert_Controller::class, 'emergency_delete']);
                Route::get('alert/disaster-details',[Emergency_Alert_Controller::class, 'getDisasterDetails'])->name('emergency.alert.disaster.details');
                Route::get('/alert/export/pdf', [Emergency_Alert_Controller::class, 'emergency_exportPdf']);
                Route::get('/alert/export/excel', [Emergency_Alert_Controller::class, 'emergency_ExportExcel']);

                //Emergency Dashboard
                Route::get('/dashboard', [Emergency_Dashboard_Controller::class, 'index'])->middleware('role:dashboard,view');
                Route::get('dashboard/EmergencyDisplayCardDashboard', [Emergency_Dashboard_Controller::class, 'EmergencyDisplayCardDashboard']);
                Route::get('dashboard/EmergencyMonthCount', [Emergency_Dashboard_Controller::class, 'EmergencyMonthCount']);
                Route::get('dashboard/EmergencyStatusCount', [Emergency_Dashboard_Controller::class, 'EmergencyStatusCount']);
                Route::get('dashboard/EmergencyTypeMonthReport', [Emergency_Dashboard_Controller::class, 'EmergencyTypeMonthReport']);


            });



        });
    });
});
