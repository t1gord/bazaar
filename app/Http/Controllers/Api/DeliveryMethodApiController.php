<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DeliveryMethodResource;
use App\Models\DeliveryMethod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DeliveryMethodApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse|AnonymousResourceCollection
    {
        $query = $request->input('query', false);
        $userId = $query['userId'] ?? false;

        if (!$query or !$userId) {
            return response()->json(false);
        }

        return DeliveryMethodResource::collection(DeliveryMethod::where('user_id', $query['userId'])->get());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse|\stdClass
    {
        $query = $request->input('query');

        if (isset($query['userId']) && isset($query['deliveryId']) && isset($query['city'])) {

            $deliveryMethod = new DeliveryMethod;

            foreach ($query as $name => $value) {
                $deliveryMethod->{$name} = $value;
            }

            $deliveryMethod->save();

            $return = new \stdClass();
            $return->id = $deliveryMethod->id;

            return $return;
        }

        return response()->json(false);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request): DeliveryMethodResource|JsonResponse
    {
        $query = $request->input('query', false);
        $deliveryMethodId = $query['id'] ?? false;

        if (!$query or !$deliveryMethodId) {
            return response()->json(false);
        }

        $deliveryMethod = DeliveryMethod::find($deliveryMethodId);

        if ($deliveryMethod)
            return DeliveryMethodResource::make($deliveryMethod);

        return response()->json(false);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $query = $request->input('query');

        if (!$query or !isset($query['id'])) {
            return response()->json(false);
        }

        $deliveryMethod = DeliveryMethod::where('id', $query['id'])->first();

        if ($deliveryMethod && isset($query['data'])) {
            foreach ($query['data'] as $name => $value) {
                $deliveryMethod->{$name} = $value;
            }

            $deliveryMethod->save();

            return $deliveryMethod;
        }

        return response()->json(false);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request): JsonResponse|string
    {
        $query = $request->input('query');

        if (!$query) {
            return response()->json(false);
        }

        if (isset($query['id'])) {
            $deliveryMethod = DeliveryMethod::find($query['id']);

            if ($deliveryMethod && isset($query['destroy']) && $query['destroy'] == 'true') {
                $deliveryMethod->delete();

                return "Delivery method id:{$deliveryMethod->id} has been removed";
            }
        }

        return response()->json(false);
    }
}
