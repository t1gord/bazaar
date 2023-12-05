<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\CdekRequest;
use App\Services\Cdek\CdekService;
use Illuminate\Http\JsonResponse;

class CdekApiController extends ApiController
{
    /**
     * @param CdekService $cdekService
     * @return array|JsonResponse|string[]
     */
    public function countries(CdekService $cdekService): array|JsonResponse
    {
        $result = $cdekService->getCountries();

        if (isset($result['error'])) {
            return response()->json([
                'ok' => false,
                'error' => $result['error']
            ]);
        }

        return $result;
    }


    /**
     * @param CdekRequest $request
     * @param CdekService $cdekService
     * @return array|JsonResponse|string[]
     */
    public function regions(CdekRequest $request, CdekService $cdekService): array|JsonResponse
    {
        $result = $cdekService->getRegions($request->input('query.countryCode'));

        if (isset($result['error'])) {
            return response()->json([
                'ok' => false,
                'error' => $result['error']
            ]);
        }

        return $result;
    }


    /**
     * @param CdekRequest $request
     * @param CdekService $cdekService
     * @return array|JsonResponse|string[]
     */
    public function cities(CdekRequest $request, CdekService $cdekService): array|JsonResponse
    {
        $result = $cdekService->getCities(
            countryCode: $request->input('query.countryCode'),
            regionCode: $request->input('query.regionCode'),
            city: $request->input('query.cityName')
        );

        if (isset($result['error'])) {
            return response()->json([
                'ok' => false,
                'error' => $result['error']
            ]);
        }

        return $result;
    }


    /**
     * @param CdekRequest $request
     * @param CdekService $cdekService
     * @return array|JsonResponse|string[]
     */
    public function pvzs(CdekRequest $request, CdekService $cdekService): array|JsonResponse
    {
        $result = $cdekService->getOffices(
            cityCodes: $request->input('query.cityCodes', []),
            postalCode: $request->input('query.postalCode'),
            pvzCode: $request->input('query.pvzCode'),
            isHandout: true
        );


        if (!$result)
            return $this->sendError('cityCodes, postalCode or pvzCode', ErrorCode::Failed);


        return $result;
    }


    /**
     * @param CdekRequest $request
     * @param CdekService $cdekService
     * @return array|false[]|string[]
     */
    public function calculateProductShip(CdekRequest $request, CdekService $cdekService): array
    {
        return $cdekService->calcTariff(
            from: $request->input('query.fromCityCode', 44),
            to: $request->input('query.toCityCode')
        );
    }


    /**
     * @param CdekRequest $request
     * @param CdekService $cdekService
     * @return array|false[]|string[]
     */
    public function orderStatus(CdekRequest $request, CdekService $cdekService): array
    {
        return $cdekService->getOrderStatus($request->input('query.uuid'));
    }

}
