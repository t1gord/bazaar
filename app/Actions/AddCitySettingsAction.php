<?php

namespace App\Actions;

use App\Models\SiteSettings;
use App\Repositories\CityRepository;

class AddCitySettingsAction
{
    /**
     * @param SiteSettings $siteSettings
     * @param CityRepository $repository
     * @param int|null $id
     * @return SiteSettings
     */
    public function handle(SiteSettings $siteSettings, CityRepository $repository, int $id = null): SiteSettings
    {
        if ($id !== null) {
            $cityData = $repository->getCityById($id);
            $fill = [];

            if ($cityData->address !== null)
                $fill['address'] = $cityData->address;

            if ($cityData->phone !== null)
                $fill['phone'] = $cityData->phone;

            if ($cityData->email !== null)
                $fill['email'] = $cityData->email;

            if ($cityData->work_mode !== null)
                $fill['work_time'] = $cityData->work_mode;

            $siteSettings->fill($fill);
        }

        return $siteSettings;
    }
}
