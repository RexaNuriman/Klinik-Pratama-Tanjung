<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 20)->nullable()->unique()->after('name');
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('gender', 20)->nullable()->after('phone');
            $table->date('birth_date')->nullable()->after('gender');
            $table->string('role', 20)->default('pasien')->after('password'); // pasien | petugas
            $table->string('verification_status', 20)->default('pending')->after('role'); // pending | verified | rejected
            $table->text('verification_note')->nullable()->after('verification_status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nik',
                'phone',
                'gender',
                'birth_date',
                'role',
                'verification_status',
                'verification_note',
            ]);
        });
    }
};