<?php

namespace App\Repositories;

use App\Http\Resources\Category\FilterLinksCategoryResource;
use App\Http\Resources\Category\SearchCategoryCollection;
use App\Models\Category as Model;
use http\Env\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Class SearchCategoryRepository
 *
 * @package App\Repositories
 */
class SearchCategoryRepository extends CoreRepository
{

    /**
     * @return string
     */
    protected function getModelClass(): string
    {
        return Model::class;
    }


    /**
     * @param $request
     * @return SearchCategoryCollection|AnonymousResourceCollection
     */
    public function getFoundCategories($request)
    {
        $queryString = $request->input('query.q');
        $limit = $request->input('additional.limit');
        $page = $request->input('additional.page', 1);

        if ($limit) {
            return new SearchCategoryCollection(
                $this->startConditions()->search($queryString)->paginate(perPage: $limit, page: $page)
            );
        }

        return SearchCategoryCollection::collection($this->startConditions()->search($queryString)->get());
    }
}
