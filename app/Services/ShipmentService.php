<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    public function __construct(
        private readonly EtaService $etaService,
        private readonly AuditService $auditService,
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function createShipment(array $data, User $actor): Shipment
    {
        return DB::transaction(function () use ($data, $actor): Shipment {
            $origin = Location::query()->findOrFail($data['origin_location_id']);
            $destination = Location::query()->findOrFail($data['destination_location_id']);
            $shipmentNumber = $data['shipment_number'] ?? $this->generateShipmentNumber();

            $initialStatus = isset($data['current_status'])
                ? ShipmentStatus::from($data['current_status'])
                : ShipmentStatus::Created;

            $weightKg = (float) ($data['total_weight_kg'] ?? 0);
            $mode = (string) $data['transport_mode'];

            $shipment = Shipment::query()->create([
                'shipment_number' => $shipmentNumber,
                'reference_code' => $data['reference_code'] ?? null,
                'customer_id' => $data['customer_id'],
                'shipper_company' => ! empty($data['shipper_company']) ? $data['shipper_company'] : RealCompanyCatalog::resolveCompany($origin, random_int(0, 9)),
                'consignee_company' => ! empty($data['consignee_company']) ? $data['consignee_company'] : RealCompanyCatalog::resolveCompany($destination, random_int(0, 9)),
                'carrier_id' => $data['carrier_id'],
                'origin_location_id' => $data['origin_location_id'],
                'destination_location_id' => $data['destination_location_id'],
                'transport_mode' => $mode,
                'route_corridor' => ! empty($data['route_corridor']) ? $data['route_corridor'] : RealCompanyCatalog::resolveCorridor($origin, $destination, $mode),
                'vessel_or_fleet_name' => ! empty($data['vessel_or_fleet_name']) ? $data['vessel_or_fleet_name'] : RealCompanyCatalog::resolveFleetUnit($mode, random_int(0, 9)),
                'cargo_type' => $data['cargo_type'],
                'cargo_manifest' => ! empty($data['cargo_manifest']) ? $data['cargo_manifest'] : RealCompanyCatalog::buildCargoManifest((string) $data['cargo_type'], $weightKg, $mode),
                'total_weight_kg' => $weightKg,
                'total_volume_cbm' => $data['total_volume_cbm'] ?? 0,
                'declared_value_usd' => $data['declared_value_usd'] ?? 0,
                'current_status' => $initialStatus,
                'current_location_name' => $origin->name,
                'current_latitude' => $origin->latitude,
                'current_longitude' => $origin->longitude,
                'expected_departure_at' => $data['expected_departure_at'],
                'expected_arrival_at' => $data['expected_arrival_at'],
                'estimated_arrival_at' => $data['estimated_arrival_at'] ?? $data['expected_arrival_at'],
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor->id,
            ]);

            if (! empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $shipment->items()->create([
                        'sku' => $item['sku'] ?? null,
                        'description' => $item['description'],
                        'quantity' => $item['quantity'] ?? 1,
                        'unit' => $item['unit'] ?? 'units',
                        'weight_kg' => $item['weight_kg'] ?? 0,
                        'volume_cbm' => $item['volume_cbm'] ?? 0,
                        'hs_code' => $item['hs_code'] ?? null,
                        'is_hazardous' => (bool) ($item['is_hazardous'] ?? false),
                    ]);
                }
            }

            TrackingEvent::query()->create([
                'shipment_id' => $shipment->id,
                'event_type' => $initialStatus->value,
                'status_after' => $initialStatus,
                'location_id' => $origin->id,
                'location_name' => $origin->name,
                'latitude' => $origin->latitude,
                'longitude' => $origin->longitude,
                'occurred_at' => now(),
                'description' => "Shipment {$shipment->shipment_number} registered at {$origin->name}.",
                'is_exception' => false,
                'created_by' => $actor->id,
            ]);

            $this->etaService->recalculateShipment($shipment);

            $this->auditService->log(
                $actor,
                'shipment.created',
                'Shipment',
                $shipment->id,
                "Created shipment {$shipment->shipment_number}",
                null,
                $shipment->only(['shipment_number', 'current_status', 'carrier_id', 'origin_location_id', 'destination_location_id'])
            );

            if ($shipment->customer) {
                $this->notificationService->notifyUser(
                    $shipment->customer,
                    $shipment,
                    'shipment_created',
                    "New Shipment {$shipment->shipment_number}",
                    "Your shipment {$shipment->shipment_number} has been created at {$origin->name}.",
                    'info'
                );
            }

            return $shipment->fresh(['customer', 'carrier', 'origin', 'destination', 'items', 'trackingEvents', 'exceptions']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function updateShipment(Shipment $shipment, array $data, User $actor): Shipment
    {
        return DB::transaction(function () use ($shipment, $data, $actor): Shipment {
            $oldSnapshot = $shipment->only([
                'current_status',
                'expected_arrival_at',
                'estimated_arrival_at',
                'carrier_id',
                'transport_mode',
            ]);

            if (isset($data['current_status'])) {
                $nextStatus = ShipmentStatus::from($data['current_status']);
                if (! $shipment->current_status->canTransitionTo($nextStatus)) {
                    throw ValidationException::withMessages([
                        'current_status' => ["Invalid status transition from {$shipment->current_status->value} to {$nextStatus->value}."],
                    ]);
                }
            }

            $shipment->fill($data);
            $shipment->save();

            $this->etaService->recalculateShipment($shipment);

            $this->auditService->log(
                $actor,
                'shipment.updated',
                'Shipment',
                $shipment->id,
                "Updated shipment {$shipment->shipment_number}",
                $oldSnapshot,
                $shipment->only(array_keys($oldSnapshot))
            );

            return $shipment->fresh(['customer', 'carrier', 'origin', 'destination', 'items', 'trackingEvents', 'exceptions']);
        });
    }

    public function deleteShipment(Shipment $shipment, User $actor): void
    {
        $number = $shipment->shipment_number;
        $id = $shipment->id;
        $shipment->delete();

        $this->auditService->log(
            $actor,
            'shipment.deleted',
            'Shipment',
            $id,
            "Deleted shipment {$number}"
        );
    }

    public function generateShipmentNumber(): string
    {
        $year = now()->format('Y');
        $sequence = Shipment::withTrashed()->count() + 1;

        do {
            $candidate = sprintf('SHP-%s-%05d', $year, $sequence);
            $sequence++;
        } while (Shipment::withTrashed()->where('shipment_number', $candidate)->exists());

        return $candidate;
    }
}
