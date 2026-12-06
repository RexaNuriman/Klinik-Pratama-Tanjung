<div class="mt-6">
    <h2 class="text-base font-bold text-slate-800 mb-3">Daftar Dokter</h2>

    <div class="space-y-3">
        @foreach ($doctors as $doctor)
            <div class="border border-slate-200 rounded-xl p-3.5 flex items-center justify-between gap-3 bg-white">
                <div>
                    <p class="font-bold text-sm text-slate-900">{{ $doctor['name'] }}</p>
                    <p class="text-xs text-slate-500">{{ $doctor['poli'] }} · {{ $doctor['specialty'] }}</p>
                </div>
                <a
                    href="{{ route('doctors.show', $doctor['slug']) }}"
                    class="shrink-0 bg-blue-600 text-white text-xs font-semibold px-3 py-2 rounded-lg"
                >
                    Detail Dokter
                </a>
            </div>
        @endforeach
    </div>
</div>