<?php

namespace App\Http\Controllers\Api;

use App\Enums\ErrorCode;
use App\Helper\JWToken;
use App\Helpers\Api\ImageHelper;
use App\Helpers\Auth\GenerateJwt;
use App\Helpers\Error;
use App\Http\Requests\AuthRequest;
use App\Http\Requests\CheckAuthRequest;
use App\Http\Requests\ReadUserNotificationRequest;
use App\Http\Requests\RegistrationRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UserRequest;
use App\Http\Requests\UserSubscriptionsRequest;
use App\Http\Resources\Product\ProductResource;
use App\Http\Resources\User\AuthUserResource;
use App\Http\Resources\User\UserResource;
use App\Http\Resources\User\UserSubscriptionsResource;
use App\Http\Resources\UserNotificationResource;
use App\Models\Product;
use App\Models\Subscription;
use App\Models\User;
use App\Models\UserFavoriteProduct;
use App\Models\UsersJwtToken;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserApiController extends ApiController
{

    /**
     * Авторизация
     *
     * @param AuthRequest $request
     * @return JsonResponse
     */
    public function auth(AuthRequest $request): JsonResponse
    {
        $login = $request->input('query.login');
        $pass = $request->input('query.password');


        $user = User::where(function ($query) use ($login) {
            $query->where(['email' => $login])
                ->orWhere(['phone_number' => $login]);
        })->first();


        if (!password_verify($pass, $user->password)) {
            return $this->sendError('Password is wrong', ErrorCode::Wrong, 401);
        }

        $jwt = GenerateJwt::primary($user->id);

        $refreshJwt = GenerateJwt::refresh($user->id, $jwt);


        $return = new \stdClass();
        $return->jwtPrimary = $jwt;
        $return->jwtPrimaryExp = 1;
        $return->jwtRefresh = $refreshJwt;
        $return->jwtRefreshExp = 30;
        $return->user = new AuthUserResource($user);

        return $this->sendResponse($return);
    }


    /**
     * Регистрация пользователя
     *
     * @param RegistrationRequest $request
     * @param bool $isOrder
     * @return Model|User|JsonResponse
     */
    public function registration(RegistrationRequest $request, bool $isOrder = false): Model|User|JsonResponse
    {

        $query = $request->input('query');
        if ($isOrder)
            $query = $query['user'] ?? false;

        $phone = $query['phone'];
        $email = $query['email'] ?? '';
        $name = $query['name'] ?? '';
        $type = ($query['type'] ?? false) == 'business';
        $inn = $query['inn'] ?? '';

        $smsCode = $request->input('query.smsCode');

        /**
         * Заглушка SMS сервиса
         * TODO: сделать отправку и проверку SMS кода
         */
        if (!$smsCode and !$isOrder) {
            return response()->json([
                'smsCode' => 1234,
            ]);
        }

        if ($smsCode !== 1234 and !$isOrder) {
            return $this->sendError('smsCode is wrong, try again', ErrorCode::Wrong, 401);
        }

        try {
            $newUser = User::create([
                'name' => $name,
                'email' => $email,
                'phone_number' => $phone,
                'password' => password_hash($phone, null),
                'type' => $type,

            ]);

            if ($inn)
                $newUser->properties()->create(['name' => 'ИНН', 'value' => $inn]);

            if ($isOrder)
                return $newUser;

            $jwt = GenerateJwt::primary($newUser->id);

            $refreshJwt = GenerateJwt::refresh($newUser->id, $jwt);
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }

        $return = new \stdClass();
        $return->jwtPrimary = $jwt;
        $return->jwtPrimaryExp = 1;
        $return->jwtRefresh = $refreshJwt;
        $return->jwtRefreshExp = 30;
        $return->user = new AuthUserResource($newUser);

        return $this->sendResponse($return);
    }


    /**
     * Проверка аутентификации по jwt
     *
     * @param CheckAuthRequest $request
     * @return JsonResponse
     */
    public function checkAuth(CheckAuthRequest $request): JsonResponse
    {
        $jwt = $request->input('jwt');
        $token = $request->cookie('jwtPrimary') ?? ($jwt['primary'] ?? false);

        $userId = UsersJwtToken::where('token', $token)->where('type', 'primary'
        )->pluck('user_id');

        $user = User::where('id', $userId)->first();

        if (!$user)
            return $this->sendError('User not found', ErrorCode::Exists, 404);

        return $this->sendResponse(new UserResource($user));
    }


    /**
     * Получить пользователя
     *
     * @param UserRequest $request
     * @return JsonResponse
     */
    public function show(UserRequest $request): JsonResponse
    {
        return $this->sendResponse(
            new UserResource(User::find($request->input('query.userId')))
        );
    }


    /**
     * Изменить данные пользователя
     *
     * @param UpdateUserRequest $request
     * @return JsonResponse
     */
    public function update(UpdateUserRequest $request): JsonResponse
    {
        $userId = $request->input('query.userId');
        $data = $request->input('query.data');
        $avatar = $request->file('avatar');

        $user = User::find($userId);


        // Работа с аватаркой
        $deleteAvatar = $request->input('query.deleteAvatar');

        if ($deleteAvatar) {
            $oldAvatar = $user->avatar;
            if (!$oldAvatar->isEmpty()) {
                ImageHelper::delete($oldAvatar, true, $user, 'avatar');
            }
        }

        if ($avatar) {
            // удаляем старую картинку если она есть
            $oldAvatar = $user->avatar;
            if (!$oldAvatar->isEmpty()) {
                ImageHelper::delete($oldAvatar);
            }

            try {
                ImageHelper::save(
                    $user,
                    $avatar,
                    'user',
                    'avatar_' . $user->id . '.' . $avatar->getFileName()
                );
            } catch (\Exception $e) {
                \Log::error($e->getMessage());
            }
        }


        // Работа с данными пользователя
        $update = [];

        foreach ($data as $name => $value) {
            if ($name == 'phone') {
                $name = 'phone_number';
            }

            if ($name == 'password') {
                $update[$name] = password_hash($value, null);
            } elseif ($name == 'type') {
                $update[$name] = $value == 'business';
            } else {
                $update[$name] = $value;
            }

        }

        $user->update($update);

        return $this->sendResponse(new UserResource($user));
    }


    public function delete(UserRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));
        try {
            $user->delete();
            return $this->sendResponse("user ID:{$request->input('query.userId')} successfully deleted", 200);
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), code: $e->getCode());
        }

    }

    public function getFavoriteProducts(Request $request): JsonResponse|AnonymousResourceCollection
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $userId = $query['userId'] ?? false;
        if (!$userId)
            return Error::empty('query.userId');


        return ProductResource::collection(
            Product::whereIn('id',
                UserFavoriteProduct::where(['user_id' => $userId])
                    ->pluck('product_id')
                    ->toArray()
            )->with('images')->get()
        );
    }


    public function changeFavoriteProduct(Request $request): JsonResponse
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $productId = $query['productId'] ?? false;
        if (!$productId)
            return Error::empty('query.productId');

        $userId = $query['userId'] ?? false;
        if (!$userId)
            return Error::empty('query.userId');


        $product = Product::where(['id' => $productId])->first();
        if (!$product)
            return Error::notFound($productId, Product::class);


        if ($request->getRequestUri() == '/api/setFavoriteProduct') {
            UserFavoriteProduct::firstOrCreate(
                [
                    'user_id' => $userId,
                    'product_id' => $productId
                ]
            );
        } elseif ($request->getRequestUri() == '/api/unsetFavoriteProduct') {
            UserFavoriteProduct::where([
                'user_id' => $userId,
                'product_id' => $productId
            ])->delete();
        }

        return response()->json(['ok' => true]);
    }


    public function importFavoriteFromCookies(Request $request, $order = false, $userId = false): JsonResponse
    {
        $query = $request->input('query');
        if ($order)
            $query = $query['favorite'] ?? false;

        if (!$query)
            return Error::empty('query');

        $cookieFavorite = $query['cookieFavorite'] ?? false;

        if (!$cookieFavorite) {
            return response()->json([
                'ok' => false,
                'error' => 'cookies "favorites" was not found'
            ]);
        }

        if (!$userId)
            $userId = $query['userId'] ?? false;

        if (!$userId)
            return Error::empty('query.userId');


        $upsertData = [];
        foreach ($cookieFavorite as $productId) {
            $upsertData[] = ['user_id' => $userId, 'product_id' => $productId];
        }

        try {
            UserFavoriteProduct::upsert(
                $upsertData,
                ['user_id', 'product_id'],
                ['user_id', 'product_id']
            );
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'error' => $e->getMessage()
            ]);
        }

        return response()->json([
            'ok' => true
        ]);

    }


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


    public function notifications(UserRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        return $this->sendResponse(UserNotificationResource::collection($user->notifications()->with('value')->get()), 200);
    }


    public function markReadNotification(ReadUserNotificationRequest $request): JsonResponse
    {
        try {
            \DB::table('user_read_notifications')->insert([
                'user_id' => $request->input('query.userId'),
                'user_notification_id' => $request->input('query.id'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            return $this->sendResponse('Notification was marked as read', 200);
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), code: $e->getCode());
        }
    }


    public function markUnreadNotification(ReadUserNotificationRequest $request): JsonResponse
    {
        try {
            \DB::table('user_read_notifications')
                ->where('user_id', $request->input('query.userId'))
                ->where('user_notification_id', $request->input('query.id'))
                ->delete();

            return $this->sendResponse('Notification marked as unread');
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), code: $e->getCode());
        }
    }
}
