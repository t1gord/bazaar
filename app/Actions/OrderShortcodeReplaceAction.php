<?php

namespace App\Actions;


class OrderShortcodeReplaceAction
{
    /**
     * @param $order
     * @param $user
     * @param string|null $title
     * @param string|null $text
     * @return string|null
     */

    public static function handle($order, $user, string $title = null, string $text = null): ?string
    {
        $content = $title ?? $text;

        $shortcodeReplacements = collect([
            '#USER_NAME#' => $user->name,
            '#USER_PHONE#' => $user->phone_number,
            '#USER_EMAIL#' => $user->email,
            '#ORDER_ID#' => $order->id,
            '#ORDER_URL#' => config('constants.order_url') . $order->id,
            '#SITE_NAME#' => config('app.name'),
            '#ORDER_STATUS#' => $order->status->name
        ]);

        if (str_contains($content, '#PRODUCTS#')) {
            $productsInfo = $order->products()->map(function ($product, $key) use ($order) {
                $quantity = $order->carts->get($key)->quantity;
                $price = $product->base_price;
                return "{$product->name} - в количестве {$quantity} ед. Цена за единицу - {$price} р";
            });

            $shortcodeReplacements = $shortcodeReplacements->merge([
                '#PRODUCTS#' => $productsInfo->implode(', '),
                '#TOTAL_PRICE#' => $order->TotalSum->basePrice ?? 'N/A',
                '#PAYMENT_METHOD#' => optional($order->paymentMethod)->name,
                '#DELIVERY_METHOD#' => optional($order->deliveryMethod->delivery)->name,
            ]);
        }

        $shortcodeReplacements->each(function ($replacement, $shortcode) use (&$content) {
            $content = str_replace($shortcode, $replacement, $content);
        });

        return $content;
    }
}
