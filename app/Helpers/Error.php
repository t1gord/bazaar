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


    public static function notFound($value, $model, $name = 'id'): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'error' => "$model with $name $value was not found"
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
