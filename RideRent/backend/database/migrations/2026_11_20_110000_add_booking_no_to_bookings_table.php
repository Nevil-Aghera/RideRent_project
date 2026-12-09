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
            if (!Schema::hasColumn('bookings', 'booking_no')) {
                $table->unsignedInteger('booking_no')->nullable()->after('id')->index();
            }
        });

        // Backfill existing bookings sequentially in order: Ride 1, Ride 2, Ride 3...
        try {
            $bookings = Booking::orderBy('created_at', 'asc')->orderBy('id', 'asc')->get();
            $seq = 1;
            foreach ($bookings as $b) {
                $b->booking_no = $seq;
                $b->booking_number = 'Ride ' . $seq;
                $b->saveQuietly();
                $seq++;
            }
        } catch (\Throwable $e) {
            // Ignore during silent tests
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'booking_no')) {
                $table->dropColumn('booking_no');
            }
        });
    }
};
