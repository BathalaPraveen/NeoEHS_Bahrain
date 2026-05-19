<?php
 
use App\Http\Controllers\Api\ObservationApiController;
use App\Http\Controllers\Api\InspectionApiController;
use App\Http\Controllers\Api\IncidentApiController;
use App\Http\Controllers\Api\AuditApiController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\ptw\PtwGeneralApiController;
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
 
        Route::get('/observation', [ObservationApiController::class, 'index']);
 
 
        Route::get('/observation/add-data', [ObservationApiController::class, 'add']);
        Route::post('/observation/store', [ObservationApiController::class, 'store']);
        Route::get('/observation/list', [ObservationApiController::class, 'observationList']);
        Route::post('observation/delete', [ObservationApiController::class, 'deleteObservation']);
        Route::get('observation/view/{id}', [ObservationApiController::class, 'viewObservation']);
        Route::get('observation/edit/{obs_auto_id}', [ObservationApiController::class, 'edit']);
        Route::post('observation/update/{obs_auto_id}', [ObservationApiController::class, 'update']);
        Route::post('observation/save-status', [ObservationApiController::class, 'saveStatus']);
        Route::post('observation/save-ca-details', [ObservationApiController::class, 'saveCADetails']);
        Route::post('observation/save-approve-details', [ObservationApiController::class, 'saveApproveDetails']);
        Route::post('observation/save-final-approve-details', [ObservationApiController::class, 'saveFinalApproveDetails']);
 
 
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

        Route::get('ptw/add-general', [PtwGeneralApiController::class, 'Add_General']);
    });
});
