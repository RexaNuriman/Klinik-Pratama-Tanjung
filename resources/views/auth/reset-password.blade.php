<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Password Baru - Klinik Pratama Tanjung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @php
        $cssPath = public_path('css/auth-reset.css');
        $jsPath = public_path('js/auth-reset.js');
        $cssVer = file_exists($cssPath) ? filemtime($cssPath) : time();
        $jsVer = file_exists($jsPath) ? filemtime($jsPath) : time();
        $targetEmail = $email ?? session('reset_email') ?? old('email');
        $resetToken = $token ?? session('reset_token') ?? old('token');
    @endphp
    <link rel="stylesheet" href="{{ asset('css/auth-reset.css') }}?v={{ $cssVer }}">
</head>
<body>
    <main class="login-page">
        <section class="login-card reset-card" aria-label="Form Password Baru">
            <div class="avatar-circle reset-avatar" aria-hidden="true">
                <svg class="avatar-icon" width="76" height="76" viewBox="0 0 120 120" fill="none">
                    <rect x="26" y="54" width="68" height="46" rx="14" fill="#0b1320"/>
                    <path d="M40 54V40a20 20 0 0 1 40 0v14" stroke="#0b1320" stroke-width="10" stroke-linecap="round"/>
                    <circle cx="60" cy="77" r="7" fill="#ffffff"/>
                    <path d="M60 84v9" stroke="#ffffff" stroke-width="5.5" stroke-linecap="round"/>
                </svg>
            </div>

            <header class="login-header">
                <h1 class="login-title">Password Baru</h1>
                <p class="login-subtitle">
                    Buat password baru untuk akun
                    <strong>{{ $targetEmail ?: 'kamu' }}</strong>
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

            <form id="resetPasswordForm" action="{{ route('password.update') }}" method="POST" class="login-form" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $resetToken }}">
                <input type="hidden" name="email" value="{{ $targetEmail }}">

                <div class="field-group">
                    <label for="password" class="field-label">Password Baru</label>
                    <div class="password-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="form-input {{ $errors->has('password') ? 'is-error' : '' }}"
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M2.5 12s3.7-7 9.5-7 9.5 7 9.5 7-3.7 7-9.5 7-9.5-7-9.5-7Z" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.9"/>
                            </svg>
                            <svg class="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M3 3l18 18" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                                <path d="M10.6 5.2A10.9 10.9 0 0 1 12 5c5.8 0 9.5 7 9.5 7a16.8 16.8 0 0 1-3.3 4.3" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.4 6.4A16.8 16.8 0 0 0 2.5 12s3.7 7 9.5 7a10.4 10.4 0 0 0 4.5-1" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9.9 9.9A3 3 0 0 0 14.1 14.1" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                    <p id="passwordError" class="field-error" role="alert">
                        @error('password'){{ $message }}@enderror
                    </p>
                </div>

                <div class="field-group">
                    <label for="passwordConfirmation" class="field-label">Konfirmasi Password Baru</label>
                    <div class="password-wrap">
                        <input
                            id="passwordConfirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi password baru"
                            class="form-input {{ $errors->has('password_confirmation') ? 'is-error' : '' }}"
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            data-target="passwordConfirmation"
                            aria-label="Tampilkan konfirmasi password"
                            aria-pressed="false"
                        >
                            <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M2.5 12s3.7-7 9.5-7 9.5 7 9.5 7-3.7 7-9.5 7-9.5-7-9.5-7Z" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.9"/>
                            </svg>
                            <svg class="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M3 3l18 18" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                                <path d="M10.6 5.2A10.9 10.9 0 0 1 12 5c5.8 0 9.5 7 9.5 7a16.8 16.8 0 0 1-3.3 4.3" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.4 6.4A16.8 16.8 0 0 0 2.5 12s3.7 7 9.5 7a10.4 10.4 0 0 0 4.5-1" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9.9 9.9A3 3 0 0 0 14.1 14.1" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                    <p id="confirmError" class="field-error" role="alert">
                        @error('password_confirmation'){{ $message }}@enderror
                    </p>
                </div>

                <button type="submit" id="resetSubmitBtn" class="btn-login">Simpan Password</button>
            </form>

            <p class="register-hint">
                Sudah ingat password? <a href="{{ route('login') }}" class="register-link">Kembali ke Login.</a>
            </p>
        </section>
    </main>

    <script src="{{ asset('js/auth-reset.js') }}?v={{ $jsVer }}"></script>
</body>
</html>