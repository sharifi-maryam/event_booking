<?php

namespace App\Http\Controllers\V1\Event;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Event\StoreEventRequest;
use App\Http\Requests\V1\Event\UpdateEventRequest;
use App\Http\Resources\V1\Event\EventResource;
use App\Models\V1\Event\Event;
use App\Services\EventService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{
    public function __construct(
        protected EventService $service,
    )
    {
    }

    public function index(): JsonResponse
    {
        return ApiResponse::success($this->service->list());
    }

    public function show(int $id): JsonResponse
    {
        return ApiResponse::success($this->service->find($id));
    }

    public function store(StoreEventRequest $request): JsonResponse
    {
        $event = $this->service->create(
            $request->validated()
        );

        return ApiResponse::created(
            new EventResource($event),
        );
    }

    public function update(UpdateEventRequest $request, int $eventId): JsonResponse
    {
        $event = $this->service->update(
            $eventId,
            $request->validated()
        );

        return ApiResponse::success(
            new EventResource($event),
        );
    }

    public function destroy(int $eventId): JsonResponse
    {
        $this->service->delete($eventId);
        return ApiResponse::success();
    }
}
