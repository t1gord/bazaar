<?php

namespace App\Http\Controllers\Api;

use App\Helper\JWToken;
use App\Helpers\Auth\UpdateJwt;
use App\Helpers\CheckQuery;
use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserFavoriteProduct;
use App\Models\UsersJwtToken;
use Carbon\Carbon;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Helpers\Auth\AuthByToken;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserApiController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Request $request): JsonResponse|\stdClass
    {
//        $jwt = $request->cookie('jwt_token');
//        $jwtRefresh = $request->cookie('jwt_refresh');
        $query = $request->input('query');

//        if ($jwt) {
//            $user = AuthByToken::getUser($jwt);
//
//            if (!$user) {
//                return response()->json([
//                    'ok' => false,
//                    'error' => 'user with this token was not found'
//                ]);
//            }
//        } else {
//            return response()->json([
//                'ok' => false,
//                'error' => 'token missing from request'
//            ]);
//        }

        if (!$query or !isset($query['id'])) {
            return response()->json(false);
        }

        $user = User::find($query['id']);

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

        return $return;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request): JsonResponse|\stdClass
    {

        $jwt = $request->input('access_token');
        $query = $request->input('query');

        if ($jwt) {
            $user = AuthByToken::getUser($jwt);
        } else {
            return response()->json(false);
        }

        if (!$user or !$query) {
            return response()->json(false);
        }

        $data = $query['data'];

        if ($data) {
            foreach ($data as $name => $value) {
                if ($name == 'subscriptions') {
                    $user->subscriptions()->sync($value);
                } else {
                    $user->{$name} = $value;
                }
            }

            $user->save();
        }

        $return = new \stdClass();
        $return->user = $user;

        return $return;
    }

//    /**
//     * Remove the specified resource from storage.
//     */
//    public function destroy(City $city)
//    {
//        //
//    }


    public function auth(Request $request): JsonResponse|\stdClass
    {
//        $login = $request->server('PHP_AUTH_USER');
//        $pass = $request->server('PHP_AUTH_PW');
        $query = $request->input('query');
        $login = $query['login'] ?? false;
        $pass = $query['password'] ?? false;

        if (!$login || !$pass) {
            return response()->json([
                'ок' => false,
                'error' => 'login or/and password are not filled'
            ]);
        }

        $user = User::where(function ($query) use ($login) {
            $query->where(['email' => $login])
                ->orWhere(['name' => $login]);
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

        /*UsersJwtToken::where(['user_id' => $user->id])->delete();

        $nowTimestamp = Carbon::now()->timestamp;

        $token = new UsersJwtToken();
        $token->user_id = $user->id;
        $token->type = UsersJwtToken::TYPE_PRIMARY;
        $token->save();

        $refreshToken = new UsersJwtToken();
        $refreshToken->user_id = $user->id;
        $refreshToken->type = UsersJwtToken::TYPE_REFRESH;
        $refreshToken->save();

        $payloadPrimary = [
            'sub' => 'user',
            'exp' => Carbon::now()->addDay()->timestamp,
            'nbf' => Carbon::now()->subSecond()->timestamp,
            'jti' => $token->id,
            'userId' => $user->id,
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
            'nbf' => $payloadPrimary['nbf'],//$payloadPrimary['exp'],
            'jti' => $refreshToken->id,
            'userId' => $user->id,
            'type' => UsersJwtToken::TYPE_REFRESH
        ];

        $refreshJwt = JWT::encode($payloadRefresh, env('JWT_KEY'), 'HS256');

        $refreshToken->token = $refreshJwt;
        $refreshToken->expire_at = $payloadRefresh['exp'];
        $refreshToken->created_at = $nowTimestamp;
        $refreshToken->save();*/

        $return = new \stdClass();
        $return->jwt = $jwt;
        $return->refreshJwt = $refreshJwt;

        return $return;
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
        $userId = (isset($query['userId'])) ? $query['userId'] : null;

        if (!$query or !$userId)
            return response()->json(false);

        return ProductResource::collection(
            Product::whereIn('id',
                UserFavoriteProduct::where(['user_id' => $userId])
                    ->pluck('product_id')
                    ->toArray()
            )->with('images')->get()
        );

/*        return ProductResource::collection(
            Product::whereIn('id',
                UserFavoriteProduct::where(['user_id' => session('user_id')])
                    ->pluck('product_id')
                    ->toArray()
            )->get()
        );*/
    }

    public function setFavoriteProduct(Request $request): JsonResponse
    {
        $query = $request->input('query', false);
        $productId = $query['productId'] ?? false;
        $userId = $query['userId'] ?? false;

        if ($productId) {
            $product = Product::where(['id' => $productId])->first();
            if ($product) {
                UserFavoriteProduct::firstOrCreate(
                    [
                        'user_id' => $userId,
                        'product_id' => $productId
                    ]
                );
                return response()->json(['ok' => true]);
            } else {
                return response()->json([
                    'ok' =>false,
                    'error' => 'productId was not found'
                ]);
            }
        } else {
            return response()->json([
                'ok' =>false,
                'error' => 'query.productId is empty'
            ]);
        }
    }


    public function importFavoriteFromCookies(Request $request)
    {
        $query = new CheckQuery($request);

        if (!$request->cookie('favorites')) {
            return response()->json([
                'ok' => false,
                'error' => 'cookies "favorites" was not found'
            ]);
        }

        try {
            UserFavoriteProduct::upsert(
                $request->cookie('favorites'),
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


    public function unsetFavoriteProduct(Request $request): JsonResponse
    {
        $query = $request->input('query', false);
        $productId = $query['productId'] ?? false;
        $userId = session('userId') ?? ($query['userId'] ?? false);

        if ($productId) {
            $product = Product::where(['id' => $productId])->first();
            if ($product) {
                UserFavoriteProduct::where([
                    'user_id' => $userId,
                    'product_id' => $productId
                ])->delete();
                return response()->json(true);
            } else {
                return response()->json(false);
            }
        } else {
            return response()->json(false);
        }
    }
}
