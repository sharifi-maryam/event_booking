<?php

namespace App\Services;

use App\Http\Resources\V1\Event\EventResource;
use App\Models\V1\Event\Event;
use App\Repositories\V1\Event\EventRepository;
use App\Support\ApiResponse;
use App\Support\RedisKeys;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class EventService
{
    const CACHE_TTL = 300;

    public function __construct(
        protected EventRepository $repository,
    )
    {
    }

    public function list(): AnonymousResourceCollection
    {
        $events = Cache::remember(
            RedisKeys::eventsList(),
            self::CACHE_TTL,
            fn() => $this->repository->list()
        );

        return EventResource::collection($events);
    }

    public function find(int $id): JsonResponse|EventResource
    {
        $event = Cache::remember(
            RedisKeys::eventDetail($id),
            self::CACHE_TTL,
            fn() => $this->repository->findById($id)
        );

        if (!$event) {
            return ApiResponse::errorCode('EVENT_NOT_FOUND');
        }

        return new EventResource($event);
    }

    public function create(array $data): Event
    {
        $event = $this->repository->create($data);
        Cache::forget(RedisKeys::eventsList());

        return $event;
    }

    public function update(int $eventId, array $data): Event
    {
        $event = $this->repository->update($eventId, $data);
        Cache::forget(RedisKeys::eventsList());
        Cache::forget(RedisKeys::eventDetail($eventId));

        return $event;
    }

    public function delete(int $eventId): void
    {
        $this->repository->delete($eventId);
        Cache::forget(RedisKeys::eventsList());
        Cache::forget(RedisKeys::eventDetail($eventId));
    }

    public static function clearEventCache(int $eventId): void
    {
        Cache::forget(RedisKeys::eventsList());
        Cache::forget(RedisKeys::eventDetail($eventId));
    }
}
