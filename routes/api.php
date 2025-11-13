<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:api'])->group(function () {
    //REGISTRATION
    Route::apiResource('/registrations', RegistrationController::class)->only(['index', 'show', 'store']);

    //PAYMENT
    Route::post('/create-snap-token', [PaymentController::class, 'createSnapToken']);

    //GUIDE
    Route::apiResource('/guides', GuideController::class)->only(['index', 'show']);

    //PROGRAM
    Route::apiResource('/programs', ProgramController::class)->only(['index', 'show']);

    //ROUTE
    Route::apiResource('/routes', RouteController::class)->only(['index', 'show']);

    //SCHEDULE
    Route::apiResource('/schedules', ScheduleController::class)->only(['index', 'show']);

    Route::middleware(['role:admin'])->group(function () {
        //GUIDE
        Route::apiResource('/guides', GuideController::class)->only(['store', 'destroy']);
        Route::post('/guides/{id}', [GuideController::class, 'update']);

        //PROGRAM
        Route::apiResource('/programs', ProgramController::class)->only(['store', 'destroy']);
        Route::post('/programs/{id}', [ProgramController::class, 'update']);

        //ROUTE
        Route::apiResource('/routes', RouteController::class)->only(['store', 'destroy']);
        Route::post('/routes/{id}', [RouteController::class, 'update']);

        //SCHEDULE
        Route::apiResource('/schedules', ScheduleController::class)->only(['store', 'destroy']);
        Route::post('/schedules/{id}', [ScheduleController::class, 'update']);

        //REGISTRATION
        Route::post('/registrations/{id}', [RegistrationController::class, 'update']);
        Route::apiResource('/registrations', RegistrationController::class)->only(['destroy']);

        //NOTIF
        Route::post('/notifications/{id}/approve', [NotificationController::class, 'approve']);
    });
});

//LOGIN, REGISTER, LOGOUT
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');
