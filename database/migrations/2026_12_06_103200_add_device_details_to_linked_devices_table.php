<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('linked_devices', function (Blueprint $table) {
            if (!Schema::hasColumn('linked_devices', 'device_name')) {
                $table->string('device_name')->nullable();
            }

            if (!Schema::hasColumn('linked_devices', 'device_type')) {
                $table->string('device_type')->nullable();
            }

            if (!Schema::hasColumn('linked_devices', 'location')) {
                $table->string('location')->nullable();
            }

            if (!Schema::hasColumn('linked_devices', 'ip_address')) {
                $table->string('ip_address', 45)->nullable();
            }

            if (!Schema::hasColumn('linked_devices', 'last_active_label')) {
                $table->string('last_active_label')->nullable();
            }

            if (!Schema::hasColumn('linked_devices', 'is_current')) {
                $table->boolean('is_current')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('linked_devices', function (Blueprint $table) {
            $columns = [
                'device_name',
                'device_type',
                'location',
                'ip_address',
                'last_active_label',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('linked_devices', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};