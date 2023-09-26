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
            $table->string('name')->nullable();
            $table->string('legal_address')->nullable();
            $table->string('actual_address_one')->nullable();
            $table->string('actual_address_two')->nullable();
            $table->string('inn')->nullable();
            $table->string('ogrn')->nullable();
            $table->string('rs')->nullable();
            $table->string('bank')->nullable();
            $table->string('bik')->nullable();
            $table->string('ks')->nullable();
            $table->timestamps();
        });

        DB::table('requisites')->insert([
            'name' => 'Полное название компании'
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisites');
    }
};
