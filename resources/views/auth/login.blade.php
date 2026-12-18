<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        body {
            margin: 0;
            min-height: 100vh;
            background: #eef4fa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px 14px;
            color: #102a43;
        }
        .phone-login {
            position: relative;
            width: 100%;
            max-width: 390px;
            min-height: 700px;
            border-radius: 32px;
            padding: 36px 24px 28px;
            background:
                radial-gradient(circle at 12% 14%, rgba(255, 255, 255, 0.35) 0%, transparent 45%),
                radial-gradient(circle at 88% 82%, rgba(13, 124, 242, 0.16) 0%, transparent 48%),
                linear-gradient(180deg, #b8d8fb 0%, #9ec7f7 100%);
            box-shadow: 0 18px 42px rgba(20, 54, 93, 0.14);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        /* Dekorasi stetoskop samar di latar belakang sesuai prototype */
        .deco-stetho {
            position: absolute;
            font-size: 56px;
            color: rgba(30, 96, 178, 0.16);
            user-select: none;
            pointer-events: none;
            line-height: 1;
        }
        .deco-1 { top: 18px; left: 14px; transform: rotate(-22deg); }
        .deco-2 { top: 24px; right: 14px; transform: rotate(24deg); }
        .deco-3 { top: 220px; left: -8px; transform: rotate(16deg); font-size: 62px; }
        .deco-4 { top: 235px; right: -8px; transform: rotate(-18deg); font-size: 62px; }
        .deco-5 { bottom: 92px; left: 12px; transform: rotate(-14deg); }
        .deco-6 { bottom: 86px; right: 12px; transform: rotate(18deg); }

        .content-layer {
            position: relative;
            z-index: 2;
        }
        .avatar-hero {
            width: 112px;
            height: 112px;
            margin: 6px auto 18px;
            border-radius: 50%;
            background: #eef5fc;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(20, 54, 93, 0.12);
        }
        .avatar-person {
            width: 66px;
            height: 66px;
            border-radius: 50%;
            background: #0d1624;
            color: #eef5fc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            line-height: 1;
        }
        .welcome-title {
            margin: 0;
            text-align: center;
            font-size: 26px;
            font-weight: 800;
            color: #14365d;
            letter-spacing: -0.4px;
        }
        .welcome-sub {
            margin: 6px 0 22px;
            text-align: center;
            font-size: 12px;
            font-weight: 500;
            color: #3b5b7e;
        }
        .alert-err {
            background: rgba(254, 226, 226, 0.95);
            color: #991b1b;
            border-radius: 14px;
            padding: 10px 13px;
            font-size: 12px;
            margin-bottom: 14px;
            font-weight: 600;
        }
        .alert-ok {
            background: rgba(220, 252, 231, 0.95);
            color: #166534;
            border-radius: 14px;
            padding: 10px 13px;
            font-size: 12px;
            margin-bottom: 14px;
            font-weight: 600;
        }
        .field-wrap {
            margin-bottom: 14px;
        }
        .field-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #14365d;
            margin-bottom: 6px;
        }
        .input-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            border-radius: 14px;
            padding: 11px 14px;
            box-shadow: 0 6px 16px rgba(20, 54, 93, 0.06);
        }
        .input-pill .ico {
            color: #14365d;
            font-size: 15px;
            flex-shrink: 0;
        }
        .input-pill input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: #102a43;
            background: transparent;
        }
        .input-pill input::placeholder {
            color: #94a3b8;
        }
        .eye-toggle {
            border: none;
            background: transparent;
            color: #486581;
            cursor: pointer;
            font-size: 15px;
            padding: 0 2px;
            flex-shrink: 0;
        }
        .forgot-row {
            display: flex;
            justify-content: flex-end;
            margin-top: 6px;
        }
        .forgot-link {
            font-size: 11px;
            font-weight: 600;
            color: #2c4c70;
            text-decoration: none;
        }
        .forgot-link:hover {
            text-decoration: underline;
        }
        .btn-login {
            width: 100%;
            margin-top: 20px;
            padding: 12px 18px;
            border: none;
            border-radius: 13px;
            background: #0d7cf2;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(13, 124, 242, 0.32);
            transition: transform 0.12s ease, background 0.15s ease;
        }
        .btn-login:hover {
            background: #0969cf;
        }
        .btn-login:active {
            transform: scale(0.99);
        }
        .register-footer {
            position: relative;
            z-index: 2;
            text-align: center;
            font-size: 11px;
            font-weight: 600;
            color: #2c4c70;
            margin-top: 24px;
        }
        .register-footer a {
            color: #0d7cf2;
            font-weight: 800;
            text-decoration: none;
        }
        .register-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="phone-login">
        <span class="deco-stetho deco-1">&#129658;</span>
        <span class="deco-stetho deco-2">&#129658;</span>
        <span class="deco-stetho deco-3">&#129658;</span>
        <span class="deco-stetho deco-4">&#129658;</span>
        <span class="deco-stetho deco-5">&#129658;</span>
        <span class="deco-stetho deco-6">&#129658;</span>

        <div class="content-layer">
            <div class="avatar-hero">
                <div class="avatar-person">&#128100;</div>
            </div>

            <h1 class="welcome-title">Selamat datang</h1>
            <p class="welcome-sub">Silahkan login untuk melanjutkan</p>

            @if (session('status'))
                <div class="alert-ok">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-err">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="field-wrap">
                    <label class="field-label" for="username">Username</label>
                    <div class="input-pill">
                        <span class="ico">&#128100;</span>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            value="{{ old('username', old('email')) }}"
                            placeholder="Masukan Username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="field-wrap">
                    <label class="field-label" for="password">Password</label>
                    <div class="input-pill">
                        <span class="ico">&#128274;</span>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukan Password"
                            required
                        >
                        <button type="button" class="eye-toggle" onclick="toggleLoginPass()" title="Lihat/Sembunyikan Password">&#128065;</button>
                    </div>
                    <div class="forgot-row">
                        <a href="#" class="forgot-link" onclick="showForgotHint(event)">Forgot Password?</a>
                    </div>
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>
        </div>

        <div class="register-footer">
            Belum punya akun? <a href="{{ route('register') }}">Registrasi.</a>
        </div>
    </div>

    <script>
        function toggleLoginPass() {
            const input = document.getElementById('password');
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        function showForgotHint(e) {
            e.preventDefault();
            alert('Silakan hubungi petugas Klinik Pratama Tanjung atau daftar akun baru di menu Registrasi jika lupa password.');
        }
    </script>
</body>
</html>
