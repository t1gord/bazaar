<?php

namespace App\Http\Requests;

use App\Enums\UserType;
use App\Helpers\Constants\ErrorCode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class OrderStoreRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $request = $this->request->all();
        $userId = $request['query']['userId'] ?? null;

        return array_merge(
            parent::rules(),
            [
                'query.userId' => 'required_without:query.user|numeric|exists:users,id',
                'query.cartId' => [
                    'required_without:query.cookieCart',
                    'numeric',
                    Rule::exists('carts', 'cart_id')
                    ->where(function($query) use ($userId) {
                       $query->where('ordered', false)->where('user_id', $userId);
                    }),
                ],
                'query.paymentId' => 'required|numeric|exists:payment_methods,id',
                'query.deliveryMethodId' => [
                    'required_without:query.deliveryData',
                    'numeric',
                    Rule::exists('delivery_methods', 'id')
                        ->where(function($query) use ($userId) {
                            $query->where('user_id', $userId);
                        }),
                ],

                'query.user' => 'required_without:query.userId',
                'query.user.name' => 'required|string|max:255',
                'query.user.phone' => 'required|digits:11|unique:users,phone_number',
                'query.user.email' => 'required|email|string',
                'query.user.inn' => 'required_if:query.user.type,business|string|size:10',
                'query.user.type' => [
                    'string',
                    new Enum(UserType::class)
                ],

                'query.cookieCart' => 'required_without:query.userId|array',

                'query.cookieFavorite' => 'required_without:query.userId|array',

                'query.deliveryData' => 'required_without:query.deliveryMethodId',
                'query.deliveryData.deliveryId' => 'required|numeric|exists:deliveries,id',
                'query.deliveryData.userName' => 'required|string',
                'query.deliveryData.userPhone' => 'required|string',
                'query.deliveryData.userEmail' => 'required|string',
                'query.deliveryData.city' => 'required|string',
                'query.deliveryData.street' => 'required|string',
                'query.deliveryData.type' => 'required|string',
                'query.deliveryData.pickupPointId' => 'required_if:query.deliveryData.deliveryId,2|string',
                'query.deliveryData.postalCode' => 'required|string|max:6',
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
                'query.user.required' => 'user field is required',
                'query.cart.required' => 'user field is required',
                'query.deliveryData.required' => 'user field is required',

                Enum::class => [
                    'query.user.type' => [
                        'code' => ErrorCode::Unexpected,
                        'message' => 'unexpected value of type'
                    ],
                ],
            ]
        );
    }
}
