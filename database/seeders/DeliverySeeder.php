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
            ['name' => 'Почта России', 'type' => 'pochta-rf'],
            ['name' => 'Сдэк (пункт выдачи)', 'type' => 'cdek'],
            ['name' => 'Курьерская доставка', 'type' => 'courier'],
            ['name' => 'Деловые Линии, ПЭК, Энергие и другие ТК', 'type' => 'other-tk'],
        ];
        Delivery::insert($data, ["name"]);
    }
}
