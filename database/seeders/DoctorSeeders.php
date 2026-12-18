<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctorsByPoli = [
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

        foreach ($doctorsByPoli as $poli => $names) {
            foreach ($names as $name) {
                $slug = Str::slug($name);

                Doctor::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $name,
                        'slug' => $slug,
                        'poli' => $poli,
                        'schedule' => null,
                        'bio' => null,
                    ]
                );
            }
        }
    }
}