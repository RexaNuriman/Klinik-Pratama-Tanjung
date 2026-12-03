<?php

use App\Http\Controllers\Api\AppointmentApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('appointments')->group(function () {
    Route::get('/', [AppointmentApiController::class, 'index']);
    Route::get('/{id}', [AppointmentApiController::class, 'show']);
});