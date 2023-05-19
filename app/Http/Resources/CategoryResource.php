<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
//        return parent::toArray($request);

        return [
            'id' => $this->id,
            'title' => $this->name,
            'description' => $this->description,
            'code' => $this->seo_url,
            'images' => $this->images,
            'productsCount' => $this->productsCount,
            'products' => ProductResource::collection($this->products),
            'filters' => $this->filters,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'seo_keywords' => $this->seo_keywords,
        ];
    }

}
