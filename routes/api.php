<?php

use App\Http\Controllers\Api\AntreanApiController;
use App\Http\Controllers\Api\AuthUserApiController;
use App\Http\Controllers\Api\DokterApiController;
use App\Http\Controllers\Api\PasienApiController;
use App\Http\Controllers\Api\PoliApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->controller(AuthUserApiController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/verify-otp', 'verifyOtp');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/dokters', [DokterApiController::class, 'index']);
Route::get('/dokters/{id}', [DokterApiController::class, 'show']);

Route::get('/antreans', [AntreanApiController::class, 'index']);
Route::get('/antreans/{id}', [AntreanApiController::class, 'show']);

Route::get('/pasiens', [PasienApiController::class, 'index']);
Route::get('/pasiens/{id}', [PasienApiController::class, 'show']);

Route::middleware('auth:sanctum')->controller(AuthUserApiController::class)->group(function () {
    Route::get('/users', 'index');
    Route::post('/users', 'store');
    Route::get('/users/{user}', 'show');
    Route::put('/users/{user}', 'update');
    Route::patch('/users/{user}', 'update');
    Route::delete('/users/{user}', 'destroy');
});