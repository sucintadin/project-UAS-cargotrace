<?php

namespace App\Services;

use App\Enums\DelaySeverity;
use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Models\SystemSetting;
use Carbon\CarbonInterface;

class EtaService
{
    public function getThresholdHours(): float
    {
        $setting = SystemSetting::getValue('delay_threshold_hours');

        if ($setting !== null && is_numeric($setting)) {
            return (float) $setting;
        }

        return (float) config('cargotrace.delay_threshold_hours', 12);
    }

    /**
     * Evaluate deterministic ETA delay rules.
     *
     * @return array{is_delayed: bool, delay_hours: float, delay_severity: DelaySeverity, delay_reason: string, threshold_hours: float}
     */
    public function evaluate(
        CarbonInterface $expectedArrival,
        ?CarbonInterface $estimatedOrActualArrival,
        ?float $thresholdOverride = null
    ): array {
        $threshold = $thresholdOverride ?? $this->getThresholdHours();
        $effective = $estimatedOrActualArrival ?? $expectedArrival;

        $diffMinutes = $expectedArrival->diffInMinutes($effective, false);
        $delayHours = $diffMinutes > 0 ? round($diffMinutes / 60, 1) : 0.0;

        $severity = match (true) {
            $delayHours <= 0 => DelaySeverity::None,
            $delayHours <= (float) config('cargotrace.severity_bounds.low_max_hours', 6) => DelaySeverity::Low,
            $delayHours <= (float) config('cargotrace.severity_bounds.medium_max_hours', 24) => DelaySeverity::Medium,
            default => DelaySeverity::High,
        };

        $isDelayed = $delayHours > $threshold;

        if ($delayHours <= 0) {
            $reason = sprintf(
                'On schedule: Projected arrival %s UTC meets expected SLA %s UTC (threshold %sh).',
                $effective->format('Y-m-d H:i'),
                $expectedArrival->format('Y-m-d H:i'),
                $threshold
            );
        } elseif (! $isDelayed) {
            $reason = sprintf(
                'Minor variance +%sh (%s severity): within configured %sh group delay threshold.',
                $delayHours,
                $severity->value,
                $threshold
            );
        } else {
            $reason = sprintf(
                'Delayed +%sh (Expected %s UTC vs Projected %s UTC) exceeding %sh threshold [Severity: %s].',
                $delayHours,
                $expectedArrival->format('Y-m-d H:i'),
                $effective->format('Y-m-d H:i'),
                $threshold,
                $severity->value
            );
        }

        return [
            'is_delayed' => $isDelayed,
            'delay_hours' => $delayHours,
            'delay_severity' => $severity,
            'delay_reason' => $reason,
            'threshold_hours' => $threshold,
        ];
    }

    public function recalculateShipment(
        Shipment $shipment,
        ?float $thresholdOverride = null,
        bool $persist = true
    ): Shipment {
        $effectiveArrival = $shipment->current_status === ShipmentStatus::Delivered && $shipment->actual_arrival_at
            ? $shipment->actual_arrival_at
            : ($shipment->estimated_arrival_at ?? $shipment->expected_arrival_at);

        $evaluation = $this->evaluate($shipment->expected_arrival_at, $effectiveArrival, $thresholdOverride);

        $shipment->is_delayed = $evaluation['is_delayed'];
        $shipment->delay_hours = $evaluation['delay_hours'];
        $shipment->delay_severity = $evaluation['delay_severity'];
        $shipment->delay_reason = $evaluation['delay_reason'];

        if ($persist) {
            $shipment->save();
        }

        return $shipment;
    }
}
