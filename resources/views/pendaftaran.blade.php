<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Janji Temu - Klinik Tanjung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f3f4f6;
        }
        .flatpickr-day.selected {
            background: #111827 !important;
            border-color: #111827 !important;
        }
    </style>
</head>
<body class="flex justify-center min-h-screen">

    <!-- Container Mobile -->
    <div class="w-full max-w-md bg-white min-h-screen shadow-xl relative flex flex-col justify-between overflow-hidden">

        <!-- Header Atas -->
        <div class="bg-[#787575] text-white px-6 pt-10 pb-16 rounded-b-3xl">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-2xl font-bold text-[#1f2937]">Halo, Karin.</h1>
                    <p class="text-xs text-[#374151] mt-1">Selamat datang di sistem informasi kesehatan.</p>
                </div>
                <button type="button" class="p-2 text-[#1f2937]" aria-label="Notifikasi">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                </button>
            </div>

            <!-- Search Bar -->
            <div class="mt-5 relative">
                <span class="absolute inset-y-0 left-3 flex items-center text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" placeholder="Cari pasien, dokter, atau menu.." class="w-full bg-[#6e6b6b] border border-gray-500 rounded-xl py-2.5 pl-10 pr-4 text-xs text-white placeholder-gray-300 focus:outline-none">
            </div>
        </div>

        <!-- Bottom Sheet Form Pendaftaran -->
        <div class="bg-white rounded-t-3xl -mt-10 px-6 pt-6 pb-24 flex-1 shadow-lg z-10">
            <h2 class="text-sm font-bold text-[#1e3a8a] mb-4">Pendaftaran Janji Temu-Klinik Tanjung</h2>
        
        @if(session('success') || session('error') || $errors->any())
        @php
            $notifText = session('success')
                ?? session('error')
                ?? $errors->first();
            $isSuccess = session()->has('success');
        @endphp

        <div id="flash-toast"
             class="fixed top-5 left-1/2 -translate-x-1/2 z-50 w-[90%] max-w-sm px-4 py-3 rounded-2xl shadow-xl text-xs font-semibold flex items-center justify-between gap-3 {{ $isSuccess ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white' }}">
            <span>{{ $notifText }}</span>
            <button type="button" onclick="document.getElementById('flash-toast')?.remove()"
                    class="text-white/80 hover:text-white font-bold" aria-label="Tutup">
                ✕
            </button>
        </div>

        <script>
            setTimeout(() => {
                const toast = document.getElementById('flash-toast');
                if (toast) toast.remove();
            }, 3500);
        </script>
    @endif
</body>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

@if ($errors->any())
    <div class="alert alert-warning">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            <form action="{{ route('appointments.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Pilih Poli -->
                <div>
                    <label for="poli" class="block text-xs font-semibold text-gray-600 mb-1.5">Pilih Poli / Layanan</label>
                    <select id="poli" name="poli" class="w-full bg-[#e5e7eb] text-gray-700 text-xs rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Poli Umum" {{ old('poli') == 'Poli Umum' ? 'selected' : '' }}>Poli Umum</option>
                        <option value="Poli Gigi" {{ old('poli') == 'Poli Gigi' ? 'selected' : '' }}>Poli Gigi</option>
                        <option value="KIA" {{ old('poli') == 'KIA' ? 'selected' : '' }}>KIA</option>
                    </select>
                </div>

                <!-- Pilih Dokter -->
                <div>
                    <label for="dokter" class="block text-xs font-semibold text-gray-600 mb-1.5">Pilih Dokter / Petugas</label>
                    <select id="dokter" name="dokter" class="w-full bg-[#e5e7eb] text-gray-700 text-xs rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="dr. Nur Fanany" data-poli="Poli Umum" {{ old('dokter') == 'dr. Nur Fanany' ? 'selected' : '' }}>dr. Nur Fanany</option>
                        <option value="dr. Budi Santoso" data-poli="Poli Umum" {{ old('dokter') == 'dr. Budi Santoso' ? 'selected' : '' }}>dr. Budi Santoso</option>
                        <option value="dr. Mona" data-poli="Poli Umum" {{ old('dokter') == 'dr. Mona' ? 'selected' : '' }}>dr. Mona</option>
                        <option value="dr. Dinda" data-poli="Poli Umum" {{ old('dokter') == 'dr. Dinda' ? 'selected' : '' }}>dr. Dinda</option>
                        <option value="dr. Joko Mulyanto" data-poli="Poli Umum" {{ old('dokter') == 'dr. Joko Mulyanto' ? 'selected' : '' }}>dr. Joko Mulyanto</option>
                        <option value="dr. Yudhi Wibowo" data-poli="Poli Umum" {{ old('dokter') == 'dr. Yudhi Wibowo' ? 'selected' : '' }}>dr. Yudhi Wibowo</option>
                        <option value="dr. Ratna" data-poli="Poli Umum" {{ old('dokter') == 'dr. Ratna' ? 'selected' : '' }}>dr. Ratna</option>
                        <option value="dr. Erni" data-poli="Poli Umum" {{ old('dokter') == 'dr. Erni' ? 'selected' : '' }}>dr. Erni</option>
                        <option value="dr. Anggiriani" data-poli="Poli Umum" {{ old('dokter') == 'dr. Anggiriani' ? 'selected' : '' }}>dr. Anggiriani</option>
                        <option value="drg. Siti Aminah" data-poli="Poli Gigi" {{ old('dokter') == 'drg. Siti Aminah' ? 'selected' : '' }}>drg. Siti Aminah</option>
                        <option value="drg. Lilian" data-poli="Poli Gigi" {{ old('dokter') == 'drg. Lilian' ? 'selected' : '' }}>drg. Lilian</option>
                        <option value="drg. Taura" data-poli="Poli Gigi" {{ old('dokter') == 'drg. Taura' ? 'selected' : '' }}>drg. Taura</option>
                        <option value="drg. Fitri Fauziah" data-poli="Poli Gigi" {{ old('dokter') == 'drg. Fitri Fauziah' ? 'selected' : '' }}>drg. Fitri Fauziah</option>
                        <option value="dr. Rina Wijaya, Sp.A" data-poli="KIA" {{ old('dokter') == 'dr. Rina Wijaya, Sp.A' ? 'selected' : '' }}>dr. Rina Wijaya, Sp.A</option>
                        <option value="dr. Krisnawati Wijaya" data-poli="KIA" {{ old('dokter') == 'dr. Krisnawati Wijaya' ? 'selected' : '' }}>dr. Krisnawati Wijaya</option>
                        <option value="dr. Andi Pratama, Sp.OG" data-poli="KIA" {{ old('dokter') == 'dr. Andi Pratama, Sp.OG' ? 'selected' : '' }}>dr. Andi Pratama, Sp.OG</option>
                    </select>
                </div>

                <!-- Tanggal Kunjungan -->
                <div>
                    <label for="tanggal_kunjungan" class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Kunjungan</label>
                    <div class="relative">
                        <input type="text" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan') }}" placeholder="dd/mm/yyyy" required class="w-full bg-[#e5e7eb] text-gray-700 text-xs rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <span class="absolute inset-y-0 right-4 flex items-center text-gray-700 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Pilih Sesi / Jam -->
                <div>
                    <label for="sesi" class="block text-xs font-semibold text-gray-600 mb-1.5">Pilih Sesi / Jam</label>
                    <select id="sesi" name="sesi" class="w-full bg-[#e5e7eb] text-gray-700 text-xs rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Sesi Pagi - 10.00 WIB" {{ old('sesi') == 'Sesi Pagi - 10.00 WIB' ? 'selected' : '' }}>Sesi Pagi - 10.00 WIB</option>
                        <option value="Sesi Siang - 13.00 WIB" {{ old('sesi') == 'Sesi Siang - 13.00 WIB' ? 'selected' : '' }}>Sesi Siang - 13.00 WIB</option>
                        <option value="Sesi Sore - 16.00 WIB" {{ old('sesi') == 'Sesi Sore - 16.00 WIB' ? 'selected' : '' }}>Sesi Sore - 16.00 WIB</option>
                    </select>
                </div>

                <!-- Keluhan -->
                <div>
                    <label for="keluhan" class="block text-xs font-semibold text-gray-600 mb-1.5">Keluhan / Catatan Medis (Opsional)</label>
                    <input type="text" id="keluhan" name="keluhan" value="{{ old('keluhan') }}" placeholder="Tuliskan keluhan atau jenis pemeriksaan.." class="w-full bg-[#e5e7eb] text-gray-700 text-xs rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2 flex justify-center">
                    <button type="submit" class="bg-[#1877f2] hover:bg-blue-700 text-white font-semibold text-xs px-10 py-3 rounded-full shadow-md transition">
                        Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>

        <!-- Bottom Navigation Bar -->
        <div class="fixed bottom-0 w-full max-w-md bg-[#1877f2] text-white px-6 py-3 rounded-b-3xl flex justify-between items-center z-20">
            <a href="{{ route('appointments.queue') }}" class="flex flex-col items-center text-[10px] font-medium">
                <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <a href="#" class="flex flex-col items-center text-[10px] opacity-80 hover:opacity-100">
                <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
                Explore
            </a>
            <a href="#" class="flex flex-col items-center text-[10px] opacity-80 hover:opacity-100">
                <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                </svg>
                Bookings
            </a>
            <a href="#" class="flex flex-col items-center text-[10px] opacity-80 hover:opacity-100">
                <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                </svg>
                Riwayat
            </a>
            <a href="#" class="flex flex-col items-center text-[10px] opacity-80 hover:opacity-100">
                <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                </svg>
                Profile
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#tanggal_kunjungan", {
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d/m/Y",
            defaultDate: "2026-10-20"
        });
    </script>
    <script>
    const poliSelect = document.getElementById('poli');
    const dokterSelect = document.getElementById('dokter');
    const allDokterOptions = Array.from(dokterSelect.options);

    function filterDokter(selectedDokter = null) {
        const selectedPoli = poliSelect.value;

        dokterSelect.innerHTML = '';

        const matchingOptions = allDokterOptions.filter(option => option.dataset.poli === selectedPoli);

        matchingOptions.forEach(option => {
            const clonedOption = option.cloneNode(true);
            if (selectedDokter && clonedOption.value === selectedDokter) {
                clonedOption.selected = true;
            }
            dokterSelect.appendChild(clonedOption);
        });
    }

    poliSelect.addEventListener('change', () => filterDokter());

    // Jalankan saat halaman pertama kali dimuat (mendukung old input saat validasi gagal)
    filterDokter("{{ old('dokter') }}");
</script>
</body>
</html>