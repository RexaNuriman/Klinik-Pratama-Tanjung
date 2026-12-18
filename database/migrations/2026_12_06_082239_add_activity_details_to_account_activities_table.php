<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('account_activities', function (Blueprint $table) {
            if (!Schema::hasColumn('account_activities', 'title')) {
                $table->string('title')->nullable();
            }

            if (!Schema::hasColumn('account_activities', 'activity_type')) {
                $table->string('activity_type')->default('login');
            }

            if (!Schema::hasColumn('account_activities', 'location')) {
                $table->string('location')->nullable();
            }

            if (!Schema::hasColumn('account_activities', 'device_label')) {
                $table->string('device_label')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('account_activities', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'activity_type',
                'location',
                'device_label',
            ]);
        });
    }
};