<?php

namespace App\Services;

use App\Enums\DelaySeverity;
use App\Enums\ExceptionStatus;
use App\Enums\ExceptionType;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExceptionService
{
    public function __construct(
        private readonly EtaService $etaService,
        private readonly AuditService $auditService,
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function reportException(Shipment $shipment, array $data, User $actor): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $actor): ShipmentException {
            $type = ExceptionType::from($data['exception_type']);
            $severity = DelaySeverity::from($data['severity'] ?? DelaySeverity::Medium->value);
            $detectedAt = isset($data['detected_at']) ? Carbon::parse($data['detected_at']) : now();

            $latestEvent = $shipment->trackingEvents()
                ->reorder('occurred_at', 'desc')
                ->orderBy('id', 'desc')
                ->first();

            if ($latestEvent && $detectedAt->lt($latestEvent->occurred_at)) {
                $detectedAt = $latestEvent->occurred_at->copy()->addMinute();
            }

            $locationName = $data['location_name'] ?? $shipment->current_location_name ?? $shipment->origin->name;
            $title = $data['title'] ?? $type->label().' Alert';

            $trackingEvent = TrackingEvent::query()->create([
                'shipment_id' => $shipment->id,
                'event_type' => 'EXCEPTION',
                'status_after' => $shipment->current_status,
                'location_name' => $locationName,
                'latitude' => $shipment->current_latitude,
                'longitude' => $shipment->current_longitude,
                'occurred_at' => $detectedAt,
                'description' => "Exception [{$type->value} - {$severity->value}]: {$data['description']}",
                'is_exception' => true,
                'created_by' => $actor->id,
            ]);

            $exception = ShipmentException::query()->create([
                'shipment_id' => $shipment->id,
                'tracking_event_id' => $trackingEvent->id,
                'exception_type' => $type,
                'severity' => $severity,
                'status' => ExceptionStatus::Open,
                'title' => $title,
                'description' => $data['description'],
                'detected_at' => $detectedAt,
                'reported_by' => $actor->id,
            ]);

            if (! empty($data['estimated_arrival_at'])) {
                $shipment->estimated_arrival_at = Carbon::parse($data['estimated_arrival_at']);
                $shipment->save();
                $this->etaService->recalculateShipment($shipment);
            } elseif (! empty($data['delay_impact_hours']) && (float) $data['delay_impact_hours'] > 0) {
                $baseEta = $shipment->estimated_arrival_at ?? $shipment->expected_arrival_at;
                $shipment->estimated_arrival_at = $baseEta->copy()->addHours((int) ceil((float) $data['delay_impact_hours']));
                $shipment->save();
                $this->etaService->recalculateShipment($shipment);
            }

            $this->auditService->log(
                $actor,
                'exception.reported',
                'ShipmentException',
                $exception->id,
                "Reported {$type->value} ({$severity->value}) on {$shipment->shipment_number}",
                null,
                $exception->only(['exception_type', 'severity', 'status', 'title'])
            );

            if ($shipment->customer) {
                $this->notificationService->notifyUser(
                    $shipment->customer,
                    $shipment,
                    'exception_reported',
                    "Anomaly Alert: {$shipment->shipment_number}",
                    "{$type->label()} ({$severity->value}): {$data['description']}",
                    'danger'
                );
            }

            $this->notificationService->notifyStaff(
                $shipment,
                'exception_reported',
                "Open Exception: {$shipment->shipment_number}",
                "{$type->label()} ({$severity->value}) reported by {$actor->name}.",
                'danger'
            );

            return $exception->fresh(['shipment.carrier', 'reporter', 'resolver']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function updateException(ShipmentException $exception, array $data, User $actor): ShipmentException
    {
        return DB::transaction(function () use ($exception, $data, $actor): ShipmentException {
            $oldStatus = $exception->status;

            if (isset($data['status'])) {
                $nextStatus = ExceptionStatus::from($data['status']);

                if (! $exception->status->canTransitionTo($nextStatus)) {
                    throw ValidationException::withMessages([
                        'status' => ["Cannot transition exception from {$exception->status->value} to {$nextStatus->value}."],
                    ]);
                }

                $exception->status = $nextStatus;

                if ($nextStatus === ExceptionStatus::Resolved) {
                    $exception->resolved_at = now();
                    $exception->resolved_by = $actor->id;
                }
            }

            if (isset($data['severity'])) {
                $exception->severity = DelaySeverity::from($data['severity']);
            }

            if (array_key_exists('resolution_notes', $data)) {
                $exception->resolution_notes = $data['resolution_notes'];
            }

            $exception->save();

            $this->auditService->log(
                $actor,
                'exception.updated',
                'ShipmentException',
                $exception->id,
                "Updated exception #{$exception->id} on {$exception->shipment->shipment_number} ({$oldStatus->value} -> {$exception->status->value})",
                ['status' => $oldStatus->value],
                ['status' => $exception->status->value, 'resolution_notes' => $exception->resolution_notes]
            );

            if ($exception->status === ExceptionStatus::Resolved && $exception->shipment?->customer) {
                $this->notificationService->notifyUser(
                    $exception->shipment->customer,
                    $exception->shipment,
                    'exception_resolved',
                    "Exception Resolved: {$exception->shipment->shipment_number}",
                    "{$exception->exception_type->label()} has been resolved. {$exception->resolution_notes}",
                    'success'
                );
            }

            return $exception->fresh(['shipment.carrier', 'reporter', 'resolver']);
        });
    }
}
