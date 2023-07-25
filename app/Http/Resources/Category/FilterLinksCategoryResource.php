<?php

namespace App\Http\Resources\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FilterLinksCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
//            'id' => $this->id,
//            'filters' => $this->seoFilters->pluck('seo_url')
            'title' => $this->name,
            'seo_url' => $this->seo_url
        ];
    }
}
