<?php

use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

    Route::get('/', [AppointmentController::class, 'index'])->name('pendaftaran.index');
    Route::post('/pendaftaran', [AppointmentController::class, 'store'])->name('pendaftaran.store');