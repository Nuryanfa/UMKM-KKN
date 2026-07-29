<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::first();
if ($user) {
    echo "Email: " . $user->email . "\n";
    $user->password = \Illuminate\Support\Facades\Hash::make('password');
    $user->save();
    echo "Password reset to 'password'\n";
} else {
    echo "No users found\n";
}
