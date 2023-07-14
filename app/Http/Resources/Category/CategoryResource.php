<?php

namespace App\Http\Resources\Category;

use App\Helpers\Api\CheckPick;
use App\Http\Resources\MediaResource;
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
            'description' => $this->when(
                CheckPick::resource($pick, 'description', $invertPick),
                $this->description
            ),
            'code' => $this->when(
                CheckPick::resource($pick, 'code', $invertPick),
                $this->seo_url
            ),
            'productsCount' => $this->when(
                CheckPick::resource($pick, 'productsCount', $invertPick),
                $this->products_count
            ),
            'filters' => $this->when(
                CheckPick::resource($pick, 'filters', $invertPick),
                $this->filters
            ),
            'seo_title' => $this->when(
                CheckPick::resource($pick, 'seo_title', $invertPick),
                $this->seo_title
            ),
            'seo_description' => $this->when(
                CheckPick::resource($pick, 'seo_description', $invertPick),
                $this->seo_description
            ),
            'seo_keywords' => $this->when(
                CheckPick::resource($pick, 'seo_keywords', $invertPick),
                $this->seo_keywords
            ),
            'parent_id' => $this->when(
                CheckPick::resource($pick, 'parent_id', $invertPick),
                $this->parent_id
            ),
            'images' => MediaResource::collection($this->whenLoaded('images')),
            'products' => ProductResource::collection($this->whenLoaded('products')),
            'categories' => CategoryResource::collection($this->whenLoaded('descendants')),
//            'children' => $this->when(
//                CheckPick::resource($pick, 'children', $invertPick),
//                $this->descendants
//            ),
        ];


//        $hidden = $this->getHidden();
//
//        if ($hidden) {
//            if (!$invertPick) {
//                foreach ($hidden as $col) {
//                    unset($data[$col]);
//                }
//            } else {
//                foreach ($data as $key => $val) {
//                    if (!in_array($key, $hidden)) {
//                        unset($data[$key]);
//                    }
//                }
//            }
//        }

//        $relations = $this->getRelations();

//        if(isset($relations['products'])) {
//            if(isset($additional['limit'])) {
//                $paginator = $this->products()
//                    ->paginate(
//                        perPage:(int) $additional['limit'],
//                        page: (isset($additional['page'])) ? $additional['page'] : null
//                    );
//
//                $data['current_page'] = $paginator->currentPage();
//                $data['last_page'] = $paginator->lastPage();
//                $data['per_page'] = $paginator->perPage();
//                $data['products'] = ProductResource::collection($paginator);
//            } else {
//                $data['products'] = ProductResource::collection($this->products);
//            }
//        }

//        if(isset($relations['images'])) {
//            $data['images'] = MediaResource::collection($this->images);
//        }

        return $data;
    }

}
