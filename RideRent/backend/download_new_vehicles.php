<?php
// download_new_vehicles.php

$downloads = [
    // Cars
    'honda-city.jpg' => 'https://upload.wikimedia.org/wikipedia/commons/a/a9/2022_Honda_City_ZX_i-VTEC_%28India%29_front_view_%28cropped%29.jpg',
    'maruti-ertiga.jpg' => 'https://upload.wikimedia.org/wikipedia/commons/f/f5/Suzuki_Ertiga%2C_MPV_front_view.jpg',
    'hyundai-i20.jpg' => 'https://upload.wikimedia.org/wikipedia/commons/f/fe/2020_Hyundai_i20_1.5_Asta_%28O%29_Diesel_%28India%29_front_view.png',
    'tata-punch.jpg' => 'https://upload.wikimedia.org/wikipedia/commons/1/1e/2021_Tata_Punch_Creative_%28India%29_front_view_01.png',

    // Bikes
    'bajaj-pulsar-150.jpg' => 'https://upload.wikimedia.org/wikipedia/commons/5/59/Bajaj_Pulsar_150%2C_2003.jpg',
    'honda-shine.jpg' => 'https://upload.wikimedia.org/wikipedia/commons/7/72/Honda_Shine.JPG',
    'suzuki-access-125.jpg' => 'https://upload.wikimedia.org/wikipedia/commons/7/78/Suzuki_Access_125%2C_2023.jpg',
    'hero-splendor.jpg' => 'https://upload.wikimedia.org/wikipedia/commons/5/52/Hero_Splendor_XTEC_2022.png',
    'tvs-apache-rtr-160.jpg' => 'https://upload.wikimedia.org/wikipedia/commons/e/ea/Apache_RTR_160.jpg',
    'bajaj-dominar-400.jpg' => 'https://upload.wikimedia.org/wikipedia/commons/d/d4/Dominar_400_Naked_cruiser.jpg',
];

$feDir = __DIR__ . '/../frontend/public/images/vehicles/';
$beDir = __DIR__ . '/public/images/vehicles/';

if (!is_dir($feDir)) mkdir($feDir, 0777, true);
if (!is_dir($beDir)) mkdir($beDir, 0777, true);

$options = [
    'http' => [
        'method' => 'GET',
        'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) RideRent/1.0\r\nAccept: image/*\r\n"
    ]
];
$context = stream_context_create($options);

foreach ($downloads as $filename => $url) {
    echo "Downloading {$filename}...\n";
    $content = @file_get_contents($url, false, $context);
    if ($content && strlen($content) > 1000) {
        file_put_contents($feDir . $filename, $content);
        file_put_contents($beDir . $filename, $content);
        echo "Successfully saved {$filename} (" . strlen($content) . " bytes)\n";
    } else {
        echo "Failed or empty download for {$filename} from {$url}\n";
    }
}
echo "Download script completed.\n";
