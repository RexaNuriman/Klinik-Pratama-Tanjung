<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Password - Klinik Pratama Tanjung</title>
    <style>svg { max-width: 48px; max-height: 48px; }</style>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ file_exists(public_path('css/auth.css')) ? filemtime(public_path('css/auth.css')) : time() }}">
    <style>
        .newpass-hero {
            margin: 36px auto 14px;
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: #ffffff;
            display: grid;
            place-items: center;
            box-shadow: 0 12px 24px rgba(30, 64, 175, 0.14);
        }
        .newpass-hero svg {
            width: 44px;
            height: 44px;
            fill: #1677ff;
        }
        .newpass-email-pill {
            margin: 0 auto 14px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.72);
            color: #0f172a;
            font-size: 0.78rem;
            font-weight: 700;
            text-align: center;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .newpass-footer {
            margin-top: auto;
            padding-top: 24px;
            text-align: center;
            font-size: 0.82rem;
            color: #1e293b;
        }
        .newpass-footer a {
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
            <svg class="steth-bg steth-bg--3" viewBox="0 0 64 64"><path d="M16 8v14a14 14 0 0 0 28 0V8h-6v14a8 8 0 0 1-16 0V8h-6zm26 26a10 10 0 0 0 20 0v-6h-6v6a4 4 0 0 1-8 0v-6h-6v6z"/></svg>
        </div>

        <div class="phone-content">
            <div class="newpass-hero" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                </svg>
            </div>

            <h1 class="auth-h1 auth-h1--center">Password Baru</h1>
            <p class="auth-sub auth-sub--center">
                Buat password baru untuk akunmu, lalu lanjut login.
            </p>

            @if (!empty($email ?? request('email')))
                <div class="newpass-email-pill">{{ old('email', $email ?? request('email')) }}</div>
            @endif

            @if (session('status'))
                <div class="auth-flash auth-flash--ok">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="auth-flash auth-flash--err">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="auth-form" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">
                <input type="hidden" name="email" value="{{ old('email', $email ?? request('email')) }}">

                <div>
                    <label for="password" class="auth-label">Password Baru</label>
                    <div class="auth-input-box">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17 9h-1V7a4 4 0 0 0-8 0v2H7a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2zm-7-2a2 2 0 0 1 4 0v2h-4V7z"/></svg>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                            autofocus
                        >
                        <button type="button" class="auth-eye-btn" data-toggle-password="password" aria-label="Tampilkan password baru">
                            <svg viewBox="0 0 24 24"><path d="M12 5c-5.2 0-9.3 3.4-10.8 7 1.5 3.6 5.6 7 10.8 7s9.3-3.4 10.8-7C21.3 8.4 17.2 5 12 5zm0 11.5a4.5 4.5 0 1 1 4.5-4.5 4.5 4.5 0 0 1-4.5 4.5z"/></svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="auth-label">Konfirmasi Password Baru</label>
                    <div class="auth-input-box">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17 9h-1V7a4 4 0 0 0-8 0v2H7a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2zm-7-2a2 2 0 0 1 4 0v2h-4V7z"/></svg>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi password baru"
                            autocomplete="new-password"
                            required
                        >
                        <button type="button" class="auth-eye-btn" data-toggle-password="password_confirmation" aria-label="Tampilkan konfirmasi password">
                            <svg viewBox="0 0 24 24"><path d="M12 5c-5.2 0-9.3 3.4-10.8 7 1.5 3.6 5.6 7 10.8 7s9.3-3.4 10.8-7C21.3 8.4 17.2 5 12 5zm0 11.5a4.5 4.5 0 1 1 4.5-4.5 4.5 4.5 0 0 1-4.5 4.5z"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="auth-submit">Simpan &amp; Lanjut Login</button>
            </form>

            <div class="newpass-footer">
                <a href="{{ route('login') }}">&larr; Kembali ke Login</a>
            </div>
        </div>
    </main>

    <script src="{{ asset('js/auth.js') }}?v={{ file_exists(public_path('js/auth.js')) ? filemtime(public_path('js/auth.js')) : time() }}"></script>
</body>
</html>