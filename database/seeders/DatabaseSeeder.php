<?php

namespace Database\Seeders;

use App\Models\Antrean;
use App\Models\Dokter;
use App\Models\Notification;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $petugas = User::updateOrCreate(
            ['email' => 'petugas@kliniktanjung.id'],
            [
                'name' => 'Petugas Klinik Tanjung',
                'nik' => '3202011001990001',
                'phone' => '081234567890',
                'gender' => 'Perempuan',
                'birth_date' => '1999-01-10',
                'password' => Hash::make('password123'),
                'role' => 'petugas',
                'verification_status' => 'verified',
                'email_verified_at' => now(),
            ]
        );

        $pasien = User::updateOrCreate(
            ['email' => 'karin@kliniktanjung.id'],
            [
                'name' => 'Karin',
                'nik' => '3202015505020002',
                'phone' => '085678901234',
                'gender' => 'Perempuan',
                'birth_date' => '2002-05-05',
                'password' => Hash::make('password123'),
                'role' => 'pasien',
                'verification_status' => 'pending',
                'email_verified_at' => now(),
            ]
        );

        $poliUmum = Poli::updateOrCreate(
            ['code' => 'A'],
            [
                'name' => 'Poli Umum',
                'description' => 'Pemeriksaan kesehatan umum, konsultasi keluhan harian, dan rujukan awal.',
            ]
        );

        $poliGigi = Poli::updateOrCreate(
            ['code' => 'B'],
            [
                'name' => 'Poli Gigi',
                'description' => 'Pemeriksaan kesehatan gigi dan mulut, tambal, cabut, dan pembersihan karang gigi.',
            ]
        );

        $poliKia = Poli::updateOrCreate(
            ['code' => 'C'],
            [
                'name' => 'KIA',
                'description' => 'Layanan Kesehatan Ibu dan Anak, pemeriksaan kehamilan, serta imunisasi.',
            ]
        );

        $poliLab = Poli::updateOrCreate(
            ['code' => 'D'],
            [
                'name' => 'Laboratorium',
                'description' => 'Pemeriksaan sampel darah, urin, dan penunjang medis klinik.',
            ]
        );

        $drNur = Dokter::updateOrCreate(
            ['name' => 'dr. Nur Fanany'],
            [
                'poli_id' => $poliUmum->id,
                'specialist' => 'Dokter Umum',
                'bio' => 'dr. Nur Fanany adalah dokter umum yang berpengalaman dalam memberikan pelayanan kesehatan secara profesional dan ramah.',
                'schedule_days' => 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
                'session_times' => '08.00,09.00,10.00,13.00,14.00',
            ]
        );

        Dokter::updateOrCreate(
            ['name' => 'dr. Fitri Fauziah'],
            [
                'poli_id' => $poliGigi->id,
                'specialist' => 'Dokter Gigi',
                'bio' => 'dr. Fitri Fauziah menangani perawatan gigi dan mulut pasien dengan pendekatan yang nyaman.',
                'schedule_days' => 'Senin,Rabu,Jumat',
                'session_times' => '09.00,10.30,13.00',
            ]
        );

        Antrean::updateOrCreate(
            ['queue_code' => 'A-05'],
            [
                'user_id' => $pasien->id,
                'poli_id' => $poliUmum->id,
                'dokter_id' => $drNur->id,
                'visit_date' => now()->toDateString(),
                'session_time' => 'Sesi Pagi - 10.00 WIB',
                'complaint' => 'Kontrol kesehatan rutin',
                'status' => 'scheduled',
            ]
        );

        Notification::updateOrCreate(
            [
                'user_id' => $pasien->id,
                'title' => 'Antrean Aktif Berhasil',
            ],
            [
                'message' => 'Pendaftaran janji temu Anda di Klinik Pratama Tanjung telah terdaftar (A-05).',
                'is_read' => false,
            ]
        );
    }
}