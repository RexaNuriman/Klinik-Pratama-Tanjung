
@extends('layouts.mobile')

@section('title', 'Aktivitas Akun')

@section('page-heading')
    <h1 class="page-title">Aktivitas Akun</h1>
    <p class="page-subtitle">
        Pantau aktivitas terbaru pada akun Anda.
    </p>
@endsection

@section('content')

{{-- Banner Aktivitas Akun --}}
<div class="security-card mb-5">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center shrink-0">
            <svg class="w-8 h-8 text-blue-900" fill="none"
                 stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="1.7" stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <div>
            <h2 class="text-base font-bold text-gray-800">
                Aktivitas Akun
            </h2>
            <p class="text-xs text-gray-500 mt-1">
                Periksa riwayat penggunaan akun Anda.
            </p>
        </div>
    </div>
</div>

{{-- Filter Periode --}}
<div class="mb-5">
    <h2 class="text-base font-bold text-gray-800 mb-3">
        Filter Aktivitas
    </h2>

    <form action="{{ route('security.activities') }}"
          method="GET"
          class="security-card">

        <label class="block text-sm font-semibold text-gray-700 mb-2">
            Periode Aktivitas
        </label>

        <div class="flex gap-2">
            <select name="days" class="form-input flex-1 min-w-0">
                <option value="7" {{ ($days ?? 7) == 7 ? 'selected' : '' }}>
                    7 Hari Terakhir
                </option>
                <option value="14" {{ ($days ?? 7) == 14 ? 'selected' : '' }}>
                    14 Hari Terakhir
                </option>
                <option value="30" {{ ($days ?? 7) == 30 ? 'selected' : '' }}>
                    30 Hari Terakhir
                </option>
            </select>

            <button type="submit" class="primary-button px-4">
                Terapkan
            </button>
        </div>
    </form>
</div>

{{-- Daftar Aktivitas --}}
<div class="mb-3">
    <h2 class="text-base font-bold text-gray-800">
        Riwayat Aktivitas
    </h2>
    <p class="text-xs text-gray-500 mt-1">
        Daftar waktu aktivitas akun Anda.
    </p>
</div>

<div class="space-y-3">

    @forelse($activities as $activity)

        <div class="security-card">
            <div class="flex items-center gap-3">

                <div class="w-11 h-11 rounded-xl bg-blue-100
                            flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-blue-900"
                         fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"
                                stroke-width="1.8"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M12 7v5l3 2"/>
                    </svg>
                </div>

                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-sm text-gray-800">
                        Aktivitas Akun
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Waktu aktivitas tercatat
                    </p>

                    <p class="text-xs text-blue-700 font-medium mt-2">
                        {{ $activity->occurred_at
                            ? \Carbon\Carbon::parse($activity->occurred_at)->format('d M Y, H:i')
                            : '-' }}
                    </p>
                </div>

                <svg class="w-5 h-5 text-gray-400 shrink-0"
                     fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M9 5l7 7-7 7"/>
                </svg>

            </div>
        </div>

    @empty

        <div class="security-card text-center py-8">
            <div class="w-16 h-16 rounded-full bg-blue-100
                        flex items-center justify-center mx-auto mb-3">
                <svg class="w-8 h-8 text-blue-900"
                     fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"
                            stroke-width="1.8"/>
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M12 7v5l3 2"/>
                </svg>
            </div>

            <h3 class="font-bold text-gray-800">
                Belum Ada Aktivitas
            </h3>

            <p class="text-sm text-gray-500 mt-2">
                Belum terdapat riwayat aktivitas pada periode ini.
            </p>
        </div>

    @endforelse

</div>

@endsection
