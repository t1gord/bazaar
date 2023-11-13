<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Constants\ErrorCode;
use App\Helpers\Auth\GenerateJwt;
use App\Http\Requests\RegistrationRequest;
use App\Http\Resources\User\AuthUserResource;
use App\Jobs\SendNewUserPasswordEmailJob;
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
     * @return JsonResponse
     */
    public function registration(RegistrationRequest $request): JsonResponse
    {
        $phone = $request->input('query.phone');
        $smsCode = $request->input('query.smsCode');

        /**
         * Заглушка SMS сервиса
         * TODO: сделать отправку и проверку SMS кода
         */
        if (!$smsCode) {
            $smsCode = (rand(0,20) === 0) ? \Arr::random([true, false]) : true;

            if (!$smsCode) {
                return $this->sendError('SMS code not sent');
            }

            return $this->sendResponse('SMS code sent');
        }

        if ($smsCode !== 1234) {
            return $this->sendError('smsCode is wrong, try again', ErrorCode::Wrong, 401);
        }

        try {
            $newUser = User::create([
                'phone_number' => $phone,
                'password' => password_hash($phone, null),
            ]);

            $jwt = GenerateJwt::primary($newUser->id);

            $refreshJwt = GenerateJwt::refresh($newUser->id, $jwt);

            $return = new \stdClass();
            $return->jwtPrimary = $jwt;
            $return->jwtPrimaryExp = 1;
            $return->jwtRefresh = $refreshJwt;
            $return->jwtRefreshExp = 30;
            $return->user = new AuthUserResource($newUser);

            return $this->sendResponse($return);
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }


    /**
     * Регистрация при оформлении заказа
     *
     * @param $request
     * @return User|JsonResponse
     */
    public function registrationFromOrder($request): User|JsonResponse
    {
        $query = $request->input('query.user');

        $phone = $query['phone'];
        $email = $query['email'] ?? '';
        $name = $query['name'] ?? '';
        $type = ($query['type'] ?? false) == 'business';
        $inn = $query['inn'] ?? '';

        try {
            $password = $phone;
            $newUser = User::create([
                'name' => $name,
                'email' => $email,
                'phone_number' => $phone,
                'password' => password_hash($password, null), // TODO: генерировать пароль и отправлять его на почту
                'type' => $type,

            ]);

            if ($inn)
                $newUser->properties()->create(['name' => 'ИНН', 'value' => $inn]);

            SendNewUserPasswordEmailJob::dispatch($newUser, $password);

            return $newUser;

        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }
}
