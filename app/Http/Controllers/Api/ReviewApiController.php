<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ReviewStoreRequest;
use App\Models\Review;
use Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewApiController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewStoreRequest $request): JsonResponse
    {
        $data = $request->input('query');

        $user = Auth::user();
        $user_id = $user ? $user->id : null;

        if (!$user) {
//            $requiredFields = ['review', 'offer', 'user_name', 'phone', 'email'];
//            $missingFields = array_filter($requiredFields, function ($field) use ($data) {
//                return empty($data[$field]);
//            });
//
//            if (!empty($missingFields)) {
//                return response()->json([
//                    'ok' => false,
//                    'message' => 'Отсутствуют обязательные поля: ' . implode(', ', $missingFields)
//                ]);
//            }

            $name = $data['user_name'];
            $phone = $data['phone'];
            $email = $data['email'];
        } else {
            $name = $user->name;
            $phone = $user->phone_number;
            $email = $user->email;
        }

        $reviewData = [
            'review' => $data['review'],
            'offer' => $data['offer'],
            'user_name' => $name,
            'phone' => $phone,
            'email' => $email,
            'user_id' => $user_id
        ];

        Review::create($reviewData);
        return response()->json([
            'ok' => true,
            'message' => 'Отзыв успешно отправлен',
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
