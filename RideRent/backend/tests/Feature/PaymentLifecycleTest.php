<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\NotificationLog;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\NotificationService;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $customer;
    protected Vehicle $car;
    protected Vehicle $bike;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@riderent.com',
            'password' => bcrypt('Admin@123'),
            'role' => 'super_admin',
            'status' => 'active',
            'can_accept_booking' => true,
        ]);

        $this->customer = User::create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => bcrypt('Secret@123'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $this->car = Vehicle::create([
            'name' => 'Toyota Corolla',
            'brand' => 'Toyota',
            'model' => 'Corolla',
            'type' => 'car',
            'daily_price' => 1200,
            'price_per_hour' => 60,
            'km_per_hour_included' => 10,
            'seats' => 5,
            'fuel_type' => 'Petrol',
            'transmission' => 'Auto',
            'available' => true,
            'city' => 'Ahmedabad',
            'image_url' => '/images/vehicles/toyota-corolla/1-front.jpg',
        ]);

        $this->bike = Vehicle::create([
            'name' => 'Bajaj Pulsar NS200',
            'brand' => 'Bajaj',
            'model' => 'Pulsar NS200',
            'type' => 'bike',
            'daily_price' => 600,
            'price_per_hour' => 30,
            'km_per_hour_included' => 15,
            'seats' => 2,
            'fuel_type' => 'Petrol',
            'transmission' => 'Manual',
            'available' => true,
            'city' => 'Ahmedabad',
            'image_url' => '/images/vehicles/bajaj-pulsar-ns200/1-side.jpg',
        ]);
    }

    /**
     * 1. Test Server-side financial calculation (rent x days + driver charges + deposit + 5% GST on rent & driver)
     */
    public function test_server_side_financials_calculation(): void
    {
        $paymentService = app(PaymentService::class);

        // Self-drive car for 2 days (daily: 1200, rent: 2400, deposit: 1000, GST 5% on 2400 = 120, total = 3520)
        $financialsCar = $paymentService->calculateFinancials($this->car, 2, false);
        $this->assertEquals(2400.0, $financialsCar['base_rent']);
        $this->assertEquals(0.0, $financialsCar['driver_charges']);
        $this->assertEquals(1000.0, $financialsCar['refundable_deposit']);
        $this->assertEquals(120.0, $financialsCar['gst_amount']);
        $this->assertEquals(3520.0, $financialsCar['total_amount']);

        // With driver car for 3 days (daily: 1200, rent: 3600, driver: 2400, deposit: 0, GST 5% on 6000 = 300, total = 6300)
        $financialsWithDriver = $paymentService->calculateFinancials($this->car, 3, true);
        $this->assertEquals(3600.0, $financialsWithDriver['base_rent']);
        $this->assertEquals(2400.0, $financialsWithDriver['driver_charges']);
        $this->assertEquals(0.0, $financialsWithDriver['refundable_deposit']);
        $this->assertEquals(300.0, $financialsWithDriver['gst_amount']);
        $this->assertEquals(6300.0, $financialsWithDriver['total_amount']);

        // Self-drive bike for 1 day (daily: 600, rent: 600, deposit: 500, GST 5% on 600 = 30, total = 1130)
        $financialsBike = $paymentService->calculateFinancials($this->bike, 1, false);
        $this->assertEquals(600.0, $financialsBike['base_rent']);
        $this->assertEquals(500.0, $financialsBike['refundable_deposit']);
        $this->assertEquals(30.0, $financialsBike['gst_amount']);
        $this->assertEquals(1130.0, $financialsBike['total_amount']);
    }

    /**
     * 2. Test Payment capture auto-confirms booking, locks vehicle, and logs notifications
     */
    public function test_payment_capture_confirms_booking_and_locks_vehicle(): void
    {
        $booking = Booking::create([
            'user_id' => $this->customer->id,
            'vehicle_id' => $this->car->id,
            'customer_name' => 'Rahul Shah',
            'customer_phone' => '+919825011223',
            'customer_email' => 'rahul.shah@gmail.com',
            'pickup_datetime' => Carbon::now()->addDay(),
            'dropoff_datetime' => Carbon::now()->addDays(3),
            'total_price' => 3520.00,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        $paymentService = app(PaymentService::class);
        $payment = $paymentService->capturePayment(
            $booking,
            'UPI (QR)',
            'UPI_TXN_9876543210',
            'pay_mock_12345'
        );

        $booking->refresh();
        $this->car->refresh();

        $this->assertEquals('paid', $payment->status);
        $this->assertEquals('paid', strtolower($booking->payment_status));
        $this->assertEquals('confirmed', $booking->status);
        $this->assertFalse((bool)$this->car->available, 'Vehicle should become unavailable for those dates');

        // Check notification logs
        $notificationCount = NotificationLog::where('booking_id', $booking->id)->count();
        $this->assertGreaterThanOrEqual(1, $notificationCount, 'At least 1 notification (Email/WhatsApp) should be recorded');
    }

    /**
     * 3. Test Webhook Idempotency: Duplicate webhook events must not re-process or send duplicate notifications
     */
    public function test_webhook_idempotency(): void
    {
        $booking = Booking::create([
            'user_id' => $this->customer->id,
            'vehicle_id' => $this->car->id,
            'customer_name' => 'Jay Desai',
            'customer_phone' => '+919726599881',
            'customer_email' => 'jay.desai@gmail.com',
            'pickup_datetime' => Carbon::now()->addDay(),
            'dropoff_datetime' => Carbon::now()->addDays(2),
            'total_price' => 2600.00,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        $paymentService = app(PaymentService::class);

        // First capture
        $first = $paymentService->capturePayment($booking, 'Card', 'TXN_IDEM_111', 'pay_idem_111');
        $this->assertEquals('paid', $first->status);
        $notifCountAfterFirst = NotificationLog::where('booking_id', $booking->id)->count();

        // Second duplicate capture with same txn
        $second = $paymentService->capturePayment($booking, 'Card', 'TXN_IDEM_111', 'pay_idem_111');
        $this->assertEquals('paid', $second->status);

        $notifCountAfterSecond = NotificationLog::where('booking_id', $booking->id)->count();
        $this->assertEquals($notifCountAfterFirst, $notifCountAfterSecond, 'Duplicate webhook must be idempotent and not send duplicate messages');
    }

    /**
     * 4. Test Payment failure releases vehicle lock and notifies customer
     */
    public function test_payment_failure_releases_vehicle_lock(): void
    {
        $booking = Booking::create([
            'user_id' => $this->customer->id,
            'vehicle_id' => $this->bike->id,
            'customer_name' => 'Dhruv Shah',
            'customer_phone' => '+919909033221',
            'customer_email' => 'dhruv.shah@gmail.com',
            'pickup_datetime' => Carbon::now()->addDay(),
            'dropoff_datetime' => Carbon::now()->addDays(2),
            'total_price' => 1400.00,
            'status' => 'pending',
            'payment_status' => 'pending',
            'locked_until' => Carbon::now()->addMinutes(10),
        ]);

        $paymentService = app(PaymentService::class);
        $failedPayment = $paymentService->failPayment($booking, 'Bank server timeout or card declined');

        $booking->refresh();
        $this->bike->refresh();

        $this->assertEquals('failed', $failedPayment->status);
        $this->assertEquals('failed', strtolower($booking->payment_status));
        $this->assertTrue($this->bike->available, 'Vehicle lock must be released on failure');
        $this->assertNull($booking->locked_until, 'Lock timer must be cleared');
    }

    /**
     * 5. Test Deposit Refund updates status and logs refund event
     */
    public function test_refund_deposit_updates_status(): void
    {
        $booking = Booking::create([
            'user_id' => $this->customer->id,
            'vehicle_id' => $this->car->id,
            'customer_name' => 'Mehul Patel',
            'customer_phone' => '+919898044556',
            'customer_email' => 'mehul.patel@gmail.com',
            'pickup_datetime' => Carbon::now()->subDays(2),
            'dropoff_datetime' => Carbon::now()->subDay(),
            'total_price' => 2600.00,
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'customer_id' => $this->customer->id,
            'customer_name' => 'Mehul Patel',
            'customer_phone' => '+919898044556',
            'customer_email' => 'mehul.patel@gmail.com',
            'vehicle_type' => 'car',
            'method' => 'UPI',
            'amount' => 2600.00,
            'deposit_amount' => 1000.00,
            'gst_amount' => 80.00,
            'status' => 'paid',
            'transaction_id' => 'TXN_REFUND_TEST',
            'paid_at' => Carbon::now()->subDays(2),
        ]);

        $paymentService = app(PaymentService::class);
        $refund = $paymentService->processRefund($payment, 1000.00, 'Security deposit refunded upon vehicle safe return');

        $payment->refresh();
        $this->assertEquals(1000.00, (float)$refund->amount);
        $this->assertEquals(1000.00, (float)$payment->refunded_amount);
        $this->assertEquals('partially_refunded', $payment->status);

        // Full refund test
        $refund2 = $paymentService->processRefund($payment, 1600.00, 'Remaining balance refunded');
        $payment->refresh();
        $this->assertEquals('refunded', $payment->status);
    }

    /**
     * 6. Test Admin Payments Listing & Stat Cards API
     */
    public function test_admin_payments_filter_and_stat_cards(): void
    {
        Payment::create([
            'booking_id' => 1,
            'customer_id' => $this->customer->id,
            'customer_name' => 'User One',
            'vehicle_type' => 'car',
            'amount' => 2600,
            'status' => 'paid',
        ]);

        Payment::create([
            'booking_id' => 2,
            'customer_id' => $this->customer->id,
            'customer_name' => 'User Two',
            'vehicle_type' => 'bike',
            'amount' => 1400,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->superAdmin, 'web')
            ->getJson('/api/admin/payments');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'summary' => [
                    'total_collected',
                    'pending_amount',
                    'failed_amount',
                    'refunded_amount',
                ],
                'data',
            ]);
    }
}
