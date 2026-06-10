<?php

use App\Http\Controllers\Api\ObservationApiController;
use App\Http\Controllers\Api\InspectionApiController;
use App\Http\Controllers\Api\IncidentApiController;
use App\Http\Controllers\Api\AuditApiController;
use App\Http\Controllers\API\Emergency\EmergencyApiController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\API\ptw\PtwGeneralApiController;
use App\Http\Controllers\API\ptw\PtwHotApiController;
use App\Http\Controllers\API\ptw\ptwHeightApiController;
use App\Http\Controllers\API\ptw\ptwLifitingApiController;
use App\Http\Controllers\API\ptw\ptwNightApiController;
use App\Http\Controllers\API\ptw\ptwExcavationApiController;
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
        Route::post('ptw/general/store', [PtwGeneralApiController::class, 'store']);
        Route::get('ptw/general/list', [PtwGeneralApiController::class, 'generalList']);
        Route::get('ptw/general/edit/{id}', [PtwGeneralApiController::class, 'edit']);
        Route::post('ptw/general/update/{id}', [PtwGeneralApiController::class, 'update']);
        Route::post('ptw/general/delete', [PtwGeneralApiController::class, 'deleteGeneralPermit']);
        Route::post('ptw/general/review', [PtwGeneralApiController::class, 'permitReviewApproval']);
        Route::post('ptw/general/verify', [PtwGeneralApiController::class, 'permitVerifierApproval']);
        Route::post('ptw/general/approve', [PtwGeneralApiController::class, 'permitFinalApproval']);
        Route::get('ptw/general/view/{id}', [PtwGeneralApiController::class, 'viewGeneralPermit']);
        Route::post('ptw/general/delete-evidence', [PtwGeneralApiController::class, 'deleteEvidence']);
        Route::post('ptw/general/delete-other-image', [PtwGeneralApiController::class, 'deleteOtherImage']);

        Route::get('ptw/hot/add', [PtwHotApiController::class, 'AddHot']);
        Route::post('ptw/hot/store', [PtwHotApiController::class, 'store']);
        Route::get('ptw/hot/list', [PtwHotApiController::class, 'hotList']);
        Route::get('ptw/hot/edit/{id}', [ptwHotApiController::class, 'edit']);
        Route::post('ptw/hot/update/{id}', [ptwHotApiController::class, 'update']);
        Route::post('ptw/hot/delete', [ptwHotApiController::class, 'deleteHotPermit']);
        Route::post('ptw/hot/review', [ptwHotApiController::class, 'permitReviewApproval']);
        Route::post('ptw/hot/verify', [ptwHotApiController::class, 'permitVerifierApproval']);
        Route::post('ptw/hot/approve', [ptwHotApiController::class, 'permitFinalApproval']);
        Route::get('ptw/hot/view/{id}', [ptwHotApiController::class, 'viewHotPermit']);
        Route::post('ptw/hot/delete-evidence', [ptwHotApiController::class, 'deleteEvidence']);
        Route::post('ptw/hot/delete-other-image', [ptwHotApiController::class, 'deleteOtherImage']);

        Route::get('ptw/height/add', [PtwHeightApiController::class, 'AddHeight']);
        Route::post('ptw/height/store', [PtwHeightApiController::class, 'store']);
        Route::get('ptw/height/list', [PtwHeightApiController::class, 'heightList']);
        Route::get('ptw/height/edit/{id}', [PtwHeightApiController::class, 'edit']);
        Route::post('ptw/height/update/{id}', [PtwHeightApiController::class, 'update']);
        Route::post('ptw/height/delete', [PtwHeightApiController::class, 'deleteHeightPermit']);
        Route::post('ptw/height/review', [PtwHeightApiController::class, 'permitReviewApproval']);
        Route::post('ptw/height/verify', [PtwHeightApiController::class, 'permitVerifierApproval']);
        Route::post('ptw/height/approve', [PtwHeightApiController::class, 'permitFinalApproval']);
        Route::get('ptw/height/view/{id}', [PtwHeightApiController::class, 'viewHeightPermit']);
        Route::post('ptw/height/delete-evidence', [PtwHeightApiController::class, 'deleteEvidence']);
        Route::post('ptw/height/delete-other-image', [PtwHeightApiController::class, 'deleteOtherImage']);

        Route::get('ptw/lifting/add', [ptwLifitingApiController::class, 'AddLifting']);
        Route::post('ptw/lifting/store', [ptwLifitingApiController::class, 'store']);
        Route::get('ptw/lifting/list', [ptwLifitingApiController::class, 'liftingList']);
        Route::get('ptw/lifting/edit/{id}', [ptwLifitingApiController::class, 'edit']);
        Route::post('ptw/lifting/update/{id}', [ptwLifitingApiController::class, 'update']);
        Route::post('ptw/lifting/delete', [ptwLifitingApiController::class, 'deleteLiftingPermit']);
        Route::post('ptw/lifting/review', [ptwLifitingApiController::class, 'permitReviewApproval']);
        Route::post('ptw/lifting/verify', [ptwLifitingApiController::class, 'permitVerifierApproval']);
        Route::post('ptw/lifting/approve', [ptwLifitingApiController::class, 'permitFinalApproval']);
        Route::get('ptw/lifting/view/{id}', [ptwLifitingApiController::class, 'viewLiftingPermit']);
        Route::post('ptw/lifting/delete-evidence', [ptwLifitingApiController::class, 'deleteEvidence']);
        Route::post('ptw/lifting/delete-other-image', [ptwLifitingApiController::class, 'deleteOtherImage']);

        Route::get('ptw/night/add', [ptwNightApiController::class, 'AddNight']);
        Route::post('ptw/night/store', [ptwNightApiController::class, 'store']);
        Route::get('ptw/night/list', [ptwNightApiController::class, 'nightList']);
        Route::get('ptw/night/edit/{id}', [ptwNightApiController::class, 'edit']);
        Route::post('ptw/night/update/{id}', [ptwNightApiController::class, 'update']);
        Route::post('ptw/night/delete', [ptwNightApiController::class, 'delete']);
        Route::post('ptw/night/review', [ptwNightApiController::class, 'permitReviewApproval']);
        Route::post('ptw/night/verify', [ptwNightApiController::class, 'permitVerifierApproval']);
        Route::post('ptw/night/approve', [ptwNightApiController::class, 'permitFinalApproval']);
        Route::get('ptw/night/view/{id}', [ptwNightApiController::class, 'viewNightPermit']);
        Route::post('ptw/night/delete-evidence', [ptwNightApiController::class, 'deleteEvidence']);
        Route::post('ptw/night/delete-other-image', [ptwNightApiController::class, 'deleteOtherImage']);

        Route::get('ptw/excavation/add', [ptwExcavationApiController::class, 'AddExcavation']);
        Route::post('ptw/excavation/store', [ptwExcavationApiController::class, 'store']);
        Route::get('ptw/excavation/list', [ptwExcavationApiController::class, 'list']);
        Route::get('ptw/excavation/edit/{id}', [ptwExcavationApiController::class, 'edit']);
        Route::post('ptw/excavation/update/{id}', [ptwExcavationApiController::class, 'update']);
        Route::post('ptw/excavation/delete', [ptwExcavationApiController::class, 'delete']);
        Route::post('ptw/excavation/review', [ptwExcavationApiController::class, 'permitReviewApproval']);
        Route::post('ptw/excavation/verify', [ptwExcavationApiController::class, 'permitVerifierApproval']);
        Route::post('ptw/excavation/approve', [ptwExcavationApiController::class, 'permitFinalApproval']);
        Route::get('ptw/excavation/view/{id}', [ptwExcavationApiController::class, 'viewExcavationPermit']);
        Route::post('ptw/excavation/delete-evidence', [ptwExcavationApiController::class, 'deleteEvidence']);
        Route::post('ptw/excavation/delete-other-image', [ptwExcavationApiController::class, 'deleteOtherImage']);

        Route::get('risk/add', [RiskApiController::class, 'Add']);
        Route::post('risk/store', [RiskApiController::class, 'store']);
        Route::get('risk/list', [RiskApiController::class, 'hiraList']);
        Route::get('risk/edit/{id}', [RiskApiController::class, 'edit']);
        Route::post('risk/update/{id}', [RiskApiController::class, 'update']);
        Route::post('risk/delete', [RiskApiController::class, 'deleteHira']);
        Route::get('risk/view/{id}', [RiskApiController::class, 'viewHira']);
        Route::post('risk/saveca', [RiskApiController::class, 'saveCADetails']);
        Route::get('risk/matrix/list', [RiskApiController::class, 'RiskMatrixlist']);


        Route::get('emg/disasterdetails/list', [EmergencyApiController::class, 'getDisasterDetails']);
        Route::get('emg/list', [EmergencyApiController::class, 'emergencyAlertList']);
        Route::get('emg/add', [EmergencyApiController::class, 'addEmergencyAlert']);
        Route::post('emg/store', [EmergencyApiController::class, 'store']);
        Route::get('emg/edit/{id}', [EmergencyApiController::class, 'edit']);
        Route::post('emg/update/{id}', [EmergencyApiController::class, 'update']);
        Route::post('emg/delete', [EmergencyApiController::class, 'emergency_delete']);
        Route::get('emg/view/{id}', [EmergencyApiController::class, 'view']);
    });
    Route::get('project/assigntask', [TaskApiController::class, 'assigntask']);
    Route::post('task/store', [TaskApiController::class, 'task_store']);
});
