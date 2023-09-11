<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class Error
{

    public static function empty($field): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'error' => "$field is empty"
        ]);
    }


    public static function notFound($id, $model): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'error' => "Item of $model with id $id was not found"
        ]);
    }


    public static function notSaved($error): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'error' => 'failed to save file: ' . $error
        ]);
    }


    public static function notMake($error): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'error' => $error
        ]);
    }


    public static function wrong($value): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'error' => "$value is wrong"
        ]);
    }
}
