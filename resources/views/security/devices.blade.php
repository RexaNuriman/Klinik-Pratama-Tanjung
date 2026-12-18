
@extends('layouts.mobile')

@section('title', 'Perangkat Tertaut')

@section('page-heading')
    <h1 class="page-title">Perangkat Tertaut</h1>
    <p class="page-subtitle">
        Kelola perangkat yang memiliki akses<br>
        ke akun Anda.
    </p>
@endsection

@section('content')

{{-- Ilustrasi Perangkat --}}
<div class="flex justify-center mt-1 mb-5">
    <svg width="190" height="145" viewBox="0 0 190 145">

        {{-- Background --}}
        <circle cx="95" cy="73" r="66" fill="#f0f6ff"/>

        {{-- Laptop --}}
        <rect x="24" y="35" width="105" height="70"
              rx="6" fill="#204575"/>

        <rect x="30" y="41" width="93" height="57"
              rx="3" fill="#dceeff"/>

        <rect x="17" y="105" width="119" height="8"
              rx="3" fill="#204575"/>

        {{-- Tampilan layar laptop --}}
        <rect x="39" y="51" width="75" height="6"
              rx="2" fill="#0788e8"/>

        <rect x="39" y="64" width="34" height="25"
              rx="3" fill="#a9d7fa"/>

        <rect x="78" y="64" width="36" height="5"
              rx="2" fill="#a9d7fa"/>

        <rect x="78" y="73" width="28" height="5"
              rx="2" fill="#a9d7fa"/>

        <rect x="78" y="82" width="32" height="5"
              rx="2" fill="#a9d7fa"/>

        {{-- Smartphone --}}
        <rect x="120" y="47" width="43" height="81"
              rx="8" fill="#204575"/>

        <rect x="124" y="54" width="35" height="64"
              rx="4" fill="#ffffff"/>

        <rect x="134" y="59" width="15" height="3"
              rx="1.5" fill="#204575"/>

        <circle cx="141.5" cy="123" r="2"
                fill="#ffffff"/>

        {{-- Ikon centang --}}
        <circle cx="153" cy="34" r="15" fill="#0788e8"/>

        <path d="M146 34L151 39L160 29"
              stroke="white"
              stroke-width="3"
              fill="none"
              stroke-linecap="round"
              stroke-linejoin="round"/>

    </svg>
</div>

{{-- Informasi --}}
<div class="mb-5">
    <h2 class="text-[15px] font-extrabold mb-1"
        style="color: #204575;">
        Daftar Perangkat
    </h2>

    <p class="text-[10px]"
       style="color: #999999;">
        Perangkat yang pernah terhubung dengan akun Anda.
    </p>
</div>

{{-- Tombol Tambah Perangkat --}}
<a href="{{ route('security.devices.create') }}"
   class="primary-button flex items-center justify-center gap-2 mb-5">
    <span class="text-lg">+</span>
    Tambah Perangkat
</a>

{{-- Daftar Perangkat --}}
<div class="space-y-3">

    @forelse($devices as $device)

        <div class="security-card p-4">

            <div class="flex items-start gap-3">

                {{-- Ikon Perangkat --}}
                <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center flex-shrink-0">

                    @if($device->device_type === 'desktop')
                        <svg width="27" height="27" viewBox="0 0 24 24"
                             fill="none" stroke="#204575"
                             stroke-width="1.8">
                            <rect x="2" y="3" width="20" height="14"
                                  rx="2"/>
                            <path d="M8 21h8M12 17v4"/>
                        </svg>

                    @elseif($device->device_type === 'tablet')
                        <svg width="25" height="28" viewBox="0 0 24 24"
                             fill="none" stroke="#204575"
                             stroke-width="1.8">
                            <rect x="4" y="2" width="16" height="20"
                                  rx="2"/>
                            <path d="M11 18h2"/>
                        </svg>

                    @else
                        <svg width="24" height="28" viewBox="0 0 24 24"
                             fill="none" stroke="#204575"
                             stroke-width="1.8">
                            <rect x="5" y="2" width="14" height="20"
                                  rx="3"/>
                            <path d="M10 18h4"/>
                        </svg>
                    @endif

                </div>

                {{-- Detail Perangkat --}}
                <div class="flex-1 min-w-0">

                    <div class="flex items-center flex-wrap gap-2">

                        <h3 class="text-[12px] font-extrabold"
                            style="color: #204575;">
                            {{ $device->device_name }}
                        </h3>

                        @if($device->is_current)
                            <span class="rounded-full px-2 py-1 text-[9px] font-bold"
                                  style="background:#dcfce7;color:#15803d;">
                                Perangkat ini
                            </span>
                        @endif

                    </div>

                    <p class="text-[10px] mt-1"
                       style="color: #888888;">
                        {{ ucfirst($device->device_type) }}
                    </p>

                    <div class="flex items-center gap-1 mt-2">

                        <svg width="12" height="12"
                             viewBox="0 0 24 24"
                             fill="none" stroke="#0788e8"
                             stroke-width="2">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>

                        <p class="text-[9px]"
                           style="color: #999999;">
                            {{ $device->location ?? 'Lokasi tidak diketahui' }}
                        </p>
                    </div>

                    <p class="text-[9px] mt-1"
                       style="color: #999999;">
                        Aktif: {{ $device->last_active_label }}
                    </p>

                </div>
            </div>

            {{-- Aksi Perangkat --}}
            <div class="flex gap-2 mt-4 pt-3 border-t border-blue-100">

                <a href="{{ route('security.devices.edit', $device) }}"
                   class="flex-1 text-center rounded-xl py-2 text-[11px] font-bold"
                   style="background:white;color:#2f80ed;">
                    Edit
                </a>

                @if(!$device->is_current)
                    <form action="{{ route('security.devices.destroy', $device) }}"
                          method="POST"
                          class="flex-1"
                          onsubmit="return confirm('Hapus perangkat ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="w-full rounded-xl py-2 text-[11px] font-bold"
                                style="background:#fff0f0;color:#dc4545;">
                            Hapus
                        </button>
                    </form>
                @endif

            </div>

        </div>

    @empty

        <div class="security-card p-6 text-center">

            <svg width="50" height="50" viewBox="0 0 24 24"
                 fill="none" stroke="#204575"
                 stroke-width="1.5"
                 class="mx-auto mb-3">
                <rect x="2" y="3" width="20" height="14"
                      rx="2"/>
                <path d="M8 21h8M12 17v4"/>
            </svg>

            <h3 class="text-[13px] font-bold"
                style="color:#204575;">
                Belum Ada Perangkat
            </h3>

            <p class="text-[10px] mt-1"
               style="color:#999999;">
                Belum ada perangkat yang ditautkan ke akun ini.
            </p>

        </div>

    @endforelse

</div>

{{-- Keluar dari perangkat lain --}}
@if($devices->where('is_current', false)->count() > 0)

    <form action="{{ route('security.devices.logout-all') }}"
          method="POST"
          class="mt-5"
          onsubmit="return confirm('Keluarkan semua perangkat selain perangkat ini?')">
        @csrf

        <button type="submit"
                class="secondary-button">
            Keluarkan Semua Perangkat Lain
        </button>
    </form>

@endif

@endsection