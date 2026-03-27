<?php

namespace App\Support;

final class RedisKeys
{
    const LOCK_PREFIX = "reservation_lock:";

    public static function lockEvent(int $eventId): string
    {
        return self::LOCK_PREFIX . "event_{$eventId}";
    }

    const CACHE_PREFIX = "cache:";

    public static function eventsList(): string
    {
        return self::CACHE_PREFIX . "events:list";
    }

    public static function eventDetail(int $eventId): string
    {
        return self::CACHE_PREFIX . "events:{$eventId}";
    }
}
