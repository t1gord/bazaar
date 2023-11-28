<?php

namespace App\Repositories;

use App\Enums\AttributeEnum;
use App\Helpers\Api\CatalogHelper;
use App\Helpers\Constants\FilterType;
use App\Http\Resources\Product\SearchProductCollection;
use App\Models\Product as Model;
use Illuminate\Database\Eloquent\Collection;
use Meilisearch\Endpoints\Indexes;

/**
 * Class SearchProductRepository
 *
 * @package App\Repositories
 */
class SearchProductRepository extends CoreRepository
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
     * @return SearchProductCollection
     */
    public function getFoundProducts($request): SearchProductCollection
    {
        $query = $request->input('query');
        $productsFilter = $request->input('query.productsFilter');
        $exactMatch = $request->input('additional.exactMatch');
        $orderBy = $request->input('additional.orderBy');

        if ($productsFilter !== null) {
            $filters = [];

            foreach ($productsFilter as $filterType => $filterItem) {
                switch ($filterType) {
                    case FilterType::RANGE:
                        foreach ($filterItem as $propertyName => $propertyValues) {
                            if ($propertyName === config('constants.filter.price_name')) {
                                $filters[] = "base_price $propertyValues[0] TO $propertyValues[1]";
                            } else {
                                $filters[] = "$propertyName $propertyValues[0] TO $propertyValues[1]";
                            }
                        }
                        break;

                    case FilterType::SWITCH:
                        foreach ($filterItem as $propertyName => $propertyValue) {
                            if ($propertyValue === true) {
                                $filters[] = "'isSale' = " . AttributeEnum::SALE->id();
                            } else {
                                $filters[] = "'isSale' != " . AttributeEnum::SALE->id();
                            }
                        }
                        break;

                    default:
                        foreach ($filterItem as $propertyName => $propertyValue) {
                            $filters[] = "$propertyName = $propertyValue";
                        }
                        break;
                }
            }

            $filter = implode(' AND ', $filters);

            $searchQuery = $this->startConditions()->search($query['q'], function (Indexes $meilisearch, $query, $options) use ($filter) {
                $options['filter'] = $filter;

                return $meilisearch->search($query, $options);
            });

        } else {
            $searchQuery = $this->startConditions()->search($query['q']);
        }

        if ($exactMatch !== null)
            $searchQuery = $searchQuery->where($exactMatch, $query['q']);

        /*if ($productsFilter !== null) {
//            $searchQuery = CatalogHelper::filter($searchQuery, $productsFilter);

            $filters = [];
            foreach ($productsFilter as $filterType => $filterItem) {
                switch ($filterType) {
                    case FilterType::RANGE:
                        foreach ($filterItem as $propertyName => $propertyValues) {
                            if ($propertyName === config('constants.filter.price_name')) {
                                $filters[] = "base_price $propertyValues[0] TO $propertyValues[1]";
                            } else {
                                $filters[] = "$propertyName $propertyValues[0] TO $propertyValues[1]";
                            }
                        }
                        break;

                    case FilterType::SWITCH:
                        foreach ($filterItem as $propertyName => $propertyValue) {
                            if ($propertyValue === true) {
                                $filters[] = "'isSale' = " . AttributeEnum::SALE->id();
                            } else {
                                $filters[] = "'isSale' != " . AttributeEnum::SALE->id();
                            }
                        }
                        break;

                    default:
                        foreach ($filterItem as $propertyName => $propertyValue) {
                            $filters[] = "$propertyName = $propertyValue";
                        }
                        break;
                }
            }

            $filter = implode(' AND ', $filters);

            dd($filter);

        }*/


        $limit = $request->input('additional.limit');
        $page = $request->input('additional.page', 1);

        if ($orderBy === 'new' or $orderBy === 'popular') {
            /**
             * @var Collection $result
             */
            $result = $searchQuery->get()->map(function ($item) use ($orderBy) {
                return $item->append($orderBy);
            })->sortByDesc($orderBy);

            if ($limit !== null) {
                //TODO: создать пагинатор для коллекции
                // https://www.laravelia.com/post/how-to-create-pagination-from-laravel-collection,
                // https://laracasts.com/discuss/channels/laravel/how-to-paginate-laravel-collection
                return new SearchProductCollection($result->forPage(page: $page, perPage: $limit));
            }

            return new SearchProductCollection($result);
        } else {
            if ($orderBy !== null)
                $searchQuery = CatalogHelper::setOrderBy($searchQuery, $orderBy);

            if ($limit !== null) {
                return new SearchProductCollection($searchQuery->paginate(perPage: $limit, page: $page));
            }

            return new SearchProductCollection($searchQuery->get());
        }

    }

}
