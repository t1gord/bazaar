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

            if ($request->input('query.userId') !== null) {
                $user = User::find($request->input('query.userId'));
            }
        

            Review::create([
                'review' => $data['review'],
                'offer' => $data['offer'],
                'user_name' => $data['userName'] ?? $user->name,
                'phone' => $data['phone'] ?? $user->phone_number,
                'email' => $data['email'] ?? $user->email,
                'user_id' => $request->input('query.userId'),
            ]);
        
            return $this->sendResponse('Отзыв успешно отправлен');
    }
}
