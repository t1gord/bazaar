<?php

namespace App\Http\Controllers\Api;

use App\Models\ConditionReturn;
use Illuminate\Http\JsonResponse;

class ConditionReturnController extends ApiController
{
    public function getReturns(): JsonResponse
    {
        return $this->sendResponse(ConditionReturn::first(), 200);
    }
}
