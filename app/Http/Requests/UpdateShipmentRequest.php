<?php

namespace App\Http\Requests;

use App\Enums\ShipmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipmentRequest extends FormRequest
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
            'reference_code' => ['nullable', 'string', 'max:64'],
            'customer_id' => ['sometimes', 'integer', 'exists:users,id'],
            'shipper_company' => ['nullable', 'string', 'max:180'],
            'consignee_company' => ['nullable', 'string', 'max:180'],
            'carrier_id' => ['sometimes', 'integer', 'exists:carriers,id'],
            'origin_location_id' => ['sometimes', 'integer', 'exists:locations,id'],
            'destination_location_id' => ['sometimes', 'integer', 'exists:locations,id', 'different:origin_location_id'],
            'transport_mode' => ['sometimes', Rule::in(['sea', 'road'])],
            'route_corridor' => ['nullable', 'string', 'max:220'],
            'vessel_or_fleet_name' => ['nullable', 'string', 'max:140'],
            'cargo_type' => ['sometimes', 'string', 'max:100'],
            'cargo_manifest' => ['nullable', 'string', 'max:1000'],
            'total_weight_kg' => ['sometimes', 'numeric', 'min:0'],
            'total_volume_cbm' => ['sometimes', 'numeric', 'min:0'],
            'declared_value_usd' => ['sometimes', 'numeric', 'min:0'],
            'current_status' => ['sometimes', Rule::enum(ShipmentStatus::class)],
            'expected_departure_at' => ['sometimes', 'date'],
            'expected_arrival_at' => ['sometimes', 'date'],
            'estimated_arrival_at' => ['nullable', 'date'],
            'actual_arrival_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
