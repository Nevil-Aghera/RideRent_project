<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (!Schema::hasColumn('bookings', 'trip_type')) {
                    $table->string('trip_type', 30)->default('round_trip')->after('booking_type');
                }
                if (!Schema::hasColumn('bookings', 'return_pickup_city_id')) {
                    $table->unsignedBigInteger('return_pickup_city_id')->nullable()->after('drop_city');
                }
                if (!Schema::hasColumn('bookings', 'return_drop_city_id')) {
                    $table->unsignedBigInteger('return_drop_city_id')->nullable()->after('return_pickup_city_id');
                }
                if (!Schema::hasColumn('bookings', 'return_pickup_city')) {
                    $table->string('return_pickup_city', 100)->nullable()->after('return_drop_city_id');
                }
                if (!Schema::hasColumn('bookings', 'return_drop_city')) {
                    $table->string('return_drop_city', 100)->nullable()->after('return_pickup_city');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                $columns = ['trip_type', 'return_pickup_city_id', 'return_drop_city_id', 'return_pickup_city', 'return_drop_city'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('bookings', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
