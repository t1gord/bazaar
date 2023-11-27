<?php

namespace App\Http\Resources\Category;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Category
 */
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
            'id' => $this->id,
            'title' => $this->name,
            'code' => $this->seo_url,
            'menuIcon' => $this->menu_icon ? \Storage::url($this->menu_icon) : null,
            'url' => optional($this->url)->url
        ];
    }
}
