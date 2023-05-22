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

        $data = [
            'title' => $this->name,
            'description' => $this->description,
            'code' => $this->seo_url,
            'images' => MediaResource::collection($this->images),
            'productsCount' => $this->products->count(),
            'filters' => $this->filters,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'seo_keywords' => $this->seo_keywords,
        ];


        $hidden = $this->getHidden();

        foreach ($hidden as $col) {
            unset($data[$col]);
        }


        $relations = $this->getRelations();

        if(isset($relations['products'])) {
            $data['products'] = $this->products;
        }

        return $data;
    }

}
