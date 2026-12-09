<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'invoice_number')) {
                $table->string('invoice_number')->nullable()->after('transaction_id');
            }
            if (!Schema::hasColumn('bookings', 'invoice_path')) {
                $table->string('invoice_path')->nullable()->after('invoice_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'invoice_path')) {
                $table->dropColumn('invoice_path');
            }
            if (Schema::hasColumn('bookings', 'invoice_number')) {
                $table->dropColumn('invoice_number');
            }
        });
    }
};
