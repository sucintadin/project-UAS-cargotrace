<?php

namespace App\Http\Controllers\Web;

use App\Enums\ShipmentStatus;
use App\Http\Controllers\Controller;
use App\Models\CargoNotification;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\DashboardMetricsService;
use App\Services\ExternalIntelligenceService;
use App\Services\RealCompanyCatalog;
use App\Services\RealtimeTelemetryService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardMetricsService $metricsService,
        private readonly ExternalIntelligenceService $externalService,
        private readonly RealtimeTelemetryService $realtimeService,
    ) {}

    public function home(Request $request): View
    {
        $search = trim((string) $request->query('q', $request->query('tracking_number', '')));
        $mode = (string) $request->query('mode', 'all');
        if (! in_array($mode, ['all', 'sea', 'road'], true)) {
            $mode = 'all';
        }

        $totalShipments = Shipment::query()->count();
        $activeQuery = Shipment::query()->whereIn('current_status', [
            ShipmentStatus::InTransit->value,
            ShipmentStatus::PickedUp->value,
        ]);

        $activeCount = (clone $activeQuery)->count();
        $seaActiveCount = (clone $activeQuery)->where('transport_mode', 'sea')->count();
        $roadActiveCount = (clone $activeQuery)->where('transport_mode', 'road')->count();
        $deliveredCount = Shipment::query()->where('current_status', ShipmentStatus::Delivered->value)->count();
        $hubCount = Location::query()->count();
        $carrierCount = Carrier::query()->count();

        $showcaseQuery = Shipment::query()
            ->with(['origin', 'destination', 'carrier', 'items'])
            ->when($mode !== 'all', fn (Builder $q) => $q->where('transport_mode', $mode))
            ->when($search !== '', function (Builder $q) use ($search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('shipment_number', 'like', "%{$search}%")
                        ->orWhere('shipper_company', 'like', "%{$search}%")
                        ->orWhere('consignee_company', 'like', "%{$search}%")
                        ->orWhere('cargo_type', 'like', "%{$search}%")
                        ->orWhere('cargo_manifest', 'like', "%{$search}%")
                        ->orWhere('route_corridor', 'like', "%{$search}%")
                        ->orWhere('current_location_name', 'like', "%{$search}%")
                        ->orWhereHas('origin', fn (Builder $loc) => $loc->where('city', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%")->orWhere('country', 'like', "%{$search}%"))
                        ->orWhereHas('destination', fn (Builder $loc) => $loc->where('city', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%")->orWhere('country', 'like', "%{$search}%"))
                        ->orWhereHas('carrier', fn (Builder $car) => $car->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('updated_at');

        $shipments = $showcaseQuery->limit(6)->get();

        $globeRoutes = Shipment::query()
            ->with(['origin', 'destination', 'carrier'])
            ->whereIn('current_status', [
                ShipmentStatus::InTransit->value,
                ShipmentStatus::PickedUp->value,
                ShipmentStatus::Booked->value,
            ])
            ->limit(45)
            ->get()
            ->map(function (Shipment $s): array {
                return [
                    'id' => $s->id,
                    'shipment_number' => $s->shipment_number,
                    'mode' => $s->transport_mode,
                    'carrier' => $s->carrier?->name ?? 'PT Samudera Indonesia Tbk',
                    'shipper_company' => $s->shipper_company ?? RealCompanyCatalog::resolveCompany($s->origin, $s->id),
                    'consignee_company' => $s->consignee_company ?? RealCompanyCatalog::resolveCompany($s->destination, $s->id + 1),
                    'cargo_type' => $s->cargo_type,
                    'route_corridor' => $s->route_corridor ?? RealCompanyCatalog::resolveCorridor($s->origin, $s->destination, (string) $s->transport_mode),
                    'vessel_or_fleet_name' => $s->vessel_or_fleet_name ?? RealCompanyCatalog::resolveFleetUnit((string) $s->transport_mode, $s->id),
                    'origin_name' => $s->origin?->city ?? $s->origin?->name ?? 'Origin',
                    'destination_name' => $s->destination?->city ?? $s->destination?->name ?? 'Destination',
                    'origin_lat' => (float) ($s->origin?->latitude ?? 0),
                    'origin_lng' => (float) ($s->origin?->longitude ?? 0),
                    'dest_lat' => (float) ($s->destination?->latitude ?? 0),
                    'dest_lng' => (float) ($s->destination?->longitude ?? 0),
                    'current_lat' => (float) ($s->current_latitude ?? $s->origin?->latitude ?? 0),
                    'current_lng' => (float) ($s->current_longitude ?? $s->origin?->longitude ?? 0),
                    'is_delayed' => (bool) $s->is_delayed,
                ];
            })
            ->values()
            ->all();

        if (empty($globeRoutes)) {
            $globeRoutes = [
                ['id' => 1, 'shipment_number' => 'SHP-2026-001280', 'mode' => 'sea', 'carrier' => 'PT Samudera Indonesia Tbk', 'shipper_company' => 'PT Astra International Tbk (Jakarta)', 'consignee_company' => 'ASML Netherlands B.V. (Rotterdam Hub)', 'cargo_type' => 'Industrial Turbine Components', 'route_corridor' => 'Jalur Laut: Jakarta → Selat Malaka → Terusan Suez → Rotterdam', 'vessel_or_fleet_name' => 'MV Samudera Nusantara', 'origin_name' => 'Jakarta', 'destination_name' => 'Rotterdam', 'origin_lat' => -6.10, 'origin_lng' => 106.88, 'dest_lat' => 51.92, 'dest_lng' => 4.47, 'current_lat' => 12.78, 'current_lng' => 45.03, 'is_delayed' => false],
                ['id' => 2, 'shipment_number' => 'SHP-2026-001285', 'mode' => 'sea', 'carrier' => 'A.P. Moller - Maersk', 'shipper_company' => 'PSA Corporation Ltd (Singapore)', 'consignee_company' => 'Toyota Tsusho Corporation (Tokyo)', 'cargo_type' => 'Semiconductor & Electronics', 'route_corridor' => 'Jalur Laut: Singapura → Laut Tiongkok Selatan → Tokyo', 'vessel_or_fleet_name' => 'MV Maersk Java', 'origin_name' => 'Singapura', 'destination_name' => 'Tokyo', 'origin_lat' => 1.26, 'origin_lng' => 103.82, 'dest_lat' => 35.65, 'dest_lng' => 139.77, 'current_lat' => 22.30, 'current_lng' => 114.17, 'is_delayed' => false],
                ['id' => 3, 'shipment_number' => 'SHP-2026-001286', 'mode' => 'road', 'carrier' => 'DHL Global Forwarding', 'shipper_company' => 'PT Astra Daihatsu Motor (Cikarang)', 'consignee_company' => 'PT Unilever Indonesia Tbk (Jakarta)', 'cargo_type' => 'Automotive Components', 'route_corridor' => 'Jalur Darat: Tol Trans-Jawa (Priok – Cikarang)', 'vessel_or_fleet_name' => 'Trailer Kontainer 40ft Volvo FH16', 'origin_name' => 'Jakarta', 'destination_name' => 'Bekasi', 'origin_lat' => -6.10, 'origin_lng' => 106.88, 'dest_lat' => -6.29, 'dest_lng' => 107.15, 'current_lat' => -6.19, 'current_lng' => 107.01, 'is_delayed' => false],
            ];
        }

        $onTimePct = $totalShipments > 0 ? (int) round(($deliveredCount / $totalShipments) * 100) : 94;
        $newsFeed = $this->realtimeService->getLiveNewsFeed(null);

        return view('welcome', [
            'search' => $search,
            'mode' => $mode,
            'shipments' => $shipments,
            'globeRoutes' => $globeRoutes,
            'newsItems' => array_slice($newsFeed['items'], 0, 18),
            'newsServerTime' => $newsFeed['server_time'],
            'stats' => [
                'total_shipments' => $totalShipments,
                'active_count' => $activeCount,
                'sea_active' => $seaActiveCount,
                'road_active' => $roadActiveCount,
                'hub_count' => $hubCount,
                'carrier_count' => $carrierCount,
                'on_time_pct' => max(82, $onTimePct),
            ],
        ]);
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        CargoNotification::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back();
    }

    public function orbit(Request $request): View
    {
        $pulse = $this->realtimeService->getOrbitPulse($request->user());

        return view('dashboard.orbit', [
            'metrics' => $pulse['metrics'],
            'serverTime' => $pulse['server_time'],
            'headline' => $pulse['headline'],
        ]);
    }

    public function fleetTracking(Request $request): View
    {
        $pulse = $this->realtimeService->getFleetPulse($request->user());

        return view('dashboard.fleet-tracking', [
            'fleetData' => $pulse['items'],
            'serverTime' => $pulse['server_time'],
        ]);
    }

    public function analytics(Request $request): View
    {
        $dateFrom = $request->query('date_from', '2026-10-02');
        $dateTo = $request->query('date_to', '2026-12-31');

        $analytics = $this->metricsService->getAnalyticsData($request->user(), $dateFrom, $dateTo);

        return view('dashboard.analytics', [
            'analytics' => $analytics,
        ]);
    }

    public function maritime(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $type = $request->query('type', 'all');

        $pulse = $this->realtimeService->getMaritimePulse($search, $type);

        return view('intelligence.maritime', [
            'weatherCards' => $pulse['cards'],
            'totalNodes' => $pulse['total_nodes'],
            'normalCount' => $pulse['normal_count'],
            'waspadaCount' => $pulse['waspada_count'],
            'alertCount' => $pulse['alert_count'],
            'serverTime' => $pulse['server_time'],
            'search' => $search,
            'type' => $type,
        ]);
    }

    public function currency(Request $request): View
    {
        $base = strtoupper((string) $request->query('base', 'USD'));
        $fx = $this->externalService->getExchangeRates($base);

        return view('intelligence.currency', [
            'fx' => $fx,
        ]);
    }

    public function supplyChainNews(Request $request): View
    {
        $feed = $this->realtimeService->getLiveNewsFeed($request->user());

        return view('intelligence.news', [
            'bulletins' => $feed['items'],
            'serverTime' => $feed['server_time'],
        ]);
    }

    public function realtimeOrbit(Request $request): JsonResponse
    {
        return response()->json($this->realtimeService->getOrbitPulse($request->user()));
    }

    public function realtimeFleet(Request $request): JsonResponse
    {
        return response()->json($this->realtimeService->getFleetPulse($request->user()));
    }

    public function realtimeMaritime(Request $request): JsonResponse
    {
        return response()->json(
            $this->realtimeService->getMaritimePulse(
                (string) $request->query('search', ''),
                (string) $request->query('type', 'all')
            )
        );
    }

    public function realtimeNews(Request $request): JsonResponse
    {
        return response()->json($this->realtimeService->getLiveNewsFeed($request->user()));
    }

    public function realtimePublicNews(): JsonResponse
    {
        $feed = $this->realtimeService->getLiveNewsFeed(null);

        return response()->json([
            'server_time' => $feed['server_time'],
            'items' => array_slice($feed['items'], 0, 18),
        ]);
    }

    public function realtimeShipment(Shipment $shipment): JsonResponse
    {
        $this->authorize('view', $shipment);

        return response()->json($this->realtimeService->getShipmentPulse($shipment));
    }
}
