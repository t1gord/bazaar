<?php

namespace App\Http\Controllers\Api;

use App\Models\ConditionReturn;
use Illuminate\Http\JsonResponse;

class ConditionReturnController extends ApiController
{
    /**
     * @return JsonResponse
     */
    public function getReturns(): JsonResponse
    {
        return $this->sendResponse(ConditionReturn::query()->first());
    }
}
