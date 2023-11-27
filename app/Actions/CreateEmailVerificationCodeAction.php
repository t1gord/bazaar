<?php

namespace App\Actions;

use App\Models\User;

class CreateEmailVerificationCodeAction
{
    /**
     * @param User $user
     * @return string
     */
    public function handle(User $user): string
    {
        $code = \Str::random(40);

        $user->email_verification_code = $code;
        $user->save();

        return $code;
    }
}
