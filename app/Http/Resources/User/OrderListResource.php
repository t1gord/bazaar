<?php

namespace App\Http\Resources\User;

use App\Http\Resources\Category\ProductCategoryResource;
use App\Http\Resources\Product\CartProductResource;
use App\Http\Resources\Product\OrderProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $products = [];
        $sumTotal = 0;

        foreach ($this->carts()->with('product')->get() as $cart) {
            $products[] = $cart->product()->with('images')->first();
            $sumTotal += optional($cart->product()->with('images')->first())->base_price;
        }

        $data = [
            'id' => $this->id,
            'innerId' => $this->inner_id,
            'deliveryData' => [
                'type' => 'CDEK',
                'date' => '1 января 2024',
                'address' => 'Москва, ул. Металлургов, 56',
                'status' => 'в пути',
                'trackId' => '1107608141'
            ],
            'productsCount' => $this->carts_count,
            'sumTotal' => $sumTotal . ' ₽',
            'products' => OrderProductResource::collection($products),
        ];

        return $data;
    }
}
