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
        Schema::create('seo_filter_categories', function (Blueprint $table) {
            $table->id();
            $table->string('seo_url');
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories_categories')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->json('filter');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_filter_categories');
    }
};
