1<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 150)->nullable();
            $table->string('deskripsi', 255)->nullable();
            $table->string('foto', 255);
            $table->string('link_url', 255)->nullable()->comment('URL tujuan saat banner diklik');
            $table->boolean('is_active')->default(true);
            $table->smallInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'urutan'], 'idx_banners_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
