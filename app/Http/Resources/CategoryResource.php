<?php

namespace App\Http\Resources;

use App\Http\Resources\Product\ProductResource;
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

        $pick = $request->input('pick', false);

        $additional = $request->input('additional', false);

        $invertPick = $additional['invertPick'] ?? false;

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

        if ($hidden) {
            if (!$invertPick) {
                foreach ($hidden as $col) {
                    unset($data[$col]);
                }
            } else {
                foreach ($data as $key => $val) {
                    if (!in_array($key, $hidden)) {
                        unset($data[$key]);
                    }
                }
            }
        }

        $relations = $this->getRelations();

        if(isset($relations['products'])) {
            if(isset($additional['limit'])) {
                $paginator = $this->products()
                    ->paginate(
                        perPage:(int) $additional['limit'],
                        page: (isset($additional['page'])) ? $additional['page'] : null
                    );

                $data['current_page'] = $paginator->currentPage();
                $data['last_page'] = $paginator->lastPage();
                $data['per_page'] = $paginator->perPage();
                $data['products'] = ProductResource::collection($paginator);
            } else {
                $data['products'] = ProductResource::collection($this->products);
            }
        }

        if(isset($relations['images'])) {
            $data['images'] = MediaResource::collection($this->images);
        }

        return $data;
    }

}
