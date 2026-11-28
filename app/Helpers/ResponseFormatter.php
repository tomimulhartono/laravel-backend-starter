<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ResponseFormatter
{
    public static function success(mixed $data = null, ?string $message = null, int $code = 200): JsonResponse
    {
        return self::respond('success', $data, $message, $code);
    }

    public static function error(mixed $data = null, ?string $message = null, int $code = 400): JsonResponse
    {
        return self::respond('error', $data, $message, $code);
    }

    private static function respond(string $status, mixed $data, ?string $message, int $code): JsonResponse
    {
        return response()->json([
            'meta' => [
                'code' => $code,
                'status' => $status,
                'message' => $message,
            ],
            'data' => $data,
        ], $code);
    }
}
