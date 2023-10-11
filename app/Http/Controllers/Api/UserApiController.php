<?php

namespace App\Http\Controllers\Api;

use App\Helper\JWToken;
use App\Helpers\Api\ImageHelper;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UserRequest;
use App\Http\Resources\User\UserResource;
use App\Models\User;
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


    /**
     * Удалить пользователя
     *
     * @param UserRequest $request
     * @return JsonResponse
     */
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
}
