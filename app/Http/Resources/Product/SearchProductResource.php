<?php

namespace App\Http\Resources\Product;

use App\Helpers\Api\CatalogHelper;
use App\Http\Resources\MediaResource;
use Config;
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
            'measure' => CatalogHelper::getProductMeasure($this->id),
            'basePrice' => $this->base_price,
            'prices' => $this->volume_discount_prices,
            'salePrice' => optional($this->salePrice)->discount,
            'currency' => Config::get('constants.currency'),
            'images' => MediaResource::collection($this->images),
            'url' => optional($this->url)->url
        ];
    }
}
