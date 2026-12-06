<?php

use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController; 

Route::get('/', [AppointmentController::class, 'index'])->name('home');
Route::get('/antrean', [AppointmentController::class, 'queue'])->name('appointments.queue');
Route::resource('appointments', AppointmentController::class)->except(['index', 'create']);

Route::get('/dokter', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/dokter/{slug}', [DoctorController::class, 'show'])->name('doctors.show');