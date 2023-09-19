<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * @param $result
     * @param string $message
     * @param $code
     * @return JsonResponse
     */
    public function sendResponse($result, $code, string $message = ''): JsonResponse
    {
        return response()->json(self::makeResponse($result, $message), $code);
    }


    /**
     * @param $error
     * @param int $code
     * @param array $data
     * @return JsonResponse
     */
    public function sendError($error, int $code = 400, array $data = []): JsonResponse
    {
        return response()->json(self::makeError($error, $data), $code);
    }


    /**
     * @param $data
     * @param string $message
     * @return array
     */
    public static function makeResponse($data, string $message = ''): array
    {
        $return = [
            'ok' => true,
            'data' => $data,
        ];

        if ($message) {
            $return['message'] = $message;
        }

        return $return;
    }


    /**
     * @param $message
     * @param array $data
     * @return array
     */
    public static function makeError($message, array $data = []): array
    {
        $return = [
            'ok' => false,
            'message' => $message,
        ];

        if ($data) {
            $return['data'] = $data;
        }

        return $return;
    }


}
