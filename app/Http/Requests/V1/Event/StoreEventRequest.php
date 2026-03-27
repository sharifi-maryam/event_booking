<?php


namespace App\Http\Requests\V1\Event;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'slug' => ['nullable', 'string', 'max:255', 'unique:events,slug'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'capacity' => ['required', 'integer', 'min:1'],

            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'registration_starts_at' => ['nullable', 'date'],
            'registration_description' => ['nullable', 'string'],
        ];
    }
}
