<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('status');
            $table->string('tahun_berdiri', 4)->nullable()->after('is_verified');
            $table->text('kisah_usaha')->nullable()->after('tahun_berdiri');
            $table->string('jam_operasional', 100)->nullable()->after('kisah_usaha');
        });
    }

    public function down(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->dropColumn(['is_verified', 'tahun_berdiri', 'kisah_usaha', 'jam_operasional']);
        });
    }
};
