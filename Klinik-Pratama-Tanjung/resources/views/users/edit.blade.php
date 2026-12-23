<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Klinik Pratama Tanjung</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">
    <div class="auth-card" style="min-height: auto;">
        <div>
            <h1 class="auth-header-title">Edit User</h1>
            <p class="auth-header-subtitle">Perbarui data {{ $user->name }}</p>

            @if ($errors->any())
                <div class="alert-box alert-error">
                    <ul style="padding-left:16px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('users.update', $user) }}" method="POST" class="auth-form">
                @csrf
                @method('PUT')

                <input type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Nama Lengkap" required class="auth-input" style="padding-left:14px;">
                <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Email Aktif" required class="auth-input" style="padding-left:14px;">
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Nomor Telepon" class="auth-input" style="padding-left:14px;">
                <input type="password" name="password" placeholder="Password baru (kosongkan jika tidak diubah)" class="auth-input" style="padding-left:14px;">

                <label class="terms-row">
                    <input type="checkbox" name="verified" value="1" {{ old('verified', $user->email_verified_at ? 1 : 0) ? 'checked' : '' }}>
                    <span>Email sudah terverifikasi</span>
                </label>

                <button type="submit" class="btn-primary">Update User</button>
            </form>
        </div>

        <p class="auth-footer-text">
            <a href="{{ route('users.index') }}">&larr; Kembali ke Daftar User</a>
        </p>
    </div>

    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>