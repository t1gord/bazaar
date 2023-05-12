<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        \App\Models\Media::factory(10)->create();
        // media_media
        for ($i = 1; $i <= 10; $i++) {
            DB::table('media_media')->insert([
                'file_name' => $i . '.png',
                'path' => '/images/catalog/'
            ]);
        }


        /**
         * Промежуточные таблицы
         */
        // categories_media
        for ($i = 1; $i <= 30; $i++) {
            DB::table('categories_media')->insert([
                'category_id' => $i,
                'media_id' => rand(1, 10)
            ]);
        }
    }
}
