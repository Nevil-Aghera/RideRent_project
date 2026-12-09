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
        // 1. Roles table
        if (!Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique(); // 'super_admin', 'agent', 'customer'
                $table->string('display_name');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // 2. Modify users table
        if (\Illuminate\Support\Facades\DB::getDriverName() === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'customer'");
        }
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'city_id')) {
                $table->unsignedBigInteger('city_id')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('active')->after('city_id'); // 'active', 'disabled'
            }
        });

        // 3. Agents table
        if (!Schema::hasTable('agents')) {
            Schema::create('agents', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->unique();
                $table->string('agency_name')->nullable();
                $table->unsignedBigInteger('city_id')->nullable();
                $table->string('phone')->nullable();
                $table->text('address')->nullable();
                $table->decimal('commission_rate', 5, 2)->default(0.00);
                $table->string('status')->default('active'); // 'active', 'disabled'
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        // 4. Agent Permissions table
        if (!Schema::hasTable('agent_permissions')) {
            Schema::create('agent_permissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('agent_id');
                $table->string('module'); // 'dashboard', 'vehicles', 'customers', 'bookings', 'rides', 'cities'
                $table->boolean('can_view')->default(false);
                $table->boolean('can_add')->default(false);
                $table->boolean('can_edit')->default(false);
                $table->boolean('can_delete')->default(false);
                $table->timestamps();

                $table->unique(['agent_id', 'module']);
            });
        }

        // 5. Modify vehicles table
        Schema::table('vehicles', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicles', 'city_id')) {
                $table->unsignedBigInteger('city_id')->nullable()->after('city');
            }
            if (!Schema::hasColumn('vehicles', 'driver_available')) {
                $table->boolean('driver_available')->default(true)->after('security_deposit');
            }
            if (!Schema::hasColumn('vehicles', 'status')) {
                $table->string('status')->default('active')->after('available'); // 'active', 'inactive'
            }
            if (!Schema::hasColumn('vehicles', 'engine_cc')) {
                $table->string('engine_cc')->nullable()->after('seats');
            }
        });

        // 6. Modify bookings table
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'with_driver')) {
                $table->boolean('with_driver')->default(false)->after('booking_type');
            }
            if (!Schema::hasColumn('bookings', 'agent_id')) {
                $table->unsignedBigInteger('agent_id')->nullable()->after('vehicle_id');
            }
            if (!Schema::hasColumn('bookings', 'total_fare')) {
                $table->decimal('total_fare', 10, 2)->nullable()->after('total_price');
            }
            if (!Schema::hasColumn('bookings', 'aadhar_number')) {
                $table->string('aadhar_number')->nullable()->after('license_number');
            }
            if (!Schema::hasColumn('bookings', 'confirmed_at')) {
                $table->timestamp('confirmed_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('bookings', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable()->after('confirmed_at');
            }
            if (!Schema::hasColumn('bookings', 'cancellation_reason')) {
                $table->text('cancellation_reason')->nullable()->after('cancelled_at');
            }
        });

        // 7. Documents table
        if (!Schema::hasTable('documents')) {
            Schema::create('documents', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('document_type'); // 'aadhar_card', 'driving_license'
                $table->string('document_number')->nullable();
                $table->string('file_path');
                $table->string('original_name')->nullable();
                $table->string('mime_type')->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->string('status')->default('verified'); // 'pending', 'verified', 'rejected'
                $table->timestamps();
            });
        }

        // 8. Booking Status History table
        if (!Schema::hasTable('booking_status_history')) {
            Schema::create('booking_status_history', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id');
                $table->string('from_status')->nullable();
                $table->string('to_status');
                $table->unsignedBigInteger('changed_by_user_id')->nullable();
                $table->string('changed_by_name')->nullable();
                $table->string('changed_by_role')->nullable();
                $table->text('comment')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_status_history');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('agent_permissions');
        Schema::dropIfExists('agents');
        Schema::dropIfExists('roles');

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'with_driver', 'agent_id', 'total_fare', 'aadhar_number',
                'confirmed_at', 'cancelled_at', 'cancellation_reason'
            ]);
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn(['city_id', 'driver_available', 'status', 'engine_cc']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['city_id', 'status']);
        });
    }
};
