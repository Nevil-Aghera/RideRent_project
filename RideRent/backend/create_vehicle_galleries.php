<?php
// create_vehicle_galleries.php

$vehicles = [
    // 12 Cars
    'toyota-corolla' => ['file' => 'toyota-corolla.jpg', 'type' => 'car'],
    'mahindra-xuv700' => ['file' => 'mahindra-xuv700.jpg', 'type' => 'car'],
    'hyundai-creta' => ['file' => 'hyundai-creta.jpg', 'type' => 'car'],
    'maruti-swift' => ['file' => 'maruti-swift.jpg', 'type' => 'car'],
    'tata-nexon' => ['file' => 'tata-nexon.jpg', 'type' => 'car'],
    'honda-city' => ['file' => 'honda-city.jpg', 'type' => 'car'],
    'kia-seltos' => ['file' => 'kia-seltos.jpg', 'type' => 'car'],
    'maruti-ertiga' => ['file' => 'maruti-ertiga.jpg', 'type' => 'car'],
    'mahindra-thar' => ['file' => 'mahindra-thar.jpg', 'type' => 'car'],
    'hyundai-i20' => ['file' => 'hyundai-i20.jpg', 'type' => 'car'],
    'tata-punch' => ['file' => 'tata-punch.jpg', 'type' => 'car'],
    'toyota-innova-crysta' => ['file' => 'toyota-innova-crysta.jpg', 'type' => 'car'],

    // 12 Bikes
    'yamaha-r15' => ['file' => 'yamaha-r15.jpg', 'type' => 'bike'],
    'honda-activa' => ['file' => 'honda-activa.jpg', 'type' => 'bike'],
    'royal-enfield-classic-350' => ['file' => 'royal-enfield-classic-350.jpg', 'type' => 'bike'],
    'bajaj-pulsar-150' => ['file' => 'bajaj-pulsar-150.jpg', 'type' => 'bike'],
    'ktm-duke-200' => ['file' => 'ktm-duke-200.jpg', 'type' => 'bike'],
    'tvs-jupiter' => ['file' => 'tvs-jupiter.jpg', 'type' => 'bike'],
    'honda-shine' => ['file' => 'honda-shine.jpg', 'type' => 'bike'],
    'royal-enfield-hunter-350' => ['file' => 'royal-enfield-hunter-350.jpg', 'type' => 'bike'],
    'suzuki-access-125' => ['file' => 'suzuki-access-125.jpg', 'type' => 'bike'],
    'hero-splendor' => ['file' => 'hero-splendor.jpg', 'type' => 'bike'],
    'tvs-apache-rtr-160' => ['file' => 'tvs-apache-rtr-160.jpg', 'type' => 'bike'],
    'bajaj-dominar-400' => ['file' => 'bajaj-dominar-400.jpg', 'type' => 'bike'],
];

$roots = [
    __DIR__ . '/../frontend/public/images/vehicles/',
    __DIR__ . '/public/images/vehicles/'
];

foreach ($roots as $root) {
    foreach ($vehicles as $slug => $info) {
        $folder = $root . $slug . '/';
        if (!is_dir($folder)) mkdir($folder, 0777, true);

        // 1.jpg = main vehicle image
        $mainSrc = $root . $info['file'];
        if (file_exists($mainSrc)) {
            copy($mainSrc, $folder . '1.jpg');
        }

        // Detail shots depending on car or bike
        if ($info['type'] === 'car') {
            @copy($root . 'gallery/car-interior-cockpit.jpg', $folder . '2.jpg');
            @copy($root . 'gallery/car-seating-interior.jpg', $folder . '3.jpg');
            @copy($root . 'gallery/car-alloy-wheels.jpg', $folder . '4.jpg');
            @copy($root . 'gallery/car-headlights-led.jpg', $folder . '5.jpg');
        } else {
            @copy($root . 'gallery/bike-handlebar-meter.jpg', $folder . '2.jpg');
            @copy($root . 'gallery/bike-engine-exhaust.jpg', $folder . '3.jpg');
            @copy($root . 'gallery/bike-front-headlamp.jpg', $folder . '4.jpg');
            @copy($root . 'gallery/bike-tail-lamp.jpg', $folder . '5.jpg');
        }
    }
}

echo "Created multi-photo folders for all 24 vehicles in both frontend and backend public dirs.\n";
