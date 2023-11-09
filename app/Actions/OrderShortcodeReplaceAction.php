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

        if (str_contains($content, '#PRODUCTS#')) {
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

            foreach ($shortcodeReplacements as $shortcode => $replacement) {
                switch ($shortcode) {

                    case '#USER_NAME#':
                        $content = str_replace($shortcode, $user->name, $content);
                        break;
                    case '#USER_PHONE#':
                        $content = str_replace($shortcode, $user->phone_number, $content);
                        break;
                    case '#USER_EMAIL#':
                        $content = str_replace($shortcode, $user->email, $content);
                        break;
                    case '#ORDER_ID#':
                        $content = str_replace($shortcode, $order->id, $content);
                        break;
                    case '#ORDER_URL#':
                        $content = str_replace($shortcode, config('constants.order_url') . $order->id, $content);
                        break;
                    case '#SITE_NAME#':
                        $content = str_replace($shortcode, config('app.name'), $content);
                        break;
                    case '#ORDER_STATUS#':
                        $content = str_replace($shortcode, $order->status->name, $content);
                        break;
                    case '#PRODUCTS#':
                        $content = str_replace($shortcode, $products, $content);
                        break;
                    case '#TOTAL_PRICE#':
                        $content = str_replace($shortcode, $order->TotalSum->basePrice, $content);
                        break;
                    case '#PAYMENT_METHOD#':
                        $content = str_replace($shortcode, $order->paymentMethod->name, $content);
                        break;
                    case '#DELIVERY_METHOD#':
                        $content = str_replace($shortcode, $order->deliveryMethod->delivery->name, $content);
                        break;
                    default:
                        // Если шорткода нет
                        break;
                }
            }
        }
        return $content;
    }
}
