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
        Schema::table('slider_main', function (Blueprint $table) {
            $table->foreignId('promoblock_main_id')
                ->nullable()
                ->constrained('promoblock_main')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('slider_main', function (Blueprint $table) {
            $table->dropForeign('slider_main_promoblock_main_id_foreign');
            $table->dropColumn('promoblock_main_id');
        });
    }
};
