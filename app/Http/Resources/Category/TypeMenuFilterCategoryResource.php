<?php

namespace App\Http\Resources\Category;

use App\Models\SeoFilterCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TypeMenuFilterCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var SeoFilterCategory $this */
        
        return [
            'id' => $this->filter_type,
            'title' => $this->menuAttribute->name
        ];
    }
}
