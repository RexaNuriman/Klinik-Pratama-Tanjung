
@extends('layouts.mobile')

@section('title', 'Keamanan')
@section('page-heading')
    <h1 class="page-title">Keamanan</h1>
@endsection

@section('content')

{{-- Banner Keamanan Akun --}}
<div class="flex items-center gap-4 rounded-2xl p-4 mb-9"
     style="background: #eaf2fd; min-height: 105px;">

    <div class="flex-shrink-0 w-[76px] h-[76px] rounded-full bg-white flex items-center justify-center">
        <svg width="48" height="48" viewBox="0 0 48 48">
            <path d="M24 3L42 10V22C42 33 34 41 24 46C14 41 6 33 6 22V10L24 3Z"
                  fill="#0788e8"/>
            <path d="M24 9L36 14V22C36 30 31 36 24 40V9Z"
                  fill="#ffffff"/>
            <path d="M24 9V40C17 36 12 30 12 22V14L24 9Z"
                  fill="#d9efff"/>
            <path d="M12 23H36" stroke="#0788e8" stroke-width="1.5"/>
        </svg>
    </div>

    <div class="flex-1 min-w-0">
        <h2 class="font-extrabold text-[19px] leading-tight"
            style="color: #204575;">
            Keamanan Akun
        </h2>

        <p class="text-[10px] leading-[1.5] mt-1"
           style="color: #929292;">
            Kelola keamanan akun Anda
            untuk pengalaman yang lebih aman.
        </p>
    </div>
</div>

{{-- Daftar Pengaturan Keamanan --}}
<div class="space-y-[17px]">

    {{-- Ubah Password --}}
    <a href="{{ route('security.password') }}"
       class="security-card flex items-center gap-4 px-4 py-4"
       style="min-height: 77px;">

        <div class="flex-shrink-0">
            <svg width="28" height="34" viewBox="0 0 28 34"
                 fill="#204575">
                <path d="M7 13V9a7 7 0 0 1 14 0v4h2a3 3 0 0 1 3 3v14H2V16a3 3 0 0 1 3-3h2Zm3 0h8V9a4 4 0 0 0-8 0v4Z"/>
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <h3 class="text-[13px] font-extrabold"
                style="color: #204575;">
                Ubah Password
            </h3>

            <p class="text-[10px] leading-[1.5] mt-1"
               style="color: #999999;">
                Ganti password akun anda
                <br>secara berkala.
            </p>
        </div>

        <span class="text-2xl font-light text-gray-500">›</span>
    </a>

    {{-- Verifikasi Dua Langkah --}}
    <a href="{{ route('security.two-factor') }}"
       class="security-card flex items-center gap-4 px-4 py-4"
       style="min-height: 77px;">

        <div class="flex-shrink-0">
            <svg width="25" height="35" viewBox="0 0 25 35"
                 fill="#204575">
                <rect x="2" y="1" width="21" height="33"
                      rx="5"/>
                <circle cx="12.5" cy="29" r="1.5"
                        fill="white"/>
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <h3 class="text-[13px] font-extrabold"
                style="color: #204575;">
                Verifikasi Dua Langkah
            </h3>

            <p class="text-[10px] leading-[1.5] mt-1"
               style="color: #999999;">
                Tambahkan lapisan
                <br>keamanan ekstra.
            </p>
        </div>

        <span class="text-2xl font-light text-gray-500">›</span>
    </a>

    {{-- Perangkat Terhubung --}}
    <a href="{{ route('security.devices') }}"
       class="security-card flex items-center gap-4 px-4 py-4"
       style="min-height: 77px;">

        <div class="flex-shrink-0">
            <svg width="30" height="29" viewBox="0 0 30 29"
                 fill="#204575">
                <rect x="2" y="2" width="26" height="19"
                      rx="2.5"/>
                <path d="M0 23H30V25H0Z"/>
                <path d="M11 26H19V28H11Z"/>
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <h3 class="text-[13px] font-extrabold"
                style="color: #204575;">
                Perangkat Terhubung
            </h3>

            <p class="text-[10px] leading-[1.5] mt-1"
               style="color: #999999;">
                Lihat perangkat yang login
                <br>ke akun Anda.
            </p>
        </div>

        <span class="text-2xl font-light text-gray-500">›</span>
    </a>

    {{-- Aktivitas Akun --}}
    <a href="{{ route('account.activity') }}"
       class="security-card flex items-center gap-4 px-4 py-4"
       style="min-height: 77px;">

        <div class="flex-shrink-0">
            <svg width="30" height="34" viewBox="0 0 30 34">
                <path d="M15 1L28 6V15C28 23 22 29 15 33C8 29 2 23 2 15V6L15 1Z"
                      fill="#204575"/>
                <path d="M8 16L13 21L22 11"
                      stroke="white"
                      stroke-width="3"
                      fill="none"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <h3 class="text-[13px] font-extrabold"
                style="color: #204575;">
                Aktivitas Akun
            </h3>

            <p class="text-[10px] leading-[1.5] mt-1"
               style="color: #999999;">
                Pantau aktivitas terbaru
                <br>pada akun Anda.
            </p>
        </div>

        <span class="text-2xl font-light text-gray-500">›</span>
    </a>

</div>

@endsection