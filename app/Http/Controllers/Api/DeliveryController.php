<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
