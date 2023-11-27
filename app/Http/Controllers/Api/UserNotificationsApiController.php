<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\ReadUserNotificationRequest;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserNotificationResource;
use App\Models\User;
use App\Models\UserNotification;
use App\Repositories\UserNotificationRepository;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class UserNotificationsApiController extends ApiController
{
    public function notifications(UserRequest $request, UserNotificationRepository $userNotificationRepository): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);

        return $this->sendResponse(
            UserNotificationResource::collection(
                $userNotificationRepository->withoutExpiredByRegistrationDate($user)
            )
        );
    }


    public function markReadNotification(ReadUserNotificationRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);

        try {
            \DB::table('user_read_notifications')->insert([
                'user_id' => $user->id,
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
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        try {
            \DB::table('user_read_notifications')
                ->where('user_id', $user->id)
                ->where('user_notification_id', $request->input('query.id'))
                ->delete();

            return $this->sendResponse('Notification marked as unread');
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), code: $e->getCode());
        }
    }
}
