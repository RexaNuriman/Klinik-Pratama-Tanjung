<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountActivityController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', '7_days');

        $activities = [
            [
                'id' => 1,
                'type' => 'login',
                'title' => 'Login Berhasil',
                'datetime' => '24 Nov 2025 • 14:32',
                'location' => 'Jakarta, Indonesia',
                'device' => 'iPhone 15',
                'days_ago' => 12,
            ],
            [
                'id' => 2,
                'type' => 'password',
                'title' => 'Ubah Password',
                'datetime' => '24 Nov 2025 • 19:20',
                'location' => 'Jakarta, Indonesia',
                'device' => null,
                'days_ago' => 12,
            ],
            [
                'id' => 3,
                'type' => 'login',
                'title' => 'Login Berhasil',
                'datetime' => '20 Nov 2025 • 10:23',
                'location' => 'Bandung, Indonesia',
                'device' => 'MacBook Air',
                'days_ago' => 16,
            ],
            [
                'id' => 4,
                'type' => 'booking',
                'title' => 'Pendafatran Antrean',
                'datetime' => '18 Nov 2025 • 16:45',
                'location' => 'Pendaftaran, Indonesia',
                'device' => null,
                'days_ago' => 18,
            ],
        ];

        $maxDays = match ($period) {
            '30_days' => 30,
            'all' => 9999,
            default => 7,
        };

        // Jika ingin langsung memfilter berdasarkan days_ago, aktifkan baris di bawah ini:
        // $filteredActivities = array_values(array_filter($activities, fn($item) => $item['days_ago'] <= $maxDays));

        return view('account.activity', [
            'activities' => $activities,
            'selectedPeriod' => $period,
        ]);
    }
}