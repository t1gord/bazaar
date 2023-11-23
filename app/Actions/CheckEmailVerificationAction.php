<?php

namespace App\Actions;

use App\Models\User;

class CheckEmailVerificationAction
{
    /**
     * @param string $code
     * @param string $email
     * @return bool
     */
    public function handle(string $code, string $email): bool
    {
        $user = User::where('email', $email)->first();

        if ($user !== null) {
            if ($user->email_verification_code === $code) {
                $user->email_verified_at = now();
                $user->save();

                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}
