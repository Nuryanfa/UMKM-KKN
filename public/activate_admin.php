<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::first();
echo "User: " . $user->email . "\n";
echo "Role: " . $user->role . "\n";
echo "Active: " . $user->is_active . "\n";
$user->is_active = 1;
$user->save();
echo "Set active to 1\n";
