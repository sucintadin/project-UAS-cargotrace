<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingService
{
    public function __construct(
        private readonly EtaService $etaService,
        private readonly AuditService $auditService,
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * Append a historical tracking event without overwriting existing events.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function addEvent(Shipment $shipment, array $data, User $actor): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $data, $actor): TrackingEvent {
            $nextStatus = ShipmentStatus::from($data['status_after']);

            if (! $shipment->current_status->canTransitionTo($nextStatus)) {
                throw ValidationException::withMessages([
                    'status_after' => [
                        "Invalid status transition from {$shipment->current_status->value} to {$nextStatus->value}.",
                    ],
                ]);
            }

            $occurredAt = isset($data['occurred_at'])
                ? Carbon::parse($data['occurred_at'])
                : now();

            $latestEvent = $shipment->trackingEvents()
                ->reorder('occurred_at', 'desc')
                ->orderBy('id', 'desc')
                ->first();

            if ($latestEvent && $occurredAt->lt($latestEvent->occurred_at)) {
                throw ValidationException::withMessages([
                    'occurred_at' => [
                        "Event timestamp ({$occurredAt->toDateTimeString()}) cannot precede the latest recorded event ({$latestEvent->occurred_at->toDateTimeString()}).",
                    ],
                ]);
            }

            $location = ! empty($data['location_id'])
                ? Location::query()->find($data['location_id'])
                : null;

            $locationName = $data['location_name']
                ?? $location?->name
                ?? $shipment->current_location_name
                ?? $shipment->origin->name;

            $latitude = $data['latitude'] ?? $location?->latitude ?? $shipment->current_latitude;
            $longitude = $data['longitude'] ?? $location?->longitude ?? $shipment->current_longitude;

            $event = TrackingEvent::query()->create([
                'shipment_id' => $shipment->id,
                'event_type' => $data['event_type'] ?? $nextStatus->value,
                'status_after' => $nextStatus,
                'location_id' => $location?->id,
                'location_name' => $locationName,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'occurred_at' => $occurredAt,
                'description' => $data['description'],
                'is_exception' => (bool) ($data['is_exception'] ?? false),
                'created_by' => $actor->id,
            ]);

            $oldStatus = $shipment->current_status->value;
            $shipment->current_status = $nextStatus;
            $shipment->current_location_name = $locationName;
            $shipment->current_latitude = $latitude;
            $shipment->current_longitude = $longitude;

            if (in_array($nextStatus, [ShipmentStatus::PickedUp, ShipmentStatus::InTransit], true) && ! $shipment->actual_departure_at) {
                $shipment->actual_departure_at = $occurredAt;
            }

            if ($nextStatus === ShipmentStatus::Delivered && ! $shipment->actual_arrival_at) {
                $shipment->actual_arrival_at = $occurredAt;
            }

            if (! empty($data['estimated_arrival_at'])) {
                $shipment->estimated_arrival_at = Carbon::parse($data['estimated_arrival_at']);
            }

            $shipment->save();
            $this->etaService->recalculateShipment($shipment);

            $this->auditService->log(
                $actor,
                'tracking.event_added',
                'Shipment',
                $shipment->id,
                "Added tracking event ({$nextStatus->value}) at {$locationName} for {$shipment->shipment_number}",
                ['status' => $oldStatus],
                ['status' => $nextStatus->value, 'location' => $locationName]
            );

            if ($shipment->customer) {
                $this->notificationService->notifyUser(
                    $shipment->customer,
                    $shipment,
                    'tracking_update',
                    "Tracking Update: {$shipment->shipment_number}",
                    "Status updated to {$nextStatus->value} at {$locationName}. {$data['description']}",
                    $shipment->is_delayed ? 'warning' : 'info'
                );
            }

            return $event->fresh(['location', 'creator']);
        });
    }
}
