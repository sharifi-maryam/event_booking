<?php

namespace App\Services;

use App\Http\Resources\V1\Event\ReservationResource;
use App\Models\V1\Event\Reservation;
use App\Repositories\V1\Event\EventRepository;
use App\Repositories\V1\Event\ReservationRepository;
use App\Support\ApiResponse;
use App\Support\RedisKeys;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReservationService
{
    public function __construct(
        protected ReservationRepository $reservationRepository,
        protected EventRepository       $eventRepository,
    )
    {
    }

    public function reserve(int $eventId, int $userId): JsonResponse
    {
        $lockKey = RedisKeys::lockEvent($eventId);
        $lock = Cache::lock($lockKey, 10);

        try {
            $acquired = $lock->block(5);

            if (!$acquired) {
                return ApiResponse::errorCode('SERVICE_BUSY');
            }

            $event = $this->eventRepository->findById($eventId);
            if (!$event) {
                return ApiResponse::errorCode('EVENT_NOT_FOUND');
            }

            if (!$event->can_register) {
                return ApiResponse::errorCode('REGISTRATION_CLOSED');
            }

            if ($event->is_full) {
                return ApiResponse::errorCode('EVENT_FULL');
            }

            $existingReservation = $this->reservationRepository
                ->findActiveByUserAndEvent($userId, $eventId);

            if ($existingReservation) {
                return ApiResponse::errorCode('ALREADY_RESERVED');
            }

            $reservation = DB::transaction(function () use ($event, $userId) {
                $reservation = $this->reservationRepository->create([
                    'event_id' => $event->id,
                    'user_id' => $userId,
                    'status' => Reservation::STATUS_RESERVED,
                ]);

                $this->eventRepository->incrementReservedCount($event);

                return $reservation;
            });

            $reservation->load(['event', 'user']);

            EventService::clearEventCache($eventId);

            Log::info('Reservation created', [
                'reservation_id' => $reservation->id,
                'event_id' => $eventId,
                'user_id' => $userId,
            ]);

            return ApiResponse::created(new ReservationResource($reservation));

        } catch (\Throwable $e) {
            Log::error('Reservation failed', [
                'event_id' => $eventId,
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);

            return ApiResponse::errorCode('INTERNAL_ERROR');
        } finally {
            $lock?->release();
        }
    }

    public function cancel(int $reservationId, int $userId, bool $isAdmin = false): JsonResponse
    {
        $reservation = $this->reservationRepository->findById($reservationId);
        if (!$reservation) {
            return ApiResponse::errorCode('RESERVATION_NOT_FOUND');
        }

        $eventId = $reservation->event_id;

        if (!$isAdmin && $reservation->user_id !== $userId) {
            return ApiResponse::errorCode('FORBIDDEN');
        }

        $lockKey = RedisKeys::lockEvent($eventId);
        $lock = Cache::lock($lockKey, 10);

        try {
            $acquired = $lock->block(5);

            if (!$acquired) {
                return ApiResponse::errorCode('SERVICE_BUSY');
            }

            DB::transaction(function () use ($reservation) {
                if ($reservation->event->reserved_count > 0) {
                    $reservation->event->decrement('reserved_count');
                }
                $this->reservationRepository->delete($reservation);
            });

            EventService::clearEventCache($eventId);

            Log::info('Reservation cancelled', [
                'reservation_id' => $reservationId,
                'event_id' => $eventId,
                'user_id' => $userId,
            ]);

            return ApiResponse::success(null, 200, [], 'Reservation cancelled successfully.');

        } catch (\Throwable $e) {
            Log::error('Cancellation failed', [
                'reservation_id' => $reservationId,
                'error' => $e->getMessage(),
            ]);

            return ApiResponse::error(
                'INTERNAL_ERROR',
                'Cancellation failed. Please try again.',
                500
            );
        } finally {
            $lock?->release();
        }
    }

    public function getUserReservations(int $userId): AnonymousResourceCollection
    {
        $reservations = $this->reservationRepository->getByUser($userId);
        return ReservationResource::collection($reservations);
    }

    public function getEventReservations(int $eventId): JsonResponse|AnonymousResourceCollection
    {
        $event = $this->eventRepository->findById($eventId);

        if (!$event) {
            return ApiResponse::errorCode('EVENT_NOT_FOUND');
        }

        $reservations = $this->reservationRepository->getByEvent($eventId);

        return ReservationResource::collection($reservations);
    }
}
