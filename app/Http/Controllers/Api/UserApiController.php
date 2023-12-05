<?php

namespace App\Http\Controllers\Api;

use App\Actions\GetAuthorizedUserAction;
use App\Enums\UserPropertyNameEnum;
use App\Helper\JWToken;
use App\Helpers\Api\ImageHelper;
use App\Helpers\Auth\GenerateJwt;
use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UserChangePassRequest;
use App\Http\Requests\UserRequest;
use App\Http\Requests\UserRestorePassRequest;
use App\Http\Resources\User\UserResource;
use App\Jobs\RestoreUserPasswordToEmailJob;
use App\Models\City;
use App\Models\User;
use App\Services\SmsRu\SmsRuService;
use App\Utilities\CheckStringData;
use Illuminate\Http\JsonResponse;

class UserApiController extends ApiController
{
    /**
     * Получить пользователя
     *
     * @param UserRequest $request
     * @return JsonResponse
     */
    public function show(UserRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        return $this->sendResponse(
            new UserResource($user)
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

        $user = User::find($userId);

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);

        // удалить аватарку
        $deleteAvatar = $request->input('query.deleteAvatar');

        if ($deleteAvatar) {
            $oldAvatar = $user->avatar;
            if (!$oldAvatar->isEmpty()) {
                ImageHelper::delete($oldAvatar, true, $user, 'avatar');
            }
        }


        // Работа с данными пользователя
        $update = [];

        foreach ($data as $name => $value) {
            if ($name == 'phone') {
                $name = 'phone_number';
            }

            if ($name == 'email' and $value !== $user->email) {
                $user->email_verified_at = null;
            }

            if ($name == 'city') {
                $user->properties()->updateOrCreate(
                    ['name' => UserPropertyNameEnum::CITY],
                    ['value' => City::find($value)->id],
                );
            }

            if ($name == 'inn') {
                $user->properties()->updateOrCreate(
                    ['name' => UserPropertyNameEnum::INN],
                    ['value' => $value],
                );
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


    /**
     * Изменить аватар
     *
     * @param UserRequest $request
     * @return JsonResponse
     */
    public function changeAvatar(UserRequest $request): JsonResponse
    {
        $userId = $request->input('query.userId');
        $avatar = $request->file('avatar');

        $user = User::find($userId);

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);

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

            return $this->sendResponse($user->avatar);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return $this->sendError($e->getMessage(), code: $e->getCode());
        }

    }


    /**
     * Сменить пароль
     *
     * @param UserChangePassRequest $request
     * @return JsonResponse
     */
    public function changePass(UserChangePassRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);

        if (!password_verify($request->input('query.oldPassword'), $user->password)) {
            return $this->sendError('Password is wrong', ErrorCode::Wrong, 401);
        }

        try {
            $user->password = password_hash($request->input('query.newPassword'), null);
            $user->save();
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), code: $e->getCode());
        }

        $user->jwtTokens()->delete();

        $jwt = GenerateJwt::primary($user->id);

        $refreshJwt = GenerateJwt::refresh($user->id, $jwt);

        $return = new \stdClass();
        $return->jwtPrimary = $jwt;
        $return->jwtRefresh = $refreshJwt;

        return $this->sendResponse($return, 200, 'Password was changed');
    }


    /**
     * Восстановление пароля
     *
     * @param UserRestorePassRequest $request
     * @param SmsRuService $smsRuService
     * @return JsonResponse
     */
    public function restorePass(UserRestorePassRequest $request, SmsRuService $smsRuService): JsonResponse
    {
        $login = $request->input('query.login');

        $user = User::where(function ($query) use ($login) {
            $query->where(['email' => $login])
                ->orWhere(['phone_number' => $login]);
        })->first();

        if ($user === null)
            return $this->sendError('Пользователь с таким логином не найден', ErrorCode::Exists);

        $newPass = \Str::password(8, true, true, false);

        if (CheckStringData::isEmail($login)) {
            if ($user->email_verified_at === null)
                return $this->sendError('Почта не подтверждена', ErrorCode::Wrong);

            try {
                if ($user->email) {
                    RestoreUserPasswordToEmailJob::dispatch($user, $newPass);
                } else {
                    $smsRuService->send($user->phone_number, 'Новый пароль: ' . $newPass);
                }
            } catch (\Exception $e) {
                return $this->sendError($e->getMessage());
            }
        } else {
            try {
                $smsRuService->send($user->phone_number, 'Новый пароль: ' . $newPass);
            } catch (\Exception $e) {
                return $this->sendError($e->getMessage());
            }
        }

        $user->password = password_hash($newPass, null);
        $user->save();

        $user->jwtTokens()->delete();

        return $this->sendResponse(
            'Пароль изменен и отправлен на ваш телефон/email'
        );

    }


    /**
     * Удалить пользователя
     *
     * @param UserRequest $request
     * @return JsonResponse
     */
    public function delete(UserRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);

        try {
            $user->forceDelete();

            return $this->sendResponse("user ID:{$request->input('query.userId')} successfully deleted");
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }
}
