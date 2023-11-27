<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\UserNotification as Model;
use Illuminate\Database\Eloquent\Collection;

class UserNotificationRepository extends CoreRepository
{
    /**
     * @return string
     */
    protected function getModelClass(): string
    {
        return Model::class;
    }


    /**
     * @param User $user
     * @return Collection|null
     */
    public function withoutExpiredByRegistrationDate(User $user): ?Collection
    {
        $userNotificationsQuery = $user->notifications()->with('value');

        $forAllUserNotifications = $this->startConditions()
            ->query()
            ->where('for_all', true)
            ->where('created_at', '>',  $user->created_at);

        return $userNotificationsQuery->union($forAllUserNotifications)
            ->orderByDesc('updated_at')
            ->get();
    }
}
