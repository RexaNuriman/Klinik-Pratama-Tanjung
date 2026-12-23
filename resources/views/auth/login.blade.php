<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Klinik Pratama Tanjung</title>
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
                <svg viewBox="0 0 24 24"><path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12zm0 2.25c-3.3 0-8.5 1.7-8.5 4.8V21h17v-1.95c0-3.1-5.2-4.8-8.5-4.8z"/></svg>
            </div>

            <h1 class="auth-h1 auth-h1--center">Selamat datang</h1>
            <p class="auth-sub auth-sub--center">Silahkan login untuk melanjutkan</p>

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

            <form id="loginForm" action="{{ route('login.process') }}" method="POST" class="auth-form" autocomplete="off" novalidate>
                @csrf
                <div>
                    <label for="username" class="auth-label">Username</label>
                    <div class="auth-input-box">
                        <svg viewBox="0 0 24 24"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-3.3 0-8 1.5-8 4.5V21h16v-2.5c0-3-4.7-4.5-8-4.5z"/></svg>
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
                            autofocus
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
                            placeholder="Masukan Password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="auth-eye-btn" data-toggle-password="password" aria-label="Tampilkan password">
                            <svg viewBox="0 0 24 24"><path d="M12 5c-5.2 0-9.3 3.4-10.8 7 1.5 3.6 5.6 7 10.8 7s9.3-3.4 10.8-7C21.3 8.4 17.2 5 12 5zm0 11.5a4.5 4.5 0 1 1 4.5-4.5 4.5 4.5 0 0 1-4.5 4.5z"/></svg>
                        </button>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="auth-forgot">Forgot Password?</a>
                    @endif
                </div>

                <button type="submit" class="auth-submit">Login</button>
            </form>

            <p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Registrasi.</a></p>
        </div>
    </main>

    <script>
        window.addEventListener("pageshow", () => {
            const username = document.getElementById("username");
            const password = document.getElementById("password");
            if (username && !@json((bool) old('username'))) {
                username.value = "";
            }
            if (password) {
                password.value = "";
            }
        });
    </script>
    <script src="{{ asset('js/auth.js') }}?v={{ file_exists(public_path('js/auth.js')) ? filemtime(public_path('js/auth.js')) : time() }}"></script>
</body>
</html>