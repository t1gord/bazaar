<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\DeliveryMethodDefault;
use App\Helpers\Constants\ErrorCode;
use App\Helpers\Error;
use App\Http\Requests\DeliveryMethodStoreRequest;
use App\Http\Requests\DeliveryMethodRequest;
use App\Http\Requests\DeliveryMethodShowRequest;
use App\Http\Requests\DeliveryMethodUpdateRequest;
use App\Http\Resources\DeliveryMethodResource;
use App\Models\DeliveryMethod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeliveryMethodApiController extends ApiController
{

    public function index(DeliveryMethodRequest $request): JsonResponse
    {
        $DeliveryMethods = DeliveryMethod::where('user_id', $request->input('query.userId'))
            ->orderBy('id')
            ->get();

        if (!$DeliveryMethods->contains('default', true)) {
            DeliveryMethodDefault::set($request->input('query.userId'));

            return $this->sendResponse(
                DeliveryMethodResource::collection(
                    DeliveryMethod::where('user_id', $request->input('query.userId'))
                        ->orderBy('id')
                        ->get()
                ),
                200
            );
        }

        return $this->sendResponse(DeliveryMethodResource::collection($DeliveryMethods), 200);
    }


    /**
     * Создать новый способ получения
     *
     * @param DeliveryMethodStoreRequest $request
     * @return JsonResponse
     */
    public function store(DeliveryMethodStoreRequest $request): JsonResponse
    {
        $data = $request->input('query.deliveryData');
        $newData = ['user_id' => $request->input('query.userId')];

        $newData = self::setNewData($data, $newData);

        try {
            $deliveryMethod = DeliveryMethod::create($newData);

            return $this->sendResponse(new DeliveryMethodResource($deliveryMethod));
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), code: ErrorCode::Unexpected);
        }
    }


    /**
     * Изменить способ получения
     *
     * @param DeliveryMethodUpdateRequest $request
     * @return JsonResponse
     */
    public function update(DeliveryMethodUpdateRequest $request): JsonResponse
    {

        $data = $request->input('query.deliveryData');
        $newData = self::setNewData($data);

        try {
            $deliveryMethod = DeliveryMethod::find($request->input('query.deliveryId'));

            $default = $newData['default'] ?? false;

            if ($default)
                DeliveryMethodDefault::reset($request->input('query.userId'));

            $deliveryMethod->update($newData);

            return $this->sendResponse(new DeliveryMethodResource($deliveryMethod));
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), code: ErrorCode::Unexpected);
        }
    }


    static function setNewData($data, $newData = [])
    {
        if (is_array($data)) {
            foreach ($data as $name => $value) {
                switch ($name) {
                    case 'deliveryId':
                        $newData['delivery_id'] = $value;
                        break;
                    case 'userName':
                        $newData['user_name'] = $value;
                        break;
                    case 'userPhone':
                        $newData['user_phone'] = $value;
                        break;
                    case 'userEmail':
                        $newData['user_email'] = $value;
                        break;
                    case 'userInn':
                        $newData['user_inn'] = $value;
                        break;
                    case 'pickupPointId':
                        $newData['issuing_point_id'] = $value;
                        break;
                    case 'postalCode':
                        $newData['postal_code'] = $value;
                        break;
                    case 'type':
                        $newData['type'] = ($value) ?? 'private';
                        break;
                    default:
                        $newData[$name] = $value;
                }
            }
        }

        return $newData;
    }


    public function action(Request $request, $order = false, $userId = false)
    {
        $query = $request->input('query');
        if ($order)
            $query = $query['order'] ?? false;

        if (!$query)
            return Error::empty('query');

        if (!$userId)
            $userId = $query['userId'] ?? false;

        if (!$userId)
            return Error::empty('query.userId');

        $data = ($order) ? $query['delivery'] ?? false : $query['data'] ?? false;
        if (!$data)
            return Error::empty('query.data');

        $newData = ['user_id' => $userId];

        if (is_array($data)) {
            foreach ($data as $name => $value) {
                switch ($name) {
                    case 'deliveryId':
                        $newData['delivery_id'] = $value;
                        break;
                    case 'userName':
                        $newData['user_name'] = $value;
                        break;
                    case 'userPhone':
                        $newData['user_phone'] = $value;
                        break;
                    case 'userEmail':
                        $newData['user_email'] = $value;
                        break;
                    case 'userInn':
                        $newData['user_inn'] = $value;
                        break;
                    case 'pickupPointId':
                        $newData['issuing_point_id'] = $value;
                        break;
                    case 'postalCode':
                        $newData['postal_code'] = $value;
                        break;
                    case 'type':
                        $newData['type'] = ($value) ?? 'private';
                        break;
                    default:
                        $newData[$name] = $value;
                }
            }

        }

        $ruri = explode('?', $request->getRequestUri());

        if ($ruri[0] == '/api/addUserDelivery' or $order) {
            try {
                $delivery = DeliveryMethod::create($newData);

                if ($order)
                    return $delivery->id;
            } catch (\Exception $e) {
                return Error::notSaved($e->getMessage());
            }

        } elseif ($ruri[0] == '/api/updateUserDelivery') {
            $methodId = $query['id'] ?? false;
            if (!$methodId)
                return Error::empty('query.id');

            try {
                $method = DeliveryMethod::find($methodId);

                $default = $newData['default'] ?? false;

                if ($default)
                    DeliveryMethodDefault::reset($userId);

                $method->update($newData);
            } catch (\Exception $e) {
                return Error::notSaved($e->getMessage());
            }

        } elseif ($ruri[0] == '/api/deleteUserDelivery') {
            $methodId = $query['id'] ?? false;
            if (!$methodId)
                return Error::empty('query.id');

            try {
                $method = DeliveryMethod::find($methodId);

                if ($method->default) {
                    DeliveryMethodDefault::set($userId);
                }

                $method->delete();
            } catch (\Exception $e) {
                return Error::notMake($e->getMessage());
            }
        }


        return response()->json(['ok' => true]);
    }


    public function show(DeliveryMethodShowRequest $request): JsonResponse
    {
        return $this->sendResponse(
            new DeliveryMethodResource(
                DeliveryMethod::find($request->input('query.id'))),
            200
        );
    }
}
