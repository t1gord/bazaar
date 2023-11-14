<?php

namespace App\Actions;


class ShortcodeReplaceAction
{
    /**
     * @param $order
     * @param $user
     * @param string|null $password
     * @param string|null $title
     * @param string|null $text
     * @return string|null
     */

    public static function handle($order = null, $user = null, string $password = null , string $title = null, string $text = null): ?string
    {
        $content = $title ?? $text;

        if ($content === null) {
            return $content;
        }

        $shortcodes = [
            '#USER_NAME#',
            '#USER_PHONE#',
            '#USER_EMAIL#',
            '#ORDER_ID#',
            '#ORDER_URL#',
            '#SITE_NAME#',
            '#ORDER_STATUS#',
            '#PRODUCTS#',
            '#TOTAL_PRICE#',
            '#PAYMENT_METHOD#',
            '#DELIVERY_METHOD#',
            '#REVIEW_URL#',
            '#PASSWORD#'
        ];

        foreach ($shortcodes as $shortcode) {
            if (str_contains($content, $shortcode)) {
                switch ($shortcode) {
                    case '#USER_NAME#':
                        $replacement = $user->name;
                        break;
                    case '#USER_PHONE#':
                        $replacement = $user->phone_number;
                        break;
                    case '#USER_EMAIL#':
                        $replacement = $user->email;
                        break;
                    case '#ORDER_ID#':
                        $replacement = $order->id;
                        break;
                    case '#ORDER_URL#':
                        $replacement = config('constants.order_url') . $order->id;
                        break;
                    case '#SITE_NAME#':
                        $replacement = config('app.name');
                        break;
                    case '#ORDER_STATUS#':
                        $replacement = $order->status->name;
                        break;
                    case '#PRODUCTS#':
                        $productNames = $order->products()->pluck('name');
                        $quantities = $order->carts->pluck('quantity');
                        $price = $order->products()->pluck('base_price');
                        $productList = [];
                        for ($i = 0; $i < count($productNames); $i++) {
                            $productList[] = $productNames[$i] . ' - в количестве ' . $quantities[$i] . ' ед. Цена за единицу - ' . $price[$i] . ' р ';
                        }
                        $replacement = implode(', ', $productList);

                        break;
                    case '#TOTAL_PRICE#':
                        $replacement = $order->TotalSum->basePrice;
                        break;
                    case '#PAYMENT_METHOD#':
                        $replacement = $order->paymentMethod->name;
                        break;
                    case '#DELIVERY_METHOD#':
                        $replacement = $order->deliveryMethod->delivery->name;
                        break;
                    case '#REVIEW_URL#':
                        $replacement = config('constants.review_url');
                        break;
                    case '#PASSWORD#':
                        $replacement = $password;
                        break;
                    default:

                        break;
                }

                $content = str_replace($shortcode, $replacement, $content);
            }
        }

        return $content;
    }

}
