<?php


namespace App\Http\Resources\V1\Auth;

use App\Helpers\TimeHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email
        ];
    }
}
