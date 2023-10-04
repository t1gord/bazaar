<?php

namespace App\Http\Controllers\Api;

use App\Models\PaymentTerm;
use Illuminate\Http\JsonResponse;

class PaymentTermController extends ApiController
{
    /**
     * @return JsonResponse
     */
    public function getTerms(): JsonResponse
    {
        return $this->sendResponse(PaymentTerm::all());
    }
}
