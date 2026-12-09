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
        // 1. Ensure Roles table has all role definitions
        if (Schema::hasTable('roles')) {
            $requiredRoles = [
                ['name' => 'super_admin', 'display_name' => 'Super Administrator', 'description' => 'Full control over the entire RideRent system.'],
                ['name' => 'user_admin', 'display_name' => 'User Administrator', 'description' => 'Restricted administrator managing permitted modules.'],
                ['name' => 'owner', 'display_name' => 'Vehicle Fleet Owner', 'description' => 'Vehicle owner managing own vehicles and bookings.'],
                ['name' => 'customer', 'display_name' => 'Customer', 'description' => 'End customer renting vehicles.'],
                ['name' => 'agent', 'display_name' => 'Agent', 'description' => 'Regional agent.'],
                ['name' => 'sub_agent', 'display_name' => 'Sub-Agent', 'description' => 'Local sub-agent.'],
            ];

            foreach ($requiredRoles as $role) {
                if (!DB::table('roles')->where('name', $role['name'])->exists()) {
                    DB::table('roles')->insert(array_merge($role, [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]));
                }
            }
        }

        // 2. Create owners table
        if (!Schema::hasTable('owners')) {
            Schema::create('owners', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->unique();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('phone')->nullable();
                $table->string('city')->nullable();
                $table->text('address')->nullable();
                $table->string('status')->default('active'); // active, blocked, inactive
                $table->string('profile_image')->nullable();
                $table->timestamps();
            });
        }

        // 3. Update vehicles table
        Schema::table('vehicles', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicles', 'owner_id')) {
                $table->unsignedBigInteger('owner_id')->nullable()->after('id')->index();
            }
            if (!Schema::hasColumn('vehicles', 'pickup_location')) {
                $table->string('pickup_location')->nullable()->after('city');
            }
            if (!Schema::hasColumn('vehicles', 'visibility_status')) {
                $table->string('visibility_status', 50)->default('visible')->after('status')->index(); // visible, hidden
            }
            if (!Schema::hasColumn('vehicles', 'is_visible')) {
                $table->boolean('is_visible')->default(true)->after('visibility_status')->index();
            }
            if (!Schema::hasColumn('vehicles', 'availability_status')) {
                $table->string('availability_status', 50)->default('available')->after('available')->index(); 
                // available, booked, maintenance, unavailable, pending_approval
            }
        });

        // 4. Update bookings table
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'owner_id')) {
                $table->unsignedBigInteger('owner_id')->nullable()->after('vehicle_id')->index();
            }
            if (!Schema::hasColumn('bookings', 'pickup_date')) {
                $table->string('pickup_date')->nullable()->after('pickup_datetime');
            }
            if (!Schema::hasColumn('bookings', 'pickup_time')) {
                $table->string('pickup_time')->nullable()->after('pickup_date');
            }
            if (!Schema::hasColumn('bookings', 'drop_date')) {
                $table->string('drop_date')->nullable()->after('dropoff_datetime');
            }
            if (!Schema::hasColumn('bookings', 'drop_time')) {
                $table->string('drop_time')->nullable()->after('drop_date');
            }
        });

        // 5. Create user_admin_permissions table
        if (!Schema::hasTable('user_admin_permissions')) {
            Schema::create('user_admin_permissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('module'); // dashboard, customers, owners, bookings, contact_messages
                $table->boolean('can_view')->default(true);
                $table->boolean('can_add')->default(false);
                $table->boolean('can_edit')->default(false);
                $table->boolean('can_delete')->default(false);
                $table->timestamps();

                $table->unique(['user_id', 'module']);
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_admin_permissions');

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'owner_id')) {
                $table->dropColumn(['owner_id', 'pickup_date', 'pickup_time', 'drop_date', 'drop_time']);
            }
        });

        Schema::table('vehicles', function (Blueprint $table) {
            if (Schema::hasColumn('vehicles', 'owner_id')) {
                $table->dropColumn(['owner_id', 'pickup_location', 'visibility_status', 'is_visible', 'availability_status']);
            }
        });

        Schema::dropIfExists('owners');
    }
};
