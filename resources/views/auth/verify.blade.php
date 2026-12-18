<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Klinik Pratama Tanjung</title>
    <style>svg { max-width: 48px; max-height: 48px; }</style>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ file_exists(public_path('css/auth.css')) ? filemtime(public_path('css/auth.css')) : time() }}">
    <style>
        .verify-hero {
            margin: 26px auto 14px;
            width: 92px;
            height: 92px;
            border-radius: 50%;
            background: #ffffff;
            display: grid;
            place-items: center;
            box-shadow: 0 12px 24px rgba(30, 64, 175, 0.14);
        }
        .verify-hero svg {
            width: 42px;
            height: 42px;
            fill: #1677ff;
        }
        .verify-email-pill {
            margin: 0 auto 10px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.85);
            color: #0f172a;
            font-size: 0.78rem;
            font-weight: 700;
            text-align: center;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }
        .otp-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin: 12px 0 18px;
        }
        .otp-box {
            width: 100%;
            aspect-ratio: 1 / 1;
            min-height: 64px;
            border-radius: 18px;
            border: 1.5px solid #cbd5e1;
            background: #ffffff;
            text-align: center;
            font-size: 1.65rem;
            font-weight: 800;
            line-height: 1;
            color: #0f172a;
            caret-color: #1677ff;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.07);
            outline: none;
            transition: transform 0.12s ease, border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .otp-box:hover {
            border-color: #93c5fd;
        }
        .otp-box:focus {
            border-color: #1677ff;
            background: #f8fbff;
            transform: translateY(-2px);
            box-shadow: 0 0 0 4px rgba(22, 119, 255, 0.16), 0 10px 20px rgba(22, 119, 255, 0.12);
        }
        .otp-box.is-filled {
            border-color: #2563eb;
            background: #eff6ff;
            color: #0f172a;
        }
        .verify-actions {
            margin-top: 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            font-size: 0.82rem;
            color: #1e293b;
        }
        .verify-resend-btn {
            background: none;
            border: none;
            padding: 0;
            color: #0f5fd4;
            font-weight: 700;
            cursor: pointer;
            text-decoration: underline;
        }
        .verify-back-link {
            color: #334155;
            font-weight: 600;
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
            <div class="verify-hero" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
            </div>

            <h1 class="auth-h1 auth-h1--center">Verifikasi Email</h1>
            <p class="auth-sub auth-sub--center">
                Masukkan 4-digit kode OTP yang dikirim ke emailmu untuk mengaktifkan akun.
            </p>

            @php
                $activeEmail = $verifyEmail ?? session('verify_email');
                $otpBanner = session('info') ?? (!empty($otpCode) ? "Kode OTP simulasi Anda adalah: {$otpCode}" : null);
            @endphp

            @if ($activeEmail)
                <div class="verify-email-pill">{{ $activeEmail }}</div>
            @endif

            @if ($otpBanner)
                <div class="auth-flash auth-flash--ok">{{ $otpBanner }}</div>
            @endif
            @if (session('success'))
                <div class="auth-flash auth-flash--ok">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="auth-flash auth-flash--err">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('verify.process') }}" method="POST" class="auth-form" id="verifyOtpForm" novalidate>
                @csrf
                <div class="otp-grid" role="group" aria-label="Kode OTP 4 digit">
                    @for ($i = 0; $i < 4; $i++)
                        <input
                            type="text"
                            name="otp[]"
                            class="otp-box {{ old("otp.$i") !== null && old("otp.$i") !== '' ? 'is-filled' : '' }}"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="1"
                            autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                            value="{{ old("otp.$i") }}"
                            aria-label="Digit OTP ke-{{ $i + 1 }}"
                            {{ $i === 0 ? 'autofocus' : '' }}
                            required
                        >
                    @endfor
                </div>

                <button type="submit" class="auth-submit">Verifikasi Akun</button>
            </form>

            <div class="verify-actions">
                <form action="{{ route('verify.resend') }}" method="POST">
                    @csrf
                    <span>Belum terima kode? </span>
                    <button type="submit" class="verify-resend-btn">Kirim Ulang OTP</button>
                </form>

                <a href="{{ route('register') }}" class="verify-back-link">&larr; Ganti Email / Daftar Ulang</a>
            </div>
        </div>
    </main>

    <script>
        (() => {
            const inputs = Array.from(document.querySelectorAll('.otp-box'));
            if (!inputs.length) return;

            const sanitizeDigit = (val) => val.replace(/\D/g, '').slice(-1);
            const syncFilled = (el) => el.classList.toggle('is-filled', el.value.length > 0);

            inputs.forEach((input, idx) => {
                syncFilled(input);

                input.addEventListener('input', (e) => {
                    const digit = sanitizeDigit(e.target.value);
                    e.target.value = digit;
                    syncFilled(e.target);
                    if (digit && idx < inputs.length - 1) {
                        inputs[idx + 1].focus();
                    }
                });

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !e.target.value && idx > 0) {
                        inputs[idx - 1].value = '';
                        syncFilled(inputs[idx - 1]);
                        inputs[idx - 1].focus();
                    }
                    if (e.key === 'ArrowLeft' && idx > 0) inputs[idx - 1].focus();
                    if (e.key === 'ArrowRight' && idx < inputs.length - 1) inputs[idx + 1].focus();
                });

                input.addEventListener('paste', (e) => {
                    const text = (e.clipboardData || window.clipboardData).getData('text') || '';
                    const digits = text.replace(/\D/g, '').slice(0, inputs.length).split('');
                    if (!digits.length) return;
                    e.preventDefault();
                    digits.forEach((d, i) => {
                        inputs[i].value = d;
                        syncFilled(inputs[i]);
                    });
                    const nextIdx = Math.min(digits.length, inputs.length - 1);
                    inputs[nextIdx].focus();
                });
            });
        })();
    </script>
</body>
</html>