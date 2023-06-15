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
        Schema::create('user_favorite_products', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable(false)
                ->constrained('users')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreignId('product_id')
                ->nullable(false)
                ->constrained('products_products')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->unique(['user_id', 'product_id'], 'user_product');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_favorite_products');
    }
};
