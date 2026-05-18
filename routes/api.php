<?php
use App\Http\Controllers\Api\ObservationApiController;
use App\Http\Controllers\Api\InspectionApiController;
use App\Http\Controllers\Api\IncidentApiController;
use App\Http\Controllers\Api\LoginController;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->prefix('v1')->group(function () {
//     Route::post('login', [LoginController::class, 'login']);
//     Route::post('password/forgot', [LoginController::class, 'forgotPassword']);
//     Route::post('password/otp', [LoginController::class, 'passwordOtp']);
//     Route::post('password/change', [LoginController::class, 'passwordChange']);

//     Route::group(['prefix' => 'login-slider/'], function () {
//         Route::get('view', [LoginPageImagesController::class, 'view']);
//     });
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/observation/add-data', [ObservationApiController::class, 'add']);
    Route::post('/observation/store', [ObservationApiController::class, 'store']);
    Route::get('/observation/list',[ObservationApiController::class, 'observationList']);
    Route::post('observation/delete', [ObservationApiController::class, 'deleteObservation']);
    Route::get('observation/view/{id}', [ObservationApiController::class, 'viewObservation']);
    Route::get('observation/edit/{obs_auto_id}', [ObservationApiController::class, 'edit']);
    Route::post('observation/update/{obs_auto_id}',[ObservationApiController::class, 'update']);
    Route::post('observation/save-status',[ObservationApiController::class, 'saveStatus']);
    Route::post('observation/save-ca-details', [ObservationApiController::class, 'saveCADetails']);
    Route::post('observation/save-approve-details',[ObservationApiController::class, 'saveApproveDetails']);
    Route::post('observation/save-final-approve-details',[ObservationApiController::class, 'saveFinalApproveDetails']);


    Route::get('/inspection/add-data', [InspectionApiController::class, 'add']);
    Route::post('monthly-inspection/store',[InspectionApiController::class, 'storeInspection']);
    Route::get('/monthly-inspection/list',[InspectionApiController::class, 'InspectionList']);
    Route::post('monthly-inspection/delete', [InspectionApiController::class, 'deleteInspection']);
    Route::get('monthly-inspection/edit/{ins_auto_id}', [InspectionApiController::class, 'edit']);
    Route::post('monthly-inspection/update/{ins_auto_id}',[InspectionApiController::class, 'update']);
    Route::get('monthly-inspection/view/{id}', [InspectionApiController::class, 'inspectionView']);

    Route::get('incident/add',[IncidentApiController::class, 'addIncident']);
    Route::post('incident/store',[IncidentApiController::class, 'storeIncident']);
    Route::get('/incident/list',[IncidentApiController::class, 'IncidentList']);
    Route::get('incident/view/{id}', [IncidentApiController::class, 'incidentView']);
    Route::post('incident/delete', [IncidentApiController::class, 'deleteIncident']);
    Route::get('incident/edit/{id}',[IncidentApiController::class, 'editIncident']);
    Route::post('incident/update/{id}',[IncidentApiController::class, 'updateIncident']);
});
