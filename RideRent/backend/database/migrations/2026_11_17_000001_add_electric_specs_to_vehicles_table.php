<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('vehicles')) {
            Schema::table('vehicles', function (Blueprint $table) {
                if (!Schema::hasColumn('vehicles', 'battery_capacity_kwh')) {
                    $table->decimal('battery_capacity_kwh', 6, 2)->nullable();
                }
                if (!Schema::hasColumn('vehicles', 'charging_time_hours')) {
                    $table->decimal('charging_time_hours', 5, 2)->nullable();
                }
                if (!Schema::hasColumn('vehicles', 'is_electric')) {
                    $table->boolean('is_electric')->default(false);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('vehicles')) {
            Schema::table('vehicles', function (Blueprint $table) {
                $table->dropColumn(['battery_capacity_kwh', 'charging_time_hours', 'is_electric']);
            });
        }
    }
};
