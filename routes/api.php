<?php

use App\Http\Controllers\Api\AuthUserApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->controller(AuthUserApiController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/verify-otp', 'verifyOtp');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->controller(AuthUserApiController::class)->group(function () {
    Route::get('/users', 'index');
    Route::post('/users', 'store');
    Route::get('/users/{user}', 'show');
    Route::put('/users/{user}', 'update');
    Route::patch('/users/{user}', 'update');
    Route::delete('/users/{user}', 'destroy');
});