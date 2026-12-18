<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(180deg, #b8dafc 0%, #6cb3fa 100%);
            padding: 20px;
        }
        .card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 28px;
            padding: 28px 26px;
            box-shadow: 0 14px 35px rgba(15, 58, 110, 0.16);
        }
        h1 { margin: 0; color: #0f294a; font-size: 24px; }
        .subtitle { margin: 6px 0 20px; color: #5b718a; font-size: 13px; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #1e3a5f; margin-bottom: 5px; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid #d4e3f5;
            background: #f7fbff;
            font-size: 14px;
            outline: none;
        }
        input:focus { border-color: #1d76e8; background: #fff; }
        .checkbox-row { display: flex; align-items: flex-start; gap: 8px; font-size: 12px; color: #47607d; margin: 10px 0 16px; }
        .btn {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: #1d76e8;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn:hover { background: #145ec0; }
        .alert-error {
            background: #ffe9e9;
            color: #b42318;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .footer-link { text-align: center; margin-top: 16px; font-size: 13px; color: #5b718a; }
        .footer-link a { color: #1d76e8; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Registrasi</h1>
        <p class="subtitle">Buat akun untuk mengakses layanan klinik dengan mudah</p>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama Lengkap" required>
            </div>
            <div class="form-group">
                <label for="nik">NIK (16 Digit)</label>
                <input id="nik" type="text" name="nik" value="{{ old('nik') }}" placeholder="3202..." maxlength="16" required>
            </div>
            <div class="form-group">
                <label for="email">Email Aktif</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
            </div>
            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
            </div>
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
            </div>
            <label class="checkbox-row">
                <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                <span>Saya menyetujui Syarat dan Ketentuan serta Kebijakan Privasi Klinik Pratama Tanjung.</span>
            </label>
            <button type="submit" class="btn">Daftar Sekarang</button>
        </form>

        <div class="footer-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </div>
    </div>
</body>
</html>
