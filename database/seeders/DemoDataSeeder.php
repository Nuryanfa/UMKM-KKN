<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $catMakanan = Category::where('nama', 'Makanan & Minuman')->first();
        $catKerajinan = Category::where('nama', 'Kerajinan Tangan')->first();

        // Buat UMKM 1
        $umkm1 = Umkm::create([
            'category_id' => $catMakanan->id,
            'nama_umkm'   => 'Dapur Bu Siti',
            'slug'        => Str::slug('Dapur Bu Siti'),
            'pemilik'     => 'Bu Siti',
            'deskripsi'   => 'Menyediakan berbagai macam makanan ringan khas desa.',
            'whatsapp'    => '081234567891',
            'alamat'      => 'RT 01 RW 02 Desa Makmur',
            'status'      => 'aktif',
        ]);

        // Produk UMKM 1
        Product::create([
            'umkm_id'     => $umkm1->id,
            'category_id' => $catMakanan->id,
            'nama_produk' => 'Keripik Pisang Manis',
            'slug'        => Str::slug('Keripik Pisang Manis ' . time()),
            'deskripsi'   => 'Keripik pisang manis gurih renyah.',
            'harga'       => 15000,
            'satuan'      => 'Bungkus',
            'is_featured' => true,
        ]);

        // Buat UMKM 2
        $umkm2 = Umkm::create([
            'category_id' => $catKerajinan->id,
            'nama_umkm'   => 'Kerajinan Bambu Pak Yanto',
            'slug'        => Str::slug('Kerajinan Bambu Pak Yanto'),
            'pemilik'     => 'Pak Yanto',
            'deskripsi'   => 'Pengrajin bambu asli desa.',
            'whatsapp'    => '081234567892',
            'alamat'      => 'RT 03 RW 01 Desa Makmur',
            'status'      => 'aktif',
        ]);

        // Produk UMKM 2
        Product::create([
            'umkm_id'     => $umkm2->id,
            'category_id' => $catKerajinan->id,
            'nama_produk' => 'Tampah Bambu',
            'slug'        => Str::slug('Tampah Bambu ' . time()),
            'deskripsi'   => 'Tampah bambu anyaman rapi.',
            'harga'       => 25000,
            'satuan'      => 'Pcs',
            'is_featured' => true,
        ]);
    }
}
