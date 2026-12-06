<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Booking - Klinik Tanjung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f3f4f6;
        }
        @keyframes popCheck {
            0% { transform: scale(0.25); opacity: 0.4; }
            70% { transform: scale(1.08); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }
        .animate-check {
            animation: popCheck 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
    </style>
</head>
<body class="flex justify-center min-h-screen">

    <!-- Container Mobile -->
    <div class="w-full max-w-md bg-white min-h-screen shadow-xl px-7 pt-8 pb-8 flex flex-col justify-between">
        
        <div>
            <!-- Tombol Back Panah Hitam -->
            <div class="mb-6">
                <a href="{{ route('home') }}" class="inline-flex items-center text-black hover:opacity-70 transition" aria-label="Kembali">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M10.828 12l4.95-4.95a1 1 0 00-1.414-1.414l-6.364 6.364a1 1 0 000 1.414l6.364 6.364a1 1 0 001.414-1.414L10.828 12z" class="hidden"/>
                        <path d="M11.707 5.293a1 1 0 010 1.414L7.414 11H19a1 1 0 110 2H7.414l4.293 4.293a1 1 0 01-1.414 1.414l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 0z"/>
                    </svg>
                </a>
            </div>

            <!-- Judul Utama -->
            <h1 class="text-center text-2xl font-extrabold tracking-wide text-[#0f2c59]">
                BOOKING BERHASIL
            </h1>

            <!-- Lingkaran Centang Hijau (Animasi membesar seperti transisi mockup) -->
            <div class="my-8 flex justify-center">
                <div class="w-36 h-36 rounded-full bg-[#74b743] flex items-center justify-center shadow-md animate-check">
                    <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" stroke-width="5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>

            <!-- Subjudul -->
            <p class="text-center text-xs font-bold text-gray-900 mb-6">
                Jadwal konsultasi anda berhasil dipesan.
            </p>

            <!-- Card Biru Muda Detail Booking -->
            <div class="bg-[#e8eff9] rounded-2xl px-5 py-4 space-y-3.5">
                
                <!-- 1. Nama Pasien -->
                <div class="flex items-center gap-3 pb-2.5 border-b border-[#0f2c59]/60">
                    <div class="text-[#0f2c59] shrink-0">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="flex-1 flex justify-between items-center text-xs">
                        <span class="font-bold text-gray-900">Nama pasien</span>
                        <span class="font-semibold text-[#0f2c59]">{{ $appointment->nama_pasien }}</span>
                    </div>
                </div>

                <!-- 2. Dokter -->
                <div class="flex items-center gap-3 pb-2.5 border-b border-[#0f2c59]/60">
                    <div class="text-[#0f2c59] shrink-0">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2a4 4 0 110 8 4 4 0 010-8zm-6 16a6 6 0 0112 0v2H6v-2zm9.5-3.5a1.5 1.5 0 100 3 1.5 1.5 0 000-3z"/>
                        </svg>
                    </div>
                    <div class="flex-1 flex justify-between items-center text-xs">
                        <span class="font-bold text-gray-900">Dokter</span>
                        <span class="font-semibold text-[#0f2c59]">{{ $appointment->dokter }}</span>
                    </div>
                </div>

                <!-- 3. Tanggal -->
                <div class="flex items-center gap-3 pb-2.5 border-b border-[#0f2c59]/60">
                    <div class="text-[#0f2c59] shrink-0">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="flex-1 flex justify-between items-center text-xs">
                        <span class="font-bold text-gray-900">Tanggal</span>
                        <span class="font-semibold text-[#0f2c59]">
                            {{ \Carbon\Carbon::parse($appointment->tanggal_kunjungan)->translatedFormat('d F Y') }}
                        </span>
                    </div>
                </div>

                <!-- 4. Jam -->
                <div class="flex items-center gap-3 pb-2.5 border-b border-[#0f2c59]/60">
                    <div class="text-[#0f2c59] shrink-0">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="flex-1 flex justify-between items-center text-xs">
                        <span class="font-bold text-gray-900">Jam</span>
                        <span class="font-semibold text-[#0f2c59]">{{ $appointment->sesi }}</span>
                    </div>
                </div>

                <!-- 5. Nomor Antrian -->
                <div class="flex items-center gap-3">
                    <div class="text-[#0f2c59] shrink-0">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm7 5a1 1 0 10-2 0v3a1 1 0 00.293.707l1.5 1.5a1 1 0 001.414-1.414L11 11.586V9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="flex-1 flex justify-between items-center text-xs">
                        <span class="font-bold text-gray-900">Nomor antrian</span>
                        <span class="font-extrabold text-[#0f2c59]">{{ $appointment->nomor_antrian }}</span>
                    </div>
                </div>

            </div>
        </div>

        <!-- Tombol Aksi Bawah -->
        <div class="mt-8 space-y-2.5">
            <a href="{{ route('appointments.queue') }}" class="block w-full text-center bg-[#007bff] hover:bg-blue-600 text-white font-bold text-xs py-3.5 rounded-full shadow-sm transition">
                Cek Antrean
            </a>
            <a href="{{ route('home') }}" class="block w-full text-center bg-[#efefef] hover:bg-gray-200 text-gray-900 font-bold text-xs py-3.5 rounded-full transition">
                Kembali ke Beranda
            </a>

            <!-- Aksi CRUD (Edit & Batalkan) -->
            <div class="pt-2 flex justify-center items-center gap-4 text-[11px]">
                <a href="{{ route('appointments.edit', $appointment) }}" class="text-amber-600 font-semibold hover:underline">
                    Edit Jadwal
                </a>
                <span class="text-gray-300">|</span>
                <form action="{{ route('appointments.destroy', $appointment) }}" method="POST" onsubmit="return confirm('Batalkan booking ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 font-semibold hover:underline">
                        Batalkan Booking
                    </button>
                </form>
            </div>
        </div>

    </div>

</body>
</html>