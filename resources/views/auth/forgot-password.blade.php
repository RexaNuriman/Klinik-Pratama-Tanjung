<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Klinik Pratama Tanjung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth-forgot-password.css') }}?v={{ file_exists(public_path('css/auth-forgot-password.css')) ? filemtime(public_path('css/auth-forgot-password.css')) : time() }}">
</head>
<body>
    <main class="login-page">
        <section class="login-card forgot-card" aria-label="Form Lupa Password">
            <div class="avatar-circle forgot-avatar" aria-hidden="true">
                <svg class="avatar-icon" viewBox="0 0 120 120" fill="none">
                    <rect x="28" y="54" width="64" height="46" rx="14" fill="#0b1320"/>
                    <path d="M40 54V38a20 20 0 0140 0v16" stroke="#0b1320" stroke-width="11" stroke-linecap="round"/>
                    <circle cx="60" cy="74" r="7" fill="#ffffff"/>
                    <path d="M60 77v11" stroke="#ffffff" stroke-width="5.5" stroke-linecap="round"/>
                </svg>
            </div>

            <header class="login-header">
                <h1 class="login-title">Lupa Password</h1>
                <p class="login-subtitle">Masukkan email terdaftar untuk menerima tautan atau kode reset</p>
            </header>

            @if (session('status') || session('success'))
                <div class="alert-success" role="status">
                    {{ session('status') ?? session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error" role="alert">
                    Periksa kembali email yang kamu masukkan.
                </div>
            @endif

            <form id="forgotPasswordForm" action="{{ route('password.email') }}" method="POST" class="login-form" novalidate>
                @csrf

                <div class="field-group">
                    <label for="email" class="field-label">Email</label>
                    <div class="input-box {{ $errors->has('email') ? 'is-error' : '' }}">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3.5" y="5.5" width="17" height="13" rx="2.5"/>
                            <path d="M4.5 7l7.5 6 7.5-6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukan Email Terdaftar"
                            autocomplete="email"
                            required
                        >
                    </div>
                    <p id="emailError" class="field-error">
                        @error('email') {{ $message }} @enderror
                    </p>
                </div>

                <button type="submit" id="forgotSubmitBtn" class="btn-login">Kirim Tautan Reset</button>
            </form>

            <p class="register-hint">
                Sudah ingat password? <a href="{{ route('login') }}" class="register-link">Kembali ke Login.</a>
            </p>
        </section>
    </main>

    <script src="{{ asset('js/auth-forgot-password.js') }}?v={{ file_exists(public_path('js/auth-forgot-password.js')) ? filemtime(public_path('js/auth-forgot-password.js')) : time() }}"></script>
</body>
</html>