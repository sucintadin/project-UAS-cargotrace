<?php

namespace App\Http\Resources;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Shipment */
class ShipmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shipment_number' => $this->shipment_number,
            'reference_code' => $this->reference_code,
            'transport_mode' => $this->transport_mode,
            'cargo_type' => $this->cargo_type,
            'total_weight_kg' => $this->total_weight_kg,
            'total_volume_cbm' => $this->total_volume_cbm,
            'declared_value_usd' => $this->declared_value_usd,
            'current_status' => $this->current_status?->value ?? $this->current_status,
            'current_location_name' => $this->current_location_name,
            'current_latitude' => $this->current_latitude,
            'current_longitude' => $this->current_longitude,
            'expected_departure_at' => $this->expected_departure_at?->toIso8601String(),
            'actual_departure_at' => $this->actual_departure_at?->toIso8601String(),
            'expected_arrival_at' => $this->expected_arrival_at?->toIso8601String(),
            'estimated_arrival_at' => $this->estimated_arrival_at?->toIso8601String(),
            'actual_arrival_at' => $this->actual_arrival_at?->toIso8601String(),
            'is_delayed' => $this->is_delayed,
            'delay_hours' => $this->delay_hours,
            'delay_severity' => $this->delay_severity?->value ?? $this->delay_severity,
            'delay_reason' => $this->delay_reason,
            'notes' => $this->notes,
            'customer' => $this->whenLoaded('customer', fn () => [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
                'email' => $this->customer->email,
                'company_name' => $this->customer->company_name,
            ]),
            'carrier' => new CarrierResource($this->whenLoaded('carrier')),
            'origin' => new LocationResource($this->whenLoaded('origin')),
            'destination' => new LocationResource($this->whenLoaded('destination')),
            'items' => $this->whenLoaded('items'),
            'tracking_events' => TrackingEventResource::collection($this->whenLoaded('trackingEvents')),
            'exceptions' => ShipmentExceptionResource::collection($this->whenLoaded('exceptions')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
