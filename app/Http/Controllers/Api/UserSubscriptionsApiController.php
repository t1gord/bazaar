<?php

namespace App\Http\Controllers\Api;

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
        $subscriptions = $request->input('query.subscriptions');

        $user = User::find($request->input('query.userId'));

        if ($subscriptions !== null) {
            $user->subscriptions()->sync($subscriptions);
        }

        return $this->sendResponse(
            UserSubscriptionsResource::collection($user->subscriptions)
        );
    }
}
