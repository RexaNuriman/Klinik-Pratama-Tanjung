<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Dokter</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex justify-center">
    <div class="w-full max-w-md bg-white min-h-screen p-6 shadow-sm">
        <a href="{{ url('/') }}" class="inline-flex items-center text-slate-900 text-2xl font-bold mb-4">
            &larr;
        </a>
        <h1 class="text-xl font-extrabold text-blue-950 mb-4">Daftar Dokter</h1>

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
</body>
</html>