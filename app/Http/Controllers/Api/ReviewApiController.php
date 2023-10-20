<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ReviewStoreRequest;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewApiController extends ApiController
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewStoreRequest $request): JsonResponse
    {
            $data = $request->input('query');

            if (isset($data['userId'])) {
                $user = User::find($data['userId']);
                $name = $user->name;
                $phone = $user->phone_number;
                $email = $user->email;

            } else {
                $name = $data['userName'];
                $phone = $data['phone'];
                $email = $data['email'];
            }

            $reviewData = [
                'review' => $data['review'],
                'offer' => $data['offer'],
                'user_name' => $name,
                'phone' => $phone,
                'email' => $email,
                'user_id' => $data['userId'] ?? null,
            ];

            Review::create($reviewData);
            return response()->json([
                'ok' => true,
                'message' => 'Отзыв успешно отправлен',
            ]);
    }
}
