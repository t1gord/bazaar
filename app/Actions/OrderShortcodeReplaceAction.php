<?php

namespace App\Actions;


class OrderShortcodeReplaceAction
{
    /**
     * * Замена шорткодов на реальные данные
     * @param $order
     * @param $user
     * @param string|null $title
     * @param string|null $text
     * @return string|null
     */

    public static function handle($order,  $user, string $title = null, string $text = null): ?string
    {
        $productNames = $order->products()->pluck('name');
        $quantities = $order->carts->pluck('quantity');
        $price = $order->products()->pluck('base_price');
        $productList = [];
        for ($i = 0; $i < count($productNames); $i++) {
            $productList[] = $productNames[$i] . ' - в количестве ' . $quantities[$i] . ' ед' . ' Цена за единицу' . ' - ' . $price[$i] . ' р ';
        }

        $products = implode(', ', $productList);

        $shortcodeReplacements = [
            '#USER_NAME#' => $user->name,
            '#USER_PHONE#' => $user->phone_number,
            '#USER_EMAIL#' => $user->email,
            '#ORDER_ID#' => $order->id,
            '#ORDER_URL#' => config('constants.order_url') . $order->id,
            '#SITE_NAME#' => config('app.name'),
            '#ORDER_STATUS#' => $order->status->name,
            '#PRODUCTS#' => $products,
            '#TOTAL_PRICE#' => $order->TotalSum->basePrice,
            '#PAYMENT_METHOD#' => $order->paymentMethod->name,
            '#DELIVERY_METHOD#' => $order->deliveryMethod->delivery->name,
        ];

        $content = $title ?? $text;

        foreach ($shortcodeReplacements as $shortcode => $replacement) {
            $content = str_replace($shortcode, $replacement, $content);
        }
        return $content;

    }
}
