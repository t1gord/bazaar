<?php

namespace App\Http\Controllers\Api;

use App\Models\PaymentTerm;
use Illuminate\Http\JsonResponse;

class PaymentTermController extends ApiController
{
    public function getTerms(): JsonResponse
    {
        return $this->sendResponse(PaymentTerm::all(), 200);
    }
}
