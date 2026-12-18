
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('account_activities', 'occurred_at')) {
            Schema::table('account_activities', function (Blueprint $table) {
                $table->timestamp('occurred_at')->nullable();
            });

            // Mengisi tanggal aktivitas lama dari created_at.
            DB::table('account_activities')
                ->whereNull('occurred_at')
                ->update([
                    'occurred_at' => DB::raw('created_at')
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('account_activities', 'occurred_at')) {
            Schema::table('account_activities', function (Blueprint $table) {
                $table->dropColumn('occurred_at');
            });
        }
    }
};