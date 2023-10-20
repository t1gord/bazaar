<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Foundation\Http\FormRequest;

class ReviewStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'query.review' => 'string|max:1000',
            'query.offer' => 'string|max:500',
            'query.userId' => 'sometimes|numeric|exists:users,id',
            'query.userName' => 'string|max:255',
            'query.phone' => 'numeric',
            'query.email' => 'email|string',
        ];
    }
}
