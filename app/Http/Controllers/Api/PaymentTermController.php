<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentTermResource;
use App\Models\PaymentTerm;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentTermController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getTerms():AnonymousResourceCollection
    {
            return PaymentTermResource::collection(PaymentTerm::all());

    }
}
