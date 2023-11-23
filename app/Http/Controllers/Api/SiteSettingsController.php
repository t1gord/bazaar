<?php

namespace App\Http\Controllers\Api;

use App\Actions\AddCitySettings;
use App\Http\Requests\SiteSettingRequest;
use App\Http\Resources\RequisiteResource;
use App\Http\Resources\SiteSettingsResource;
use App\Models\Requisite;
use App\Models\SiteSettings;
use App\Models\Social;
use App\Repositories\CityRepository;
use App\Repositories\SocialRepository;
use Illuminate\Http\JsonResponse;

class SiteSettingsController extends ApiController
{
    /**
     * @param SiteSettingRequest $request
     * @param AddCitySettings $addCitySettings
     * @param CityRepository $cityRepository
     * @param SocialRepository $socialRepository
     * @return JsonResponse
     */
    public function getSiteSettings(
        SiteSettingRequest $request,
        AddCitySettings    $addCitySettings,
        CityRepository     $cityRepository,
        SocialRepository $socialRepository
    ): JsonResponse
    {
        $selectedCity = $request->input('query.id');

        $siteSettings = SiteSettings::first();

        $response = [
            'settings' => new SiteSettingsResource(
                $addCitySettings->handle($siteSettings, $cityRepository, $selectedCity)
            ),
            'social' => $socialRepository->getAllActive(),
            'requisites' => new RequisiteResource(Requisite::first()),
        ];

        return $this->sendResponse($response);
    }
}
