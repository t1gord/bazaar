<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\SearchRequest;
use App\Http\Resources\Category\FilterLinksCategoryResource;
use App\Models\Category;
use App\Repositories\SearchProductRepository;

class SearchApiController extends ApiController
{
    public function search(SearchRequest $request, SearchProductRepository $searchProductRepository)
    {
        $query = $request->input('query');

        $categoryQueryBuilder = Category::search($query['q']);

        $response = new \stdClass();
        $response->products = $searchProductRepository->getFoundProducts($request);
        $response->categories = FilterLinksCategoryResource::collection($categoryQueryBuilder->get());

        return $this->sendResponse($response);
    }
}
