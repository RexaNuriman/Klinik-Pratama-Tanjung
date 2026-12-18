<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LinkedDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;

class SecurityController extends Controller
{
    private function currentUser(): User
    {
        return Auth::user() ?? User::firstOrFail();
    }

    private function recordActivity(
        User $user,
        string $title,
        string $type,
        ?string $deviceName = null,
        string $location = 'Purwokerto, Indonesia'
    ): void {
        $user->accountActivities()->create([
            'title' => $title,
            'type' => $type, // 'login', 'password', 'booking', 'security', 'device'
            'location' => $location,
            'device_name' => $deviceName,
            'occurred_at' => now(),
        ]);
    }

    // HALAMAN UTAMA
    public function index()
    {
        $user = $this->currentUser();

        return view('security.index', [
            'activeMenu' => 'security',
            'user' => $user,
            'deviceCount' => $user->linkedDevices()->count(),
            'activityCount' => $user->accountActivities()->count(),
        ]);
    }

    // UBAH PASSWORD
    public function passwordForm()
    {
        return view('security.password', [
            'activeMenu' => 'password',
            'user' => $this->currentUser(),
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = $this->currentUser();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Password lama tidak sesuai.'])
                ->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $currentDevice = $user->linkedDevices()->where('is_current', true)->value('device_name');
        $this->recordActivity($user, 'Ubah Password', 'password', $currentDevice);

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    // VERIFIKASI DUA LANGKAH
    public function twoFactorForm()
    {
        return view('security.two-factor', [
            'activeMenu' => 'two-factor',
            'user' => $this->currentUser(),
        ]);
    }

    public function updateTwoFactor(Request $request)
    {
        $request->validate([
            'method' => ['required', 'in:sms,authenticator'],
        ]);

        $user = $this->currentUser();

        $user->update([
            'two_factor_enabled' => true,
            'two_factor_method' => $request->method,
        ]);

        $this->recordActivity($user, 'Mengaktifkan Verifikasi Dua Langkah', 'security');

        return back()->with('success', 'Verifikasi dua langkah berhasil diaktifkan.');
    }

    public function disableTwoFactor()
    {
        $user = $this->currentUser();

        $user->update([
            'two_factor_enabled' => false,
            'two_factor_method' => null,
        ]);

        $this->recordActivity($user, 'Menonaktifkan Verifikasi Dua Langkah', 'security');

        return back()->with('success', 'Verifikasi dua langkah berhasil dinonaktifkan.');
    }

    // PERANGKAT TERTAUT
    public function devicesIndex()
    {
        $user = $this->currentUser();

        $devices = $user->linkedDevices()
            ->orderByDesc('is_current')
            ->latest('updated_at')
            ->get();

        return view('security.devices', [
            'activeMenu' => 'devices',
            'devices' => $devices,
        ]);
    }

    public function createDevice()
    {
        return view('security.device-form', [
            'activeMenu' => 'devices',
            'device' => null,
        ]);
    }

    
public function storeDevice(Request $request)
{
    $validated = $request->validate([
        'device_name' => ['required', 'string', 'max:255'],
        'device_type' => ['required', 'in:mobile,desktop,tablet'],
        'location' => ['nullable', 'string', 'max:255'],
        'last_active_label' => ['nullable', 'string', 'max:255'],
        'is_current' => ['nullable', 'boolean'],
    ]);

    $user = $this->currentUser();

    $isCurrent = $request->boolean('is_current');

    if ($isCurrent) {
        $user->linkedDevices()->update([
            'is_current' => false
        ]);
    }

    $validated['ip_address'] = $request->ip();
    $validated['is_current'] = $isCurrent;

    $validated['last_active_label'] =
        $validated['last_active_label'] ?? 'Aktif sekarang';

    $user->linkedDevices()->create($validated);

    $this->recordActivity(
        $user,
        'Menambahkan Perangkat Tertaut',
        'device',
        $validated['device_name'],
        $validated['location'] ?? 'Purwokerto, Indonesia'
    );

    return redirect()
        ->route('security.devices')
        ->with('success', 'Perangkat berhasil ditambahkan.');
}

    public function editDevice(LinkedDevice $device)
    {
        $this->authorizeDevice($device);

        return view('security.device-form', [
            'activeMenu' => 'devices',
            'device' => $device,
        ]);
    }

    public function updateDevice(Request $request, LinkedDevice $device)
    {
        $this->authorizeDevice($device);

        $validated = $request->validate([
            'device_name' => ['required', 'string', 'max:255'],
            'device_type' => ['required', 'in:mobile,desktop,tablet'],
            'location' => ['nullable', 'string', 'max:255'],
            'ip_address' => ['nullable', 'ip'],
            'last_active_label' => ['nullable', 'string', 'max:255'],
            'is_current' => ['nullable', 'boolean'],
        ]);

        $user = $this->currentUser();
        $isCurrent = $request->boolean('is_current');

        if ($isCurrent) {
            $user->linkedDevices()->whereKeyNot($device->id)->update(['is_current' => false]);
        }

        $validated['is_current'] = $isCurrent;
        $device->update($validated);

        $this->recordActivity($user, 'Memperbarui Perangkat Tertaut', 'device', $device->device_name, $device->location ?? 'Purwokerto, Indonesia');

        return redirect()
            ->route('security.devices')
            ->with('success', 'Perangkat berhasil diperbarui.');
    }

    public function destroyDevice(LinkedDevice $device)
    {
        $this->authorizeDevice($device);

        if ($device->is_current) {
            return back()->with('error', 'Perangkat yang sedang digunakan tidak dapat dihapus.');
        }

        $user = $this->currentUser();
        $deviceName = $device->device_name;
        $device->delete();

        $this->recordActivity($user, 'Menghapus Perangkat Tertaut', 'device', $deviceName);

        return back()->with('success', 'Perangkat berhasil dihapus.');
    }

    public function logoutAllDevices()
    {
        $user = $this->currentUser();

        $user->linkedDevices()
            ->where('is_current', false)
            ->delete();

        $this->recordActivity($user, 'Mengeluarkan Perangkat Lain', 'device');

        return back()->with('success', 'Perangkat lain berhasil dikeluarkan.');
    }

    private function authorizeDevice(LinkedDevice $device): void
    {
        abort_unless(
            $device->user_id === $this->currentUser()->id,
            403
        );
    }

    // AKTIVITAS AKUN
    public function activitiesIndex(Request $request)
    {
        $request->validate([
            'days' => ['nullable', 'in:7,14,30,90'],
        ]);

        $user = $this->currentUser();
        $days = (int) $request->input('days', 7);

        $activities = $user->accountActivities()
            ->where('occurred_at', '>=', now()->subDays($days))
            ->latest('occurred_at')
            ->get();

        return view('security.activities', [
            'activeMenu' => 'activities',
            'activities' => $activities,
            'days' => $days,
        ]);
    }
}