<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('condition_returns', function (Blueprint $table) {
            $table->id();
            $table->text('first')->nullable();
            $table->text('second')->nullable();
            $table->string('link')->nullable();
            $table->timestamps();
        });

        DB::table('condition_returns')->insert([
            'first' => '--Первый блок перед ссылкой--',
            'second' => '--Второй блок после ссылки--',
            'link' => 'ссылка',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('condition_returns');
    }
};
