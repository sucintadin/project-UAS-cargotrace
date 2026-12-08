<?php

namespace App\Services;

use App\Enums\ExceptionStatus;
use App\Enums\ExceptionType;
use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class DashboardMetricsService
{
    public function __construct(
        private readonly EtaService $etaService,
    ) {}

    /**
     * Live KPI metrics & route telemetry for Radar Rute Orbit.
     *
     * @return array<string, mixed>
     */
    public function getOrbitDashboardData(User $user): array
    {
        $query = $this->scopedShipmentQuery($user);

        $totalShipments = (clone $query)->count();
        $inTransitCount = (clone $query)->where('current_status', ShipmentStatus::InTransit->value)->count();
        $deliveredCount = (clone $query)->where('current_status', ShipmentStatus::Delivered->value)->count();
        $delayedCount = (clone $query)->where('is_delayed', true)->count();

        $activeBase = max(1, $inTransitCount);
        $seaActiveCount = (clone $query)
            ->whereIn('current_status', [ShipmentStatus::InTransit->value, ShipmentStatus::PickedUp->value])
            ->where('transport_mode', 'sea')
            ->count();
        $roadActiveCount = (clone $query)
            ->whereIn('current_status', [ShipmentStatus::InTransit->value, ShipmentStatus::PickedUp->value])
            ->where('transport_mode', 'road')
            ->count();

        $exceptionQuery = ShipmentException::query()->whereIn('status', [
            ExceptionStatus::Open->value,
            ExceptionStatus::Investigating->value,
        ]);

        if ($user->role === UserRole::Customer) {
            $exceptionQuery->whereHas('shipment', fn (Builder $q) => $q->where('customer_id', $user->id));
        }

        $openExceptionsCount = $exceptionQuery->count();

        $deliveredPct = $totalShipments > 0 ? round(($deliveredCount / $totalShipments) * 100) : 0;
        $delayRatePct = $inTransitCount > 0 ? round(($delayedCount / $activeBase) * 100, 1) : 0.0;
        $exceptionRatePct = $inTransitCount > 0 ? round(($openExceptionsCount / $activeBase) * 100, 1) : 0.0;

        $activeRoutes = (clone $query)
            ->with(['origin', 'destination', 'carrier', 'openExceptions'])
            ->whereIn('current_status', [
                ShipmentStatus::InTransit->value,
                ShipmentStatus::PickedUp->value,
                ShipmentStatus::Booked->value,
            ])
            ->orderByDesc('is_delayed')
            ->orderByDesc('updated_at')
            ->limit(80)
            ->get()
            ->map(function (Shipment $s): array {
                $hasOpenException = $s->openExceptions->isNotEmpty();

                return [
                    'id' => $s->id,
                    'shipment_number' => $s->shipment_number,
                    'mode' => $s->transport_mode,
                    'status' => $s->current_status->value,
                    'carrier' => $s->carrier?->name ?? 'Carrier',
                    'shipper_company' => $s->shipper_company ?? RealCompanyCatalog::resolveCompany($s->origin, $s->id),
                    'consignee_company' => $s->consignee_company ?? RealCompanyCatalog::resolveCompany($s->destination, $s->id + 1),
                    'cargo_type' => $s->cargo_type,
                    'cargo_manifest' => $s->cargo_manifest ?? RealCompanyCatalog::buildCargoManifest((string) $s->cargo_type, (float) $s->total_weight_kg, (string) $s->transport_mode),
                    'route_corridor' => $s->route_corridor ?? RealCompanyCatalog::resolveCorridor($s->origin, $s->destination, (string) $s->transport_mode),
                    'vessel_or_fleet_name' => $s->vessel_or_fleet_name ?? RealCompanyCatalog::resolveFleetUnit((string) $s->transport_mode, $s->id),
                    'origin_name' => $s->origin?->city ?? $s->origin?->name ?? 'Origin',
                    'origin_country' => $s->origin?->country ?? '',
                    'destination_name' => $s->destination?->city ?? $s->destination?->name ?? 'Destination',
                    'dest_country' => $s->destination?->country ?? '',
                    'origin_lat' => $s->origin?->latitude ?? 0,
                    'origin_lng' => $s->origin?->longitude ?? 0,
                    'dest_lat' => $s->destination?->latitude ?? 0,
                    'dest_lng' => $s->destination?->longitude ?? 0,
                    'current_lat' => $s->current_latitude ?? $s->origin?->latitude ?? 0,
                    'current_lng' => $s->current_longitude ?? $s->origin?->longitude ?? 0,
                    'current_location' => $s->current_location_name ?? 'In Transit',
                    'is_delayed' => $s->is_delayed,
                    'delay_hours' => $s->delay_hours,
                    'has_exception' => $hasOpenException,
                    'health' => $hasOpenException ? 'exception' : ($s->is_delayed ? 'delayed' : 'ontime'),
                    'url' => route('shipments.show', $s),
                ];
            })
            ->values()
            ->all();

        return [
            'sea_active' => $seaActiveCount,
            'road_active' => $roadActiveCount,
            'total_shipments' => $totalShipments,
            'in_transit' => $inTransitCount,
            'delivered' => $deliveredCount,
            'delivered_pct' => $deliveredPct,
            'delayed' => $delayedCount,
            'delay_rate_pct' => $delayRatePct,
            'open_exceptions' => $openExceptionsCount,
            'exception_rate_pct' => $exceptionRatePct,
            'threshold_hours' => $this->etaService->getThresholdHours(),
            'routes' => $activeRoutes,
        ];
    }

    /**
     * Performance analytics for Laporan Kinerja.
     *
     * @return array<string, mixed>
     */
    public function getAnalyticsData(User $user, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $from = $dateFrom ? Carbon::parse($dateFrom)->startOfDay() : now()->subDays(60)->startOfDay();
        $to = $dateTo ? Carbon::parse($dateTo)->endOfDay() : now()->endOfDay();

        $query = $this->scopedShipmentQuery($user)
            ->whereBetween('expected_arrival_at', [$from, $to]);

        $shipments = $query->with('carrier')->get();
        $totalVolume = $shipments->count();
        $deliveredCount = $shipments->where('current_status', ShipmentStatus::Delivered)->count();
        $delayedShipments = $shipments->where('is_delayed', true);
        $delayedCount = $delayedShipments->count();

        $onTimeRate = $totalVolume > 0
            ? round((($totalVolume - $delayedCount) / $totalVolume) * 100, 1)
            : 100.0;

        $avgDelayHours = $delayedCount > 0
            ? round((float) $delayedShipments->avg('delay_hours'), 1)
            : 0.0;

        $carriers = Carrier::query()->orderBy('id')->get();
        $carrierStats = $carriers->map(function (Carrier $carrier) use ($shipments): array {
            $carrierShipments = $shipments->where('carrier_id', $carrier->id);
            $count = $carrierShipments->count();
            $delayed = $carrierShipments->where('is_delayed', true)->count();
            $pct = $count > 0 ? round((($count - $delayed) / $count) * 100, 1) : (float) $carrier->on_time_target_pct;

            return [
                'name' => $carrier->name,
                'on_time_pct' => $pct,
                'total' => $count,
                'delayed' => $delayed,
            ];
        })->values()->all();

        $exceptionQuery = ShipmentException::query()
            ->whereBetween('detected_at', [$from, $to]);

        if ($user->role === UserRole::Customer) {
            $exceptionQuery->whereHas('shipment', fn (Builder $q) => $q->where('customer_id', $user->id));
        }

        $exceptions = $exceptionQuery->get();
        $exceptionBreakdown = collect(ExceptionType::cases())->map(function (ExceptionType $type) use ($exceptions): array {
            return [
                'type' => $type->value,
                'count' => $exceptions->where('exception_type', $type)->count(),
            ];
        })->values()->all();

        return [
            'date_from' => $from->format('Y-m-d'),
            'date_to' => $to->format('Y-m-d'),
            'window_label' => $from->format('M d, Y').' - '.$to->format('M d, Y'),
            'on_time_rate' => $onTimeRate,
            'total_volume' => $totalVolume,
            'delivered' => $deliveredCount,
            'delayed' => $delayedCount,
            'avg_delay_hours' => $avgDelayHours,
            'threshold_hours' => $this->etaService->getThresholdHours(),
            'carrier_performance' => $carrierStats,
            'exception_distribution' => $exceptionBreakdown,
        ];
    }

    private function scopedShipmentQuery(User $user): Builder
    {
        $query = Shipment::query();
        if ($user->role === UserRole::Customer) {
            $query->where('customer_id', $user->id);
        }

        return $query;
    }
}
