<?php

namespace App\Http\Resources\Category;

use App\Helpers\Api\CheckPick;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {

        $additional = $request->input('additional', false);
        $pick = $request->input('pick', false);
        $invertPick = $additional['invertPick'] ?? false;

        $data = [
            'id' => $this->when(
                CheckPick::resource($pick, 'id', $invertPick),
                $this->id
            ),
            'title' => $this->when(
                CheckPick::resource($pick, 'title', $invertPick),
                $this->name
            ),
            'code' => $this->when(
                CheckPick::resource($pick, 'code', $invertPick),
                $this->seo_url
            ),
            'productsCount' => $this->when(
                CheckPick::resource($pick, 'productsCount', $invertPick),
                $this->products_count
            ),
            'parent_id' => $this->when(
                CheckPick::resource($pick, 'parent_id', $invertPick),
                $this->parent_id
            ),
            'menu_icon' => $this->when(
                CheckPick::resource($pick, 'menu_icon', $invertPick),
                $this->menu_icon
            ),
        ];

        return $data;
    }
}
