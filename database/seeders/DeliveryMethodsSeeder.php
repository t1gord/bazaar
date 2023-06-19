<?php

namespace Database\Seeders;

use App\Models\DeliveryMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeliveryMethodsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = array(
            [
                'delivery_id' => 1,
                'user_id' => 1,
                'city' => 'Москва',
                'street' => 'ул. Ленина',
                'house' => '1',
                'flat' => '10',
                'comment' => '',
                'user_name' => 'Иван Иванов',
                'user_phone' => '8000000000',
                'user_email' => 'random@mail.test',
            ],
            [
                'delivery_id' => 3,
                'user_id' => 1,
                'city' => 'Москва',
                'street' => 'ул. Ленина',
                'house' => '1',
                'flat' => '10',
                'comment' => 'Лифт не работает',
                'user_name' => 'Иван Иванов',
                'user_phone' => '8000000000',
                'user_email' => 'random@mail.test',
            ],
            [
                'delivery_id' => 3,
                'user_id' => 1,
                'city' => 'Санкт-Петербург',
                'street' => 'ул. Московская',
                'house' => '10',
                'flat' => '33',
                'comment' => '',
                'user_name' => 'ООО “Бархатные ручки”',
                'user_phone' => '81111111111',
                'user_email' => 'bruchki@mail.test',
            ],
        );

        DeliveryMethod::insert($data, ['delivery_id', 'user_id', 'city', 'street', 'house', 'flat', 'comment', 'user_name', 'user_phone', 'user_email']);
    }
}
