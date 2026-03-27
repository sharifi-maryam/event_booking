<?php


namespace App\Http\Resources\V1\Event;

use App\Helpers\TimeHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'remaining_capacity' => $this->remainingCapacity,
            'starts_at' => $this->starts_at_formatted,
            'jalali_starts_at' => TimeHelper::convertToJalali($this->starts_at),
            'ends_at' => $this->ends_at_formatted,
            'jalali_ends_at' => TimeHelper::convertToJalali($this->ends_at),
            'registration_starts_at' => $this->registration_starts_at_formatted,
            'jalali_registration_starts_at' => TimeHelper::convertToJalali($this->registration_starts_at),
            'registration_description' => $this->registration_description,
            'can_register' => $this->can_register,
        ];
    }
}
