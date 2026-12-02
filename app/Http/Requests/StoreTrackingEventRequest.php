<?php

namespace App\Http\Requests;

use App\Enums\ShipmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTrackingEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'event_type' => ['nullable', 'string', 'max:32'],
            'status_after' => ['required', Rule::enum(ShipmentStatus::class)],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'location_name' => ['required_without:location_id', 'nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'occurred_at' => ['nullable', 'date'],
            'estimated_arrival_at' => ['nullable', 'date'],
            'description' => ['required', 'string', 'max:1000'],
            'is_exception' => ['nullable', 'boolean'],
        ];
    }
}
