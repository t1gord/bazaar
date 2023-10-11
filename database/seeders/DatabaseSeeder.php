<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Container\Container;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Generator;

class DatabaseSeeder extends Seeder
{
    /**
     * The current Faker instance.
     *
     * @var Generator
     */
    protected Generator $faker;

    /**
     * Create a new seeder instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->faker = $this->withFaker();
    }

    /**
     * Get a new Faker instance.
     *
     * @return Generator
     */
    protected function withFaker(): Generator
    {
        return Container::getInstance()->make(Generator::class);
    }


    /**
     * Seed the application's database.
     */
    public function run(): void
    {
//        \App\Models\Category::factory(30)->create();
//        \App\Models\Product::factory(500)->create();
//        \App\Models\AttributeValue::factory(100)->create();
//        \App\Models\User::factory(5)->create();


        /**
         * Настройки сайта
         */
        DB::table('site_settings')->insert([
            'name' => 'Сайт компании',
        ]);


        /**
         * Basic Attributes
         */
//        $basicAttributes = [
//            'Артикул',
//            'Цена',
//            'Единица измерения',
//        ];
//
//        foreach ($basicAttributes as $attribute) {
//            DB::table('attributes_attributes')->insert([
//                'name' => $attribute,
//                'filterable' => true,
//                'active' => true
//            ]);
//        }


        /**
         * Промежуточные таблицы
         */
        // products_categories
//        for ($i = 1; $i <= 500; $i++) {
//            DB::table('products_categories')->insert([
//                'product_id' => $i,
//                'category_id' => rand(1, 30)
//            ]);
//        }

//        // products_attributes & products_prices
//        for ($i = 1; $i <= 700; $i++) {
//            if ($i <= 500) {

//                $attribute_id = rand(1,3);
//
//                DB::table('product_attributes')->insert([
//                    'product_id' => $i,
//                    'attribute_id' => $attribute_id,
//                    'value_id' => rand(1, 100)
//                ]);
//
//                $discount1 = rand(15, 18);
//                $discount2 = rand(20, 25);
//
//                DB::table('products_prices')->insert([
//                    'product_id' => $i,
//                    'number' => $discount1,
//                    'percents' => 1,
//                    'attribute_id' => 5,
//                    'condition' => 5
//                ]);
//
//                DB::table('products_prices')->insert([
//                    'product_id' => $i,
//                    'number' => $discount2,
//                    'percents' => 1,
//                    'attribute_id' => 5,
//                    'condition' => 10
//                ]);
//
//            }
        /* else {
            DB::table('product_attributes')->insert([
                'product_id' => rand(1, 300),
                'attribute_id' => rand(1, 50),
                'value_id' => rand(1, 100)
            ]);
        }*/
//        }
    }
}
