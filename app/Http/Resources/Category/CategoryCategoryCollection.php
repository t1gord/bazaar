<?php

namespace App\Http\Resources\Category;

use App\Models\MenuSeoFilterCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;

class CategoryCategoryCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'categories' => CategoryCategoryResource::collection($this->collection)
        ];

        // Добавляем к пунктам меню 1 уровня ссылки на Seo фильтры: Новинки, Хиты, Распродажа
        if ($request->input('query.menu')) {
            $menuFilters = new Collection;

            foreach (MenuSeoFilterCategory::all() as $item) {
                /** @var MenuSeoFilterCategory $item */
                $menuFilters = $menuFilters->push(
                    $item->seoFilter->fill([
                        'menu_icon' => $item->menu_icon
                    ])
                );
            }

            $data['menuFilters'] = FilterLinksCategoryResource::collection($menuFilters);
        }

        return $data;
    }
}
