<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('seo_filter_categories', function (Blueprint $table) {
            $table->string('seo_title')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->string('seo_description')->nullable();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->string('menu_icon')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seo_filter_categories', function (Blueprint $table) {
            $table->dropColumn([
                'menu_icon',
                'seo_title',
                'seo_keywords',
                'seo_description',
                'description',
                'active',
                'menu_icon',
            ]);
        });
    }
};
