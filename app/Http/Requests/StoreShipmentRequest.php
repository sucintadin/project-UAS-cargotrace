<?php

namespace App\Http\Requests;

use App\Enums\ShipmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShipmentRequest extends FormRequest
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
            'shipment_number' => ['nullable', 'string', 'max:40', 'unique:shipments,shipment_number'],
            'reference_code' => ['nullable', 'string', 'max:64'],
            'customer_id' => ['required', 'integer', 'exists:users,id'],
            'shipper_company' => ['nullable', 'string', 'max:180'],
            'consignee_company' => ['nullable', 'string', 'max:180'],
            'carrier_id' => ['required', 'integer', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'integer', 'exists:locations,id', 'different:destination_location_id'],
            'destination_location_id' => ['required', 'integer', 'exists:locations,id'],
            'transport_mode' => ['required', Rule::in(['sea', 'road'])],
            'route_corridor' => ['nullable', 'string', 'max:220'],
            'vessel_or_fleet_name' => ['nullable', 'string', 'max:140'],
            'cargo_type' => ['required', 'string', 'max:100'],
            'cargo_manifest' => ['nullable', 'string', 'max:1000'],
            'total_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'total_volume_cbm' => ['nullable', 'numeric', 'min:0'],
            'declared_value_usd' => ['nullable', 'numeric', 'min:0'],
            'current_status' => ['nullable', Rule::in([ShipmentStatus::Created->value, ShipmentStatus::Booked->value])],
            'expected_departure_at' => ['required', 'date'],
            'expected_arrival_at' => ['required', 'date', 'after:expected_departure_at'],
            'estimated_arrival_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['nullable', 'array'],
            'items.*.sku' => ['nullable', 'string', 'max:64'],
            'items.*.description' => ['required_with:items', 'string', 'max:255'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
            'items.*.unit' => ['nullable', 'string', 'max:24'],
            'items.*.weight_kg' => ['nullable', 'numeric', 'min:0'],
            'items.*.volume_cbm' => ['nullable', 'numeric', 'min:0'],
            'items.*.hs_code' => ['nullable', 'string', 'max:32'],
            'items.*.is_hazardous' => ['nullable', 'boolean'],
        ];
    }
}
