<?php

namespace App\Http\Resources;

use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ShipmentException */
class ShipmentExceptionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'shipment_id' => $this->shipment_id,
            'shipment_number' => $this->whenLoaded('shipment', fn () => $this->shipment->shipment_number),
            'exception_type' => $this->exception_type?->value ?? $this->exception_type,
            'severity' => $this->severity?->value ?? $this->severity,
            'status' => $this->status?->value ?? $this->status,
            'title' => $this->title,
            'description' => $this->description,
            'resolution_notes' => $this->resolution_notes,
            'detected_at' => $this->detected_at?->toIso8601String(),
            'resolved_at' => $this->resolved_at?->toIso8601String(),
        ];
    }
}
