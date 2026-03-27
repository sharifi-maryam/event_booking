<?php

namespace App\Support;

class ErrorCode
{
    /**
     * get error details by code
     *
     * @param string $code
     * @return array
     */
    public static function get(string $code): array
    {
        $error = config("v1.errors.$code");

        if (!$error) {
            return [
                'status' => 500,
                'message' => __('errors.internal_error')
            ];
        }

        return [
            'status' => $error['status'],
            'message' => __($error['message']),
        ];
    }
}
