<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Error;
use App\Http\Controllers\Controller;
use App\Http\Resources\DeliveryMethodResource;
use App\Models\Delivery;
use App\Models\DeliveryMethod;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DeliveryMethodApiController extends Controller
{

    public function index(Request $request): JsonResponse|AnonymousResourceCollection
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $userId = $query['userId'] ?? false;
        if (!$userId)
            return Error::empty('query.userId');

        $DeliveryMethods = DeliveryMethod::where('user_id', $userId)->orderBy('id')->get();

        if (!$DeliveryMethods->contains('default', true)) {
            self::setFirstDefault($userId);

            return DeliveryMethodResource::collection(DeliveryMethod::where('user_id', $userId)->orderBy('id')->get());
        }

        return DeliveryMethodResource::collection($DeliveryMethods);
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

        $data = ($order) ? $query['delivery'] ?? false :  $query['data'] ?? false;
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
                    case 'type':
                        $newData['type'] = ($value) ?? 'private';
                        break;
                    default:
                        $newData[$name] = $value;
                }
            }
        }


        if ($request->getRequestUri() == '/api/addUserDelivery' or $order) {
            // снимаем дефолтность со всех методов пользователя
            self::resetDefault($userId);

            // устанавливаем новому методу дефолтное состояние
            $newData['default'] = true;

            try {
                $delivery = DeliveryMethod::create($newData);

                if ($order)
                    return $delivery->id;
            } catch (\Exception $e) {
                return Error::notSaved($e->getMessage());
            }

        } elseif ($request->getRequestUri() == '/api/updateUserDelivery') {
            $methodId = $query['id'] ?? false;
            if (!$methodId)
                return Error::empty('query.id');

            try {
                $method = DeliveryMethod::find($methodId);

                $default = $newData['default'] ?? false;

                if ($default)
                    self::resetDefault($userId);

                $method->update($newData);
            } catch (\Exception $e) {
                return Error::notSaved($e->getMessage());
            }

        } elseif ($request->getRequestUri() == '/api/deleteUserDelivery') {
            $methodId = $query['id'] ?? false;
            if (!$methodId)
                return Error::empty('query.id');

            try {
                $method = DeliveryMethod::find($methodId);

                if ($method->default){
                    self::setFirstDefault($userId);
                }

                $method->delete();
            } catch (\Exception $e) {
                return Error::notMake($e->getMessage());
            }
        }


        return response()->json(['ok' => true]);
    }


    public function show(Request $request): DeliveryMethodResource|JsonResponse
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $deliveryMethodId = $query['id'] ?? false;
        if (!$deliveryMethodId)
            return Error::empty('query.id');

        $deliveryMethod = DeliveryMethod::find($deliveryMethodId);

        if (!$deliveryMethod)
            return Error::notFound($deliveryMethodId, DeliveryMethod::class);

        return new DeliveryMethodResource($deliveryMethod);
    }


    public static function resetDefault($id): void
    {
        $user = User::find($id);

        foreach ($user->deliveryMethods as $dm) {
            $dm->update(['default' => false]);
        }
    }


    public static function setFirstDefault($id): void
    {
        $user = User::find($id);

        $dm = $user->deliveryMethods->sortBy('id')->first();

        if ($dm) {
            $dm->default = true;
            $dm->save();
        }
    }


    public function deliveries(): Collection
    {
        return Delivery::all();
    }

}
