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
//        \App\Models\Attribute::factory(50)->create();
//        \App\Models\AttributeValue::factory(100)->create();
//        \App\Models\User::factory(5)->create();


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

//                $attribute_id = rand(1,5);
//
//                DB::table('product_attributes')->insert([
//                    'product_id' => $i,
//                    'attribute_id' => $attribute_id,
//                    'value_id' => rand(1, 100)
//                ]);

//                if ($i%10 == 0) {
//                    DB::table('products_prices')->insert([
//                        'product_id' => $i,
//                        'number' => rand(0, 5000) / 100,
//                        'percents' => (rand(1, 500) > 450) ? 0 : 1,
//                        'attribute_id' => 4,
//                        'condition' => 'Ваша персональная скидка'
//                    ]);
//                }
//
//                $discount1 = rand(15, 18);
//                $discount2 = rand(20, 25);
//
//                DB::table('products_prices')->insert([
//                    'product_id' => $i,
//                    'number' => $discount1,
//                    'percents' => 1,
//                    'attribute_id' => 5,
//                    'condition' => "от 5 м"
//                ]);
//
//                DB::table('products_prices')->insert([
//                    'product_id' => $i,
//                    'number' => $discount2,
//                    'percents' => 1,
//                    'attribute_id' => 5,
//                    'condition' => "от 10 м"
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
