<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'nik' => fn (Blueprint $table) => $table->string('nik', 20)->nullable()->unique()->after('name'),
            'phone' => fn (Blueprint $table) => $table->string('phone', 20)->nullable()->after('email'),
            'gender' => fn (Blueprint $table) => $table->string('gender', 20)->nullable()->after('phone'),
            'birth_date' => fn (Blueprint $table) => $table->date('birth_date')->nullable()->after('gender'),
            'role' => fn (Blueprint $table) => $table->string('role', 20)->default('pasien')->after('password'),
            'verification_status' => fn (Blueprint $table) => $table->string('verification_status', 20)->default('pending')->after('role'),
            'verification_note' => fn (Blueprint $table) => $table->text('verification_note')->nullable()->after('verification_status'),
        ];

        foreach ($columns as $column => $addColumn) {
            if (!Schema::hasColumn('users', $column)) {
                Schema::table('users', function (Blueprint $table) use ($addColumn) {
                    $addColumn($table);
                });
            }
        }
    }

    public function down(): void
    {
        $columns = array_filter([
            'nik',
            'phone',
            'gender',
            'birth_date',
            'role',
            'verification_status',
            'verification_note',
        ], fn (string $column) => Schema::hasColumn('users', $column));

        if ($columns !== []) {
            Schema::table('users', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};