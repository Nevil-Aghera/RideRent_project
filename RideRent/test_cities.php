<?php
$cities = ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Gandhinagar', 'Mumbai'];
foreach ($cities as $c) {
    $carsUrl = "http://127.0.0.1:8000/api/vehicles?city=" . urlencode($c) . "&vehicle_type=car";
    $bikesUrl = "http://127.0.0.1:8000/api/vehicles?city=" . urlencode($c) . "&vehicle_type=bike";

    $carsRes = json_decode(file_get_contents($carsUrl), true);
    $bikesRes = json_decode(file_get_contents($bikesUrl), true);

    $carsCount = count($carsRes['data'] ?? []);
    $bikesCount = count($bikesRes['data'] ?? []);

    echo "$c: $carsCount Cars, $bikesCount Bikes\n";
}
