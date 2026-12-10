<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RequestController;
use App\Http\Controllers\Api\ServiceController;
use Illuminate\Support\Facades\Route;

/*
| API for the EasyFix mobile app. Every address here starts with /api/v1.
| The website does not use these routes.
*/
Route::prefix('v1')->group(function () {
    // Login by code (no password)
    Route::post('/auth/code', [AuthController::class, 'sendCode'])->middleware('throttle:auth-phone-start');
    Route::post('/auth/verify', [AuthController::class, 'verifyCode'])->middleware('throttle:auth-phone-verify');
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:auth-phone-verify');

    // Public
    Route::get('/services', [ServiceController::class, 'index'])->middleware('throttle:60,1');

    // Signed-in customers
    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/addresses', [AddressController::class, 'index']);
        Route::post('/addresses', [AddressController::class, 'store']);

        Route::get('/requests', [RequestController::class, 'index']);
        Route::post('/requests', [RequestController::class, 'store'])->middleware('throttle:request-store');
        Route::get('/requests/{jobRequest}', [RequestController::class, 'show'])->whereNumber('jobRequest');
        Route::post('/requests/{jobRequest}/update-requests', [RequestController::class, 'requestUpdate'])->whereNumber('jobRequest');
        Route::post('/requests/{jobRequest}/quote/approve', [RequestController::class, 'approveQuote'])->whereNumber('jobRequest');
        Route::post('/requests/{jobRequest}/quote/reject', [RequestController::class, 'rejectQuote'])->whereNumber('jobRequest');
    });
});
