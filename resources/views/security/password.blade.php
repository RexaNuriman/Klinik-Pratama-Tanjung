
@extends('layouts.mobile')

@section('title', 'Ubah Password')

@section('page-heading')
    <h1 class="page-title">Ubah Password</h1>
    <p class="page-subtitle">
        Pastikan password Anda kuat dan mudah<br>
        diingat.
    </p>
@endsection

@section('content')

{{-- Ilustrasi Gembok --}}
<div class="flex justify-center mt-1 mb-12">
    <div class="relative flex items-center justify-center"
         style="width: 110px; height: 100px;">

        {{-- Awan --}}
        <svg width="110" height="85" viewBox="0 0 110 85"
             class="absolute">
            <path d="M26 69
                     C12 69 5 60 5 49
                     C5 37 15 29 27 29
                     C30 12 44 4 58 4
                     C75 4 86 15 87 30
                     C101 32 107 41 107 51
                     C107 62 98 69 85 69Z"
                  fill="#eaf2fd"/>
        </svg>

        {{-- Gembok --}}
        <svg width="43" height="53" viewBox="0 0 43 53"
             class="relative z-10">
            <path d="M10 22V14
                     C10 5 16 1 22 1
                     C29 1 34 6 34 14V22"
                  fill="none"
                  stroke="#204575"
                  stroke-width="6"
                  stroke-linecap="round"/>
            <rect x="2" y="20" width="39" height="32"
                  rx="5" fill="#204575"/>
        </svg>

    </div>
</div>

{{-- Form Ubah Password --}}
<form action="{{ route('security.password.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="space-y-5">

        {{-- Password Saat Ini --}}
        <div>
            <label for="current_password"
                   class="block text-[13px] font-bold mb-1"
                   style="color: #204575;">
                Password Saat Ini
            </label>

            <div class="relative">
                <div class="absolute left-3 top-1/2 -translate-y-1/2">
                    <svg width="17" height="19" viewBox="0 0 24 24"
                         fill="#204575">
                        <path d="M7 10V7a5 5 0 0 1 10 0v3h2a2 2 0 0 1 2 2v10H3V12a2 2 0 0 1 2-2h2Zm2 0h6V7a3 3 0 0 0-6 0v3Z"/>
                    </svg>
                </div>

                <input type="password"
                       id="current_password"
                       name="current_password"
                       class="form-input"
                       style="padding-left: 48px; padding-right: 45px;"
                       placeholder="Masukan password lama"
                       required>

                <button type="button"
                        onclick="togglePassword('current_password')"
                        class="absolute right-3 top-1/2 -translate-y-1/2"
                        aria-label="Tampilkan password">
                    <svg width="21" height="21" viewBox="0 0 24 24"
                         fill="none" stroke="#111827"
                         stroke-width="1.8">
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A11 11 0 0 1 12 5c5 0 8.5 4.5 9.5 7-.5 1.2-1.4 2.5-2.6 3.5"/>
                        <path d="M6.2 6.2C4.2 7.5 3 9.3 2.5 12c.8 2.1 4.2 7 9.5 7 1 0 2-.2 2.8-.5"/>
                    </svg>
                </button>
            </div>

            @error('current_password')
                <p class="text-red-500 text-[10px] mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Password Baru --}}
        <div>
            <label for="password"
                   class="block text-[13px] font-bold mb-1"
                   style="color: #204575;">
                Password Baru
            </label>

            <div class="relative">
                <div class="absolute left-3 top-1/2 -translate-y-1/2">
                    <svg width="17" height="19" viewBox="0 0 24 24"
                         fill="#204575">
                        <path d="M7 10V7a5 5 0 0 1 10 0v3h2a2 2 0 0 1 2 2v10H3V12a2 2 0 0 1 2-2h2Zm2 0h6V7a3 3 0 0 0-6 0v3Z"/>
                    </svg>
                </div>

                <input type="password"
                       id="password"
                       name="password"
                       class="form-input"
                       style="padding-left: 48px; padding-right: 45px;"
                       placeholder="Masukan password baru"
                       required>

                <button type="button"
                        onclick="togglePassword('password')"
                        class="absolute right-3 top-1/2 -translate-y-1/2"
                        aria-label="Tampilkan password">
                    <svg width="21" height="21" viewBox="0 0 24 24"
                         fill="none" stroke="#111827"
                         stroke-width="1.8">
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A11 11 0 0 1 12 5c5 0 8.5 4.5 9.5 7-.5 1.2-1.4 2.5-2.6 3.5"/>
                        <path d="M6.2 6.2C4.2 7.5 3 9.3 2.5 12c.8 2.1 4.2 7 9.5 7 1 0 2-.2 2.8-.5"/>
                    </svg>
                </button>
            </div>

            @error('password')
                <p class="text-red-500 text-[10px] mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Konfirmasi Password --}}
        <div>
            <label for="password_confirmation"
                   class="block text-[13px] font-bold mb-1"
                   style="color: #204575;">
                Konfirmasi Password
            </label>

            <div class="relative">
                <div class="absolute left-3 top-1/2 -translate-y-1/2">
                    <svg width="17" height="19" viewBox="0 0 24 24"
                         fill="#204575">
                        <path d="M7 10V7a5 5 0 0 1 10 0v3h2a2 2 0 0 1 2 2v10H3V12a2 2 0 0 1 2-2h2Zm2 0h6V7a3 3 0 0 0-6 0v3Z"/>
                    </svg>
                </div>

                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="form-input"
                       style="padding-left: 48px; padding-right: 45px;"
                       placeholder="Konfirmasi password baru"
                       required>

                <button type="button"
                        onclick="togglePassword('password_confirmation')"
                        class="absolute right-3 top-1/2 -translate-y-1/2"
                        aria-label="Tampilkan password">
                    <svg width="21" height="21" viewBox="0 0 24 24"
                         fill="none" stroke="#111827"
                         stroke-width="1.8">
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A11 11 0 0 1 12 5c5 0 8.5 4.5 9.5 7-.5 1.2-1.4 2.5-2.6 3.5"/>
                        <path d="M6.2 6.2C4.2 7.5 3 9.3 2.5 12c.8 2.1 4.2 7 9.5 7 1 0 2-.2 2.8-.5"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Informasi Password --}}
        <div class="flex items-center gap-3 rounded-2xl p-4 mt-7"
             style="background: #eaf2fd;">

            <svg width="34" height="37" viewBox="0 0 48 48"
                 class="flex-shrink-0">
                <path d="M24 3L42 10V22C42 33 34 41 24 46C14 41 6 33 6 22V10L24 3Z"
                      fill="#0788e8"/>
                <path d="M24 9L36 14V22C36 30 31 36 24 40V9Z"
                      fill="white"/>
                <path d="M24 9V40C17 36 12 30 12 22V14L24 9Z"
                      fill="#d9efff"/>
            </svg>

            <p class="text-[12px] leading-[1.5] font-bold"
               style="color: #204575;">
                Password minimal 8 karakter,
                mengandung huruf dan angka.
            </p>
        </div>

        {{-- Tombol Simpan --}}
        <div class="pt-8 px-7">
            <button type="submit"
                    class="primary-button">
                Simpan Perubahan
            </button>
        </div>

    </div>
</form>

@endsection