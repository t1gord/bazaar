<?php

namespace App\Http\Resources\Category;

use App\Models\SeoFilterCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SeoFilterCategory
 */
class TypeMenuFilterCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->filter_type,
            'title' => $this->menuAttribute->name
        ];
    }
}
