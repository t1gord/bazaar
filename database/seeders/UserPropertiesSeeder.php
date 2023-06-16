<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserPropertiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('id', 3)->first();
        $user->type = 2;
        $user->save();

        $data = [
            [
                'name' => 'ИНН',
                'value' => '1273929009',
                'user_id' => 3,
            ],
            [
                'name' => 'КПП',
                'value' => '065148745',
                'user_id' => 3,
            ],
            [
                'name' => 'Юридическое название',
                'value' => 'ООО “Бархатные ручки”',
                'user_id' => 3,
            ],

        ];

        foreach ($data as $prop) {
            DB::table('user_properties')->insert([
                'name' => $prop['name'],
                'value' => $prop['value'],
                'user_id' => $prop['user_id']
            ]);
        }
    }
}
