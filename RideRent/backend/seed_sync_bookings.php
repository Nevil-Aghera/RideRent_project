<?php
require 'backend/vendor/autoload.php';
$app = require_once 'backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Vehicle;
use App\Models\User;
use Carbon\Carbon;

echo "Resetting & Synchronizing 9 standard Bookings and Payments..." . PHP_EOL;

// Fetch vehicles
$corolla = Vehicle::where('name', 'like', '%Corolla%')->first();
$pulsar = Vehicle::where('name', 'like', '%Pulsar%')->first();
$creta = Vehicle::where('name', 'like', '%Creta%')->first();
$ertiga = Vehicle::where('name', 'like', '%Ertiga%')->first();
$activa = Vehicle::where('name', 'like', '%Activa%')->first();
$classic = Vehicle::where('name', 'like', '%Classic%')->first();
$defaultUser = User::where('role', 'customer')->first() ?: User::first();

$sampleData = [
    [
        'id' => 1,
        'customer_name' => 'Rahul Shah',
        'customer_phone' => '+91 98250 11223',
        'customer_email' => 'rahul.shah@gmail.com',
        'vehicle_id' => $corolla?->id ?: 245,
        'vehicle_type' => 'car',
        'route_pickup' => 'Ahmedabad',
        'route_drop' => 'Surat',
        'amount' => 2600.00,
        'deposit' => 1000.00,
        'gst' => 80.00,
        'method' => 'UPI',
        'payment_status' => 'paid',
        'booking_status' => 'confirmed',
        'transaction_id' => 'UPI_9823412089',
        'paid_at' => Carbon::now()->subDays(2),
    ],
    [
        'id' => 2,
        'customer_name' => 'Mehul Patel',
        'customer_phone' => '+91 98980 44556',
        'customer_email' => 'mehul.patel@gmail.com',
        'vehicle_id' => $pulsar?->id ?: 49,
        'vehicle_type' => 'bike',
        'route_pickup' => 'Ahmedabad',
        'route_drop' => 'Surat',
        'amount' => 1800.00,
        'deposit' => 500.00,
        'gst' => 65.00,
        'method' => 'Card',
        'payment_status' => 'paid',
        'booking_status' => 'confirmed',
        'transaction_id' => 'CARD_9921471029',
        'paid_at' => Carbon::now()->subDays(1),
    ],
    [
        'id' => 3,
        'customer_name' => 'Jay Desai',
        'customer_phone' => '+91 97265 99881',
        'customer_email' => 'jay.desai@gmail.com',
        'vehicle_id' => $creta?->id ?: 45,
        'vehicle_type' => 'car',
        'route_pickup' => 'Ahmedabad',
        'route_drop' => 'Surat',
        'amount' => 3200.00,
        'deposit' => 1000.00,
        'gst' => 110.00,
        'method' => 'Net Banking',
        'payment_status' => 'refunded',
        'booking_status' => 'cancelled',
        'transaction_id' => 'NB_8817263540',
        'paid_at' => Carbon::now()->subDays(3),
    ],
    [
        'id' => 4,
        'customer_name' => 'Neha Joshi',
        'customer_phone' => '+91 94280 55667',
        'customer_email' => 'neha.joshi@gmail.com',
        'vehicle_id' => $ertiga?->id ?: 14,
        'vehicle_type' => 'car',
        'route_pickup' => 'Ahmedabad',
        'route_drop' => 'Surat',
        'amount' => 24200.00,
        'deposit' => 2000.00,
        'gst' => 1110.00,
        'method' => 'UPI',
        'payment_status' => 'paid',
        'booking_status' => 'confirmed',
        'transaction_id' => 'UPI_5541092837',
        'paid_at' => Carbon::now()->subDays(1),
    ],
    [
        'id' => 5,
        'customer_name' => 'Nevil Aghera',
        'customer_phone' => '+91 97265 79997',
        'customer_email' => 'nevil.aghera@gmail.com',
        'vehicle_id' => $ertiga?->id ?: 14,
        'vehicle_type' => 'car',
        'route_pickup' => 'Ahmedabad',
        'route_drop' => 'Surat',
        'amount' => 24200.00,
        'deposit' => 2000.00,
        'gst' => 1110.00,
        'method' => 'UPI',
        'payment_status' => 'paid',
        'booking_status' => 'confirmed',
        'transaction_id' => 'UPI_6619283741',
        'paid_at' => Carbon::now()->subDays(1),
    ],
    [
        'id' => 6,
        'customer_name' => 'Amit Rana',
        'customer_phone' => '+91 99090 33445',
        'customer_email' => 'amit.rana@gmail.com',
        'vehicle_id' => $activa?->id ?: 48,
        'vehicle_type' => 'car',
        'route_pickup' => 'Ahmedabad',
        'route_drop' => 'Surat',
        'amount' => 2680.00,
        'deposit' => 1000.00,
        'gst' => 84.00,
        'method' => 'UPI',
        'payment_status' => 'pending',
        'booking_status' => 'pending',
        'transaction_id' => null,
        'paid_at' => null,
    ],
    [
        'id' => 7,
        'customer_name' => 'Kiran Mehta',
        'customer_phone' => '+91 98765 43210',
        'customer_email' => 'kiran.mehta@gmail.com',
        'vehicle_id' => $classic?->id ?: 47,
        'vehicle_type' => 'bike',
        'route_pickup' => 'Ahmedabad',
        'route_drop' => 'Surat',
        'amount' => 1037.00,
        'deposit' => 500.00,
        'gst' => 27.00,
        'method' => 'UPI',
        'payment_status' => 'paid',
        'booking_status' => 'confirmed',
        'transaction_id' => 'UPI_7718293041',
        'paid_at' => Carbon::now()->subHours(8),
    ],
    [
        'id' => 8,
        'customer_name' => 'Dhruv Shah',
        'customer_phone' => '+91 98240 77889',
        'customer_email' => 'dhruv.shah@gmail.com',
        'vehicle_id' => $pulsar?->id ?: 49,
        'vehicle_type' => 'bike',
        'route_pickup' => 'Ahmedabad',
        'route_drop' => 'Surat',
        'amount' => 1400.00,
        'deposit' => 500.00,
        'gst' => 45.00,
        'method' => 'Card',
        'payment_status' => 'failed',
        'booking_status' => 'cancelled',
        'transaction_id' => 'CARD_FAIL_1092',
        'paid_at' => null,
    ],
    [
        'id' => 9,
        'customer_name' => 'Nevil Aghera',
        'customer_phone' => '+91 97265 79997',
        'customer_email' => 'nevil@example.com',
        'vehicle_id' => $corolla?->id ?: 245,
        'vehicle_type' => 'car',
        'route_pickup' => 'Ahmedabad',
        'route_drop' => 'Surat',
        'amount' => 4570.00,
        'deposit' => 1000.00,
        'gst' => 170.00,
        'method' => 'UPI',
        'payment_status' => 'paid',
        'booking_status' => 'confirmed',
        'transaction_id' => 'pay_secure_mwn51cnmkdz3',
        'paid_at' => Carbon::now()->subHours(1),
    ],
];

// Clean existing tables first
\Illuminate\Support\Facades\DB::table('payments')->truncate();
\Illuminate\Support\Facades\DB::table('bookings')->truncate();

foreach ($sampleData as $item) {
    // 1. Insert Booking
    $b = new Booking();
    $b->id = $item['id'];
    $b->booking_no = $item['id'];
    $b->booking_number = 'Ride ' . $item['id'];
    $b->user_id = $defaultUser?->id ?: 2;
    $b->customer_name = $item['customer_name'];
    $b->customer_phone = $item['customer_phone'];
    $b->customer_email = $item['customer_email'];
    $b->booking_type = $item['vehicle_type'] === 'bike' ? 'self_drive' : 'with_driver';
    $b->trip_type = 'round_trip';
    $b->with_driver = $item['vehicle_type'] !== 'bike';
    $b->pickup_city = $item['route_pickup'];
    $b->pickup_location = 'SG Highway';
    $b->drop_city = $item['route_drop'];
    $b->drop_location = 'Surat Central Bay';
    $b->vehicle_id = $item['vehicle_id'];
    $b->pickup_datetime = Carbon::now()->subDays(2)->setHour(10)->setMinute(0);
    $b->dropoff_datetime = Carbon::now()->subDays(1)->setHour(10)->setMinute(0);
    $b->total_hours = 24;
    $b->total_price = $item['amount'];
    $b->security_deposit = $item['deposit'];
    $b->gst_amount = $item['gst'];
    $b->base_rent = $item['amount'] - $item['deposit'] - $item['gst'];
    $b->payment_mode = $item['method'];
    $b->payment_method = $item['method'];
    $b->payment_status = $item['payment_status'];
    $b->status = $item['booking_status'];
    $b->created_at = $item['paid_at'] ?: Carbon::now();
    $b->save();

    // 2. Insert Matching Payment
    $p = new Payment();
    $p->id = $item['id'];
    $p->booking_id = $b->id;
    $p->vehicle_type = $item['vehicle_type'];
    $p->customer_id = $defaultUser?->id ?: 2;
    $p->customer_name = $item['customer_name'];
    $p->customer_phone = $item['customer_phone'];
    $p->customer_email = $item['customer_email'];
    $p->method = $item['method'];
    $p->amount = $item['amount'];
    $p->deposit_amount = $item['deposit'];
    $p->gst_amount = $item['gst'];
    $p->currency = 'INR';
    $p->status = $item['payment_status'];
    $p->transaction_id = $item['transaction_id'];
    $p->paid_at = $item['paid_at'];
    $p->created_at = $item['paid_at'] ?: Carbon::now();
    $p->save();

    echo "Synced Ride {$item['id']}: Booking #{$b->id} <-> Payment #{$p->id} for {$item['customer_name']}" . PHP_EOL;
}

echo "Successfully synchronized! Total Bookings: " . Booking::count() . " | Total Payments: " . Payment::count() . PHP_EOL;
