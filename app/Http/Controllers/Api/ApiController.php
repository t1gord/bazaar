<?php

namespace App\Http\Controllers\Api;

use App\Actions\GetAuthorizedUserAction;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;

class ApiController extends Controller
{
    use ApiResponse;

    /**
     * @param $request
     * @param User $user
     * @return bool
     */
    public function checkAccess($request, User $user): bool
    {
        $authorizedUser = GetAuthorizedUserAction::handle($request);

        if ($authorizedUser->id !== $user->id) {
            return false;
        }

        return true;
    }
}
