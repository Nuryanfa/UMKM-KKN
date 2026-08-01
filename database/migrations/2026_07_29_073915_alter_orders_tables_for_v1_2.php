<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop session_id (not needed anymore, or keep it?) 
            // We'll keep session_id just in case, but let's add order_code
            $table->string('order_code')->after('id')->unique();
        });

        Schema::table('order_items', function (Blueprint $table) {
            // We just need to drop product_name
            $table->dropColumn('product_name');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('order_code');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('product_name')->after('product_id');
        });
    }
};
