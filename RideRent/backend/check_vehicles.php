<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$vehicles = App\Models\Vehicle::all();
foreach ($vehicles as $v) {
    echo "ID: {$v->id} | {$v->name} | Img: {$v->image_url}\n";
    echo "Images: " . json_encode($v->images) . "\n---\n";
}
