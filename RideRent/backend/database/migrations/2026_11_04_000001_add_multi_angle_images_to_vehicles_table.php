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
        Schema::table('vehicles', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicles', 'main_image')) {
                $table->string('main_image', 2048)->nullable()->after('transmission');
            }
            if (!Schema::hasColumn('vehicles', 'front_image')) {
                $table->string('front_image', 2048)->nullable()->after('main_image');
            }
            if (!Schema::hasColumn('vehicles', 'side_image')) {
                $table->string('side_image', 2048)->nullable()->after('front_image');
            }
            if (!Schema::hasColumn('vehicles', 'rear_image')) {
                $table->string('rear_image', 2048)->nullable()->after('side_image');
            }
            if (!Schema::hasColumn('vehicles', 'interior_image')) {
                $table->string('interior_image', 2048)->nullable()->after('rear_image');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn([
                'main_image',
                'front_image',
                'side_image',
                'rear_image',
                'interior_image',
            ]);
        });
    }
};

