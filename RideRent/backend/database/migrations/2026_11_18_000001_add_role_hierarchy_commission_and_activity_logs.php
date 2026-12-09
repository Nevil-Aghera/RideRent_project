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
        // 1. Update users table with role hierarchy columns
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'parent_id')) {
                $table->unsignedBigInteger('parent_id')->nullable()->after('role')->index();
            }
            if (!Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable()->after('city_id');
            }
            if (!Schema::hasColumn('users', 'commission_percent')) {
                $table->decimal('commission_percent', 5, 2)->default(10.00)->after('status');
            }
            if (!Schema::hasColumn('users', 'can_accept_booking')) {
                $table->boolean('can_accept_booking')->default(false)->after('commission_percent');
            }
            if (!Schema::hasColumn('users', 'can_create_booking')) {
                $table->boolean('can_create_booking')->default(true)->after('can_accept_booking');
            }
            if (!Schema::hasColumn('users', 'can_view_reports')) {
                $table->boolean('can_view_reports')->default(true)->after('can_create_booking');
            }
        });

        // 2. Update bookings table with created_by, agent/sub-agent, and commission columns
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('user_id')->index();
            }
            if (!Schema::hasColumn('bookings', 'sub_agent_id')) {
                $table->unsignedBigInteger('sub_agent_id')->nullable()->after('agent_id')->index();
            }
            if (!Schema::hasColumn('bookings', 'drop_city')) {
                $table->string('drop_city')->nullable()->after('pickup_location');
            }
            if (!Schema::hasColumn('bookings', 'drop_location')) {
                $table->string('drop_location')->nullable()->after('drop_city');
            }
            if (!Schema::hasColumn('bookings', 'payment_mode')) {
                $table->string('payment_mode')->default('online')->after('total_fare'); // 'online', 'cash', 'upi'
            }
            if (!Schema::hasColumn('bookings', 'payment_status')) {
                $table->string('payment_status')->default('PAID')->after('payment_mode'); // 'PAID', 'PENDING', 'refund_pending', 'REFUNDED'
            }
            if (!Schema::hasColumn('bookings', 'commission_amount')) {
                $table->decimal('commission_amount', 10, 2)->default(0.00)->after('payment_status');
            }
            if (!Schema::hasColumn('bookings', 'sub_agent_commission_amount')) {
                $table->decimal('sub_agent_commission_amount', 10, 2)->default(0.00)->after('commission_amount');
            }
            if (!Schema::hasColumn('bookings', 'commission_status')) {
                $table->string('commission_status')->default('pending')->after('sub_agent_commission_amount')->index(); // 'pending', 'payable', 'paid', 'cancelled'
            }
            if (!Schema::hasColumn('bookings', 'commission_paid_at')) {
                $table->timestamp('commission_paid_at')->nullable()->after('commission_status');
            }
            if (!Schema::hasColumn('bookings', 'commission_notes')) {
                $table->text('commission_notes')->nullable()->after('commission_paid_at');
            }
        });

        // 3. Create activity_logs table for audit trail
        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('user_name')->nullable();
                $table->string('user_role')->nullable();
                $table->string('action'); // e.g. 'created_booking', 'accepted_booking', 'rejected_booking', 'commission_paid', 'created_sub_agent'
                $table->string('module')->default('system')->index(); // 'bookings', 'agents', 'commission', 'auth'
                $table->unsignedBigInteger('entity_id')->nullable()->index();
                $table->string('entity_type')->nullable();
                $table->text('description');
                $table->string('ip_address')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('created_at')->useCurrent()->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'created_by',
                'sub_agent_id',
                'drop_city',
                'drop_location',
                'payment_mode',
                'payment_status',
                'commission_amount',
                'sub_agent_commission_amount',
                'commission_status',
                'commission_paid_at',
                'commission_notes',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'parent_id',
                'city',
                'commission_percent',
                'can_accept_booking',
                'can_create_booking',
                'can_view_reports',
            ]);
        });
    }
};
