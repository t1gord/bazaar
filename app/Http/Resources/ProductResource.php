<?php

namespace App\Http\Resources;

use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\PaginatedResourceResponse;
use Illuminate\Pagination\Paginator;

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

        $data = [
            'id' => $this->id,
            'code' => $this->seo_url,
            'title' => $this->name,
//            'isNew' => false,
//            'isHit' => false,
            'inStock' => true,
//            'isFavorite' => false,
//            'cartCount' => 0,
            'color' => 'red',
            'colors' => [],
            'props' => [],
            'deliveryInfo' => Delivery::all(), // TODO: receive delivery for selected region
            'colorCount' => 0,
            'basePrice' => $this->base_price,
//            'discountPrice' => 0
            'valueType' => '₽',
            'prices' => [],
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'seo_keywords' => $this->seo_keywords,
        ];

        $hidden = $this->getHidden();

        foreach ($hidden as $col) {
            unset($data[$col]);
        }

        $relations = $this->getRelations();

        if (isset($relations['images'])) {
            $data['images'] = [
                'preview' => '',
                'miniature' => '',
                'gallery' => MediaResource::collection($this->images),
            ];
        }

        return $data;
    }
}
