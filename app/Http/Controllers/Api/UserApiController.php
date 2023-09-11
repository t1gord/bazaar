<?php

namespace App\Http\Controllers\Api;

use App\Helper\JWToken;
use App\Helpers\Api\ImageHelper;
use App\Helpers\Auth\UpdateJwt;
use App\Helpers\Error;
use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductResource;
use App\Http\Resources\User\AuthUserResource;
use App\Http\Resources\User\UserResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserFavoriteProduct;
use App\Models\UsersJwtToken;
use Carbon\Carbon;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserApiController extends Controller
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
            return response()->json([
                'ок' => false,
                'error' => 'user with this login was not found'
            ]);
        }

        if (!password_verify($pass, $user->password)) {
            return response()->json([
                'ок' => false,
                'error' => 'password is wrong'
            ]);
        }

        $jwt = UpdateJwt::primary($user->id);

        $refreshJwt = UpdateJwt::refresh($user->id);


        $return = new \stdClass();
        $return->jwtPrimary = $jwt;
        $return->jwtPrimaryExp = 1;
        $return->jwtRefresh = $refreshJwt;
        $return->jwtRefreshExp = 30;
        $return->user = new AuthUserResource($user);

        return $return;
    }


    public function registration (Request $request, $order = false): Model|User|JsonResponse|\stdClass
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

        if (!$smsCode and !$order) {
            if (User::where('phone_number', $phone)->first()) {
                return response()->json([
                    'ok' => false,
                    'error' => 'user with this phone number already exists'
                ]);
            }

            return response()->json([
                'smsCode' => 1234,
            ]);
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

            $jwt = UpdateJwt::primary($newUser->id);

            $refreshJwt = UpdateJwt::refresh($newUser->id);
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
        $token = $jwt['primary'] ?? false;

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

        $return = new \stdClass();
        $return->user = $user;

        if (isset($query['orders']) && $query['orders'] == true) {
            $ordersQuery = Order::where('user_id', $user->id)->with('carts.product', 'status');

            if (isset($query['orderBy'])) {
                $orderBy = (isset($query['orderBy']['column'])) ? $query['orderBy']['column'] : 'id';
                $orderDirection = (isset($query['orderBy']['direction'])) ? $query['orderBy']['direction'] : 'desc';

                $ordersQuery = $ordersQuery->orderBy($orderBy, $orderDirection);
            }

            if (isset($query['skip']) && isset($query['take'])) {
                $ordersQuery = $ordersQuery->skip($query['skip'])->take($query['take']);
            }

            $orders = $ordersQuery->get();

            if ($orders) {
                $ordersData = [];

                foreach ($orders as $id => $order) {
                    $ordersData[$id]['id'] = $order->id;
                    $ordersData[$id]['status'] = $order->status->name;
                    $ordersData[$id]['items'] = $order->carts;
                }

                $return->orders = $ordersData;
            }
        }

//            if (isset($query['delivery_methods']) && $query['delivery_methods'] == true) {
//                $return->deliveryMethods = DeliveryMethodResource::collection($user->deliveryMethods);
//            }
//
//            if (isset($query['subscriptions']) && $query['subscriptions'] == true) {
//                $return->subscriptions = $user->subscriptions;
//            }


        if (isset($query['notifications']) && $query['notifications'] == true) {
            // TODO: add notifications
        }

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


    public function refreshToken(): JsonResponse|\stdClass
    {
        $token = $_SERVER['HTTP_JWT'] ?? "";
        try {
            $decoded = JWT::decode($token, new Key(env('JWT_KEY'), 'HS256'));
            $decodedArray = (array)$decoded;
            if ($decodedArray["type"] == UsersJwtToken::TYPE_REFRESH) {
                $existRefreshToken = UsersJwtToken::where([
                    'user_id' => $decodedArray['userId'],
                    'token' => $token,
                    'type' => UsersJwtToken::TYPE_REFRESH
                ])->where('expire_at', '>', Carbon::now()->timestamp)
                    ->first();
                if ($existRefreshToken) {
                    UsersJwtToken::where(['user_id' => $decodedArray['userId']])->delete();

                    $nowTimestamp = Carbon::now()->timestamp;

                    $token = new UsersJwtToken();
                    $token->user_id = $decodedArray['userId'];
                    $token->type = UsersJwtToken::TYPE_PRIMARY;
                    $token->save();

                    $refreshToken = new UsersJwtToken();
                    $refreshToken->user_id = $decodedArray['userId'];
                    $refreshToken->type = UsersJwtToken::TYPE_REFRESH;
                    $refreshToken->save();

                    $payloadPrimary = [
                        'sub' => 'user',
                        'exp' => Carbon::now()->addDay()->timestamp,
                        'nbf' => Carbon::now()->subSecond()->timestamp,
                        'jti' => $token->id,
                        'userId' => $decodedArray['userId'],
                        'type' => UsersJwtToken::TYPE_PRIMARY
                    ];

                    $jwt = JWT::encode($payloadPrimary, env('JWT_KEY'), 'HS256');
                    $token->token = $jwt;
                    $token->expire_at = $payloadPrimary['exp'];
                    $token->created_at = $nowTimestamp;
                    $token->save();

                    $payloadRefresh = [
                        'sub' => 'user',
                        'exp' => Carbon::now()->addDays(2)->timestamp,
                        'nbf' => $payloadPrimary['exp'],
                        'jti' => $refreshToken->id,
                        'userId' => $decodedArray['userId'],
                        'type' => UsersJwtToken::TYPE_REFRESH
                    ];

                    $refreshJwt = JWT::encode($payloadRefresh, env('JWT_KEY'), 'HS256');
                    $refreshToken->token = $refreshJwt;
                    $refreshToken->expire_at = $payloadRefresh['exp'];
                    $refreshToken->created_at = $nowTimestamp;
                    $refreshToken->save();

                    $return = new \stdClass();
                    $return->jwt = $jwt;
                    $return->refreshJwt = $refreshJwt;

                    return $return;
                } else {
                    return response()->json(false);
                }
            }
            return response()->json(false);
        } catch (\Exception $e) {
            return response()->json(false);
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
}
