<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

\Illuminate\Support\Facades\DB::statement("ALTER TABLE users ADD COLUMN role VARCHAR(50) DEFAULT 'admin' AFTER password");

echo "Added role column to users table\n";
