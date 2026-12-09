<?php

use App\Models\Booking;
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
            if (!Schema::hasColumn('bookings', 'booking_number')) {
                $table->string('booking_number', 30)->nullable()->after('id')->index();
            }
            if (!Schema::hasColumn('bookings', 'customer_name')) {
                $table->string('customer_name')->nullable()->after('created_by');
            }
            if (!Schema::hasColumn('bookings', 'customer_phone')) {
                $table->string('customer_phone')->nullable()->after('customer_name');
            }
            if (!Schema::hasColumn('bookings', 'customer_email')) {
                $table->string('customer_email')->nullable()->after('customer_phone');
            }
            if (!Schema::hasColumn('bookings', 'booking_type')) {
                $table->string('booking_type')->default('self_drive')->after('customer_email');
            }
            if (!Schema::hasColumn('bookings', 'pickup_city')) {
                $table->string('pickup_city')->nullable()->after('with_driver');
            }
            if (!Schema::hasColumn('bookings', 'pickup_location')) {
                $table->string('pickup_location')->nullable()->after('pickup_city');
            }
            if (!Schema::hasColumn('bookings', 'license_number')) {
                $table->string('license_number')->nullable()->after('drop_location');
            }
            if (!Schema::hasColumn('bookings', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }
        });

        // Normalize all existing booking IDs to #BK001, #BK002 ...
        $allBookings = Booking::orderBy('id', 'asc')->get();
        $i = 1;
        foreach ($allBookings as $b) {
            $formattedNumber = '#BK' . str_pad($i, 3, '0', STR_PAD_LEFT);
            $b->booking_number = $formattedNumber;
            if (empty($b->approval_status)) {
                $b->approval_status = $b->status ?: 'pending';
            }
            if (empty($b->booked_by_type)) {
                $b->booked_by_type = 'website';
            }
            $b->saveQuietly();
            $i++;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'booking_number')) {
                $table->dropColumn('booking_number');
            }
        });
    }
};
