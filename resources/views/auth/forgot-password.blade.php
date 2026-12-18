<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Klinik Pratama Tanjung</title>
    <style>svg { max-width: 48px; max-height: 48px; }</style>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ file_exists(public_path('css/auth.css')) ? filemtime(public_path('css/auth.css')) : time() }}">
    <style>
        .forgot-hero {
            margin: 54px auto 18px;
            width: 98px;
            height: 98px;
            border-radius: 50%;
            background: #ffffff;
            display: grid;
            place-items: center;
            box-shadow: 0 12px 24px rgba(30, 64, 175, 0.14);
        }
        .forgot-hero svg {
            width: 46px;
            height: 46px;
            fill: #1677ff;
        }
        .forgot-submit-wrap {
            margin-top: 8px;
        }
        .forgot-footer {
            margin-top: auto;
            padding-top: 28px;
            text-align: center;
            font-size: 0.82rem;
            color: #1e293b;
        }
        .forgot-footer a {
            color: #0f5fd4;
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>
<body class="auth-clean-body">
    <main class="phone-frame phone-frame--verify">
        <div class="phone-decor" aria-hidden="true">
            <svg class="steth-bg steth-bg--1" viewBox="0 0 64 64"><path d="M16 8v14a14 14 0 0 0 28 0V8h-6v14a8 8 0 0 1-16 0V8h-6zm26 26a10 10 0 0 0 20 0v-6h-6v6a4 4 0 0 1-8 0v-6h-6v6z"/></svg>
            <svg class="steth-bg steth-bg--2" viewBox="0 0 64 64"><path d="M16 8v14a14 14 0 0 0 28 0V8h-6v14a8 8 0 0 1-16 0V8h-6zm26 26a10 10 0 0 0 20 0v-6h-6v6a4 4 0 0 1-8 0v-6h-6v6z"/></svg>
        </div>

        <div class="phone-content">
            <div class="forgot-hero" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M12.65 10A5.99 5.99 0 0 0 7 6c-3.31 0-6 2.69-6 6s2.69 6 6 6a5.99 5.99 0 0 0 5.65-4H17v4h4v-4h2v-4H12.65zM7 14c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/>
                </svg>
            </div>

            <h1 class="auth-h1 auth-h1--center">Lupa Password?</h1>
            <p class="auth-sub auth-sub--center">
                Masukkan email yang terdaftar pada akun Anda. Kami akan mengirimkan instruksi untuk me-reset password.
            </p>

            @if (session('status'))
                <div class="auth-flash auth-flash--ok">{{ session('status') }}</div>
            @endif
            @if (session('info'))
                <div class="auth-flash auth-flash--info">{{ session('info') }}</div>
            @endif
            @if ($errors->any())
                <div class="auth-flash auth-flash--err">{{ $errors->first() }}</div>
            @endif

            <form action="{{ Route::has('password.email') ? route('password.email') : url('/forgot-password') }}" method="POST" class="auth-form" novalidate>
                @csrf

                <div>
                    <label for="email" class="auth-label">Email</label>
                    <div class="auth-input-box">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukan Email Terdaftar"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="forgot-submit-wrap">
                    <button type="submit" class="auth-submit">Kirim Link Reset</button>
                </div>
            </form>

            <div class="forgot-footer">
                <a href="{{ route('login') }}">&larr; Kembali ke Login</a>
            </div>
        </div>
    </main>
</body>
</html>