<?php

namespace App\Http\Resources\Product;

use App\Helpers\Api\CatalogHelper;
use App\Http\Resources\MediaResource;
use App\Models\Product;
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
        /** @var Product $this */
        
        return [
            'id' => $this->id,
            'code' => $this->seo_url,
            'title' => $this->name,
            'measure' => CatalogHelper::getProductMeasure($this->id),
            'basePrice' => $this->base_price,
            'prices' => $this->volume_discount_prices,
            'salePrice' => optional($this->salePrice)->discount,
            'currency' => config('constants.currency'),
            'images' => MediaResource::collection($this->images),
            'url' => optional($this->url)->url
        ];
    }
}
