<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminKlinikSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kliniktanjung.id'],
            [
                'name' => 'Admin Klinik Tanjung',
                'password' => Hash::make('Admin12345!'),
                'two_factor_enabled' => true,
                'two_factor_method' => 'sms',
            ]
        );
    }
}