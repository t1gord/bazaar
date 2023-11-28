<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserChangePassRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $request = $this->request->all();
        $userId = $request['query']['userId'];

        return array_merge(
            parent::rules(),
            [
                'query.userId' => 'required|numeric|exists:users,id',
                'query.oldPassword' => [
                    'required',
                    'string',
                ],
                'query.newPassword' => [
                    'required',
                    Password::min(8)
                        ->mixedCase()
                        ->numbers()
                ],
            ]
        );
    }
}
