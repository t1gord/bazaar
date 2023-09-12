<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Error;
use App\Helpers\RussianPost;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RussianPostController extends Controller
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

    public function getStatus(Request $request)
    {
        return RussianPost::status();
    }
}
