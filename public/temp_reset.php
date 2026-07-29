<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$user = \App\Models\User::where('email', 'admin@umkm.com')->first();
if ($user) {
    $user->password = \Illuminate\Support\Facades\Hash::make('admin123');
    $user->save();
    echo "Password reset to admin123";
} else {
    // Create the user if it doesn't exist just in case
    \App\Models\User::create([
        'name' => 'Administrator',
        'email' => 'admin@umkm.com',
        'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
        'is_active' => true,
    ]);
    echo "User created with admin123";
}
