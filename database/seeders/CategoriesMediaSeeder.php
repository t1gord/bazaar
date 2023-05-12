<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CategoriesMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // media_media
        for ($i = 1; $i <= 10; $i++) {
            $id = DB::table('media_media')->insertGetId([
                'file_name' => $i . '.png',
                'path' => '/images/product/'
            ]);
            $ids[] = $id;
        }


        /**
         * Промежуточные таблицы
         */
        // categories_media
        for ($i = 1; $i <= 30; $i++) {
            DB::table('categories_media')->insert([
                'category_id' => $i,
                'media_id' => Arr::random($ids)
            ]);
        }
    }
}
