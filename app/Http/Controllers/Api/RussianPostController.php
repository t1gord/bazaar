<?php

namespace App\Http\Controllers\Api;

use App\Helpers\RussianPost;
use App\Http\Requests\RussianPostRequest;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RussianPostController extends ApiController
{
    /**
     * @param RussianPostRequest $request
     * @return JsonResponse|\stdClass
     */
    public function getPostOffices(RussianPostRequest $request): JsonResponse|\stdClass
    {
        $postalCode = $request->input('query.postalCode');
        $address = $request->input('query.address');

        return RussianPost::offices($postalCode, $address);
    }


    /**
     * @param RussianPostRequest $request
     * @return JsonResponse|array
     */
    public function getStatus(RussianPostRequest $request): JsonResponse|array
    {
        $trackId = $request->input('query.trackId', false);

        if (!$trackId)
            return $this->sendError('query.trackId');


        return RussianPost::status($trackId);
    }


    /**
     * @param RussianPostRequest $request
     * @return JsonResponse
     */
    public function getCost(RussianPostRequest $request): JsonResponse
    {
        $from = $request->input('query.from', false);
        $to = $request->input('query.to', false);


        if (!$from)
            return $this->sendError('query.from');

        if (!$to)
            return $this->sendError('query.to');


        return RussianPost::calculateShippingCost($from, $to);
    }


    /**
     * @param RussianPostRequest $request
     * @return JsonResponse|Carbon
     */
    public function getPeriod(RussianPostRequest $request): JsonResponse|Carbon
    {
        $from = $request->input('query.from', false);
        $to = $request->input('query.to', false);

        if (!$from)
            return $this->sendError('query.from');

        if (!$to)
            return $this->sendError('query.to');


        return RussianPost::period($from, $to);
    }


    /**
     * @param RussianPostRequest $request
     * @return JsonResponse
     */
    public function postalCodeByCityName(RussianPostRequest $request): JsonResponse
    {

        return RussianPost::postalCode($request->input('query.cityName'));
    }
}
