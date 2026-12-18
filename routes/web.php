
<?php

use App\Http\Controllers\AccountActivityController;
use App\Http\Controllers\LinkedDeviceApiController;
use App\Http\Controllers\SecurityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('security.index');
});

Route::prefix('security')
    ->name('security.')
    ->controller(SecurityController::class)
    ->group(function () {

        // Halaman utama keamanan akun
        Route::get('/', 'index')->name('index');

        // Ubah password
        Route::get('/password', 'passwordForm')->name('password');
        Route::put('/password', 'updatePassword')->name('password.update');

        // Verifikasi dua langkah
        Route::get('/two-factor', 'twoFactorForm')->name('two-factor');
        Route::put('/two-factor', 'updateTwoFactor')->name('two-factor.update');
        Route::post('/two-factor/disable', 'disableTwoFactor')
            ->name('two-factor.disable');

        // Perangkat tertaut
        Route::get('/devices', 'devicesIndex')->name('devices');
        Route::get('/devices/create', 'createDevice')->name('devices.create');
        Route::post('/devices', 'storeDevice')->name('devices.store');
        Route::post('/devices/logout-all', 'logoutAllDevices')
            ->name('devices.logout-all');
        Route::get('/devices/{device}/edit', 'editDevice')->name('devices.edit');
        Route::put('/devices/{device}', 'updateDevice')->name('devices.update');
        Route::delete('/devices/{device}', 'destroyDevice')->name('devices.destroy');

    });

// Aktivitas akun
Route::get('/account/activities', [AccountActivityController::class, 'index'])
    ->name('account.activity');

// Endpoint API v1
Route::prefix('api/v1')
    ->name('api.v1.')
    ->middleware('auth:sanctum')
    ->group(function () {

        Route::get('/linked-devices', [LinkedDeviceApiController::class, 'index'])
            ->name('linked-devices.index');

        Route::get('/linked-devices/{id}', [LinkedDeviceApiController::class, 'show'])
            ->name('linked-devices.show');
    });