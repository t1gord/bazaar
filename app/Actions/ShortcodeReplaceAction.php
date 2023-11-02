<?php

namespace App\Actions;


use App\Models\Order;

class ShortcodeReplaceAction
{
    /**
     * Замена шорткодов на реальные данные
     * @param $user
     * @param string|null $title
     * @param string|null $text
     * @return string|null
     */
    public static function handle($user, string $title = null, string $text = null): ?string
    {
        $order = Order::where('user_id', $user->id)->first();
        $product = $order->products()->first();
        $shortcodeReplacements = [
            '#USER_NAME#' => $user->name,
            '#ORDER_ID#' => $order->first()->id,
            '#ORDER_URL#' => str_replace('order_id', $order->id, config('orderurl.order_url')),
            '#ORDER_STATUS#' => $order->status->name,
            '#PRODUCT_NAME#' => $product->name,
            '#BASE_PRICE#' => $product->base_price,
            '#TOTAL_PRICE#' => $order->TotalSum->basePrice,
            '#QUANTITY#' => $order->carts->where('product_id', $product->id)->first()->quantity,
            '#PAYMENT_METHOD#' => $order->paymentMethod->name,
            '#DELIVERY_METHOD#' => $order->deliveryMethod->delivery->name,
        ];

        $content = $title ?? $text;

        if ($content) {
            foreach ($shortcodeReplacements as $shortcode => $replacement) {
                $content = str_replace($shortcode, $replacement, $content);
            }
            return $content;
        }

        return null;
    }
}
