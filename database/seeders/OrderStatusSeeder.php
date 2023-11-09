<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'Заказ принят', 'text_id' => 1],
            ['name' => 'Заказ подтвержден', 'text_id' => 2],
            ['name' => 'Заказ собран', 'text_id' => 3],
            ['name' => 'Заказ отгружен', 'text_id' => 4],
            ['name' => 'Заказ доставлен', 'text_id' => 5],
            ['name' => 'Заказ получен', 'text_id' => null]
        ];

        foreach ($statuses as $status) {
            DB::table('order_statuses')->insert([
                'name' => $status['name'],
                'text_id' => $status['text_id']
            ]);
        }
    }
}
