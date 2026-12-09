<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

// Create realistic customers if fewer than 5 exist
$customersData = [
    ['name' => 'Amit Patel', 'email' => 'amit.patel@gmail.com', 'phone' => '9825012345'],
    ['name' => 'Priya Sharma', 'email' => 'priya.sharma@yahoo.com', 'phone' => '9898023456'],
    ['name' => 'Rahul Desai', 'email' => 'rahul.desai@outlook.com', 'phone' => '9724034567'],
    ['name' => 'Neha Mehta', 'email' => 'neha.mehta@gmail.com', 'phone' => '9426045678'],
    ['name' => 'Suresh Shah', 'email' => 'suresh.shah@gmail.com', 'phone' => '9879056789'],
    ['name' => 'Ananya Joshi', 'email' => 'ananya.joshi@gmail.com', 'phone' => '9909067890'],
    ['name' => 'Kunal Varma', 'email' => 'kunal.varma@gmail.com', 'phone' => '9824078901'],
];

foreach ($customersData as $cd) {
    User::firstOrCreate(
        ['email' => $cd['email']],
        [
            'name' => $cd['name'],
            'phone' => $cd['phone'],
            'role' => 'customer',
            'password' => Hash::make('password123'),
        ]
    );
}

$allCustomers = User::where('role', 'customer')->get();
$allVehicles = Vehicle::all();

if ($allVehicles->isEmpty()) {
    echo "No vehicles found in database!\n";
    exit;
}

// Clear any existing dummy bookings to have clean realistic data
Booking::truncate();

// Create realistic bookings across the past 5 months and recent days
$bookingsPlan = [
    // 2 New / Pending orders for today
    [
        'customer' => $allCustomers->where('name', 'Amit Patel')->first() ?? $allCustomers->first(),
        'vehicle' => $allVehicles->where('name', 'Mahindra XUV700')->first() ?? $allVehicles[0],
        'days_ago' => 0,
        'hours' => 24,
        'price' => 12400,
        'status' => 'pending',
    ],
    [
        'customer' => $allCustomers->where('name', 'Priya Sharma')->first() ?? $allCustomers->first(),
        'vehicle' => $allVehicles->where('name', 'Royal Enfield Classic 350')->first() ?? $allVehicles[1],
        'days_ago' => 0,
        'hours' => 12,
        'price' => 4800,
        'status' => 'pending',
    ],
    // 3 Active / Confirmed orders (ongoing)
    [
        'customer' => $allCustomers->where('name', 'Rahul Desai')->first() ?? $allCustomers->first(),
        'vehicle' => $allVehicles->where('name', 'Toyota Corolla')->first() ?? $allVehicles[2],
        'days_ago' => 1,
        'hours' => 48,
        'price' => 9600,
        'status' => 'confirmed',
    ],
    [
        'customer' => $allCustomers->where('name', 'Neha Mehta')->first() ?? $allCustomers->first(),
        'vehicle' => $allVehicles->where('name', 'Yamaha R15')->first() ?? $allVehicles[3],
        'days_ago' => 2,
        'hours' => 18,
        'price' => 7800,
        'status' => 'confirmed',
    ],
    [
        'customer' => $allCustomers->where('name', 'Suresh Shah')->first() ?? $allCustomers->first(),
        'vehicle' => $allVehicles->where('name', 'Hyundai Creta')->first() ?? $allVehicles[4],
        'days_ago' => 3,
        'hours' => 24,
        'price' => 9600,
        'status' => 'confirmed',
    ],
    // Completed orders in current month and previous months for rich monthly revenue charts
    [
        'customer' => $allCustomers->where('name', 'Ananya Joshi')->first() ?? $allCustomers->first(),
        'vehicle' => $allVehicles->where('name', 'Toyota Corolla')->first() ?? $allVehicles[0],
        'days_ago' => 7,
        'hours' => 36,
        'price' => 7800,
        'status' => 'completed',
    ],
    [
        'customer' => $allCustomers->where('name', 'Kunal Varma')->first() ?? $allCustomers->first(),
        'vehicle' => $allVehicles->where('name', 'Mahindra Thar')->first() ?? $allVehicles[1],
        'days_ago' => 14,
        'hours' => 48,
        'price' => 14400,
        'status' => 'completed',
    ],
    [
        'customer' => $allCustomers->first(),
        'vehicle' => $allVehicles->where('name', 'Kia Seltos')->first() ?? $allVehicles[2],
        'days_ago' => 35, // Last month
        'hours' => 48,
        'price' => 16800,
        'status' => 'completed',
    ],
    [
        'customer' => $allCustomers->last(),
        'vehicle' => $allVehicles->where('name', 'Honda City')->first() ?? $allVehicles[3],
        'days_ago' => 42,
        'hours' => 24,
        'price' => 11200,
        'status' => 'completed',
    ],
    [
        'customer' => $allCustomers->first(),
        'vehicle' => $allVehicles->where('name', 'Toyota Innova Crysta')->first() ?? $allVehicles[4],
        'days_ago' => 65, // 2 months ago
        'hours' => 72,
        'price' => 24500,
        'status' => 'completed',
    ],
    [
        'customer' => $allCustomers->last(),
        'vehicle' => $allVehicles->where('name', 'Maruti Suzuki Swift')->first() ?? $allVehicles[5],
        'days_ago' => 95, // 3 months ago
        'hours' => 24,
        'price' => 8400,
        'status' => 'completed',
    ],
    [
        'customer' => $allCustomers->first(),
        'vehicle' => $allVehicles->where('name', 'KTM Duke 200')->first() ?? $allVehicles[6],
        'days_ago' => 125, // 4 months ago
        'hours' => 48,
        'price' => 9200,
        'status' => 'completed',
    ],
];

foreach ($bookingsPlan as $bp) {
    $createdAt = Carbon::now()->subDays($bp['days_ago'])->subHours(rand(1, 10));
    $pickup = $createdAt->copy()->addHours(2);
    $dropoff = $pickup->copy()->addHours($bp['hours']);

    $booking = new Booking();
    $booking->timestamps = false;
    $booking->user_id = $bp['customer']->id;
    $booking->vehicle_id = $bp['vehicle']->id;
    $booking->pickup_datetime = $pickup;
    $booking->dropoff_datetime = $dropoff;
    $booking->total_hours = $bp['hours'];
    $booking->total_price = $bp['price'];
    $booking->status = $bp['status'];
    $booking->created_at = $createdAt;
    $booking->updated_at = $createdAt;
    $booking->save();
}

echo "Successfully seeded " . Booking::count() . " real bookings and " . User::count() . " users!\n";
