<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\clinicController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::view('/syarat-ketentuan', 'legal.terms')->name('terms');
Route::view('/kebijakan-privasi', 'legal.privacy')->name('privacy');

Route::controller(AuthController::class)->group(function () {
    // Registrasi
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'processRegister')->name('register.process');

    // Verifikasi OTP Email
    Route::get('/verify-email', 'showVerify')->name('verify.email');
    Route::post('/verify-email', 'processVerify')->name('verify.process');
    Route::get('/verify-otp', fn () => redirect()->route('verify.email'));
    Route::post('/verify-otp', 'processVerify')->name('otp.verify');
    Route::post('/resend-otp', 'resendOtp')->name('verify.resend');

    // Login & Logout
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'processLogin')->name('login.process');
    Route::post('/logout', 'logout')->name('logout');

    // Lupa & Reset Password
    Route::get('/forgot-password', 'showForgotPasswordForm')->name('password.request');
    Route::post('/forgot-password', 'sendResetLink')->name('password.email');
    Route::get('/reset-password', 'showResetPasswordForm')->name('password.reset.form');
    Route::get('/reset-password/{token}', 'showResetPasswordForm')->name('password.reset');
    Route::post('/reset-password', 'resetPassword')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::controller(clinicController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/explore', 'explore')->name('explore');
        Route::get('/bookings', 'cekAntrean')->name('bookings');
        Route::get('/cek-antrean', 'cekAntrean')->name('cek-antrean');
        Route::get('/appointment', 'appointment')->name('appointment');
        Route::get('/success', 'success')->name('success');
        Route::get('/riwayat', 'riwayat')->name('riwayat');
        Route::get('/profile', 'profile')->name('profile');
    });

    Route::resource('users', UserManagementController::class)->except(['show']);
});