<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\DeliveryMethodDefault;
use App\Helpers\Constants\DeliveryType;
use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\DeliveryMethodRequest;
use App\Http\Requests\DeliveryMethodShowRequest;
use App\Http\Requests\DeliveryMethodStoreRequest;
use App\Http\Requests\DeliveryMethodUpdateRequest;
use App\Http\Resources\DeliveryMethodResource;
use App\Models\DeliveryMethod;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;

class DeliveryMethodApiController extends ApiController
{

    /**
     * Получить все способы получения пользователя
     *
     * @param DeliveryMethodRequest $request
     * @return JsonResponse
     */
    public function index(DeliveryMethodRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        $DeliveryMethods = DeliveryMethod::where('user_id', $user->id)
            ->orderBy('id')
            ->get();

        if (!$DeliveryMethods->contains('default', true)) {
            DeliveryMethodDefault::set($user->id);

            return $this->sendResponse(
                DeliveryMethodResource::collection(
                    DeliveryMethod::where('user_id', $user->id)
                        ->orderBy('id')
                        ->get()
                ),
                200
            );
        }

        return $this->sendResponse(DeliveryMethodResource::collection($DeliveryMethods), 200);
    }


    /**
     * Получить способ получения
     *
     * @param DeliveryMethodShowRequest $request
     * @return JsonResponse
     */
    public function show(DeliveryMethodShowRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        return $this->sendResponse(
            new DeliveryMethodResource(
                DeliveryMethod::find($request->input('query.id'))),
            200
        );
    }


    /**
     * Новый способ получения
     *
     * @param DeliveryMethodStoreRequest $request
     * @return JsonResponse
     */
    public function new(DeliveryMethodStoreRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        return $this->create($request);
    }


    /**
     * Новый способ получения из заказа
     *
     * @param $request
     * @param int|null $userId
     * @return mixed
     */
    public function newFromOrder($request, int $userId = null): mixed
    {
        return $this->create($request, true, $userId);
    }


    /**
     * Создать способ получения
     *
     * @param $request
     * @param bool $returnId
     * @param int|null $userId
     * @return mixed
     */
    private function create($request, bool $returnId = false, int $userId = null): mixed
    {
        $data = $request->input('query.deliveryData');
        $userId = $userId ?? $request->input('query.userId');

        if ($data['deliveryId'] === DeliveryType::OTHER OR $userId === null)
            return null;

        $newData = ['user_id' => $userId];

        $newData = self::setNewData($data, $newData);

        try {
            $deliveryMethod = DeliveryMethod::create($newData);

            if ($returnId)
                return $deliveryMethod->id;

            return $this->sendResponse(new DeliveryMethodResource($deliveryMethod));
        } catch (Exception $e) {
            if ($returnId)
                return $e;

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
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        $data = $request->input('query.deliveryData');
        $newData = self::setNewData($data);

        try {
            $deliveryMethod = DeliveryMethod::find($request->input('query.deliveryId'));

            $default = $newData['default'] ?? false;

            if ($default)
                DeliveryMethodDefault::reset($user->id);

            $deliveryMethod->update($newData);

            return $this->sendResponse(new DeliveryMethodResource($deliveryMethod));
        } catch (Exception $e) {
            return $this->sendError($e->getMessage(), code: ErrorCode::Unexpected);
        }
    }


    /**
     * Настроить массив с данными для добавления/изменения
     *
     * @param $data
     * @param array $newData
     * @return array
     */
    static function setNewData($data, array $newData = []): array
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


    /**
     * Удалить способ получения
     *
     * @param DeliveryMethodShowRequest $request
     * @return JsonResponse
     */
    public function delete(DeliveryMethodShowRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        try {
            $deliveryMethod = DeliveryMethod::find($request->input('query.id'));

            if ($deliveryMethod->default) {
                $deliveryMethod->delete();

                DeliveryMethodDefault::set($user->id);
            } else {
                $deliveryMethod->delete();
            }

            return $this->sendResponse('Delivery Method successfully deleted');

        } catch (Exception $e) {
            return $this->sendError($e->getMessage(), code: $e->getCode());
        }
    }
}
