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
        // 1. Add is_blocked to users if not present
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'is_blocked')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_blocked')->default(false)->after('role');
            });
        }

        // 2. Add approval_status to vehicles if not present
        if (Schema::hasTable('vehicles') && !Schema::hasColumn('vehicles', 'approval_status')) {
            Schema::table('vehicles', function (Blueprint $table) {
                $table->enum('approval_status', ['approved', 'pending', 'rejected'])->default('approved')->after('available');
            });
        }

        // 3. Add is_read to contact_messages if not present
        if (Schema::hasTable('contact_messages') && !Schema::hasColumn('contact_messages', 'is_read')) {
            Schema::table('contact_messages', function (Blueprint $table) {
                $table->boolean('is_read')->default(false)->after('message');
            });
        }

        // 4. Create cities table if missing
        if (!Schema::hasTable('cities')) {
            Schema::create('cities', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('state');
                $table->string('status')->default('active'); // active / inactive
                $table->timestamps();
            });
        }

        // 5. Create areas table if missing
        if (!Schema::hasTable('areas')) {
            Schema::create('areas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('city_id')->constrained('cities')->onDelete('cascade');
                $table->string('name');
                $table->string('pincode')->nullable();
                $table->string('pickup_point')->nullable();
                $table->timestamps();
            });
        }

        // 6. Create settings table if missing
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('areas');
        Schema::dropIfExists('cities');
        Schema::dropIfExists('settings');

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'is_blocked')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_blocked');
            });
        }

        if (Schema::hasTable('vehicles') && Schema::hasColumn('vehicles', 'approval_status')) {
            Schema::table('vehicles', function (Blueprint $table) {
                $table->dropColumn('approval_status');
            });
        }

        if (Schema::hasTable('contact_messages') && Schema::hasColumn('contact_messages', 'is_read')) {
            Schema::table('contact_messages', function (Blueprint $table) {
                $table->dropColumn('is_read');
            });
        }
    }
};
