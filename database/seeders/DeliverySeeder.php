<?php

namespace Database\Seeders;

use App\Models\Delivery;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeliverySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name' => 'Почта России'],
            ['name' => 'Сдэк (пункт выдачи)'],
            ['name' => 'Курьерская доставка'],
            ['name' => 'Деловые Линии, ПЭК, Энергие и другие ТК'],
        ];
        Delivery::insert($data, ["name"]);
    }
}
