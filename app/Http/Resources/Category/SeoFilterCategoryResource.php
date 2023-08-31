<?php

namespace App\Http\Resources\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeoFilterCategoryResource extends JsonResource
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
            'title' => $this->name,
            'code' => $this->seo_url,
            'url' => optional($this->url)->url,
            'seoTitle' => $this->seo_title,
            'seoKeywords' => $this->seo_keywords,
            'seoDescription' => $this->seo_description,
            'description' => $this->description,
            'menuIcon' => ($this->menu_icon) ? '/storage/' . $this->menu_icon : null,
        ];
    }
}
