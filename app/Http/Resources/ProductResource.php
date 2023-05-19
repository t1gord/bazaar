<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
//        return parent::toArray($request);

        return [
            'id' => $this->id,
            'code' => $this->seo_url,
            'title' => $this->name,
//            'isNew' => false,
//            'isHit' => false,
            'inStock' => true,
//            'isFavorite' => false,
//            'cartCount' => 0,
            'images' => $this->images,
            'color' => 'red',
            'colors' => [],
            'props' => [],
            'deliveryInfo' => [],
            'colorCount' => 0,
            'basePrice' => $this->base_price,
//            'discountPrice' => 0
            'valueType' => '₽',
            'prices' => [],
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'seo_keywords' => $this->seo_keywords,
        ];
    }
}
