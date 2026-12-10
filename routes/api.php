<?php

use App\Http\Controllers\Api\InspectionApiController;
use App\Http\Controllers\Api\IncidentApiController;
use App\Http\Controllers\Api\AuditApiController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\API\Risk\RiskApiController;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    //     Route::post('login', [LoginController::class, 'login']);
    //     Route::post('password/forgot', [LoginController::class, 'forgotPassword']);
    //     Route::post('password/otp', [LoginController::class, 'passwordOtp']);
    //     Route::post('password/change', [LoginController::class, 'passwordChange']);

    //     Route::group(['prefix' => 'login-slider/'], function () {
    //         Route::get('view', [LoginPageImagesController::class, 'view']);
    //     });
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
        Route::get('risk/matrix/list', [RiskApiController::class, 'RiskMatrixlist']);
    });
    Route::get('project/assigntask', [TaskApiController::class, 'assigntask']);
    Route::post('task/store', [TaskApiController::class, 'task_store']);
});
