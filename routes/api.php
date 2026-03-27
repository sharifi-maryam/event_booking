<?php

use App\Http\Controllers\V1\Auth\AuthController;
use App\Http\Controllers\V1\Event\EventController;
use App\Http\Controllers\V1\Event\ReservationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {

    Route::middleware('throttle:5,1')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::post('/register', [AuthController::class, 'register']);
            Route::post('/login', [AuthController::class, 'login']);
        });
    });

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('auth/logout', [AuthController::class, 'logout']);

        Route::prefix('events')->group(function () {
            Route::get('/', [EventController::class, 'index']);
            Route::get('/{id}', [EventController::class, 'show']);
        });

        Route::prefix('reservations')->group(function () {
            Route::post('/', [ReservationController::class, 'store']);
            Route::get('/', [ReservationController::class, 'myReservations']);
            Route::delete('/{id}', [ReservationController::class, 'cancel']);
        });

        Route::middleware('admin')->group(function () {
            Route::prefix('events')->group(function () {
                Route::post('/', [EventController::class, 'store']);
                Route::put('/{id}', [EventController::class, 'update']);
                Route::delete('/{id}', [EventController::class, 'destroy']);
            });

            Route::get('events/{eventId}/reservations', [ReservationController::class, 'eventReservations']);
        });
    });

});
