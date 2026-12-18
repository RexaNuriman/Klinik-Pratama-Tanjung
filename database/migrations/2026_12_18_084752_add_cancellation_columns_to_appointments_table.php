<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('status', 30)->default('booked')->after('keluhan');
            $table->string('cancellation_reason', 100)->nullable()->after('status');
            $table->text('cancellation_note')->nullable()->after('cancellation_reason');
            $table->timestamp('cancelled_at')->nullable()->after('cancellation_note');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'cancellation_reason',
                'cancellation_note',
                'cancelled_at',
            ]);
        });
    }
};