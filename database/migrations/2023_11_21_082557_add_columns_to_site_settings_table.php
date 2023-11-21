<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
           $table->string('min_delivery_price')->nullable();
           $table->string('min_count_buy')->nullable();
           $table->string('max_shipping_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('min_delivery_price');
            $table->dropColumn('min_count_buy');
            $table->dropColumn('max_shipping_time');
        });
    }
};
