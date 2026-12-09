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
        // 1. Add is_login_enabled to owners table if not exists
        Schema::table('owners', function (Blueprint $table) {
            if (!Schema::hasColumn('owners', 'is_login_enabled')) {
                $table->boolean('is_login_enabled')->default(true)->after('status')->index();
            }
        });

        // 2. Add is_login_enabled to users table if not exists
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_login_enabled')) {
                $table->boolean('is_login_enabled')->default(true)->after('status')->index();
            }
        });

        // 3. Create owner_permissions table if not exists
        if (!Schema::hasTable('owner_permissions')) {
            Schema::create('owner_permissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('module')->index(); // dashboard, vehicles, bookings, payments, customers, profile, reports, settings
                $table->boolean('can_view')->default(true);
                $table->boolean('can_add')->default(false);
                $table->boolean('can_edit')->default(false);
                $table->boolean('can_delete')->default(false);
                $table->json('actions')->nullable(); // Granular sub-permissions
                $table->timestamps();

                $table->unique(['owner_id', 'module']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owner_permissions');

        Schema::table('owners', function (Blueprint $table) {
            if (Schema::hasColumn('owners', 'is_login_enabled')) {
                $table->dropColumn('is_login_enabled');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_login_enabled')) {
                $table->dropColumn('is_login_enabled');
            }
        });
    }
};
