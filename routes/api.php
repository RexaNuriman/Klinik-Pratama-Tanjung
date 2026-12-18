<?php

use App\Http\Controllers\Api\AppointmentApiController;
use App\Http\Controllers\Api\DoctorApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('appointments')->group(function () {
    Route::get('/', [AppointmentApiController::class, 'index']);
    Route::get('/{id}', [AppointmentApiController::class, 'show']);
});

Route::get('/doctors', [DoctorApiController::class, 'index']);
Route::get('/doctors/{id}', [DoctorApiController::class, 'show']);
Route::post('/doctors', [DoctorApiController::class, 'store']);
Route::put('/doctors/{id}', [DoctorApiController::class, 'update']);
Route::delete('/doctors/{id}', [DoctorApiController::class, 'destroy']);