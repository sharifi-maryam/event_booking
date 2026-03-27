<?php

namespace App\Http\Controllers\V1\Event;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Event\StoreReservationRequest;
use App\Services\ReservationService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        protected ReservationService $service,
    ) {
    }

    public function store(StoreReservationRequest $request): JsonResponse
    {
        return $this->service->reserve(
            eventId: $request->validated('event_id'),
            userId: $request->user()->id,
        );
    }

    public function cancel(Request $request, int $reservationId): JsonResponse
    {
        return $this->service->cancel(
            reservationId: $reservationId,
            userId: $request->user()->id,
            isAdmin: $request->user()->isAdmin(),
        );
    }

    public function myReservations(Request $request): JsonResponse
    {
        return ApiResponse::success(
            $this->service->getUserReservations($request->user()->id)
        );
    }

    public function eventReservations(int $eventId): JsonResponse
    {
        return ApiResponse::success(
            $this->service->getEventReservations($eventId)
        );
    }
}
