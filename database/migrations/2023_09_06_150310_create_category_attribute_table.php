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
        Schema::create('category_attributes', function (Blueprint $table) {
            $table->foreignId('category_id');
            $table->foreign('category_id')
                ->references('id')
                ->on('categories_categories')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('attribute_id');
            $table->foreign('attribute_id')
                ->references('id')
                ->on('attributes_attributes')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->primary(['category_id', 'attribute_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_attribute');
    }
};
