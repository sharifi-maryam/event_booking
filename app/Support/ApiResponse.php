<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    const DEFAULT_SUCCESS_MESSAGE = 'operation completed successfully.';
    const DEFAULT_ERROR_MESSAGE = 'an error occurred during the operation.';

    public static function success(mixed $data = null, int $statusCode = 200, array $meta = [], $message = self::DEFAULT_SUCCESS_MESSAGE): JsonResponse
    {
        return response()->json([
            'status' => true,
            'status_code' => $statusCode,
            'message' => $message,
            'data' => $data,
            'meta' => self::meta($meta),
        ], $statusCode, [], JSON_UNESCAPED_UNICODE);
    }

    public static function created(mixed $data = null, array $meta = []): JsonResponse
    {
        return self::success($data, 201, $meta);
    }

    public static function error(string $code, string $message, int $statusCode, array $details = null, array $meta = []): JsonResponse
    {
        return response()->json([
            'status' => false,
            'status_code' => $statusCode,
            'message' => $message,
            'code' => $code,
            'errors' => $details,
            'meta' => self::meta($meta),
        ], $statusCode, [], JSON_UNESCAPED_UNICODE);
    }

    public static function meta(array $extra = []): array
    {
        return array_merge([
            'requestId' => request()->attributes->get('requestId'),
            'version' => 'v1',
            'locale' => app()->getLocale(),
            'pagination' => null,
        ], $extra);
    }

    public static function errorCode(string $code, array $details = null, array $meta = []): JsonResponse
    {
        $error = ErrorCode::get($code);

        return response()->json([
            'status' => false,
            'status_code' => $error['status'],
            'message' => $error['message'] ?? self::DEFAULT_ERROR_MESSAGE,
            'code' => $code,
            'errors' => $details,
            'meta' => self::meta($meta),
        ], $error['status'], [], JSON_UNESCAPED_UNICODE);
    }
}
