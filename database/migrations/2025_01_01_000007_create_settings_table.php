<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique()->comment('Nama konfigurasi, misal: nama_website');
            $table->text('value')->nullable()->comment('Nilai konfigurasi');
            $table->string('type', 20)->default('text')->comment('text | image | textarea | url');
            $table->string('label', 100)->nullable()->comment('Label tampil di form admin');
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
