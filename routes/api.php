
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LinkedDeviceApiController;

Route::prefix('v1')
    ->name('api.v1.')
    ->middleware('auth:sanctum')
    ->group(function () {

        // Menampilkan semua perangkat
        Route::get('/linked-devices', [LinkedDeviceApiController::class, 'index'])
            ->name('linked-devices.index');

        // Menampilkan detail perangkat
        Route::get('/linked-devices/{id}', [LinkedDeviceApiController::class, 'show'])
            ->name('linked-devices.show');

        // Menambahkan perangkat
        Route::post('/linked-devices', [LinkedDeviceApiController::class, 'store'])
            ->name('linked-devices.store');

        // Mengubah perangkat
        Route::put('/linked-devices/{id}', [LinkedDeviceApiController::class, 'update'])
            ->name('linked-devices.update');

        // Menghapus perangkat
        Route::delete('/linked-devices/{id}', [LinkedDeviceApiController::class, 'destroy'])
            ->name('linked-devices.destroy');
    });