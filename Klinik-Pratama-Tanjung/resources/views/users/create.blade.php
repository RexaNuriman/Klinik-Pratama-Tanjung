<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User - Klinik Pratama Tanjung</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">
    <div class="auth-card" style="min-height: auto;">
        <div>
            <h1 class="auth-header-title">Tambah User</h1>
            <p class="auth-header-subtitle">Buat akun user baru Klinik Pratama Tanjung</p>

            @if ($errors->any())
                <div class="alert-box alert-error">
                    <ul style="padding-left:16px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('users.store') }}" method="POST" class="auth-form">
                @csrf
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama Lengkap" required class="auth-input" style="padding-left:14px;">
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Aktif" required class="auth-input" style="padding-left:14px;">
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Nomor Telepon" class="auth-input" style="padding-left:14px;">
                <input type="password" name="password" placeholder="Password (min. 6 karakter)" required class="auth-input" style="padding-left:14px;">

                <label class="terms-row">
                    <input type="checkbox" name="verified" value="1" {{ old('verified') ? 'checked' : '' }}>
                    <span>Tandai email sudah terverifikasi</span>
                </label>

                <button type="submit" class="btn-primary">Simpan User</button>
            </form>
        </div>

        <p class="auth-footer-text">
            <a href="{{ route('users.index') }}">&larr; Kembali ke Daftar User</a>
        </p>
    </div>

    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>