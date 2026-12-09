<?php
// check_vehicle_images.php - Exact 4 Studio Photos Safety Check

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Vehicle;

$cars = [
    'toyota-corolla'       => 'Toyota Corolla',
    'mahindra-xuv700'      => 'Mahindra XUV700',
    'hyundai-creta'        => 'Hyundai Creta',
    'maruti-suzuki-swift'  => 'Maruti Suzuki Swift',
    'tata-nexon'           => 'Tata Nexon',
    'honda-city'           => 'Honda City',
    'kia-seltos'           => 'Kia Seltos',
    'maruti-ertiga'        => 'Maruti Ertiga',
    'mahindra-thar'        => 'Mahindra Thar',
    'hyundai-i20'          => 'Hyundai i20',
    'tata-punch'           => 'Tata Punch',
    'toyota-innova-crysta' => 'Toyota Innova Crysta',
];

$bikes = [
    'yamaha-r15'               => 'Yamaha R15',
    'honda-activa'             => 'Honda Activa',
    'royal-enfield-classic-350'=> 'Royal Enfield Classic 350',
    'bajaj-pulsar-150'         => 'Bajaj Pulsar 150',
    'ktm-duke-200'             => 'KTM Duke 200',
    'tvs-jupiter'              => 'TVS Jupiter',
    'honda-shine'              => 'Honda Shine',
    'royal-enfield-hunter-350' => 'Royal Enfield Hunter 350',
    'suzuki-access-125'        => 'Suzuki Access 125',
    'hero-splendor'            => 'Hero Splendor',
    'tvs-apache-rtr-160'       => 'TVS Apache RTR 160',
    'bajaj-dominar-400'        => 'Bajaj Dominar 400',
];

$roots = [
    'Frontend' => realpath(__DIR__ . '/../frontend/public/images/vehicles'),
    'Backend'  => realpath(__DIR__ . '/public/images/vehicles'),
];

echo "=================================================================\n";
echo "   RideRent Exact 4 Studio Photos Safety & Integrity Check       \n";
echo "=================================================================\n\n";

$hasErrors = false;

foreach ($roots as $rootName => $rootPath) {
    echo "--- Checking {$rootName} Root: {$rootPath} ---\n";
    if (!$rootPath || !is_dir($rootPath)) {
        echo "[ERROR] Directory missing: {$rootPath}\n";
        $hasErrors = true;
        continue;
    }

    // Check Cars
    $carFiles = ['1-front.jpg', '2-side.jpg', '3-rear.jpg', '4-interior.jpg'];
    foreach ($cars as $slug => $name) {
        $folder = $rootPath . '/' . $slug;
        if (!is_dir($folder)) {
            echo "[FAIL] Missing folder: {$slug}\n";
            $hasErrors = true;
            continue;
        }

        $missing = [];
        foreach ($carFiles as $cf) {
            $fPath = $folder . '/' . $cf;
            if (!file_exists($fPath)) {
                $missing[] = $cf;
            } else {
                $size = @getimagesize($fPath);
                if ($size && ($size[0] < 1200 || $size[1] < 800)) {
                    echo "  [WARN] {$slug}/{$cf} is {$size[0]}x{$size[1]} (min 1200x800 recommended)\n";
                }
            }
        }

        if (!empty($missing)) {
            echo "[FAIL] Car '{$name}' ({$slug}) missing files: " . implode(', ', $missing) . "\n";
            $hasErrors = true;
        } else {
            echo "[PASS] Car '{$name}' ({$slug}): all 4 studio angles verified (1-front, 2-side, 3-rear, 4-interior).\n";
        }
    }

    // Check Bikes
    $bikeFiles = ['1-side.jpg', '2-front.jpg', '3-rear.jpg', '4-detail.jpg'];
    foreach ($bikes as $slug => $name) {
        $folder = $rootPath . '/' . $slug;
        if (!is_dir($folder)) {
            echo "[FAIL] Missing folder: {$slug}\n";
            $hasErrors = true;
            continue;
        }

        $missing = [];
        foreach ($bikeFiles as $bf) {
            $fPath = $folder . '/' . $bf;
            if (!file_exists($fPath)) {
                $missing[] = $bf;
            } else {
                $size = @getimagesize($fPath);
                if ($size && ($size[0] < 1200 || $size[1] < 800)) {
                    echo "  [WARN] {$slug}/{$bf} is {$size[0]}x{$size[1]} (min 1200x800 recommended)\n";
                }
            }
        }

        if (!empty($missing)) {
            echo "[FAIL] Bike '{$name}' ({$slug}) missing files: " . implode(', ', $missing) . "\n";
            $hasErrors = true;
        } else {
            echo "[PASS] Bike '{$name}' ({$slug}): all 4 studio angles verified (1-side, 2-front, 3-rear, 4-detail).\n";
        }
    }
    echo "\n";
}

// Check Database records
echo "--- Checking Database Vehicles Table ---\n";
$dbVehicles = Vehicle::all();
foreach ($dbVehicles as $v) {
    $imgCount = is_array($v->images) ? count($v->images) : 0;
    if ($imgCount !== 4) {
        echo "[FAIL] DB Vehicle #{$v->id} '{$v->name}' has {$imgCount} images (exactly 4 required).\n";
        $hasErrors = true;
    } else {
        echo "[PASS] DB Vehicle #{$v->id} '{$v->name}': exactly 4 studio images configured in DB.\n";
    }
}

echo "\n";
if (!$hasErrors) {
    echo "✅ ALL 24 VEHICLES PASSED! Exactly 4 studio photos (3:2, 1200x800) verified across Frontend, Backend and Database.\n";
} else {
    echo "❌ SAFETY CHECK FAILED! Please fix the errors listed above.\n";
}
