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
        // 1. Ensure users table has all required columns
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'parent_id')) {
                $table->unsignedBigInteger('parent_id')->nullable()->after('id')->index();
            }
            if (!Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable()->after('parent_id');
            }
            if (!Schema::hasColumn('users', 'commission_percent')) {
                $table->decimal('commission_percent', 5, 2)->default(10.00)->after('city');
            }
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('active')->after('commission_percent');
            }
        });

        // 2. Ensure bookings table has booked_by_type, booked_by_id, approval_status, reject_reason, refund_status
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'booked_by_type')) {
                $table->string('booked_by_type')->default('website')->after('user_id'); // 'website', 'agent', 'sub_agent'
            }
            if (!Schema::hasColumn('bookings', 'booked_by_id')) {
                $table->unsignedBigInteger('booked_by_id')->nullable()->after('booked_by_type')->index();
            }
            if (!Schema::hasColumn('bookings', 'approval_status')) {
                $table->string('approval_status')->default('pending')->after('status'); // 'pending', 'confirmed', 'rejected', 'cancelled'
            }
            if (!Schema::hasColumn('bookings', 'reject_reason')) {
                $table->text('reject_reason')->nullable()->after('approval_status');
            }
            if (!Schema::hasColumn('bookings', 'refund_status')) {
                $table->string('refund_status')->default('none')->after('reject_reason'); // 'none', 'refund_due', 'refunded'
            }
        });

        // 3. Create dedicated commissions table
        if (!Schema::hasTable('commissions')) {
            Schema::create('commissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id')->index();
                $table->unsignedBigInteger('user_id')->index(); // Agent or Sub-agent
                $table->decimal('amount', 10, 2)->default(0.00);
                $table->decimal('percent', 5, 2)->default(10.00);
                $table->string('status')->default('unpaid')->index(); // 'unpaid', 'paid'
                $table->timestamp('paid_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // 4. Ensure activity_logs table exists
        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('user_name')->nullable();
                $table->string('user_role')->nullable();
                $table->string('action'); // 'login', 'accept', 'reject', 'create', 'edit', 'delete'
                $table->string('module')->default('system')->index();
                $table->unsignedBigInteger('entity_id')->nullable()->index();
                $table->string('entity_type')->nullable();
                $table->text('description');
                $table->string('ip')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('created_at')->useCurrent()->index();
            });
        } else {
            Schema::table('activity_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('activity_logs', 'ip')) {
                    $table->string('ip')->nullable()->after('description');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commissions');
    }
};
