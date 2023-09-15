<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Error;
use App\Helpers\RussianPost;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RussianPostController extends ApiController
{
    public function getPostOffices(Request $request): JsonResponse|\stdClass
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $postalCode = $query['postalCode'] ?? false;
        $address = $query['address'] ?? false;

        return RussianPost::offices($postalCode, $address);
    }

    public function getStatus(Request $request): JsonResponse|array
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $trackId = $query['trackId'] ?? false;
        if (!$trackId)
            return Error::empty('query.trackId');

        return RussianPost::status($trackId);
    }


    public function getCost(Request $request): JsonResponse
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $from = $query['from'] ?? false;
        if (!$from)
            return Error::empty('query.from');

        $to = $query['to'] ?? false;
        if (!$to)
            return Error::empty('query.to');

        return RussianPost::calculateShippingCost($from, $to);
    }


    public function getPeriod(Request $request): JsonResponse|Carbon
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $from = $query['from'] ?? false;
        if (!$from)
            return Error::empty('query.from');

        $to = $query['to'] ?? false;
        if (!$to)
            return Error::empty('query.to');

        return RussianPost::period($from, $to);
    }
}
