<?php

namespace App\Models\V1\Event;

use App\Models\V1\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservation extends Model
{
    const STATUS_RESERVED = 'reserved';
    const STATUS_CONFIRMED = 'confirmed';

    const ACTIVE_STATUSES = [
        self::STATUS_RESERVED,
        self::STATUS_CONFIRMED,
    ];

    protected $fillable = [
        'event_id',
        'user_id',
        'status',
    ];

    protected $casts = [
        'event_id' => 'integer',
        'user_id' => 'integer',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query): mixed
    {
        return $query->whereIn('status', self::ACTIVE_STATUSES);
    }

    public function scopeForUser($query, int $userId): mixed
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForEvent($query, int $eventId): mixed
    {
        return $query->where('event_id', $eventId);
    }

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES);
    }
}
