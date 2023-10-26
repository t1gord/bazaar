<?php

namespace App\Repositories;

use App\Models\City as Model;
use Illuminate\Support\Collection;

/**
 * Class CityRepository
 *
 * @package App\Repositories
 */
class CityRepository extends CoreRepository
{
    /**
     * @return string
     */
    protected function getModelClass(): string
    {
        return Model::class;
    }


    /**
     * Город по id
     *
     * @param $id
     * @return Model|null
     */
    public function getCityById($id): ?Model
    {
        return $this->startConditions()->find($id);
    }


    /**
     * Город по code
     *
     * @param $code
     * @return Model|null
     */
    public function getCityByCode($code): ?Model
    {
        return $this->startConditions()->where('slug', $code)->first();
    }


    /**
     * Приоритетные города для показа вверху списка
     *
     * @return Collection|null
     */
    public function getPrioritizedCities(): ?Collection
    {
        return $this->startConditions()
            ->where('priority', '>', 0)
            ->orderBy('priority')
            ->get();
    }


    /**
     * Города в которых есть склад
     *
     * @return Collection|null
     */
    public function getCitiesWithStore(): ?Collection
    {
        return $this->startConditions()
            ->where('sklad', true)
            ->orderBy('priority', 'desc')
            ->select(['id', 'name', 'address'])
            ->get();
    }


    /**
     * Остальные города. Без приоритетных.
     *
     * @param $limit
     * @param $page
     * @return Collection|null
     */
    public function getOtherCities($limit, $page): ?Collection
    {
        $query = $this->startConditions()
            ->where('priority', 0)
            ->orderBy('name');

        if ($limit) {
            return $query->paginate(perPage: $limit, page: $page);
        } else {
            return $query->get();
        }
    }
}
