<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'      => 'Administrator',
            'email'     => 'admin@umkm.com',
            'password'  => Hash::make('admin123'),
            'role'      => 'superadmin',
            'is_active' => true,
        ]);
    }
}
