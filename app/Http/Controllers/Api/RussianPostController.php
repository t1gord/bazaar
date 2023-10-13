<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Error;
use App\Helpers\RussianPost;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RussianPostController extends ApiController
{
    public function getPostOffices(Request $request): JsonResponse|\stdClass //TODO: встроить валидацию
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $postalCode = $query['postalCode'] ?? false;
        $address = $query['address'] ?? false;

        return RussianPost::offices($postalCode, $address);
    }

    public function getStatus(Request $request): JsonResponse|array //TODO: встроить валидацию
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $trackId = $query['trackId'] ?? false;
        if (!$trackId)
            return Error::empty('query.trackId');

        return RussianPost::status($trackId);
    }


    public function getCost(Request $request): JsonResponse //TODO: встроить валидацию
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


    public function getPeriod(Request $request): JsonResponse|Carbon //TODO: встроить валидацию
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
