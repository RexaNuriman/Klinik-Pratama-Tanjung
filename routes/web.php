<?php

use App\Http\Controllers\Admin\AntreanAdminController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pasien\AntreanController;
use App\Http\Controllers\Pasien\ProfileController;
use App\Models\Antrean;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->name('pasien.')->group(function () {
    Route::get('/dashboard', function () {
        $polis = Poli::with('dokters')->orderBy('code')->get();
        $dokters = Dokter::with('poli')->orderBy('name')->get();
        $antreanAktif = Antrean::with(['poli', 'dokter'])
            ->where('user_id', auth()->id())
            ->whereIn('status', ['scheduled', 'waiting'])
            ->latest()
            ->first();

        return view('pasien.dashboard', compact('polis', 'dokters', 'antreanAktif'));
    })->name('dashboard');

    Route::get('/polis', function () {
        $polis = Poli::with('dokters')->orderBy('code')->get();
        return view('pasien.polis.index', compact('polis'));
    })->name('polis.index');

    Route::get('/dokters/{id}', function (int $id) {
        $dokter = Dokter::with('poli')->findOrFail($id);
        $dokterList = Dokter::with('poli')->orderBy('id', 'asc')->get();

        $antreanDokter = Antrean::with(['poli', 'user'])
            ->where('dokter_id', $dokter->id)
            ->orderBy('id', 'desc')
            ->get();

        $antreanSayaDokter = Antrean::with(['poli'])
            ->where('dokter_id', $dokter->id)
            ->where('user_id', auth()->id())
            ->whereIn('status', ['scheduled', 'waiting'])
            ->latest()
            ->first();

        $antreanMenungguDokter = $antreanDokter
            ->whereIn('status', ['scheduled', 'waiting'])
            ->values();

        return view('pasien.dokters.show', compact(
            'dokter',
            'dokterList',
            'antreanDokter',
            'antreanSayaDokter',
            'antreanMenungguDokter'
        ));
    })->name('dokters.show');

    Route::resource('antreans', AntreanController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/notifications/read', [ProfileController::class, 'markNotificationsRead'])->name('notifications.read');
});

Route::middleware(['auth', 'role:petugas'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('polis', PoliController::class);
    Route::resource('dokters', DokterController::class);

    Route::get('/antreans', [AntreanAdminController::class, 'index'])->name('antreans.index');
    Route::patch('/antreans/{antrean}/status', [AntreanAdminController::class, 'updateStatus'])->name('antreans.status');
    Route::delete('/antreans/{antrean}', [AntreanAdminController::class, 'destroy'])->name('antreans.destroy');

    Route::resource('pasiens', PasienController::class)->parameters(['pasiens' => 'pasien']);
    Route::patch('/pasiens/{pasien}/verify', [PasienController::class, 'verify'])->name('pasiens.verify');
});
