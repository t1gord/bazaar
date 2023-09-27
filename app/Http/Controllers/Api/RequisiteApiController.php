<?php

namespace App\Http\Controllers\Api;

use App\Models\Requisite;
use Illuminate\Http\JsonResponse;

class RequisiteApiController extends ApiController
{
    public function getRequisite(): JsonResponse
    {
        return $this->sendResponse(Requisite::first(), 200);
    }
}
