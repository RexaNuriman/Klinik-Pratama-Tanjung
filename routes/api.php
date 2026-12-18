<?php

use App\Http\Controllers\Api\AppointmentApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('appointments')->group(function () {
    Route::get('/', [AppointmentApiController::class, 'index']);
    Route::get('/{id}', [AppointmentApiController::class, 'show']);

    Route::get('/booking', [AppointmentApiController::class, 'index']);
    Route::get('/booking/{id}', [AppointmentApiController::class, 'show']);
    Route::post('/booking', [AppointmentApiController::class, 'store']);
    Route::put('/booking/{id}', [AppointmentApiController::class, 'update']);
    Route::delete('/booking/{id}', [AppointmentApiController::class, 'destroy']);
    Route::post('/{appointment}/cancel', [AppointmentApiController::class, 'cancel']);
});