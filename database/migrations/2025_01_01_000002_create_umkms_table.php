<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('nama_umkm', 150);
            $table->string('slug', 160)->unique();
            $table->string('pemilik', 100);
            $table->text('deskripsi')->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('whatsapp', 20);
            $table->text('alamat')->nullable();
            $table->string('foto_umkm', 255)->nullable();
            $table->text('maps_embed')->nullable()->comment('Google Maps embed URL atau iframe');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkms');
    }
};
