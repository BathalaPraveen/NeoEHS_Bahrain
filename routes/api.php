<?php

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\API\LoginController;
// use App\Http\Controllers\API\UAUC\UAUCController;
// use App\Http\Controllers\API\Master\LineController;
// use App\Http\Controllers\API\Master\TypeController;
// use App\Http\Controllers\API\Audit\AuditNCRController;
// use App\Http\Controllers\API\Audit\AuditPlanController;
// use App\Http\Controllers\API\Master\DivisionController;
// use App\Http\Controllers\API\Master\LocationController;
// use App\Http\Controllers\API\Audit\AuditeeFormController;
// use App\Http\Controllers\API\Master\DepartmentController;
// use App\Http\Controllers\API\Master\SubLocationController;
// use App\Http\Controllers\API\Master\PositionMasterController;
// use App\Http\Controllers\API\LearningManagement\QuizController;
// use App\Http\Controllers\API\InspectionManagement\CarController;
// use App\Http\Controllers\API\LearningManagement\VisitorController;
// use App\Http\Controllers\API\Audit\Master\StandardController;
// use App\Http\Controllers\API\Master\BusinessUnitManagementController;
// use App\Http\Controllers\API\IncidentManagement\IncidentCARController;
// use App\Http\Controllers\API\LearningManagement\VisitorQuizController;
// use App\Http\Controllers\API\LegalRegister\LegalRegisterActController;
// use App\Http\Controllers\API\LegalRegister\LegalRegisterCarController;
// use App\Http\Controllers\API\IncidentManagement\IncidentActivityController;
// use App\Http\Controllers\API\IncidentManagement\IncidentCategoryController;
// use App\Http\Controllers\API\InspectionManagement\InspectionListController;
// use App\Http\Controllers\API\IncidentManagement\IncidentNotificationController;
// use App\Http\Controllers\API\IncidentManagement\IncidentClassificationController;
// use App\Http\Controllers\API\IncidentManagement\IncidentEventTypeController;
// use App\Http\Controllers\API\IncidentManagement\WeatherEventController;
// use App\Http\Controllers\API\IncidentManagement\IncidentInvestigationController;
// use App\Http\Controllers\API\LearningManagement\ContractorRegistrationController;
// use App\Http\Controllers\API\LearningManagement\SafetyBriefingByContractorPicController;
// use App\Http\Controllers\API\Master\IncidentLocationCategoryController;
// use App\Http\Controllers\API\Master\OperationalIncidentController;
// use App\Http\Controllers\API\Master\OthersFacilitiesController;
// use App\Http\Controllers\API\Slider\HomePageImageController;
// use App\Http\Controllers\API\Slider\LoginPageImagesController;
// use App\Http\Controllers\API\Audit\AuditNCROFIController;
// use App\Http\Controllers\API\Audit\Master\ClauseController;
// use App\Http\Controllers\API\AuthController;
// use App\Models\Admin\IncidentManagement\master\OperationalIncident;
// use App\Models\User;

// Route::middleware('api')->prefix('v1')->group(function () {
//     Route::post('login', [LoginController::class, 'login']);
//     Route::post('password/forgot', [LoginController::class, 'forgotPassword']);
//     Route::post('password/otp', [LoginController::class, 'passwordOtp']);
//     Route::post('password/change', [LoginController::class, 'passwordChange']);

//     Route::group(['prefix' => 'login-slider/'], function () {
//         Route::get('view', [LoginPageImagesController::class, 'view']);
//     });


//     Route::get('login/keycloak', [AuthController::class, 'redirectToKeycloak']);
//     Route::get('login/keycloak/callback', [AuthController::class, 'handleKeycloakCallback']); // must match REDIRECT_URI
//     Route::get('logout', [AuthController::class, 'logout'])->name('logout');


//     Route::middleware(['auth:api', 'extendAccessTokenExpiration'])->group(function () {
//         Route::get('/user/profile', [LoginController::class, 'userProfile']);
//         Route::post('/dashboard', [LoginController::class, 'index']);
//         Route::post('/logout', [LoginController::class, 'logout']);
//         Route::post('/notification', [LoginController::class, 'notification']);
//         Route::post('/notification/update', [LoginController::class, 'notificationUpdate']);

//         // inspection

//         // Route::group(['prefix' => 'inspection-management/'], function () {

//         //     //Inspection List

//         //     Route::group(['prefix' => 'inspection-list/'], function () {
//         //         Route::get('list', [InspectionListController::class, 'list']);
//         //         Route::post('list', [InspectionListController::class, 'list']);
//         //         Route::get('add', [InspectionListController::class, 'add']);
//         //         Route::post('add', [InspectionListController::class, 'add']);
//         //         Route::post('store', [InspectionListController::class, 'store']);
//         //         Route::get('view', [InspectionListController::class, 'view']);
//         //         Route::post('view', [InspectionListController::class, 'view']);
//         //         Route::get('getChecklistImg/{checklistId}', [InspectionListController::class, 'getChecklistImg']);
//         //         Route::get('checklist-sub-type-data-list/{checklistTypeId}', [InspectionListController::class, 'getchecklistTypeList']);
//         //         Route::get('getlocationByBuId', [InspectionListController::class, 'getlocationByBuId']);
//         //         Route::post('getChecklistImg/{checklistId}', [InspectionListController::class, 'getChecklistImg']);
//         //         Route::post('checklist-sub-type-data-list/{checklistTypeId}', [InspectionListController::class, 'getchecklistTypeList']);
//         //         Route::post('getlocationByBuId', [InspectionListController::class, 'getlocationByBuId']);
//         //         Route::post('getChecklistNames', [InspectionListController::class, 'getChecklistNames']);
//         //         Route::post('getChecklistStructure', [InspectionListController::class, 'getChecklistStructure']);
//         //     });


//         //     Route::group(['prefix' => 'inspection/'], function () {
//         //         Route::get('list/{inspection_type}', [CarController::class, 'list']);
//         //         Route::post('list/{inspection_type}', [CarController::class, 'list']);
//         //         Route::post('add/submit', [CarController::class, 'store']);
//         //         Route::get('add/{inspection_type}', [CarController::class, 'add']);
//         //         Route::post('add/{inspection_type}', [CarController::class, 'add']);
//         //         Route::get('view', [CarController::class, 'view']);
//         //         Route::post('view', [CarController::class, 'view']);
//         //         Route::post('res-action/submit', [CarController::class, 'resActionSubmit']);
//         //         Route::get('follow-form-inspection-list', [CarController::class, 'followFromInspection']);
//         //         Route::post('follow-form-inspection-list', [CarController::class, 'followFromInspection']);
//         //         Route::post('follow-form-inspection-list/submit', [CarController::class, 'followFromInspectionSubmit']);
//         //         Route::post('hod_approval/submit', [CarController::class, 'hodApproval']);
//         //         Route::post('final_approval/submit', [CarController::class, 'finalApproval']);
//         //     });
//         // });


//         Route::group(['prefix' => 'uauc/'], function () {

//             Route::post('list', [UAUCController::class, 'list']);
//             Route::post('view', [UAUCController::class, 'view']);
//             Route::post('add', [UAUCController::class, 'add']);
//             Route::post('store', [UAUCController::class, 'store']);
//             Route::post('job_owner_feedback', [UAUCController::class, 'job_owner_feedback']);
//             Route::post('getHazardIssue', [UAUCController::class, 'getHazardIssue']);
//             Route::post('getDepartment', [UAUCController::class, 'getDepartment']);
//             Route::post('getJobOwner', [UAUCController::class, 'getJobOwner']);
//         });

//         Route::group(['prefix' => 'audit/'], function () {
//             Route::post('list', [AuditPlanController::class, 'list']);
//             Route::post('view', [AuditPlanController::class, 'view']);
//             Route::post('add', [AuditPlanController::class, 'add']);
//             Route::post('store', [AuditPlanController::class, 'store']);
//             Route::post('approval', [AuditPlanController::class, 'approval']);
//             Route::post('initial-approval', [AuditPlanController::class, 'initialapprovalSubmit']);
//             Route::post('secondary-approval', [AuditPlanController::class, 'secondaryapprovalSubmit']);
//             Route::post('auditor-position', [AuditPlanController::class, 'auditorPosition']);
//             Route::post('auditor-roll', [AuditPlanController::class, 'auditorRoll']);
//             Route::post('auditor-list', [AuditPlanController::class, 'auditorName']);
//         });


//         Route::group(['prefix' => 'ncr_ofi/'], function () {
//             Route::post('list', [AuditNCROFIController::class, 'list']);
//             Route::post('edit/submit', [AuditNCROFIController::class, 'update']);
//             Route::post('view', [AuditNCROFIController::class, 'view']);
//             Route::post('status', [AuditNCROFIController::class, 'statusChange']);
//             Route::post('initial-approval/submit', [AuditNCROFIController::class, 'initial_approval_submit']);
//             Route::post('audit-ncr-ofi-reference-no', [AuditNCROFIController::class, 'referenceNumber']);
//         });


//         Route::group(['prefix' => 'auditee-form/'], function () {
//             Route::post('list', [AuditeeFormController::class, 'list']);
//             Route::post('view', [AuditeeFormController::class, 'view']);
//             Route::post('status', [AuditeeFormController::class, 'statusChange']);
//             Route::get('approval/', [AuditeeFormController::class, 'approval']);
//             Route::post('acknowledge/submit', [AuditeeFormController::class, 'acknowledge_submit']);
//             Route::post('acknowledge_details/submit', [AuditeeFormController::class, 'acknowledge_details_submit']);
//             Route::post('initial-approval/submit', [AuditeeFormController::class, 'initial_approval_submit']);
//             Route::post('evidence-approval/submit', [AuditeeFormController::class, 'evidence_approval_submit']);
//             Route::post('auditor-approval/submit', [AuditeeFormController::class, 'auditor_approval_submit']);
//             Route::post('final-approval/submit', [AuditeeFormController::class, 'final_approval_submit']);
//         });


//         Route::group(['prefix' => 'audit_ncr/'], function () {
//             Route::post('list', [AuditNCRController::class, 'list']);
//             Route::post('view', [AuditNCRController::class, 'view']);
//             Route::post('ncr_ofi_add', [AuditNCRController::class, 'ncr_ofi_add']);
//             Route::post('audit_ncr_ofi_submit', [AuditNCRController::class, 'audit_ncr_ofi_submit']);
//         });

//         // Route::group(['prefix' => 'auditee_form/'], function () {

//         //     Route::post('list', [AuditeeFormController::class, 'list']);
//         //     Route::post('view', [AuditeeFormController::class, 'view']);
//         //     Route::post('auditee_form_submit', [AuditeeFormController::class, 'auditee_form_submit']);
//         //     Route::post('evidence-approval/submit', [AuditeeFormController::class, 'evidence_approval_submit']);
//         // });

//         Route::group(['prefix' => 'audit-management/master/audit-standard/'], function () {
//             Route::post('list', [StandardController::class, 'list']);
//             Route::post('view', [StandardController::class, 'view']);
//             Route::post('get-emp', [StandardController::class, 'getallemployebasedept']);
//             Route::post('get-auditee', [StandardController::class, 'getAllAuditAuditee']);
//             Route::post('get-standard', [StandardController::class, 'getstandard']);
//             Route::post('get-ncrno', [StandardController::class, 'getncrno']);
//         });

//         Route::group(['prefix' => 'audit-management/master/audit-clause/'], function () {
//             Route::post('list', [ClauseController::class, 'list']);
//             Route::post('view', [ClauseController::class, 'view']);
//         });

//         Route::group(['prefix' => 'audit-management/master/'], function () {
//             Route::post('group', [AuditPlanController::class, 'group']);
//         });
//         Route::group(['prefix' => 'audit-management/master/'], function () {
//             Route::post('division', [AuditPlanController::class, 'division']);
//         });
//         Route::group(['prefix' => 'audit-management/master/'], function () {
//             Route::post('section', [AuditPlanController::class, 'section']);
//         });
//         Route::group(['prefix' => 'audit-management/master/'], function () {
//             Route::post('unit', [AuditPlanController::class, 'unit']);
//         });
//         Route::group(['prefix' => 'audit-management/master/'], function () {
//             Route::post('pic', [AuditPlanController::class, 'pic']);
//         });

//         Route::group(['prefix' => 'audit-management/master/'], function () {
//             Route::post('auditGroup', [AuditPlanController::class, 'auditGroup']);
//         });
//         Route::group(['prefix' => 'learning-management/learning-form/contractor-registration-company/'], function () {
//             Route::post('list', [ContractorRegistrationController::class, 'list']);
//             Route::post('view', [ContractorRegistrationController::class, 'view']);
//         });

//         Route::group(['prefix' => 'learning-management/learning-form/safety-briefing-by-contractor-pic/'], function () {
//             Route::post('list', [SafetyBriefingByContractorPicController::class, 'list']);
//             Route::post('view', [SafetyBriefingByContractorPicController::class, 'view']);
//         });

//         Route::group(['prefix' => 'learning-management/learning-form/quiz/'], function () {
//             Route::post('list', [QuizController::class, 'list']);
//             Route::post('videos', [QuizController::class, 'quizVideos']);
//         });

//         Route::group(['prefix' => 'learning-management/learning-form/visitors-registration/'], function () {
//             Route::post('list', [VisitorController::class, 'list']);
//             Route::post('view', [VisitorController::class, 'view']);
//         });

//         Route::group(['prefix' => 'learning-management/learning-form/visitors-quiz/'], function () {
//             Route::post('list', [VisitorQuizController::class, 'list']);
//             Route::post('videos', [VisitorQuizController::class, 'quizVideos']);
//         });

//         //incident

//         Route::group(['prefix' => 'incident-management/'], function () {

//             Route::group(['prefix' => 'master/'], function () {
//                 Route::post('list', [IncidentActivityController::class, 'list']);
//                 Route::post('view', [IncidentActivityController::class, 'view']);

//                 Route::group(['prefix' => 'incident-category/'], function () {
//                     Route::post('list', [IncidentCategoryController::class, 'list']);
//                     Route::post('view', [IncidentCategoryController::class, 'view']);
//                 });

//                 Route::group(['prefix' => 'incident-classification/'], function () {
//                     Route::post('list', [IncidentClassificationController::class, 'list']);
//                     Route::post('view', [IncidentClassificationController::class, 'view']);
//                 });

//                 Route::group(['prefix' => 'incident-event-type/'], function () {
//                     Route::post('list', [IncidentEventTypeController::class, 'list']);
//                     Route::post('view', [IncidentEventTypeController::class, 'view']);
//                 });

//                 Route::group(['prefix' => 'incident-location-category/'], function () {
//                     Route::post('list', [IncidentLocationCategoryController::class, 'list']);
//                     Route::post('view', [IncidentLocationCategoryController::class, 'view']);
//                 });

//                 Route::group(['prefix' => 'operational-incident/'], function () {
//                     Route::post('list', [OperationalIncidentController::class, 'list']);
//                     Route::post('view', [OperationalIncidentController::class, 'view']);
//                 });

//                 Route::group(['prefix' => 'incident-weather-event/'], function () {
//                     Route::post('list', [WeatherEventController::class, 'list']);
//                     Route::post('view', [WeatherEventController::class, 'view']);
//                 });
//             });


//             Route::group(['prefix' => 'incident-notification/'], function () {
//                 Route::post('list', [IncidentNotificationController::class, 'list']);
//                 Route::get('add', [IncidentNotificationController::class, 'add']);
//                 Route::post('add', [IncidentNotificationController::class, 'add']);
//                 Route::post('store', [IncidentNotificationController::class, 'store']);
//                 Route::get('view', [IncidentNotificationController::class, 'view']);
//                 Route::post('view', [IncidentNotificationController::class, 'view']);
//             });

//             Route::group(['prefix' => 'incident-investigation/'], function () {
//                 Route::post('list', [IncidentInvestigationController::class, 'list']);
//                 Route::post('view', [IncidentInvestigationController::class, 'view']);
//             });

//             Route::group(['prefix' => 'incident-car/'], function () {
//                 Route::post('list', [IncidentCARController::class, 'list']);
//                 Route::get('add', [IncidentCARController::class, 'add']);
//                 Route::post('add', [IncidentCARController::class, 'add']);
//                 Route::get('approval', [IncidentCARController::class, 'approval']);
//                 Route::post('approval', [IncidentCARController::class, 'approval']);
//                 Route::post('resActionSubmit', [IncidentCARController::class, 'resActionSubmit']);
//                 Route::post('resFeedbackSubmit', [IncidentCARController::class, 'resFeedbackSubmit']);
//                 Route::post('finalapprovalSubmit', [IncidentCARController::class, 'finalapprovalSubmit']);
//                 Route::get('view', [IncidentCARController::class, 'view']);
//                 Route::post('view', [IncidentCARController::class, 'view']);
//             });
//         });

//         Route::group(['prefix' => 'masters/business-unit-management/'], function () {
//             Route::post('list', [BusinessUnitManagementController::class, 'list']);
//             Route::post('view', [BusinessUnitManagementController::class, 'view']);
//             Route::post('getEmployeeBasedBu', [BusinessUnitManagementController::class, 'getEmployeeBasedBu']);
//         });


//         Route::group(['prefix' => 'masters/location/'], function () {
//             Route::post('list', [LocationController::class, 'list']);
//             Route::post('view', [LocationController::class, 'view']);
//             Route::post('location', [LocationController::class, 'location']);
//         });


//         Route::group(['prefix' => 'masters/line/'], function () {
//             Route::post('list', [LineController::class, 'list']);
//             Route::post('view', [LineController::class, 'view']);
//             Route::post('getLine', [LineController::class, 'getLine']);
//         });


//         Route::group(['prefix' => 'masters/type/'], function () {
//             Route::post('list', [TypeController::class, 'list']);
//             Route::post('view', [TypeController::class, 'view']);
//             Route::post('getType', [TypeController::class, 'getType']);
//         });


//         Route::group(['prefix' => 'masters/sub-location/'], function () {
//             Route::post('list', [SubLocationController::class, 'list']);
//             Route::post('view', [SubLocationController::class, 'view']);
//             Route::post('subLocation', [SubLocationController::class, 'subLocation']);
//         });


//         Route::group(['prefix' => 'masters/division/'], function () {
//             Route::post('list', [DivisionController::class, 'list']);
//             Route::post('view', [DivisionController::class, 'view']);
//         });

//         Route::group(['prefix' => 'masters/department/'], function () {
//             Route::post('list', [DepartmentController::class, 'list']);
//             Route::post('view', [DepartmentController::class, 'view']);
//         });

//         Route::group(['prefix' => 'employee-management/position/'], function () {
//             Route::post('list', [PositionMasterController::class, 'list']);
//             Route::post('view', [PositionMasterController::class, 'view']);
//         });

//         Route::group(['prefix' => 'masters/others-facilities/'], function () {
//             Route::post('list', [OthersFacilitiesController::class, 'list']);
//             Route::post('view', [OthersFacilitiesController::class, 'view']);
//         });


//         Route::group(['prefix' => 'legal-register/legal-register-act/'], function () {
//             Route::post('list', [LegalRegisterActController::class, 'list']);
//             Route::post('view-list', [LegalRegisterActController::class, 'viewlist']);
//             Route::post('view', [LegalRegisterActController::class, 'view']);
//         });

//         Route::group(['prefix' => 'legal-register/legal-register-car/'], function () {
//             Route::post('list', [LegalRegisterCarController::class, 'list']);
//             Route::get('view', [LegalRegisterCarController::class, 'view']);
//             Route::post('view', [LegalRegisterCarController::class, 'view']);
//             Route::get('approval', [LegalRegisterCarController::class, 'approval']);
//             Route::post('approval', [LegalRegisterCarController::class, 'approval']);
//             Route::post('resActionSubmit', [LegalRegisterCarController::class, 'resActionSubmit']);
//             Route::post('resFeedbackSubmit', [LegalRegisterCarController::class, 'resFeedbackSubmit']);
//             Route::post('finalapprovalSubmit', [LegalRegisterCarController::class, 'finalapprovalSubmit']);
//         });
//         Route::group(['prefix' => 'home-slider/'], function () {
//             Route::get('view', [HomePageImageController::class, 'view']);
//         });
//     });
// });
