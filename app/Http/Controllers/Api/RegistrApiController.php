<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Constants\ErrorCode;
use App\Helpers\Auth\GenerateJwt;
use App\Http\Requests\RegistrationRequest;
use App\Http\Resources\User\AuthUserResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegistrApiController extends ApiController
{
    /**
     * Регистрация пользователя
     *
     * @param RegistrationRequest $request
     * @param null $isOrder
     * @return Model|User|JsonResponse
     */
    public function registration(RegistrationRequest $request, $isOrder = null): Model|User|JsonResponse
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
            $smsCode = (rand(0,20) === 0) ? \Arr::random([true, false]) : true;

            if (!$smsCode) {
                return $this->sendError('SMS code not sent');
            }

            return $this->sendResponse('SMS code sent');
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
     * Регистрация при оформлении заказа
     *
     * @param $request
     * @return Model|User|JsonResponse
     */
    public function registrationFromOrder($request): Model|User|JsonResponse
    {
        $query = $request->input('query.user');

        $phone = $query['phone'];
        $email = $query['email'] ?? '';
        $name = $query['name'] ?? '';
        $type = ($query['type'] ?? false) == 'business';
        $inn = $query['inn'] ?? '';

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


            return $newUser;

        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }
}
