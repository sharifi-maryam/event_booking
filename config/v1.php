<?php

return [
    'errors' => [
        'UNAUTHORIZED' => [
            'status' => 401,
            'message' => 'errors.unauthorized',
        ],
        'FORBIDDEN' => [
            'status' => 403,
            'message' => 'errors.forbidden',
        ],
        'NOT_FOUND' => [
            'status' => 404,
            'message' => 'errors.not_found',
        ],
        'USER_NOT_FOUND' => [
            'status' => 404,
            'message' => 'errors.user_not_found',
        ],
        'EVENT_NOT_FOUND' => [
            'status' => 404,
            'message' => 'errors.event_not_found',
        ],
        'RESERVATION_NOT_FOUND' => [
            'status' => 404,
            'message' => 'errors.reservation_not_found',
        ],
        'EVENT_FULL' => [
            'status' => 409,
            'message' => 'errors.event_full',
        ],
        'ALREADY_RESERVED' => [
            'status' => 409,
            'message' => 'errors.already_reserved',
        ],
        'REGISTRATION_CLOSED' => [
            'status' => 403,
            'message' => 'errors.registration_closed',
        ],
        'RESERVATION_ALREADY_CANCELLED' => [
            'status' => 409,
            'message' => 'errors.reservation_already_cancelled',
        ],
        'INTERNAL_ERROR' => [
            'status' => 500,
            'message' => 'errors.internal_error',
        ],
        'SERVICE_BUSY' => [
            'status' => 429,
            'message' => 'errors.service_busy',
        ]
    ],
];
