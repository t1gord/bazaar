<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name' => 'Оплата банковской картой'],
            ['name' => 'Наложенный платеж (с предоплатой)'],
            ['name' => 'оплата на расчетный счёт'],
        ];
        PaymentMethod::insert($data, ['name']);
    }
}
