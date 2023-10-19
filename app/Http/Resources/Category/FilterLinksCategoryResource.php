<?php

namespace App\Http\Resources\Category;

use App\Models\Category;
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
        /** @var Category $this */
        
        $data = [
            'id' => $this->id,
            'title' => $this->name,
            'code' => $this->seo_url,
        ];

        if ($this->menu_icon) {
            $data['menuIcon'] = '/storage/' . $this->menu_icon;
        }

        return $data;
    }
}
