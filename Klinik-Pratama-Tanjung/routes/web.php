<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\clinicController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::controller(AuthController::class)->group(function () {
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'processRegister')->name('register.process');

    Route::get('/verify-email', 'showVerify')->name('verify.email');
    Route::post('/verify-email', 'processVerify')->name('verify.process');
    Route::post('/verify-otp', 'processVerify')->name('otp.verify');
    Route::post('/resend-otp', 'resendOtp')->name('verify.resend');

    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'processLogin')->name('login.process');
    Route::post('/logout', 'logout')->name('logout');

    Route::get('/forgot-password', 'showForgotPasswordForm')->name('password.request');
    Route::post('/forgot-password', 'sendResetLink')->name('password.email');
    Route::get('/reset-password/{token}', 'showResetPasswordForm')->name('password.reset');
    Route::post('/reset-password', 'resetPassword')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [clinicController::class, 'dashboard'])->name('dashboard');
    Route::get('/explore', [clinicController::class, 'explore'])->name('explore');
    Route::get('/bookings', [clinicController::class, 'cekAntrean'])->name('bookings');
    Route::get('/cek-antrean', [clinicController::class, 'cekAntrean'])->name('cek-antrean');
    Route::get('/success', [clinicController::class, 'success'])->name('success');
    Route::get('/riwayat', [clinicController::class, 'riwayat'])->name('riwayat');
    Route::get('/profile', [clinicController::class, 'profile'])->name('profile');

    Route::resource('users', UserManagementController::class)->except(['show']);
});