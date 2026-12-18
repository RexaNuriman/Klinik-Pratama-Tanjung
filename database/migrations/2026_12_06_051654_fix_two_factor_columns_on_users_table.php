
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'two_factor_enabled')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('two_factor_enabled')
                    ->default(false);
            });
        }

        if (!Schema::hasColumn('users', 'two_factor_method')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('two_factor_method', 20)
                    ->nullable()
                    ->default('sms');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'two_factor_enabled')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('two_factor_enabled');
            });
        }

        if (Schema::hasColumn('users', 'two_factor_method')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('two_factor_method');
            });
        }
    }
};
