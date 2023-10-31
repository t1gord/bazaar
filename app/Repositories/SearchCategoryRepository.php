<?php

namespace App\Repositories;

use App\Http\Resources\Category\FilterLinksCategoryResource;
use App\Models\Category as Model;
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
     * @param string $queryString
     * @return AnonymousResourceCollection
     */
    public function getFoundCategories(string $queryString): AnonymousResourceCollection
    {
        return FilterLinksCategoryResource::collection($this->startConditions()->search($queryString)->get());
    }
}
