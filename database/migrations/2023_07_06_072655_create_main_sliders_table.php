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
        Schema::create('main_sliders', function (Blueprint $table) {
            $table->id();
            $table->string("header")->nullable(false);
            $table->string("subheader")->nullable();
            $table->string("image")->nullable(false);
            $table->string("image_mobile")->nullable(false);
            $table->string("link")->nullable();
            $table->foreignId('promo_block_id')
                ->nullable()
                ->constrained('main_promo_blocks')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('main_sliders');
    }
};
