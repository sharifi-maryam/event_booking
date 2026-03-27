<?php

use App\Http\Middleware\AdminMiddleware;
use App\Support\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);
        $middleware->api([
            EnsureFrontendRequestsAreStateful::class,
            'throttle:60,1',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (AuthenticationException $e, $request) {
            return ApiResponse::errorCode('UNAUTHENTICATED');
        });

        $exceptions->render(function (AuthorizationException $e, $request) {
            return ApiResponse::errorCode('FORBIDDEN');
        });

        $exceptions->render(function (AccessDeniedHttpException $e, $request) {
            return ApiResponse::errorCode('FORBIDDEN');
        });

        $exceptions->render(function (NotFoundHttpException $e, $request) {
            return ApiResponse::errorCode('NOT_FOUND');
        });

        $exceptions->render(function (MethodNotAllowedHttpException $e, $request) {
            return ApiResponse::errorCode('METHOD_NOT_ALLOWED');
        });

        $exceptions->render(function (ValidationException $e, $request) {
            return ApiResponse::error(
                'VALIDATION_ERROR',
                'Validation failed.',
                422,
                $e->errors()
            );
        });

        $exceptions->render(function (TooManyRequestsHttpException $e, $request) {
            return ApiResponse::errorCode('TOO_MANY_REQUESTS');
        });

        $exceptions->render(function (HttpException $e, $request) {
            return match ($e->getStatusCode()) {
                403 => ApiResponse::errorCode('FORBIDDEN'),
                404 => ApiResponse::errorCode('NOT_FOUND'),
                405 => ApiResponse::errorCode('METHOD_NOT_ALLOWED'),
                429 => ApiResponse::errorCode('TOO_MANY_REQUESTS'),
                default => null,
            };
        });

        $exceptions->render(function (\Throwable $e, $request) {
            if ($request->expectsJson()) {
                return ApiResponse::errorCode('INTERNAL_ERROR');
            }

            return ApiResponse::error('INTERNAL_ERROR', $e->getMessage(), 500);
        });
    })->create();
