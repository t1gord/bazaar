<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DeliveryMethodShowRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'query' => 'required',
            'query.id' => 'required|exists:delivery_methods,id'
        ];
    }


    /**
     * @return string[]
     */
    public function messages(): array
    {
        return [
            'query.id.required' => 'id is required',
            'query.id.exists' => 'Delivery method with this id was not found'
        ];
    }
}
