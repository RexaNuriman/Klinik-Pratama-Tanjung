<?php

use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AppointmentController::class, 'index'])->name('home');
Route::get('/antrean', [AppointmentController::class, 'queue'])->name('appointments.queue');
Route::resource('appointments', AppointmentController::class)->except(['index', 'create']);
Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])
    ->name('appointments.cancel');