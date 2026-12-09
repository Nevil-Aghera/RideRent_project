<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Vehicle;

$cars = [
    'Toyota Corolla' => 'toyota-corolla',
    'Mahindra XUV700' => 'mahindra-xuv700',
    'Hyundai Creta' => 'hyundai-creta',
    'Maruti Suzuki Swift' => 'maruti-suzuki-swift',
    'Tata Nexon' => 'tata-nexon',
    'Honda City' => 'honda-city',
    'Kia Seltos' => 'kia-seltos',
    'Maruti Ertiga' => 'maruti-ertiga',
    'Mahindra Thar' => 'mahindra-thar',
    'Hyundai i20' => 'hyundai-i20',
    'Tata Punch' => 'tata-punch',
    'Toyota Innova Crysta' => 'toyota-innova-crysta',
];

$bikes = [
    'Yamaha R15' => 'yamaha-r15',
    'Honda Activa' => 'honda-activa',
    'Royal Enfield Classic 350' => 'royal-enfield-classic-350',
    'Bajaj Pulsar 150' => 'bajaj-pulsar-150',
    'KTM Duke 200' => 'ktm-duke-200',
    'TVS Jupiter' => 'tvs-jupiter',
    'Honda Shine' => 'honda-shine',
    'Royal Enfield Hunter 350' => 'royal-enfield-hunter-350',
    'Suzuki Access 125' => 'suzuki-access-125',
    'Hero Splendor' => 'hero-splendor',
    'TVS Apache RTR 160' => 'tvs-apache-rtr-160',
    'Bajaj Dominar 400' => 'bajaj-dominar-400',
];

$vehicles = Vehicle::all();
foreach ($vehicles as $v) {
    if (isset($cars[$v->name])) {
        $slug = $cars[$v->name];
        $v->image_url = "/images/vehicles/{$slug}/1-front.jpg";
        $v->images = [
            "/images/vehicles/{$slug}/1-front.jpg",
            "/images/vehicles/{$slug}/2-side.jpg",
            "/images/vehicles/{$slug}/3-rear.jpg",
            "/images/vehicles/{$slug}/4-interior.jpg",
        ];
        $v->save();
        echo "Updated DB for Car: {$v->name}\n";
    } elseif (isset($bikes[$v->name])) {
        $slug = $bikes[$v->name];
        $v->image_url = "/images/vehicles/{$slug}/1-side.jpg";
        $v->images = [
            "/images/vehicles/{$slug}/1-side.jpg",
            "/images/vehicles/{$slug}/2-front.jpg",
            "/images/vehicles/{$slug}/3-rear.jpg",
            "/images/vehicles/{$slug}/4-detail.jpg",
        ];
        $v->save();
        echo "Updated DB for Bike: {$v->name}\n";
    }
}
echo "Database synchronization completed with exact 4-image studio sets.\n";
