<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama' => 'Makanan & Minuman', 'icon' => '🍔'],
            ['nama' => 'Kerajinan Tangan', 'icon' => '🧵'],
            ['nama' => 'Pakaian & Fashion', 'icon' => '👕'],
            ['nama' => 'Jasa & Layanan', 'icon' => '🔧'],
            ['nama' => 'Hasil Pertanian', 'icon' => '🌾'],
        ];

        foreach ($categories as $index => $cat) {
            Category::create([
                'nama'      => $cat['nama'],
                'slug'      => Str::slug($cat['nama']),
                'icon'      => $cat['icon'],
                'is_active' => true,
                'urutan'    => $index + 1,
            ]);
        }
    }
}
