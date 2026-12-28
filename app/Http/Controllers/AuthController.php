<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function processRegister(RegisterRequest $request)
    {
        $email = strtolower(trim((string) $request->email));
        $otp = $this->generateUniqueOtp();

        $rawUsername = trim((string) ($request->username ?? ''));
        $baseUsername = Str::slug(
            $rawUsername !== '' ? $rawUsername : Str::before($email, '@'),
            ''
        );
        $baseUsername = $baseUsername !== '' ? $baseUsername : 'user';

        $username = $baseUsername;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . random_int(100, 9999);
        }

        $user = User::create([
            'name'     => trim((string) $request->name),
            'username' => $username,
            'nik'      => $request->filled('nik') ? trim((string) $request->nik) : null,
            'email'    => $email,
            'phone'    => trim((string) $request->phone),
            'password' => Hash::make((string) $request->password),
            'otp_code' => $otp,
        ]);

        session(['verify_email' => $user->email]);

        return redirect()->route('verify.email')
            ->with('verify_email', $user->email)
            ->with('otp_code', $otp)
            ->with('info', "Kode OTP simulasi Anda adalah: {$otp}");
    }

    public function showVerify()
    {
        $email = session('verify_email');
        if (!$email) {
            return redirect()->route('register');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('register');
        }

        $otpCode = session('otp_code') ?? $user->otp_code;

        return view('auth.verify', [
            'email'       => $email,
            'verifyEmail' => $email,
            'otpCode'     => $otpCode,
        ]);
    }

    public function processVerify(VerifyOtpRequest $request)
    {
        $rawOtp = $request->input('code');
        if (is_array($rawOtp)) {
            $inputOtp = implode('', $rawOtp);
        } elseif (is_string($rawOtp) && $rawOtp !== '') {
            $inputOtp = preg_replace('/\D/', '', $rawOtp);
        } else {
            $inputOtp = implode('', (array) $request->input('otp', []));
        }

        $email = strtolower(trim((string) ($request->input('email') ?: session('verify_email'))));
        $user = User::where('email', $email)->first();

        if (!$user || !$user->otp_code || !hash_equals((string) $user->otp_code, (string) $inputOtp)) {
            return back()
                ->withInput()
                ->withErrors(['code' => 'Kode verifikasi 4-digit salah!']);
        }

        $user->update([
            'email_verified_at' => now(),
            'otp_code'          => null,
        ]);

        session()->forget(['verify_email', 'otp_code']);

        return redirect()->route('login')
            ->with('success', 'Email berhasil diverifikasi! Silakan login.');
    }

    public function resendOtp(Request $request)
    {
        $email = strtolower(trim((string) ($request->input('email') ?: session('verify_email'))));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('register');
        }

        $otp = $this->generateUniqueOtp($user->otp_code);
        $user->update(['otp_code' => $otp]);

        session(['verify_email' => $user->email]);

        return redirect()->route('verify.email')
            ->with('verify_email', $user->email)
            ->with('otp_code', $otp)
            ->with('info', "Kode OTP baru dikirim: {$otp}");
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function processLogin(LoginRequest $request)
    {
        $login = trim((string) (
            $request->input('username')
            ?? $request->input('login')
            ?? $request->input('email')
            ?? ''
        ));

        if ($login === '') {
            return back()
                ->withErrors(['username' => 'Username atau Email wajib diisi.'])
                ->withInput();
        }

        $isEmail = filter_var($login, FILTER_VALIDATE_EMAIL) !== false;
        $normalizedLogin = $isEmail ? strtolower($login) : $login;

        $user = $isEmail
            ? User::where('email', $normalizedLogin)->first()
            : User::where('username', $normalizedLogin)
                ->orWhere('name', $normalizedLogin)
                ->orWhere('nik', $normalizedLogin)
                ->first();

        if ($user && is_null($user->email_verified_at)) {
            $otp = $user->otp_code ?: $this->generateUniqueOtp();
            if (!$user->otp_code) {
                $user->update(['otp_code' => $otp]);
            }

            session(['verify_email' => $user->email]);

            return redirect()->route('verify.email')
                ->with('verify_email', $user->email)
                ->with('otp_code', $otp)
                ->with('info', 'Akun belum diverifikasi. Masukkan kode OTP.');
        }

        $passwordValid = $user && Hash::check((string) $request->password, (string) $user->password);

        if ($passwordValid) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            if (($user->role ?? null) === 'petugas' && Route::has('admin.dashboard')) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang kembali, ' . $user->name . '.');
            }

            if (Route::has('pasien.dashboard')) {
                return redirect()->intended(route('pasien.dashboard'))
                    ->with('success', 'Selamat datang, ' . $user->name . '.');
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['username' => 'Username atau Password salah.'])
            ->onlyInput('username', 'login', 'email');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.exists'   => 'Email tidak terdaftar.',
        ]);

        $email = strtolower(trim($request->email));
        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token'      => Hash::make($token),
                'created_at' => Carbon::now(),
            ]
        );

        return redirect()->route('password.reset', [
            'token' => $token,
            'email' => $email,
        ])->with('status', 'Silakan masukkan password baru untuk akunmu.');
    }

    public function showResetPasswordForm(Request $request, ?string $token = null)
    {
        $token = $token ?? (string) $request->query('token', '');
        $email = strtolower(trim((string) $request->query('email', old('email', ''))));

        if ($token === '' || $email === '') {
            return view('auth.reset-password', [
                'token' => $token,
                'email' => $email,
            ]);
        }

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$record || !Hash::check($token, $record->token)) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Link reset password tidak valid atau sudah digunakan.']);
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return redirect()->route('password.request')
                ->withErrors(['email' => 'Link reset password sudah kedaluwarsa.']);
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required'     => 'Email wajib diisi.',
            'email.exists'       => 'Email tidak ditemukan.',
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $email = strtolower(trim($request->email));

        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Token reset password tidak valid atau sudah digunakan.']);
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return redirect()->route('password.request')
                ->withErrors(['email' => 'Link reset password sudah kedaluwarsa.']);
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->forceFill([
            'password' => Hash::make((string) $request->password),
        ])->save();

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')
            ->with('status', 'Password berhasil direset. Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function generateUniqueOtp(?string $previousOtp = null): string
    {
        $otp = (string) random_int(1000, 9999);

        if ($previousOtp !== null && $otp === $previousOtp) {
            $base = (int) $previousOtp;
            $otp = (string) ((($base - 1000 + random_int(1, 8999)) % 9000) + 1000);
        }

        return $otp;
    }
}