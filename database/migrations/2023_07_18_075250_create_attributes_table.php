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
        Schema::create('attributes_attributes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 255);
            $table->boolean('filterable')->default(1);
            $table->boolean('active')->default(0);
            $table->string('mysklad_uuid')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attributes_attributes');
    }
};
