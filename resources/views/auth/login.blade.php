<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Klinik Pratama Tanjung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @php
        $cssPath = public_path('css/auth-login.css');
        $jsPath = public_path('js/auth-login.js');
        $cssVer = file_exists($cssPath) ? filemtime($cssPath) : time();
        $jsVer = file_exists($jsPath) ? filemtime($jsPath) : time();
    @endphp
    <link rel="stylesheet" href="{{ asset('css/auth-login.css') }}?v={{ $cssVer }}">
</head>
<body>
    <main class="login-page">
        <section class="login-card" aria-label="Form Login">
            <div class="avatar-circle" aria-hidden="true">
                <svg class="avatar-icon" width="82" height="82" viewBox="0 0 120 120" fill="none">
                    <circle cx="60" cy="40" r="22" fill="#0b1320"/>
                    <path d="M18 106c2-24 20-38 42-38s40 14 42 38H18z" fill="#0b1320"/>
                </svg>
            </div>

            <header class="login-header">
                <h1 class="login-title">Selamat datang</h1>
                <p class="login-subtitle">Silahkan login untuk melanjutkan</p>
            </header>

            @if (session('success') || session('status'))
                <div class="alert-success" role="status">
                    {{ session('success') ?? session('status') }}
                </div>
            @endif

            @if ($errors->any() && !$errors->has('username') && !$errors->has('password'))
                <div class="alert-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form id="loginForm" action="{{ route('login.process') }}" method="POST" class="login-form" novalidate>
                @csrf

                <div class="field-group">
                    <label for="username" class="field-label">Username</label>
                    <div class="input-box {{ $errors->has('username') ? 'is-error' : '' }}">
                        <svg class="input-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="8" r="3.5"/>
                            <path d="M5 19.5c1.5-3.2 4.2-4.8 7-4.8s5.5 1.6 7 4.8" stroke-linecap="round"/>
                        </svg>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukan Username"
                            autocomplete="username"
                            required
                        >
                    </div>
                    <p id="usernameError" class="field-error" role="alert">
                        @error('username'){{ $message }}@enderror
                    </p>
                </div>

                <div class="field-group">
                    <label for="password" class="field-label">Password</label>
                    <div class="input-box {{ $errors->has('password') ? 'is-error' : '' }}">
                        <svg class="input-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="5" y="11" width="14" height="9" rx="2.5"/>
                            <path d="M8.5 11V8a3.5 3.5 0 017 0v3" stroke-linecap="round"/>
                        </svg>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukan Password"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            id="togglePassword"
                            class="toggle-btn"
                            aria-label="Tampilkan atau sembunyikan password"
                            aria-pressed="false"
                        >
                            <svg id="eyeIcon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5-9.5-6.5-9.5-6.5z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <p id="passwordError" class="field-error" role="alert">
                        @error('password'){{ $message }}@enderror
                    </p>
                    <div class="forgot-wrap">
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="btn-login">Login</button>
            </form>

            <p class="register-hint">
                Belum punya akun? <a href="{{ route('register') }}" class="register-link">Registrasi.</a>
            </p>
        </section>
    </main>

    <script src="{{ asset('js/auth-login.js') }}?v={{ $jsVer }}"></script>
</body>
</html>