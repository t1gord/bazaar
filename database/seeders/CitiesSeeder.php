<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name' => 'Москва'],
            ['name' => 'Санкт-Петербург'],
            ['name' => 'Новосибирск'],
            ['name' => 'Екатеринбург'],
            ['name' => 'Казань'],
            ['name' => 'Нижний Новгород'],
            ['name' => 'Челябинск'],
            ['name' => 'Омск'],
            ['name' => 'Краснодар'],
            ['name' => 'Ростов-На-Дону'],
            ['name' => 'Уфа'],
            ['name' => 'Красноярск'],
            ['name' => 'Пермь'],
            ['name' => 'Воронеж'],
            ['name' => 'Волгоград'],
            ['name' => 'Самара']
        ];
        City::upsert($data, ["name"]);
    }
}
