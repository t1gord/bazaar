<?php

namespace App\Http\Controllers\Api;

use App\Helper\JWToken;
use App\Helpers\Api\ImageHelper;
use App\Helpers\Auth\GenerateJwt;
use App\Helpers\Error;
use App\Http\Requests\ReadUserNotificationRequest;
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

    public function auth(Request $request): JsonResponse|\stdClass
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $login = $query['login'] ?? false;
        if (!$login)
            return Error::empty('query.login');

        $pass = $query['password'] ?? false;
        if (!$pass)
            return Error::empty('query.password');


        $user = User::where(function ($query) use ($login) {
            $query->where(['email' => $login])
                ->orWhere(['phone_number' => $login]);
        })->first();

        if (!$user) {
            return Error::notFound($login, 'user', 'login');
        }

        if (!password_verify($pass, $user->password)) {
            return Error::wrong('password');
        }

        $jwt = GenerateJwt::primary($user->id);

        $refreshJwt = GenerateJwt::refresh($user->id, $jwt);


        $return = new \stdClass();
        $return->jwtPrimary = $jwt;
        $return->jwtPrimaryExp = 1;
        $return->jwtRefresh = $refreshJwt;
        $return->jwtRefreshExp = 30;
        $return->user = new AuthUserResource($user);

        return $return;
    }


    public function registration(Request $request, $order = false): Model|User|JsonResponse|\stdClass
    {

        $query = $request->input('query');
        if ($order)
            $query = $query['user'] ?? false;

        if (!$query)
            return Error::empty('query');

        $phone = $query['phone'] ?? false;
        if (!$phone)
            return Error::empty('query.phone');

        $email = $query['email'] ?? '';
        $name = $query['name'] ?? '';
        $type = ($query['type'] ?? false) == 'business';
        $inn = $query['inn'] ?? '';


        $smsCode = $query['smsCode'] ?? false;

        if (!$smsCode) {
            if (User::where('phone_number', $phone)->first()) {
                return response()->json([
                    'ok' => false,
                    'error' => 'user with this phone number already exists'
                ]);
            }

            if (!$order) {
                return response()->json([
                    'smsCode' => 1234,
                ]);
            }
        }

        // TODO: сделать отправку и проверку SMS кода
        if ($smsCode !== 1234 and !$order) {
            return response()->json([
                'ok' => false,
                'error' => 'smsCode is wrong, try again'
            ]);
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

            if ($order)
                return $newUser;

            $jwt = GenerateJwt::primary($newUser->id);

            $refreshJwt = GenerateJwt::refresh($newUser->id, $jwt);
        } catch (\Exception $e) {
            return Error::notSaved($e->getMessage());
        }

        $return = new \stdClass();
        $return->jwtPrimary = $jwt;
        $return->jwtPrimaryExp = 1;
        $return->jwtRefresh = $refreshJwt;
        $return->jwtRefreshExp = 30;
        $return->user = new AuthUserResource($newUser);

        return $return;
    }


    public function checkAuth(Request $request): JsonResponse|UserResource
    {
        $jwt = $request->input('jwt');
        $token = $request->cookie('jwtPrimary') ?? ($jwt['primary'] ?? false);

        $userId = UsersJwtToken::where('token', $token)->where('type', 'primary'
        )->pluck('user_id');

        $user = User::where('id', $userId)->first();

        if (!$user)
            return Error::notFound($userId, User::class);

        return new UserResource($user);
    }


    public function show(Request $request): JsonResponse|UserResource
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $userId = $query['userId'] ?? false;
        if (!$userId)
            return Error::empty('query.userId');


        $user = User::find($userId);
        if (!$user)
            return Error::notFound($userId, 'user');


//        if (isset($query['notifications']) && $query['notifications'] == true) {
//            // TODO: add notifications
//        }

        return new UserResource($user);
    }


    public function update(Request $request)
    {
        $query = $request->input('query');
        if (!$query)
            return Error::empty('query');

        $userId = $query['userId'] ?? false;
        if (!$userId)
            return Error::empty('query.userId');

        $data = $query['data'] ?? false;
        if (!$data)
            return Error::empty('query.data');

        $user = User::find($userId);
        if (!$user)
            return Error::notFound($userId, User::class);

        $avatar = $request->file('avatar');

        $deleteAvatar = $query['deleteAvatar'] ?? false;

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

            $newAvatar = ImageHelper::save(
                $user,
                $avatar,
                'user',
                'avatar_' . $user->id . '.' . $avatar->getFileName()
            );

            if ($newAvatar !== true)
                return Error::notSaved($newAvatar);
        }


        $update = [];

        foreach ($data as $name => $value) {
            if ($name == 'phone') {
                $name = 'phone_number';
            }

            if ($name == 'subscriptions') {
                $user->subscriptions()->sync($value);
            } else {
                if ($name == 'password') {
                    $update[$name] = password_hash($value, null);
                } elseif ($name == 'type') {
                    $update[$name] = $value == 'business';
                } else {
                    $update[$name] = $value;
                }
            }
        }

        $user->update($update);

        return new UserResource($user);
    }


    public function delete(UserRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));
        try {
            $user->delete();
            return $this->sendResponse("user ID:{$request->input('query.userId')} successfully deleted", 200);
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), $e->getCode());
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
            200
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
            return $this->sendError($e->getMessage(), $e->getCode());
        }
    }


    public function markUnreadNotification(ReadUserNotificationRequest $request): JsonResponse
    {
        try {
            \DB::table('user_read_notifications')
                ->where('user_id', $request->input('query.userId'))
                ->where('user_notification_id', $request->input('query.id'))
                ->delete();

            return $this->sendResponse('Notification marked as unread', 200);
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), $e->getCode());
        }
    }
}
