
@extends('layouts.mobile')

@section('title', 'Aktivitas Akun')

@section('page-heading')
    <h1 class="page-title">Aktivitas Akun</h1>
    <p class="page-subtitle">
        Kelola perangkat yang terhubung dengan akun Anda.
    </p>
@endsection

@section('content')


{{-- Ilustrasi Cloud + Shield Clock --}}
<div class="my-7 flex justify-center">
    <div class="relative w-40 h-24 flex items-center justify-center">

        {{-- Awan --}}
        <div class="w-36 h-20 bg-blue-100 rounded-full relative">
            <div class="w-16 h-16 bg-blue-100 rounded-full absolute -top-5 left-5"></div>
            <div class="w-20 h-20 bg-blue-100 rounded-full absolute -top-7 right-5"></div>
        </div>

        {{-- Perisai & Jam --}}
        <div class="absolute inset-0 flex items-center justify-center pt-1">
            <div class="w-14 h-16 bg-blue-600 rounded-b-full rounded-t-xl flex items-center justify-center shadow-sm">
                <div class="w-9 h-9 rounded-full bg-orange-100 flex items-center justify-center relative">
                    <span class="w-0.5 h-3 bg-blue-950 rounded-full absolute top-1.5 origin-bottom"></span>
                    <span class="w-2.5 h-0.5 bg-blue-950 rounded-full absolute left-4 top-4 origin-left"></span>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Filter Dropdown --}}
<form method="GET"
      action="{{ route('account.activity') }}"
      class="mb-6">

    <div class="relative inline-block">

        <select name="period"
                onchange="this.form.submit()"
                class="appearance-none bg-blue-100/90 text-blue-950 font-bold text-sm pl-4 pr-9 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">

            <option value="7_days"
                {{ ($selectedPeriod ?? '7_days') === '7_days' ? 'selected' : '' }}>
                7 Hari Terakhir
            </option>

            <option value="30_days"
                {{ ($selectedPeriod ?? '') === '30_days' ? 'selected' : '' }}>
                30 Hari Terakhir
            </option>

            <option value="all"
                {{ ($selectedPeriod ?? '') === 'all' ? 'selected' : '' }}>
                Semua Aktivitas
            </option>

        </select>

        <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-blue-950 text-xs">
            ▼
        </span>

    </div>
</form>

{{-- Timeline Aktivitas --}}
<div class="relative pl-7">

    {{-- Garis Vertikal Timeline --}}
    <div class="absolute left-2 top-3 bottom-3 w-0.5 bg-blue-200"></div>

    <div class="space-y-4">

        @forelse ($activities as $item)

            <div class="relative flex items-center">

                {{-- Titik Timeline --}}
                <span class="w-3 h-3 rounded-full bg-blue-600 ring-4 ring-white absolute"
                      style="left: -21px;">
                </span>

                {{-- Kartu Aktivitas --}}
                <div class="w-full bg-blue-50/70 border border-blue-100/80 rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3">

                    <div class="flex items-center gap-3.5 min-w-0">

                        {{-- Ikon Aktivitas --}}
                        <div class="w-10 h-10 rounded-xl bg-blue-100/80 text-blue-600 flex items-center justify-center shrink-0">

                            @if ($item['type'] === 'login')

                                {{-- Ikon Login --}}
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2.2">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                                </svg>

                            @elseif ($item['type'] === 'password')

                                {{-- Ikon Password --}}
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="currentColor"
                                     viewBox="0 0 24 24">

                                    <path fill-rule="evenodd"
                                          d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3c0-2.9-2.35-5.25-5.25-5.25zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z"
                                          clip-rule="evenodd"/>
                                </svg>

                            @else

                                {{-- Ikon Kalender --}}
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>

                            @endif

                        </div>

                        {{-- Detail Aktivitas --}}
                        <div class="min-w-0">

                            <p class="font-extrabold text-sm text-blue-950 truncate">
                                {{ $item['title'] }}
                            </p>

                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $item['datetime'] }}
                            </p>

                            <p class="text-xs text-slate-400 mt-0.5 truncate">
                                {{ $item['location'] }}
                            </p>

                        </div>

                    </div>

                    {{-- Badge Perangkat --}}
                    @if (!empty($item['device']))

                        <span class="shrink-0 bg-sky-200/90 text-blue-950 font-bold text-xs px-3 py-2 rounded-xl text-center leading-tight max-w-[84px]">
                            {{ $item['device'] }}
                        </span>

                    @endif

                </div>

            </div>

        @empty

            {{-- Jika Belum Ada Aktivitas --}}
            <div class="text-center py-10 px-4 bg-blue-50/70 rounded-2xl border border-blue-100">

                <svg class="w-10 h-10 mx-auto mb-3 text-blue-300"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.5">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>

                <p class="text-sm font-bold text-blue-950">
                    Belum Ada Aktivitas
                </p>

                <p class="text-xs text-slate-500 mt-1">
                    Aktivitas akun Anda akan ditampilkan di sini.
                </p>

            </div>

        @endforelse

    </div>
</div>

@endsection
