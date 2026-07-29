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
            ['nama' => 'Makanan & Minuman', 'icon' => 'restaurant'],
            ['nama' => 'Kerajinan Tangan', 'icon' => 'format_paint'],
            ['nama' => 'Pakaian & Fashion', 'icon' => 'apparel'],
            ['nama' => 'Jasa & Layanan', 'icon' => 'handyman'],
            ['nama' => 'Hasil Pertanian', 'icon' => 'agriculture'],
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
