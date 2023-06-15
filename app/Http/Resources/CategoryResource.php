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
            'id' => $this->id,
            'title' => $this->name,
            'description' => $this->description,
            'code' => $this->seo_url,
            'productsCount' => $this->products_count,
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
            $data['products'] = ProductResource::collection($this->products);
        }

        if(isset($relations['images'])) {
            $data['images'] = MediaResource::collection($this->images);
        }

        return $data;
    }

}
