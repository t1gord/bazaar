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
        Schema::create('products_media', function (Blueprint $table) {
            $table->unsignedBigInteger('media_id');
            $table->foreign('media_id')->references('id')->on('media_media');
            $table->unsignedInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products_products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products_media');
    }
};
