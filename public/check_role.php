<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::where('email', 'admin@umkm.com')->first();
if ($user) {
    echo "Role: " . $user->role . "\n";
    $user->role = 'admin';
    $user->save();
    echo "Set role to admin\n";
} else {
    echo "No users found\n";
}
