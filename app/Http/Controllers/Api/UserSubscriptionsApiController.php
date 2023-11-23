<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\UserSubscriptionsRequest;
use App\Http\Resources\User\UserSubscriptionsResource;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserSubscriptionsApiController extends ApiController
{
    /**
     * Получает список всех действующих подписок
     *
     * @param UserSubscriptionsRequest $request
     * @return JsonResponse
     */
    public function subscriptions(UserSubscriptionsRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        return $this->sendResponse(
            UserSubscriptionsResource::collection(
                Subscription::where('active', true)
                    ->orderBy('id')
                    ->get()
            ),
        );
    }


    /**
     * Настраивает на какие подписки пользователь подписан
     *
     * @param UserSubscriptionsRequest $request
     * @return JsonResponse
     */
    public function setSubscriptions(UserSubscriptionsRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        $subscriptions = $request->input('query.subscriptions');

        if ($subscriptions !== null) {
            $user->subscriptions()->sync($subscriptions);
        }

        return $this->sendResponse(
            UserSubscriptionsResource::collection($user->subscriptions)
        );
    }
}
