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
        // 1. Ensure bookings table has financial & lock columns
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'security_deposit')) {
                $table->decimal('security_deposit', 10, 2)->default(0.00)->after('total_price');
            }
            if (!Schema::hasColumn('bookings', 'gst_amount')) {
                $table->decimal('gst_amount', 10, 2)->default(0.00)->after('security_deposit');
            }
            if (!Schema::hasColumn('bookings', 'base_rent')) {
                $table->decimal('base_rent', 10, 2)->default(0.00)->after('gst_amount');
            }
            if (!Schema::hasColumn('bookings', 'driver_charges')) {
                $table->decimal('driver_charges', 10, 2)->default(0.00)->after('base_rent');
            }
            if (!Schema::hasColumn('bookings', 'transaction_id')) {
                $table->string('transaction_id')->nullable()->after('payment_mode')->index();
            }
            if (!Schema::hasColumn('bookings', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('transaction_id');
            }
            if (!Schema::hasColumn('bookings', 'locked_until')) {
                $table->timestamp('locked_until')->nullable()->after('dropoff_datetime')->index();
            }
            if (!Schema::hasColumn('bookings', 'notification_preference')) {
                $table->string('notification_preference')->default('both')->after('locked_until'); // 'both', 'email', 'whatsapp'
            }
        });

        // 2. Create payments table if not exists
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id')->index();
                $table->string('vehicle_type')->default('car')->index(); // 'car', 'bike'
                $table->unsignedBigInteger('customer_id')->nullable()->index();
                $table->string('customer_name')->nullable();
                $table->string('customer_phone')->nullable();
                $table->string('customer_email')->nullable();
                $table->string('gateway')->default('razorpay'); // 'razorpay', 'cashfree', 'manual'
                $table->string('gateway_order_id')->nullable()->index();
                $table->string('gateway_payment_id')->nullable()->index();
                $table->string('transaction_id')->nullable()->index();
                $table->string('method')->default('UPI'); // 'UPI', 'Card', 'Net Banking', 'Cash'
                $table->decimal('amount', 10, 2)->default(0.00);
                $table->decimal('deposit_amount', 10, 2)->default(0.00);
                $table->decimal('gst_amount', 10, 2)->default(0.00);
                $table->string('currency', 10)->default('INR');
                $table->string('status', 30)->default('pending')->index(); // 'paid', 'pending', 'failed', 'refunded', 'partially_refunded'
                $table->text('failure_reason')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->decimal('refunded_amount', 10, 2)->default(0.00);
                $table->timestamps();

                $table->index(['booking_id', 'status']);
                $table->index(['created_at']);
            });
        }

        // 3. Create refunds table if not exists
        if (!Schema::hasTable('refunds')) {
            Schema::create('refunds', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('payment_id')->index();
                $table->unsignedBigInteger('booking_id')->index();
                $table->decimal('amount', 10, 2)->default(0.00);
                $table->text('reason')->nullable();
                $table->string('type', 30)->default('deposit'); // 'deposit', 'cancellation', 'manual'
                $table->string('status', 30)->default('processed'); // 'processed', 'pending', 'failed'
                $table->unsignedBigInteger('processed_by')->nullable();
                $table->timestamp('processed_at')->nullable();
                $table->timestamps();

                $table->index(['payment_id', 'status']);
                $table->index(['created_at']);
            });
        }

        // 4. Create notifications table if not exists
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('channel', 20)->default('email')->index(); // 'email', 'whatsapp'
                $table->string('template', 50)->default('booking_confirmation'); // 'booking_confirmation', 'payment_failed', 'refund_processed', 'pickup_reminder'
                $table->string('recipient')->nullable();
                $table->string('status', 30)->default('sent')->index(); // 'sent', 'failed', 'pending'
                $table->integer('retry_count')->default(0);
                $table->text('error')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();

                $table->index(['booking_id', 'status']);
                $table->index(['created_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('payments');

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'security_deposit',
                'gst_amount',
                'base_rent',
                'driver_charges',
                'transaction_id',
                'payment_method',
                'locked_until',
                'notification_preference',
            ]);
        });
    }
};
