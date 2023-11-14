<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mail_templates')->insert([
           /* [
                'title' => 'Ваш заказ № #ORDER_ID#  принят - #SITE_NAME#',
                'text' => '#USER_NAME#, ваш заказ № #ORDER_ID# принят.
Состав заказа:
#PRODUCTS#
Общая сумма заказа: #TOTAL_PRICE#
Выбранный способ оплаты: #PAYMENT_METHOD#
Выбранный способ доставки: #DELIVERY_METHOD#
Отслеживать статус заказа можно в личном кабинете на сайте #ORDER_URL#',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Ваш заказ № #ORDER_ID#  подтвержден - #SITE_NAME#',
                'text' => '#USER_NAME#, ваш заказ № #ORDER_ID# подтвержден.
Отслеживать статус заказа можно в личном кабинете на сайте #ORDER_URL#',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Ваш заказ № #ORDER_ID#  собран - #SITE_NAME#',
                'text' => '#USER_NAME#, ваш заказ № #ORDER_ID# собран.
Отслеживать статус заказа можно в личном кабинете на сайте #ORDER_URL#',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Ваш заказ № #ORDER_ID#  отгружен - #SITE_NAME#',
                'text' => '#USER_NAME#, ваш заказ № #ORDER_ID# отгружен.
Отслеживать статус заказа можно в личном кабинете на сайте #ORDER_URL#',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Статус заказа #ORDER_ID#  доставлен - #SITE_NAME#',
                'text' => '#USER_NAME#, ваш заказ № #ORDER_ID# доставлен.
Отслеживать статус заказа можно в личном кабинете на сайте #ORDER_URL#',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Оцените работу магазина - #SITE_NAME#',
                'text' => 'Вам понравился уровень обслуживания в магазине #SITE_NAME#?
Оставить отзыв или предложение по работе магазина можно на сайте по ссылке #REVIEW_URL#',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Новый заказ на сайте #SITE_NAME#',
                'text' => 'Вам поступил новый заказ № #ORDER_ID#
Контактные данные заказчика:
Имя: #USER_NAME#
Телефон: #USER_PHONE#
Email: #USER_EMAIL#
Состав заказа:
#PRODUCTS#
Общая сумма заказа: #TOTAL_PRICE#
Выбранный способ оплаты: #PAYMENT_METHOD#
Выбранный способ доставки: #DELIVERY_METHOD#
Ссылка на заказ в админ-панели сайта #ORDER_URL#',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Новое сообщение из формы на сайте #SITE_NAME#',
                'text' => 'Отзыв: #REVIEW_TEXT#
Предложение: #OFFER_TEXT#
Данные отправителя:
Имя: #USER_NAME#
Телефон: #USER_PHONE#
Email: #USER_EMAIL#',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],*/
            [
                'title' => 'Регистрация на сайте - #SITE_NAME#',
                'text' => 'Вы зарегистрировались на сайте #SITE_NAME#.
Ваши данные для входа в личный кабинет:
логин - телефон указанный при регистрации или этот почтовый ящик
пароль - #PASSWORD#',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Запрос на восстановление пароля на сайте #SITE_NAME#',
                'text' => ' На вашу почту был сделан запрос на восстановление пароля.
Ваш новый пароль #PASSWORD#',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],


        ]);
    }
}
