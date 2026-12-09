<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicles', 'is_available')) {
                $table->boolean('is_available')->default(true)->after('available')->index();
            }
            if (!Schema::hasColumn('vehicles', 'is_hidden')) {
                $table->boolean('is_hidden')->default(false)->after('is_visible')->index();
            }
        });

        // Initialize values matching existing visibility & availability status
        DB::statement("UPDATE vehicles SET is_available = CASE WHEN (available = 1 AND (availability_status = 'available' OR availability_status IS NULL)) THEN 1 ELSE 0 END");
        DB::statement("UPDATE vehicles SET is_hidden = CASE WHEN (visibility_status = 'hidden' OR is_visible = 0) THEN 1 ELSE 0 END");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            if (Schema::hasColumn('vehicles', 'is_available')) {
                $table->dropColumn('is_available');
            }
            if (Schema::hasColumn('vehicles', 'is_hidden')) {
                $table->dropColumn('is_hidden');
            }
        });
    }
};
