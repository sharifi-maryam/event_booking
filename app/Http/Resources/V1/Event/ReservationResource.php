<?php


namespace App\Http\Resources\V1\Event;

use App\Helpers\TimeHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'status'     => $this->status,
            'created_at' => TimeHelper::convertToJalali($this->created_at),

            'event' => new EventResource($this->whenLoaded('event')),

            'user' => $this->whenLoaded('user', fn() => [
                'id'    => $this->user->id,
                'name'  => $this->user->name,
                'email' => $this->user->email,
            ]),
        ];
    }
}
