<?php

namespace Database\Seeders;

use App\Models\AccountActivity;
use App\Models\LinkedDevice;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SecuritySeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@kliniktanjung.id'],
            [
                'name' => 'Admin Klinik Tanjung',
                'password' => Hash::make('Password123'),
                'two_factor_enabled' => true,
                'two_factor_method' => 'sms',
            ]
        );

        if (LinkedDevice::count() === 0) {
            LinkedDevice::insert([
                [
                    'user_id' => $user->id,
                    'device_name' => 'iPhone 15',
                    'device_type' => 'mobile',
                    'location' => 'Jakarta, Indonesia',
                    'ip_address' => '114.122.10.21',
                    'last_active_label' => 'Aktif sekarang',
                    'is_current' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => $user->id,
                    'device_name' => 'Windows 11',
                    'device_type' => 'desktop',
                    'location' => 'Jakarta, Indonesia',
                    'ip_address' => '114.122.10.45',
                    'last_active_label' => '2 jam yang lalu',
                    'is_current' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => $user->id,
                    'device_name' => 'MacBook Air',
                    'device_type' => 'laptop',
                    'location' => 'Bandung, Indonesia',
                    'ip_address' => '182.1.44.89',
                    'last_active_label' => '1 hari yang lalu',
                    'is_current' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (AccountActivity::count() === 0) {
            AccountActivity::insert([
                [
                    'user_id' => $user->id,
                    'title' => 'Login Berhasil',
                    'activity_type' => 'login',
                    'location' => 'Jakarta, Indonesia',
                    'device_label' => 'iPhone 15',
                    'occurred_at' => Carbon::now()->subDays(1)->setTime(14, 32),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => $user->id,
                    'title' => 'Ubah Password',
                    'activity_type' => 'password',
                    'location' => 'Jakarta, Indonesia',
                    'device_label' => null,
                    'occurred_at' => Carbon::now()->subDays(2)->setTime(19, 20),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => $user->id,
                    'title' => 'Login Berhasil',
                    'activity_type' => 'login',
                    'location' => 'Bandung, Indonesia',
                    'device_label' => 'MacBook Air',
                    'occurred_at' => Carbon::now()->subDays(3)->setTime(10, 17),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => $user->id,
                    'title' => 'Pendaftaran Antrean',
                    'activity_type' => 'queue',
                    'location' => 'Jakarta, Indonesia',
                    'device_label' => null,
                    'occurred_at' => Carbon::now()->subDays(5)->setTime(16, 45),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}