<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartsOrdersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Carts
        for ($i = 1; $i <= 20; $i++) {
            if ($i < 10) {
                if (!isset($session1)) {
                    $session1 = Str::random();
                }

                DB::table('carts')->insert([
                    'cart_id' => 1,
                    'product_id' => rand(1, 500),
                    'quantity' => rand(1, 10),
                    'session_id' => $session1
                ]);
            }

            if ($i >= 10 and $i < 18) {
                if (!isset($session2)) {
                    $session2 = Str::random();
                }

                DB::table('carts')->insert([
                    'cart_id' => 2,
                    'product_id' => rand(1, 500),
                    'quantity' => rand(1, 10),
                    'session_id' => $session2
                ]);
            }

            if ($i >= 18) {
                if (!isset($session3)) {
                    $session3 = Str::random();
                }

                DB::table('carts')->insert([
                    'cart_id' => 3,
                    'product_id' => rand(1, 500),
                    'quantity' => rand(1, 10),
                    'session_id' => $session3
                ]);
            }
        }

        // Orders
        for ($i = 1; $i <= 3; $i++) {
            DB::table('orders')->insert([
                'cart_id' => $i,
                'user_id' => $i,
            ]);
        }
    }
}
