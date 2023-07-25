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
        Schema::table('seo_filter_categories', function (Blueprint $table) {
        $table->boolean('show_in_menu')->default(false);
        $table->integer('filter_type')->nullable();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seo_filter_categories', function (Blueprint $table) {
            $table->dropColumn([
                'show_in_menu',
                'filter_type',
            ]);
        });
    }
};
