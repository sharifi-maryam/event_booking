<?php

namespace App\Repositories\V1\Event;


use App\Models\V1\Event\Event;
use App\Support\ApiResponse;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;

class EventRepository
{
    public function list(): Collection
    {
        return Event::query()->latest()->get();
    }

    public function findById(int $id): Event|null
    {
        return Event::find($id);
    }

    public function findForUpdate(int $id): Event
    {
        return Event::where('id', $id)->lockForUpdate()->first();
    }

    public function incrementReservedCount(Event $event): void
    {
        $event->increment('reserved_count');
    }

    public function create(array $data): Event
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        }

        return Event::create($data);
    }

    public function update($eventId, array $data): Event
    {
        $event = $this->findById($eventId);

        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $event->update($data);

        return $event;
    }

    public function delete($eventId): void
    {
        $event = $this->findById($eventId);
        $event->delete();
    }
}
