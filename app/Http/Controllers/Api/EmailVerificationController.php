<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmailVerificationRequest;
use App\Mail\EmailVerification;
use App\Models\User;
use Illuminate\Http\Request;
use function Laravel\Prompts\password;

class EmailVerificationController extends ApiController
{
    public function createCode(EmailVerificationRequest $request)
    {
        $user = User::find($request->input('query.id'));
        $email = $request->input('query.email');

        $code = \Str::random(40);

        $user->email_verification_code = $code;
        $user->save();

        \Mail::to($email)->send(new EmailVerification($code));

        return $user->email_verification_code;
    }


    public function checkCode(EmailVerificationRequest $request)
    {
        //
    }
}
