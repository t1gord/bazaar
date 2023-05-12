<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ProductsMediaSeeder extends Seeder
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

        // products_media
        for ($i = 1; $i <= 500; $i++) {
            $noImage = ($i % rand(1,5)) === 0;

            if (!$noImage) {
                DB::table('products_media')->insert([
                    'product_id' => $i,
                    'media_id' => Arr::random($ids),
                ]);
            }
        }
    }
}
