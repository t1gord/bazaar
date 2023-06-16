<?php

namespace Database\Seeders;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name' => 'Акции и новинки'],
            ['name' => 'Новые ткани от 300 метров'],
            ['name' => 'Индивидуальные рекомендации от менеджера'],
        ];
        Subscription::insert($data, ['name']);

        $users = User::all();
        foreach ($users as $user) {
            $colSubscribes = rand(0,3);
            $subscribes = array(1,2,3);
            shuffle($subscribes);

            while ($colSubscribes > 0) {
                DB::table('subscription_user')->insert([
                    'user_id' => $user->id,
                    'subscription_id' => $subscribes[$colSubscribes-1]
                ]);
                $colSubscribes--;
            }
        }
    }
}
