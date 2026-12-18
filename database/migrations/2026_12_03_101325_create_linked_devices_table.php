
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('linked_devices', 'is_current')) {
            Schema::table('linked_devices', function (Blueprint $table) {
                $table->boolean('is_current')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('linked_devices', 'is_current')) {
            Schema::table('linked_devices', function (Blueprint $table) {
                $table->dropColumn('is_current');
            });
        }
    }
};
