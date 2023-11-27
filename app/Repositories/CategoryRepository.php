<?php

namespace App\Repositories;

use App\Models\Category as Model;
use Illuminate\Support\Collection;

/**
 * Class CategoryRepository
 *
 * @package App\Repositories
 */
class CategoryRepository extends CoreRepository
{
    /**
     * @return string
     */
    protected function getModelClass(): string
    {
        return Model::class;
    }


    /**
     * @param int $limit
     * @return Collection|null
     */
    public function listForPopularInSearch(int $limit = 5): ?Collection
    {
        return $this->startConditions()
            ->query()
            ->where('popular', true)
            ->with('url')
            ->limit($limit)
            ->get();
    }
}
