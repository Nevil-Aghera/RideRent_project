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
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'customer_photo')) {
                $table->string('customer_photo')->nullable()->after('customer_email');
            }
            if (!Schema::hasColumn('bookings', 'license_image_front')) {
                $table->string('license_image_front')->nullable()->after('license_number');
            }
            if (!Schema::hasColumn('bookings', 'license_image_back')) {
                $table->string('license_image_back')->nullable()->after('license_image_front');
            }
            if (!Schema::hasColumn('bookings', 'booking_source')) {
                $table->string('booking_source')->default('offline')->after('booked_by_type');
            }
            if (!Schema::hasColumn('bookings', 'permitted_km')) {
                $table->string('permitted_km')->nullable()->after('total_hours');
            }
            if (!Schema::hasColumn('bookings', 'base_amount')) {
                $table->decimal('base_amount', 10, 2)->nullable()->after('base_rent');
            }
            if (!Schema::hasColumn('bookings', 'tax_amount')) {
                $table->decimal('tax_amount', 10, 2)->nullable()->after('gst_amount');
            }
            if (!Schema::hasColumn('bookings', 'total_amount')) {
                $table->decimal('total_amount', 10, 2)->nullable()->after('total_price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $cols = ['customer_photo', 'license_image_front', 'license_image_back', 'booking_source', 'permitted_km', 'base_amount', 'tax_amount', 'total_amount'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('bookings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
