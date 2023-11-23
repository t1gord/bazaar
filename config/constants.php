<?php

return [
    'currency' => '₽',
    'MOONSHINE_TITLE' => env('MOONSHINE_TITLE', ''),
    'filter' => [
        'sale_title' => 'cо скидкой',
        'sale_name' => 'salePrice',
        'price_title' => 'цена, ₽/м',
        'price_name' => 'basePrice',
    ],
    'order_url' => 'https://example.com/orders/',
    'review_url' => 'https://example.com/reviews',
    'email_verify_path' => 'http://bazar.dev-all.ru/confirm-email',
];
