<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'jwt' => [
        'key' => env('JWT_KEY'),
    ],

    'cdek' => [
        'clientId' => env('CDEK_CLIENT_ID'),
        'clientSecret' => env('CDEK_CLIENT_SECRET'),
        'warehouseCityCode' => env('CDEK_WAREHOUSE_CITY_CODE', '44'),
        'warehousePostalCode' => env('CDEK_WAREHOUSE_POSTAL_CODE', '101000'),
    ],

    'post' => [
        'key' => env('POST_AUTH_KEY'),
        'token' => env('POST_AUTH_TOKEN'),
        'login' => env('POST_TRACKING_LOGIN'),
        'password' => env('POST_TRACKING_PASSWORD'),
    ],

    'mysklad' => [
        'login' => env('MYSKLAD_LOGIN'),
        'password' => env('MYSKLAD_PASS'),
        'organization' => env('MYSKLAD_ORGANIZATION_ID'),
        'createOrder' => env('MYSKLAD_CREATE_ORDER', false),
        'productImgPath' => 'images/product/',
    ],

    'sms' => [
        'apiId' => env('SMS_API_ID'),
        'codeMessage' => "Код для регистрации на сайте: ",
        'passwordMessage' => "Ваш пароль для входа на сайт: ",
    ],

];
