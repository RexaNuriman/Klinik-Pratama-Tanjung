<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
<<<<<<< Updated upstream
use App\Models\Notification;
=======
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\VerifyOtpRequest;
>>>>>>> origin/feat/login_register
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
<<<<<<< HEAD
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
=======
    public function showRegister()
>>>>>>> origin/feat/login_register
    {
        return view('auth.register');
    }

    public function processRegister(RegisterRequest $request)
    {
        $otp = (string) rand(1000, 9999);

        $user = User::create([
            'name'     => trim((string) $request->name),
            'username' => trim((string) $request->username),
            'email'    => strtolower(trim((string) $request->email)),
            'phone'    => trim((string) $request->phone),
            'password' => $request->password,
            'otp_code' => $otp,
        ]);

        session(['verify_email' => $user->email]);

        return redirect()->route('verify.email')
            ->with('info', "Kode OTP simulasi Anda adalah: $otp");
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

        return view('auth.verify', [
            'verifyEmail' => $email,
            'otpCode'     => $user->otp_code,
        ]);
    }

    public function processVerify(VerifyOtpRequest $request)
    {
        $inputOtp = implode('', $request->otp);
        $email    = session('verify_email');
        $user     = User::where('email', $email)->first();

        if (!$user || $user->otp_code !== $inputOtp) {
            return back()->withErrors(['otp' => 'Kode verifikasi 4-digit salah!']);
        }

        $user->update([
            'email_verified_at' => now(),
            'otp_code'          => null,
        ]);

        session()->forget('verify_email');

        return redirect()->route('login')
            ->with('success', 'Email berhasil diverifikasi! Silakan login.');
    }

    public function resendOtp()
    {
        $email = session('verify_email');
        $user  = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('register');
        }

        $otp = (string) rand(1000, 9999);
        $user->update(['otp_code' => $otp]);

        return back()->with('info', "Kode OTP baru dikirim: $otp");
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
                ->first();

        if ($user && is_null($user->email_verified_at)) {
            session(['verify_email' => $user->email]);

            return redirect()->route('verify.email')
                ->with('info', 'Akun belum diverifikasi. Masukkan kode OTP.');
        }

        $passwordValid = $user && Hash::check((string) $request->password, (string) $user->password);

        if ($passwordValid) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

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

    public function showResetPasswordForm(Request $request, string $token)
    {
        $email = strtolower(trim((string) $request->query('email', old('email', ''))));
        $record = $email !== ''
            ? DB::table('password_reset_tokens')->where('email', $email)->first()
            : null;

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
            'password' => $request->password,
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
<<<<<<< HEAD
=======
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
>>>>>>> Stashed changes
}
=======
}
>>>>>>> origin/feat/login_register
