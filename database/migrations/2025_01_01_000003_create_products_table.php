<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained('umkms')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('nama_produk', 200);
            $table->string('slug', 220)->unique();
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 0)->nullable()->comment('NULL = Hubungi Kami');
            $table->string('satuan', 30)->nullable()->comment('kg, pcs, ikat, bungkus, dll');
            $table->enum('stok_status', ['tersedia', 'habis'])->default('tersedia');
            $table->string('foto_produk', 255)->nullable()->comment('Foto utama produk');
            $table->boolean('is_featured')->default(false)->comment('Produk unggulan di homepage');
            $table->boolean('is_active')->default(true);
            $table->smallInteger('urutan')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['umkm_id', 'category_id', 'is_active'], 'idx_products_filter');
            $table->index(['is_featured', 'is_active'], 'idx_products_featured');
            $table->index(['nama_produk', 'is_active'], 'idx_products_search');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
