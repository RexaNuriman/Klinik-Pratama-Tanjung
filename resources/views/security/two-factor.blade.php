
@extends('layouts.mobile')

@section('title', 'Verifikasi Dua Langkah')

@section('page-heading')
    <h1 class="page-title">Verifikasi Dua Langkah</h1>
    <p class="page-subtitle">
        Tambahkan lapisan keamanan ekstra<br>
        untuk melindungi akun Anda.
    </p>
@endsection

@section('content')

{{-- Ilustrasi Perisai --}}
<div class="flex justify-center mt-2 mb-8">
    <svg width="145" height="145" viewBox="0 0 145 145">
        {{-- Lingkaran background --}}
        <circle cx="72.5" cy="72.5" r="67"
                fill="#f0f6ff"/>

        {{-- Perisai --}}
        <path d="M72.5 17L113 32V64
                 C113 91 95 111 72.5 126
                 C50 111 32 91 32 64V32L72.5 17Z"
              fill="#0788e8"/>

        <path d="M72.5 27L103 39V64
                 C103 85 89 101 72.5 113V27Z"
              fill="#ffffff"/>

        <path d="M72.5 27V113
                 C56 101 42 85 42 64V39L72.5 27Z"
              fill="#d9efff"/>

        {{-- Tanda centang --}}
        <path d="M57 68L68 79L89 55"
              fill="none"
              stroke="#0788e8"
              stroke-width="7"
              stroke-linecap="round"
              stroke-linejoin="round"/>
    </svg>
</div>

{{-- Status Keamanan --}}
<div class="security-card p-4 mb-7">

    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2">
            <svg width="20" height="22" viewBox="0 0 24 24"
                 fill="#204575">
                <path d="M12 2L21 6V12C21 18 17 21 12 23C7 21 3 18 3 12V6L12 2Z"/>
            </svg>

            <h3 class="text-[13px] font-bold"
                style="color: #204575;">
                Status Keamanan
            </h3>
        </div>

        <span class="rounded-full px-3 py-1 text-[10px] font-bold"
              style="{{ $user->two_factor_enabled
                    ? 'background:#dcfce7;color:#15803d;'
                    : 'background:#fff0d9;color:#b7791f;' }}">
            {{ $user->two_factor_enabled ? 'Aktif' : 'Belum Aktif' }}
        </span>
    </div>

    <p class="text-[11px] leading-relaxed"
       style="color: #929292;">
        {{ $user->two_factor_enabled
            ? 'Verifikasi dua langkah sudah aktif untuk akun Anda.'
            : 'Aktifkan verifikasi dua langkah untuk menambah perlindungan akun Anda.' }}
    </p>

</div>

{{-- Metode Verifikasi --}}
<h3 class="text-[14px] font-extrabold mb-4"
    style="color: #204575;">
    Metode Verifikasi
</h3>

<form action="{{ route('security.two-factor.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="space-y-3 mb-7">

        {{-- SMS --}}
        <label class="security-card flex items-center gap-3 p-4 cursor-pointer">

            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center flex-shrink-0">
                <svg width="24" height="24" viewBox="0 0 24 24"
                     fill="none" stroke="#204575"
                     stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="14"
                          rx="2"/>
                    <path d="M7 8h10M7 12h6"/>
                    <path d="M8 18l-3 3v-3"/>
                </svg>
            </div>

            <div class="flex-1">
                <p class="text-[12px] font-bold"
                   style="color: #204575;">
                    SMS
                </p>

                <p class="text-[10px] mt-1"
                   style="color: #999999;">
                    Kode verifikasi melalui SMS
                </p>
            </div>

            <input type="radio"
                   name="method"
                   value="sms"
                   class="w-4 h-4 accent-blue-600"
                   {{ $user->two_factor_method === 'sms' ? 'checked' : '' }}>
        </label>

        {{-- Authenticator --}}
        <label class="security-card flex items-center gap-3 p-4 cursor-pointer">

            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center flex-shrink-0">
                <svg width="24" height="24" viewBox="0 0 24 24"
                     fill="none" stroke="#204575"
                     stroke-width="1.8">
                    <rect x="5" y="2" width="14" height="20"
                          rx="2.5"/>
                    <path d="M9 6h6M9 17h6"/>
                    <circle cx="12" cy="11" r="2"/>
                </svg>
            </div>

            <div class="flex-1">
                <p class="text-[12px] font-bold"
                   style="color: #204575;">
                    Aplikasi Autentikator
                </p>

                <p class="text-[10px] mt-1"
                   style="color: #999999;">
                    Gunakan aplikasi autentikator
                </p>
            </div>

            <input type="radio"
                   name="method"
                   value="authenticator"
                   class="w-4 h-4 accent-blue-600"
                   {{ $user->two_factor_method === 'authenticator' ? 'checked' : '' }}>
        </label>

    </div>

    {{-- Tombol Ubah Metode --}}
    <button type="submit"
            class="primary-button">
        {{ $user->two_factor_enabled ? 'Ubah Metode' : 'Aktifkan Verifikasi' }}
    </button>

</form>

{{-- Tombol Nonaktifkan --}}
@if($user->two_factor_enabled)

    <form action="{{ route('security.two-factor.disable') }}"
          method="POST"
          class="mt-3"
          onsubmit="return confirm('Yakin ingin menonaktifkan verifikasi dua langkah?')">
        @csrf

        <button type="submit"
                class="secondary-button">
            Nonaktifkan
        </button>
    </form>

@endif

@endsection