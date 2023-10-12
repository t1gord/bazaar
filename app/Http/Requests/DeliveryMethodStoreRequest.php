<?php

namespace App\Http\Requests;

use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;

class DeliveryMethodStoreRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return array_merge(
            parent::rules(),
            [
                'query.userId' => 'required|numeric|exists:users,id',
                'query.deliveryData' => 'required',
                'query.deliveryData.deliveryId' => 'required|numeric|exists:deliveries,id',
                'query.deliveryData.userName' => 'required|string',
                'query.deliveryData.userPhone' => 'required|string',
                'query.deliveryData.userEmail' => 'required|string',
                'query.deliveryData.city' => 'required|string',
                'query.deliveryData.street' => 'required|string',
                'query.deliveryData.house' => 'required|string',
                'query.deliveryData.flat' => 'required|string',
                'query.deliveryData.type' => 'required|string',
                'query.deliveryData.pickupPointId' => 'required_if:query.deliveryData.deliveryId,2|string',
                'query.deliveryData.postalCode' => 'required_if:query.deliveryData.deliveryId,1|string',
            ]
        );
    }


    /**
     * @return string[]
     */
    public function messages(): array
    {
        return array_merge(
            parent::messages(),
            [
                'query.userId.required' => 'userId is required',
                'query.userId.exists' => 'User with this userId was not found',
                'query.userId.numeric' => [
                    'code' => ErrorCode::Type,
                    'message' => 'userId field must be a numeric type'
                ],
            ]
        );
    }
}
