<?php

namespace App\Http\Controllers\Api;

use App\Models\Delivery;
use Illuminate\Http\JsonResponse;

class DeliveryController extends ApiController
{

    /**
     * @return JsonResponse
     */
    public function deliveries(): JsonResponse
    {
        return $this->sendResponse(Delivery::all(), 200);
    }
}
