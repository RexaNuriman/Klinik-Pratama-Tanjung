<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class clinicController extends Controller
{
    private function doctorCatalog(): array
    {
        return [
            ['name' => 'dr. Nur Fanany', 'role' => 'Poli Umum', 'poli' => 'umum', 'schedule' => 'Rabu, Kamis: 08.00-14.00', 'color' => 'blue'],
            ['name' => 'dr. Mona', 'role' => 'Poli Umum', 'poli' => 'umum', 'schedule' => 'Selasa: 14.00-17.00', 'color' => 'blue'],
            ['name' => 'dr. Dinda', 'role' => 'Poli Umum', 'poli' => 'umum', 'schedule' => 'Rabu: 17.00-20.00', 'color' => 'blue'],
            ['name' => 'dr. Choirul Mufied', 'role' => 'Penanggung Jawab Klinik', 'poli' => 'umum', 'schedule' => 'Senin-Selasa: 08.00-14.00', 'color' => 'blue'],
            ['name' => 'dr. Joko Mulyanto', 'role' => 'Dokter Umum', 'poli' => 'umum', 'schedule' => 'Senin, Kamis, Sabtu: 08.00-14.00', 'color' => 'blue'],
            ['name' => 'dr. Yudhi Wibowo', 'role' => 'Dokter Umum', 'poli' => 'umum', 'schedule' => 'Senin, Kamis, Jumat: 14.00-17.00', 'color' => 'blue'],
            ['name' => 'dr. Ratna', 'role' => 'Dokter Umum', 'poli' => 'umum', 'schedule' => 'Selasa - Rabu: 08.00-14.00', 'color' => 'blue'],
            ['name' => 'dr. Erni', 'role' => 'Dokter Umum', 'poli' => 'umum', 'schedule' => 'Selasa, Rabu, Sabtu: 14.00-17.00', 'color' => 'blue'],
            ['name' => 'dr. Anggiriani', 'role' => 'Dokter Umum', 'poli' => 'umum', 'schedule' => 'Sabtu: 08.00-14.00, Senin: 17.00-18.00', 'color' => 'blue'],
            ['name' => 'Krisnawati Wijaya', 'role' => 'Klinik Ibu & Anak (KIA)', 'poli' => 'kia', 'schedule' => '08.00 - 14.00 WIB', 'color' => 'pink'],
            ['name' => 'drg. Lilian', 'role' => 'Poli Gigi', 'poli' => 'gigi', 'schedule' => 'Senin, Rabu: 08.00-12.00', 'color' => 'green'],
            ['name' => 'drg. Taura', 'role' => 'Poli Gigi', 'poli' => 'gigi', 'schedule' => 'Selasa, Sabtu: 08.00-12.00', 'color' => 'green'],
            ['name' => 'drg. Fitri Fauziah', 'role' => 'Poli Gigi', 'poli' => 'gigi', 'schedule' => 'Kamis, Jumat: 08.00-12.00', 'color' => 'green'],
        ];
    }

    public function dashboard(Request $request)
    {
        $user = auth()->user();
        $activeQueue = $request->session()->get('active_queue');
        $notifications = $request->session()->get('notifications', []);
        $unreadNotifications = collect($notifications)->filter(function ($notif) {
            if (is_array($notif)) {
                return (bool) ($notif['unread'] ?? !($notif['read'] ?? $notif['is_read'] ?? true));
            }
            return (bool) ($notif->unread ?? !($notif->read ?? $notif->is_read ?? true));
        })->count();

        $doctors = $this->doctorCatalog();

        $stats = [
            'total_pasien'    => 19,
            'dokter_aktif'    => count($doctors),
            'jadwal_hari_ini' => 14,
        ];

        return view('dashboard', compact(
            'user',
            'activeQueue',
            'notifications',
            'unreadNotifications',
            'stats',
            'doctors'
        ));
    }

    public function explore(Request $request)
    {
        $poliMap = [
            'umum' => 'Poli Umum',
            'gigi' => 'Poli Gigi',
            'kia'  => 'KIA',
            'lab'  => 'Laboratorium',
        ];

        $selectedPoliKey = strtolower((string) $request->query('poli', ''));
        if (! array_key_exists($selectedPoliKey, $poliMap)) {
            $selectedPoliKey = '';
        }

        $selectedPoliLabel = $poliMap[$selectedPoliKey] ?? 'Semua Poli';
        $doctors = $this->doctorCatalog();

        if ($selectedPoliKey !== '') {
            $doctors = array_values(array_filter(
                $doctors,
                fn (array $doc): bool => ($doc['poli'] ?? '') === $selectedPoliKey
            ));
        }

        return view('explore', compact(
            'poliMap',
            'selectedPoliKey',
            'selectedPoliLabel',
            'doctors'
        ));
    }

    public function cekAntrean(Request $request)
    {
        return view('appointment', [
            'activeQueue' => $request->session()->get('active_queue'),
        ]);
    }

    public function appointment(Request $request)
    {
        return $this->cekAntrean($request);
    }

    public function success()
    {
        return view('success');
    }

    public function riwayat()
    {
        return view('riwayat');
    }

    public function profile()
    {
        return view('profile');
    }
}