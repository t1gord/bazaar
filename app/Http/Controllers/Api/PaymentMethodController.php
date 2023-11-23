<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\PaymentMethodResource;
use App\Models\PaymentMethod;
use Illuminate\Http\JsonResponse;

class PaymentMethodController extends ApiController
{
    /**
     * Получить список способов оплат
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->sendResponse(
            PaymentMethodResource::collection(
                PaymentMethod::where('active', true)->orderBy('id')->get()
            )
        );
    }
}
