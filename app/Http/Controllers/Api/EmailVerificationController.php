<?php

namespace App\Http\Controllers\Api;

use App\Actions\CheckEmailVerificationAction;
use App\Actions\CreateEmailVerificationCodeAction;
use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\EmailVerificationRequest;
use App\Mail\EmailVerificationMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class EmailVerificationController extends ApiController
{
    /**
     * @param EmailVerificationRequest $request
     * @param CreateEmailVerificationCodeAction $createEmailVerificationCode
     * @return JsonResponse
     */
    public function createCode(
        EmailVerificationRequest    $request,
        CreateEmailVerificationCodeAction $createEmailVerificationCode
    ): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        $code = $createEmailVerificationCode->handle($user);

        try {
            \Mail::to($user->email)->send(new EmailVerificationMail($code, $user->email));

            return $this->sendResponse('Код отправлен на почту');
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), ErrorCode::Unexpected);
        }
    }


    /**
     * @param EmailVerificationRequest $request
     * @param CheckEmailVerificationAction $checkEmailVerification
     * @return JsonResponse
     */
    public function checkCode(
        EmailVerificationRequest $request,
        CheckEmailVerificationAction $checkEmailVerification
    ): JsonResponse
    {
        $code = (string)$request->input('query.code');
        $email = $request->input('query.email');

        if ($checkEmailVerification->handle($code, $email)) {
            return $this->sendResponse('Email подтвержден');
        } else {
            return $this->sendError('Не удалось подтвердить', ErrorCode::Wrong);
        }

    }
}
