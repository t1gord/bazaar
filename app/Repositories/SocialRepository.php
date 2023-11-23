<?php

namespace App\Repositories;

use App\Models\Social as Model;
use Illuminate\Support\Collection;

class SocialRepository extends CoreRepository
{
    /**
     * @return string
     */
    protected function getModelClass(): string
    {
        return Model::class;
    }


    /**
     * Все активные соцсети
     *
     * @return Collection|null
     */
    public function getAllActive(): ?Collection
    {
        return $this->startConditions()
            ->query()
            ->where('active', true)
            ->get()
            ->makeHidden('site_setting_id');
    }
}
