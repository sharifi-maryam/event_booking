<?php

namespace App\Repositories\V1\Event;

use App\Models\V1\Event\Reservation;
use Illuminate\Database\Eloquent\Collection;

class ReservationRepository
{

    public function findById(int $id): Reservation|null
    {
        return Reservation::with(['event', 'user'])->find($id);
    }

    public function findActiveByUserAndEvent(int $userId, int $eventId): Reservation|null
    {
        return Reservation::forUser($userId)
            ->forEvent($eventId)
            ->active()
            ->first();
    }

    public function getByEvent(int $eventId): Collection
    {
        return Reservation::forEvent($eventId)
            ->active()
            ->with('user')
            ->latest()
            ->get();
    }

    public function getByUser(int $userId): Collection
    {
        return Reservation::forUser($userId)
            ->active()
            ->with('event')
            ->latest()
            ->get();
    }

    public function create(array $data): Reservation
    {
        return Reservation::create($data);
    }

    public function delete(Reservation $reservation): void
    {
        $reservation->delete();
    }
}
