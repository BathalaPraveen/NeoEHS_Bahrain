<?php
use App\Http\Controllers\Api\ObservationApiController;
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
});
