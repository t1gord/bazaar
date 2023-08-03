<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\FilterLinksCategoryResource;
use App\Http\Resources\Product\SearchProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SearchApiController extends Controller
{
    public function search(Request $request): JsonResponse|AnonymousResourceCollection
    {
        $query = $request->input('query');
        $additional = $request->input('additional', false);

        if (!$query or !isset($query['q'])) {
            return response()->json(false);
        }

        $productQueryBuilder = Product::search($query['q']);

        $categoryQueryBuilder = Category::search($query['q']);

        if (isset($query['exact_match']))
            $productQueryBuilder = $productQueryBuilder->where($query['exact_match'], $query['q']);

        if (isset($additional['limit'])) {
            if (isset($additional['page'])) {
                return SearchProductResource::collection(
                    $productQueryBuilder->paginate((int)$additional['limit'], 'page', (int)$additional['page'])
                )->additional([
                    'category' => FilterLinksCategoryResource::collection($categoryQueryBuilder->get()),
                ]);
            }

            return SearchProductResource::collection($productQueryBuilder->paginate((int)$additional['limit']))
                ->additional([
                    'category' => FilterLinksCategoryResource::collection($categoryQueryBuilder->get()),
                ]);
        }

        return SearchProductResource::collection($productQueryBuilder->get())
            ->additional([
                'category' => FilterLinksCategoryResource::collection($categoryQueryBuilder->get()),
            ]);

    }
}
