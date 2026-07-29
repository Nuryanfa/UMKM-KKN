<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$count = \App\Models\Product::count();
echo "Total products: " . $count . "\n";

$product = \App\Models\Product::first();
if ($product) {
    echo "First product ID: " . $product->id . "\n";
}
