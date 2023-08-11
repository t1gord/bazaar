<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SearchProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->seo_url,
            'title' => $this->name,
            'basePrice' => $this->base_price,
//            'discountPrice' => $this->personal_discount_price,
            'valueType' => '₽',
            'images' => MediaResource::collection($this->images)
        ];
    }
}
