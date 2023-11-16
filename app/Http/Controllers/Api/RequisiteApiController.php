<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\RequisiteResource;
use App\Models\Requisite;
use Illuminate\Http\JsonResponse;

class RequisiteApiController extends ApiController
{
    /**
     * @return JsonResponse
     */
    public function getRequisite(): JsonResponse
    {
        return $this->sendResponse(new RequisiteResource(Requisite::first()));
    }
}
