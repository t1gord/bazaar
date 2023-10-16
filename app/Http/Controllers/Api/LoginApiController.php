<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CartHelper;
use App\Helpers\Constants\ErrorCode;
use App\Helpers\Auth\GenerateJwt;
use App\Http\Requests\AuthRequest;
use App\Http\Requests\CheckAuthRequest;
use App\Http\Resources\User\AuthUserResource;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use App\Models\UsersJwtToken;
use Illuminate\Http\JsonResponse;

class LoginApiController extends ApiController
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
        $cookieCart = $request->cookie('cart') ?? $request->input('cookieCart');


        $user = User::where(function ($query) use ($login) {
            $query->where(['email' => $login])
                ->orWhere(['phone_number' => $login]);
        })->first();

        if (!$user)
            return $this->sendError('User with this login was not found', ErrorCode::Exists);


        if ($cookieCart) {
            CartHelper::importFromCookie($cookieCart, $user->id);
        }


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
     * Проверка аутентификации по jwt
     *
     * @param CheckAuthRequest $request
     * @return JsonResponse
     */
    public function checkAuth(CheckAuthRequest $request): JsonResponse
    {
        $jwt = $request->input('jwt');
        $token = $request->cookie('jwtPrimary') ?? ($jwt['primary'] ?? false);
        $cookieCart = $request->cookie('cart') ?? $request->input('cookieCart');

        $userIds = UsersJwtToken::where('token', $token)->where('type', 'primary'
        )->pluck('user_id');

        $user = User::whereIn('id', $userIds)->first();

        if (!$user)
            return $this->sendError('User not found', ErrorCode::Exists, 404);


        if ($cookieCart) {
            CartHelper::importFromCookie($cookieCart, $user->id);
        }

        return $this->sendResponse(new UserResource($user));
    }

}
