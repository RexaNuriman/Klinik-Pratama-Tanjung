<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registrasi - Klinik Pratama Tanjung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @php
        $cssPath = public_path('css/auth-register.css');
        $jsPath = public_path('js/auth-register.js');
        $cssVer = file_exists($cssPath) ? filemtime($cssPath) : time();
        $jsVer = file_exists($jsPath) ? filemtime($jsPath) : time();
    @endphp
    <link rel="stylesheet" href="{{ asset('css/auth-register.css') }}?v={{ $cssVer }}">
</head>
<body>
    <main class="reg-page">
        <section class="reg-card" aria-label="Form Registrasi">
            <header class="reg-header">
                <h1 class="reg-title">Registrasi</h1>
                <p class="reg-subtitle">Buat akun untuk mengakses layanan klinik dengan mudah</p>
            </header>

            @if ($errors->any() && !$errors->hasAny(['name', 'nik', 'email', 'phone', 'password', 'password_confirmation', 'terms']))
                <div class="reg-alert-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form id="registerForm" action="{{ route('register.process') }}" method="POST" class="reg-form" novalidate>
                @csrf

                <div class="reg-field">
                    <label for="name" class="reg-label">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nama Lengkap"
                        autocomplete="name"
                        class="reg-input {{ $errors->has('name') ? 'is-error' : '' }}"
                        required
                    >
                    <p id="nameError" class="reg-error" role="alert">@error('name'){{ $message }}@enderror</p>
                </div>

                <div class="reg-field">
                    <label for="nik" class="reg-label">NIK (16 Digit)</label>
                    <input
                        id="nik"
                        type="text"
                        name="nik"
                        value="{{ old('nik') }}"
                        placeholder="3202..."
                        inputmode="numeric"
                        maxlength="16"
                        class="reg-input {{ $errors->has('nik') ? 'is-error' : '' }}"
                        required
                    >
                    <p id="nikError" class="reg-error" role="alert">@error('nik'){{ $message }}@enderror</p>
                </div>

                <div class="reg-field">
                    <label for="email" class="reg-label">Email Aktif</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        class="reg-input {{ $errors->has('email') ? 'is-error' : '' }}"
                        required
                    >
                    <p id="emailError" class="reg-error" role="alert">@error('email'){{ $message }}@enderror</p>
                </div>

                <div class="reg-field">
                    <label for="phone" class="reg-label">Nomor Telepon</label>
                    <input
                        id="phone"
                        type="tel"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="08xxxxxxxxxx"
                        inputmode="tel"
                        autocomplete="tel"
                        class="reg-input {{ $errors->has('phone') ? 'is-error' : '' }}"
                        required
                    >
                    <p id="phoneError" class="reg-error" role="alert">@error('phone'){{ $message }}@enderror</p>
                </div>

                <div class="reg-field">
                    <label for="password" class="reg-label">Kata Sandi</label>
                    <div class="reg-input-wrap {{ $errors->has('password') ? 'is-error' : '' }}">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            class="reg-input-inner"
                            required
                        >
                        <button type="button" class="reg-toggle" data-target="password" aria-label="Tampilkan atau sembunyikan kata sandi" aria-pressed="false">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5-9.5-6.5-9.5-6.5z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <p id="passwordError" class="reg-error" role="alert">@error('password'){{ $message }}@enderror</p>
                </div>

                <div class="reg-field">
                    <label for="password_confirmation" class="reg-label">Konfirmasi Kata Sandi</label>
                    <div class="reg-input-wrap {{ $errors->has('password_confirmation') ? 'is-error' : '' }}">
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi"
                            autocomplete="new-password"
                            class="reg-input-inner"
                            required
                        >
                        <button type="button" class="reg-toggle" data-target="password_confirmation" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi" aria-pressed="false">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5-9.5-6.5-9.5-6.5z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <p id="passwordConfirmationError" class="reg-error" role="alert">@error('password_confirmation'){{ $message }}@enderror</p>
                </div>

                <label class="reg-terms">
                    <input type="checkbox" id="terms" name="terms" value="1" {{ old('terms') ? 'checked' : '' }}>
                    <span>
                        Saya menyetujui <a href="{{ route('terms') }}" target="_blank" rel="noopener">Syarat dan Ketentuan</a>
                        serta <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Kebijakan Privasi</a>
                        Klinik Pratama Tanjung.
                    </span>
                </label>
                <p id="termsError" class="reg-error" role="alert">@error('terms'){{ $message }}@enderror</p>

                <button type="submit" id="registerSubmitBtn" class="reg-btn">Daftar Sekarang</button>
            </form>

            <p class="reg-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Login</a>
            </p>
        </section>
    </main>

    <script src="{{ asset('js/auth-register.js') }}?v={{ $jsVer }}"></script>
</body>
</html>