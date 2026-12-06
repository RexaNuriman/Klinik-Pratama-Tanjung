<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dokter - {{ $doctor['name'] }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex justify-center">
    <div class="w-full max-w-md bg-white min-h-screen p-6 shadow-sm">
        {{-- Tombol Kembali --}}
        <a href="{{ url()->previous() }}" class="inline-flex items-center text-slate-900 text-2xl font-bold mb-4">
            &larr;
        </a>

        <h1 class="text-2xl font-extrabold text-blue-950 mb-5">Detail Dokter</h1>

        {{-- Kartu Profil Dokter --}}
        <div class="bg-blue-50/80 rounded-2xl p-4 flex items-center gap-4 mb-6">
            <div class="w-20 h-24 rounded-xl bg-white shrink-0 overflow-hidden flex items-center justify-center border border-slate-200">
                @if (!empty($doctor['photo']))
                    <img src="{{ asset('storage/' . $doctor['photo']) }}" alt="{{ $doctor['name'] }}" class="w-full h-full object-cover">
                @endif
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-blue-950">
                    {{ $doctor['name'] }}
                </h2>
                <span class="inline-block bg-blue-200/70 text-blue-950 text-xs font-semibold px-3 py-1 rounded-full mt-1">
                    {{ $doctor['specialty'] }}
                </span>
                <p class="text-xs text-slate-600 mt-2.5">
                    🏥 {{ $doctor['clinic_name'] }}
                </p>
            </div>
        </div>

        {{-- Jadwal Praktik --}}
        <div class="mb-6">
            <h3 class="text-base font-extrabold text-blue-950 mb-3">📅 Jadwal Praktik</h3>

            <div class="flex flex-wrap gap-2 mb-4" id="day-buttons">
                @foreach ($allDays as $day)
                    @php
                        $isAvailableDay = in_array($day, $doctor['days'] ?? []);
                        $isDefaultActive = $day === ($doctor['days'][0] ?? null);
                    @endphp
                    <button
                        type="button"
                        data-day="{{ $day }}"
                        @disabled(! $isAvailableDay)
                        class="day-btn px-3 py-1 rounded-full text-xs font-semibold transition
                            @if (! $isAvailableDay)
                                bg-slate-100 text-slate-400 cursor-not-allowed
                            @elseif ($isDefaultActive)
                                bg-blue-600 text-white
                            @else
                                bg-blue-100 text-blue-950
                            @endif"
                    >
                        {{ $day }}
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-3 gap-2.5" id="slot-buttons">
                @foreach ($doctor['slots'] ?? [] as $index => $slot)
                    <button
                        type="button"
                        data-slot="{{ $slot }}"
                        class="slot-btn py-2 px-3 rounded-full text-xs font-semibold border transition {{ $index === 0 ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-blue-950 border-slate-300' }}"
                    >
                        {{ $slot }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Tentang Dokter --}}
        <div class="bg-blue-50/80 rounded-2xl p-4">
            <h3 class="text-sm font-extrabold text-blue-950 mb-2">ⓘ Tentang Dokter</h3>
            <p class="text-xs leading-relaxed text-blue-950/90">
                {{ $doctor['bio'] }}
            </p>
        </div>
    </div>

    <script>
        document.querySelectorAll('.day-btn:not(:disabled)').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.day-btn:not(:disabled)').forEach(b => {
                    b.className = 'day-btn px-3 py-1 rounded-full text-xs font-semibold transition bg-blue-100 text-blue-950';
                });
                btn.className = 'day-btn px-3 py-1 rounded-full text-xs font-semibold transition bg-blue-600 text-white';
            });
        });

        document.querySelectorAll('.slot-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.slot-btn').forEach(b => {
                    b.className = 'slot-btn py-2 px-3 rounded-full text-xs font-semibold border transition bg-white text-blue-950 border-slate-300';
                });
                btn.className = 'slot-btn py-2 px-3 rounded-full text-xs font-semibold border transition bg-blue-600 text-white border-blue-600';
            });
        });
    </script>
</body>
</html>