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
        Schema::create('requisites', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('legal_address');
            $table->string('actual_address_one');
            $table->string('actual_address_two');
            $table->string('inn');
            $table->string('ogrn');
            $table->string('rs');
            $table->string('bank');
            $table->string('bik');
            $table->string('ks');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisites');
    }
};
