<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

class DoctorController extends Controller
{
    /**
     * Daftar dokter per poli beserta perkiraan jadwal praktik.
     */
    private function getDoctorsData(): array
    {
        $poliDoctors = [
            'Poli Umum' => [
                'dr. Nur Fanany',
                'dr. Budi Santoso',
                'dr. Mona',
                'dr. Dinda',
                'dr. Joko Mulyanto',
                'dr. Yudhi Wibowo',
                'dr. Ratna',
                'dr. Erni',
                'dr. Anggiriani',
            ],
            'Poli Gigi' => [
                'drg. Siti Aminah',
                'drg. Lilian',
                'drg. Taura',
                'drg. Fitri Fauziah',
            ],
            'KIA' => [
                'dr. Rina Wijaya, Sp.A',
                'dr. Krisnawati Wijaya',
                'dr. Andi Pratama, Sp.OG',
            ],
        ];

        $defaultSlots = ['08.00', '09.00', '10.00', '13.00', '14.00'];
        $dayPresets = [
            ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            ['Senin', 'Rabu', 'Jumat'],
            ['Selasa', 'Kamis', 'Sabtu'],
        ];

        $doctors = [];
        $index = 0;

        foreach ($poliDoctors as $poli => $names) {
            foreach ($names as $name) {
                $slug = Str::slug($name);
                $days = $dayPresets[$index % count($dayPresets)];

                $scheduleByDay = [];
                foreach ($days as $day) {
                    $scheduleByDay[$day] = $defaultSlots;
                }

                $doctors[$slug] = [
                    'id' => $index + 1,
                    'slug' => $slug,
                    'name' => $name,
                    'poli' => $poli,
                    'specialty' => $poli === 'Poli Gigi' ? 'Dokter Gigi' : ($poli === 'KIA' ? 'Kesehatan Ibu & Anak' : 'Dokter Umum'),
                    'clinic_name' => 'Klinik Pratama Tanjung',
                    'photo' => null,
                    'days' => $days,
                    'schedule' => $scheduleByDay,
                    'slots' => $defaultSlots,
                    'bio' => "{$name} bertugas di {$poli} Klinik Pratama Tanjung dan melayani konsultasi serta pemeriksaan sesuai jadwal praktik yang tersedia.",
                ];

                $index++;
            }
        }

        return $doctors;
    }

    public function index()
    {
        return view('doctors.index', [
            'doctors' => collect($this->getDoctorsData())->values(),
        ]);
    }

    public function show(string $slug)
    {
        $doctors = $this->getDoctorsData();

        abort_unless(isset($doctors[$slug]), 404);

        $doctor = $doctors[$slug];
        $allDays = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('doctors.show', [
            'doctor' => $doctor,
            'allDays' => $allDays,
        ]);
    }
}