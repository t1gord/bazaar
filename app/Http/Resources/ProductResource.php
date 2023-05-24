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
            'deliveryInfo' => [
                [
                    'id' => '1',
                    'type' => 'pochta-rf',
                    'title' => 'Почта России',
                    'value' => 'от 300 рублей'
                ],
                [
                    'id' => '2',
                    'type' => 'sdek',
                    'title' => 'CDEK',
                    'value' => 'от 400 рублей'
                ],

            ],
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

        if(isset($relations['images'])) {
            $data['images'] = [
                'preview' => '',
                'miniature' => '',
                'gallery' => MediaResource::collection($this->images),
            ];
        }

        return $data;
    }
}
