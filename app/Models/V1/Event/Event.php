<?php

namespace App\Models\V1\Event;

use App\Models\V1\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'slug',
        'name',
        'description',
        'capacity',
        'reserved_count',
        'starts_at',
        'ends_at',
        'registration_starts_at',
        'registration_description',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'registration_starts_at' => 'datetime',
        'capacity' => 'integer',
        'reserved_count' => 'integer',
    ];

    public function getStartsAtFormattedAttribute(): ?string
    {
        return $this->starts_at?->toDateTimeString();
    }

    public function getEndsAtFormattedAttribute(): ?string
    {
        return $this->ends_at?->toDateTimeString();
    }

    public function getRegistrationStartsAtFormattedAttribute(): ?string
    {
        return $this->registration_starts_at?->toDateTimeString();
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'reservations')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function getRemainingCapacityAttribute(): int
    {
        return max(0, $this->capacity - $this->reserved_count);
    }

    public function getIsFullAttribute(): bool
    {
        return $this->remaining_capacity <= 0;
    }

    public function getCanRegisterAttribute(): bool
    {
        if ($this->is_full) {
            return false;
        }

        if (!$this->registration_starts_at || !$this->starts_at) {
            return false;
        }

        $now = now();

        return $now->greaterThanOrEqualTo($this->registration_starts_at)
            && $now->lessThan($this->starts_at);
    }
}
