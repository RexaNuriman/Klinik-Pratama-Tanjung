<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Kode - Klinik Pratama Tanjung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @php
        $cssPath = public_path('css/auth-otp.css');
        $jsPath = public_path('js/auth-otp.js');
        $cssVer = file_exists($cssPath) ? filemtime($cssPath) : time();
        $jsVer = file_exists($jsPath) ? filemtime($jsPath) : time();
        $devOtp = $otpCode ?? session('otp_code') ?? session('dev_otp');
        $targetEmail = $email ?? $verifyEmail ?? session('verify_email') ?? old('email');
    @endphp
    <link rel="stylesheet" href="{{ asset('css/auth-otp.css') }}?v={{ $cssVer }}">
</head>
<body>
    <main class="login-page">
        <section class="login-card otp-card" aria-label="Form Verifikasi Kode">
            <div class="avatar-circle otp-avatar" aria-hidden="true">
                <svg class="avatar-icon" width="76" height="76" viewBox="0 0 120 120" fill="none">
                    <rect x="22" y="28" width="76" height="58" rx="14" fill="#0b1320"/>
                    <path d="M26 36l34 26 34-26" stroke="#ffffff" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="88" cy="84" r="18" fill="#0b7cff"/>
                    <path d="M81 84l5 5 10-11" stroke="#ffffff" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <header class="login-header">
                <h1 class="login-title">Verifikasi Kode</h1>
                <p class="login-subtitle">
                    Masukkan 4 digit kode verifikasi yang dikirim ke
                    <strong>{{ $targetEmail ?? 'email kamu' }}</strong>
                </p>
            </header>

            @if (session('status') || session('success') || session('info'))
                <div class="alert-success" role="status">
                    {{ session('status') ?? session('success') ?? session('info') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form id="otpForm" action="{{ route('otp.verify') }}" method="POST" class="login-form" novalidate>
                @csrf
                <input type="hidden" name="email" value="{{ $targetEmail }}">
                <input type="hidden" id="otpValue" name="code" value="{{ old('code') }}">

                <div class="field-group">
                    <label class="field-label otp-label">Kode OTP (4 Digit)</label>

                    @if (app()->environment('local') && $devOtp)
                        <div class="otp-preview" role="status">
                            <span>Kode verifikasi: <strong id="devOtpCode">{{ $devOtp }}</strong></span>
                            <button type="button" id="copyOtpBtn" class="otp-copy-btn" data-code="{{ $devOtp }}">
                                Salin
                            </button>
                        </div>
                    @endif

                    <div class="otp-inputs" id="otpInputs" role="group" aria-label="4 digit kode OTP">
                        @for ($i = 0; $i < 4; $i++)
                            <input
                                type="text"
                                name="otp[]"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                maxlength="1"
                                class="otp-digit {{ $errors->has('code') || $errors->has('otp') ? 'is-error' : '' }}"
                                aria-label="Digit ke-{{ $i + 1 }}"
                                autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                            >
                        @endfor
                    </div>
                    <p id="otpError" class="field-error" role="alert">
                        {{ $errors->first('code') ?: $errors->first('otp') }}
                    </p>
                </div>

                <button type="submit" id="otpSubmitBtn" class="btn-login">Verifikasi</button>
            </form>

            <form id="resendOtpForm" action="{{ route('verify.resend') }}" method="POST" class="resend-wrap">
                @csrf
                <input type="hidden" name="email" value="{{ $targetEmail }}">
                <span class="resend-text">Belum terima kode?</span>
                <button type="submit" id="resendBtn" class="resend-btn" data-cooldown="60">
                    Kirim Ulang (<span id="cooldownSec">60</span>s)
                </button>
            </form>

            <p class="register-hint">
                Salah email? <a href="{{ route('register') }}" class="register-link">Daftar ulang.</a>
            </p>
        </section>
    </main>

    <script src="{{ asset('js/auth-otp.js') }}?v={{ $jsVer }}"></script>
</body>
</html>