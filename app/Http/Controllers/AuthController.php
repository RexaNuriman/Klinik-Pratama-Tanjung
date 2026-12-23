<?php

namespace App\Http\Controllers;

<<<<<<< Updated upstream
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->merge([
            'login' => $request->input('login') ?? $request->input('email') ?? $request->input('username'),
        ]);

        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau NIK wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginValue = trim($credentials['login']);
        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : (is_numeric($loginValue) ? 'nik' : 'name');

        if (Auth::attempt([$field => $loginValue, 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = $request->user();
            if ($user->role === 'petugas') {
                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, ' . $user->name . '.');
            }

            return redirect()->route('pasien.dashboard')->with('success', 'Selamat datang, ' . $user->name . '.');
        }

        return back()
            ->withInput($request->only('login'))
            ->withErrors(['login' => 'Identitas atau kata sandi tidak valid. Silakan coba lagi.']);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'nik' => ['required', 'digits:16', 'unique:users,nik'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'terms.accepted' => 'Anda harus menyetujui Syarat & Ketentuan.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'nik' => $validated['nik'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'pasien',
            'verification_status' => 'pending',
            'email_verified_at' => now(),
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Pendaftaran Akun Berhasil',
            'message' => 'Akun pasien Anda telah terdaftar dan menunggu verifikasi data oleh petugas Klinik Pratama Tanjung.',
            'is_read' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pasien.dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang di Klinik Pratama Tanjung.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sesi.');
    }
=======
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
>>>>>>> Stashed changes
}
