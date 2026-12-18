<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Klinik Pratama Tanjung</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ file_exists(public_path('css/auth.css')) ? filemtime(public_path('css/auth.css')) : time() }}">
</head>
<body class="auth-clean-body">
    <main class="phone-frame phone-frame--login">
        <div class="phone-decor" aria-hidden="true">
            <svg class="steth-bg steth-bg--1" viewBox="0 0 64 64"><path d="M16 8v14a14 14 0 0 0 28 0V8h-6v14a8 8 0 0 1-16 0V8h-6zm26 26a10 10 0 0 0 20 0v-6h-6v6a4 4 0 0 1-8 0v-6h-6v6z"/></svg>
            <svg class="steth-bg steth-bg--2" viewBox="0 0 64 64"><path d="M16 8v14a14 14 0 0 0 28 0V8h-6v14a8 8 0 0 1-16 0V8h-6zm26 26a10 10 0 0 0 20 0v-6h-6v6a4 4 0 0 1-8 0v-6h-6v6z"/></svg>
            <svg class="steth-bg steth-bg--3" viewBox="0 0 64 64"><path d="M16 8v14a14 14 0 0 0 28 0V8h-6v14a8 8 0 0 1-16 0V8h-6zm26 26a10 10 0 0 0 20 0v-6h-6v6a4 4 0 0 1-8 0v-6h-6v6z"/></svg>
            <svg class="steth-bg steth-bg--4" viewBox="0 0 64 64"><path d="M16 8v14a14 14 0 0 0 28 0V8h-6v14a8 8 0 0 1-16 0V8h-6zm26 26a10 10 0 0 0 20 0v-6h-6v6a4 4 0 0 1-8 0v-6h-6v6z"/></svg>
            <svg class="steth-bg steth-bg--5" viewBox="0 0 64 64"><path d="M16 8v14a14 14 0 0 0 28 0V8h-6v14a8 8 0 0 1-16 0V8h-6zm26 26a10 10 0 0 0 20 0v-6h-6v6a4 4 0 0 1-8 0v-6h-6v6z"/></svg>
        </div>

        <div class="phone-content">
            <div class="login-avatar-circle">
                <svg viewBox="0 0 24 24"><path d="M15 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm-9-2V7H4v3H1v2h3v3h2v-3h3v-2H6zm9 4c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            </div>

            <h1 class="auth-h1 auth-h1--center">Buat Akun</h1>
            <p class="auth-sub auth-sub--center">Registrasi untuk mendaftar konsultasi klinik</p>

            @if (session('status'))
                <div class="auth-flash auth-flash--ok">{{ session('status') }}</div>
            @endif
            @if (session('success'))
                <div class="auth-flash auth-flash--ok">{{ session('success') }}</div>
            @endif
            @if (session('info'))
                <div class="auth-flash auth-flash--info">{{ session('info') }}</div>
            @endif
            @if ($errors->any())
                <div class="auth-flash auth-flash--err">{{ $errors->first() }}</div>
            @endif

            <form id="registerForm" action="{{ route('register.process') }}" method="POST" class="auth-form" autocomplete="off" novalidate>
                @csrf

                <div>
                    <label for="name" class="auth-label">Nama Lengkap</label>
                    <div class="auth-input-box">
                        <svg viewBox="0 0 24 24"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-3.3 0-8 1.5-8 4.5V21h16v-2.5c0-3-4.7-4.5-8-4.5z"/></svg>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukan Nama Lengkap"
                            autocomplete="name"
                            required
                        >
                    </div>
                </div>

                <div>
                    <label for="username" class="auth-label">Username</label>
                    <div class="auth-input-box">
                        <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 1 0 5 5 5 5 0 0 0-5-5zm0 12c-4.4 0-8 2-8 4.5V21h16v-2.5c0-2.5-3.6-4.5-8-4.5z"/></svg>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukan Username"
                            autocomplete="username"
                            autocapitalize="none"
                            autocorrect="off"
                            spellcheck="false"
                            required
                        >
                    </div>
                </div>

                <div>
                    <label for="email" class="auth-label">Email</label>
                    <div class="auth-input-box">
                        <svg viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukan Email"
                            autocomplete="email"
                            autocapitalize="none"
                            spellcheck="false"
                            required
                        >
                    </div>
                </div>

                <div>
                    <label for="phone" class="auth-label">No. HP / WhatsApp</label>
                    <div class="auth-input-box">
                        <svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.24 1.01l-2.2 2.2z"/></svg>
                        <input
                            id="phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Masukan No. HP (contoh: 081234567890)"
                            autocomplete="tel"
                            required
                        >
                    </div>
                </div>

                <div>
                    <label for="password" class="auth-label">Password</label>
                    <div class="auth-input-box">
                        <svg viewBox="0 0 24 24"><path d="M17 9h-1V7a4 4 0 0 0-8 0v2H7a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2zm-7-2a2 2 0 0 1 4 0v2h-4V7z"/></svg>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Buat Password"
                            autocomplete="new-password"
                            required
                        >
                        <button type="button" class="auth-eye-btn" data-toggle-password="password" aria-label="Tampilkan password">
                            <svg viewBox="0 0 24 24"><path d="M12 5c-5.2 0-9.3 3.4-10.8 7 1.5 3.6 5.6 7 10.8 7s9.3-3.4 10.8-7C21.3 8.4 17.2 5 12 5zm0 11.5a4.5 4.5 0 1 1 4.5-4.5 4.5 4.5 0 0 1-4.5 4.5z"/></svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="auth-label">Konfirmasi Password</label>
                    <div class="auth-input-box">
                        <svg viewBox="0 0 24 24"><path d="M17 9h-1V7a4 4 0 0 0-8 0v2H7a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2zm-7-2a2 2 0 0 1 4 0v2h-4V7z"/></svg>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi Password"
                            autocomplete="new-password"
                            required
                        >
                        <button type="button" class="auth-eye-btn" data-toggle-password="password_confirmation" aria-label="Tampilkan konfirmasi password">
                            <svg viewBox="0 0 24 24"><path d="M12 5c-5.2 0-9.3 3.4-10.8 7 1.5 3.6 5.6 7 10.8 7s9.3-3.4 10.8-7C21.3 8.4 17.2 5 12 5zm0 11.5a4.5 4.5 0 1 1 4.5-4.5 4.5 4.5 0 0 1-4.5 4.5z"/></svg>
                        </button>
                    </div>
                </div>

                <label class="auth-check" style="display:flex;align-items:flex-start;gap:8px;font-size:0.78rem;color:#0f172a;cursor:pointer;">
                    <input
                        type="checkbox"
                        name="terms"
                        value="1"
                        {{ old('terms') ? 'checked' : '' }}
                        style="margin-top:2px;accent-color:#1677ff;"
                        required
                    >
                    <span>Saya menyetujui syarat &amp; ketentuan serta kebijakan privasi klinik.</span>
                </label>

                <button type="submit" class="auth-submit">Registrasi</button>
            </form>

            <p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Login.</a></p>
        </div>
    </main>

    <script src="{{ asset('js/auth.js') }}?v={{ file_exists(public_path('js/auth.js')) ? filemtime(public_path('js/auth.js')) : time() }}"></script>
</body>
</html>