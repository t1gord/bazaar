<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserPropertyNameEnum;
use App\Helpers\Auth\GenerateJwt;
use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\RegistrationRequest;
use App\Http\Resources\User\UserResource;
use App\Jobs\SendNewUserPasswordEmailJob;
use App\Models\SmsCode;
use App\Models\User;
use App\Services\SmsRu\SmsRuService;
use App\Utilities\RandomNumberString;
use Illuminate\Http\JsonResponse;

class RegistrApiController extends ApiController
{
    /**
     * Регистрация пользователя
     *
     * @param RegistrationRequest $request
     * @param SmsRuService $smsRuService
     * @return JsonResponse
     * @throws \Exception
     */
    public function registration(RegistrationRequest $request, SmsRuService $smsRuService): JsonResponse
    {
        $phone = $request->input('query.phone');
        $smsCode = $request->input('query.smsCode');

        if (!$smsCode) {
            $smsCode = RandomNumberString::generate(4);

            SmsCode::updateOrCreate(
                ['phone' => $phone],
                ['code' => $smsCode]
            );

            if (!$smsRuService->send($phone, config('services.sms.codeMessage') . $smsCode)) {
                return $this->sendError('SMS code failed to send', ErrorCode::Failed);
            }

            return $this->sendResponse('SMS code has been sent', 200, 'sms');
        }

        $sendingSmsCode = SmsCode::where('phone', $phone)->first();

        if ($smsCode !== $sendingSmsCode->code) {
            return $this->sendError('smsCode is wrong, try again', ErrorCode::Wrong, 401);
        }

        try {
            $password = \Str::password(8, true, true, false);

            $newUser = User::create([
                'phone_number' => $phone,
                'password' => password_hash($password, null),
            ]);

            $smsRuService->send($phone, config('services.sms.passwordMessage') . $password);

            $jwt = GenerateJwt::primary($newUser->id);

            $refreshJwt = GenerateJwt::refresh($newUser->id, $jwt);

            $return = new \stdClass();
            $return->jwtPrimary = $jwt;
            $return->jwtPrimaryExp = 1;
            $return->jwtRefresh = $refreshJwt;
            $return->jwtRefreshExp = 30;
            $return->user = new UserResource($newUser);

            return $this->sendResponse($return, 200, 'reg');
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), $e->getCode());
        }
    }


    /**
     * Регистрация при оформлении заказа
     *
     * @param $request
     * @return array|JsonResponse
     */
    public function registrationFromOrder($request): JsonResponse|array
    {
        $query = $request->input('query.user');

        $phone = $query['phone'];
        $email = $query['email'] ?? '';
        $name = $query['name'] ?? '';
        $type = ($query['type'] ?? false) == 'business';
        $inn = $query['inn'] ?? '';
        $city = $query['deliveryData.city'] ?? null;

        try {
            $password = \Str::password(8, true, true, false);
            $newUser = User::create([
                'name' => $name,
                'email' => $email,
                'phone_number' => $phone,
                'password' => password_hash($password, null),
                'type' => $type,

            ]);


            if ($inn)
                $newUser->properties()->create(['name' => UserPropertyNameEnum::INN, 'value' => $inn]);

            if ($city)
                $newUser->properties()->create(['name' => UserPropertyNameEnum::CITY, 'value' => $city]);


            return ['newUser' => $newUser, 'password' => $password];

        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }
}
