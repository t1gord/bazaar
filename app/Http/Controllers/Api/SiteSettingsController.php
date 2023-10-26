<?php

namespace App\Http\Controllers\Api;

use App\Actions\AddCitySettings;
use App\Http\Requests\SiteSettingRequest;
use App\Models\Requisite;
use App\Models\SiteSettings;
use App\Repositories\CityRepository;
use Illuminate\Http\JsonResponse;

class SiteSettingsController extends ApiController
{
    /**
     * @param SiteSettingRequest $request
     * @param AddCitySettings $addCitySettings
     * @param CityRepository $cityRepository
     * @return JsonResponse
     */
    public function getSiteSettings(
        SiteSettingRequest $request,
        AddCitySettings $addCitySettings,
        CityRepository $cityRepository
    ): JsonResponse
    {
        $selectedCity = $request->input('query.id');

        $siteSettings = SiteSettings::first();

        $response = [
            'settings' => $addCitySettings->handle($siteSettings, $cityRepository, $selectedCity),
            'requisites' => Requisite::first(),
        ];

        return $this->sendResponse($response);
    }
}
