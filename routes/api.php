<?php

use App\Http\Controllers\Api\AntreanApiController;
use App\Http\Controllers\Api\DokterApiController;
use App\Http\Controllers\Api\PasienApiController;
use App\Http\Controllers\Api\PoliApiController;
use Illuminate\Support\Facades\Route;

Route::get('/polis', [PoliApiController::class, 'index']);
Route::get('/polis/{id}', [PoliApiController::class, 'show']);

Route::get('/dokters', [DokterApiController::class, 'index']);
Route::get('/dokters/{id}', [DokterApiController::class, 'show']);

Route::get('/antreans', [AntreanApiController::class, 'index']);
Route::get('/antreans/{id}', [AntreanApiController::class, 'show']);

Route::get('/pasiens', [PasienApiController::class, 'index']);
Route::get('/pasiens/{id}', [PasienApiController::class, 'show']);
