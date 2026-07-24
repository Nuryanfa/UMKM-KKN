<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'nama_website', 'value' => 'UMKM Desa Makmur', 'type' => 'text', 'label' => 'Nama Website'],
            ['key' => 'deskripsi_website', 'value' => 'Pusat informasi dan katalog produk unggulan UMKM Desa Makmur.', 'type' => 'textarea', 'label' => 'Deskripsi Singkat'],
            ['key' => 'hero_title', 'value' => 'Dukung Produk Lokal Desa Kami', 'type' => 'text', 'label' => 'Judul Hero Section'],
            ['key' => 'hero_subtitle', 'value' => 'Temukan berbagai produk berkualitas langsung dari pengrajin dan produsen di desa kami.', 'type' => 'text', 'label' => 'Subjudul Hero'],
            ['key' => 'tentang_kami', 'value' => 'Website ini merupakan dedikasi untuk mengangkat potensi ekonomi lokal melalui digitalisasi UMKM desa.', 'type' => 'textarea', 'label' => 'Teks Tentang Kami'],
            ['key' => 'telepon', 'value' => '081234567890', 'type' => 'text', 'label' => 'Telepon'],
            ['key' => 'whatsapp', 'value' => '081234567890', 'type' => 'text', 'label' => 'WhatsApp Utama'],
            ['key' => 'email', 'value' => 'halo@umkmdesamakmur.com', 'type' => 'text', 'label' => 'Email'],
            ['key' => 'alamat', 'value' => 'Jl. Desa Makmur No. 1, Kecamatan Sejahtera, Kabupaten Damai', 'type' => 'textarea', 'label' => 'Alamat'],
            ['key' => 'facebook', 'value' => 'https://facebook.com', 'type' => 'url', 'label' => 'Link Facebook'],
            ['key' => 'instagram', 'value' => 'https://instagram.com', 'type' => 'url', 'label' => 'Link Instagram'],
            ['key' => 'footer_text', 'value' => '© ' . date('Y') . ' UMKM Desa Makmur. Dikembangkan oleh Tim KKN.', 'type' => 'text', 'label' => 'Teks Footer'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
