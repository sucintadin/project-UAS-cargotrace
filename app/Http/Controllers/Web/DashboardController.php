<?php

namespace App\Http\Controllers\Web;

use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\DashboardMetricsService;
use App\Services\ExternalIntelligenceService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardMetricsService $metricsService,
        private readonly ExternalIntelligenceService $externalService,
    ) {}

    public function orbit(Request $request): View
    {
        $metrics = $this->metricsService->getOrbitDashboardData($request->user());

        return view('dashboard.orbit', [
            'metrics' => $metrics,
        ]);
    }

    public function fleetTracking(Request $request): View
    {
        $user = $request->user();
        $query = Shipment::query()
            ->with(['origin', 'destination', 'carrier', 'openExceptions'])
            ->whereIn('current_status', [
                ShipmentStatus::InTransit->value,
                ShipmentStatus::PickedUp->value,
            ]);

        if ($user->role === UserRole::Customer) {
            $query->where('customer_id', $user->id);
        }

        $shipments = $query->orderByDesc('is_delayed')->orderByDesc('updated_at')->limit(60)->get();

        $fleetData = $shipments->map(fn (Shipment $s): array => [
            'id' => $s->id,
            'shipment_number' => $s->shipment_number,
            'carrier' => $s->carrier?->name ?? 'Carrier',
            'mode' => $s->transport_mode,
            'status' => $s->current_status->value,
            'is_delayed' => $s->is_delayed,
            'delay_hours' => $s->delay_hours,
            'origin_city' => $s->origin?->city ?? $s->origin?->name ?? 'Origin',
            'dest_city' => $s->destination?->city ?? $s->destination?->name ?? 'Destination',
            'origin_lat' => $s->origin?->latitude ?? 0,
            'origin_lng' => $s->origin?->longitude ?? 0,
            'dest_lat' => $s->destination?->latitude ?? 0,
            'dest_lng' => $s->destination?->longitude ?? 0,
            'current_lat' => $s->current_latitude ?? $s->origin?->latitude ?? 0,
            'current_lng' => $s->current_longitude ?? $s->origin?->longitude ?? 0,
            'current_location' => $s->current_location_name ?? 'In Transit',
            'expected_arrival' => $s->expected_arrival_at?->format('Y-m-d H:i'),
            'url' => route('shipments.show', $s),
        ])->values()->all();

        return view('dashboard.fleet-tracking', [
            'shipments' => $shipments,
            'fleetData' => $fleetData,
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

        $query = Location::query()->where('is_monitored', true);

        if ($type === 'sea_port') {
            $query->where('type', 'sea_port');
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%");
            });
        }

        $ports = $query->orderBy('id')->get();
        $weatherCards = $this->externalService->getMaritimeWeatherForLocations($ports);

        $totalNodes = count($weatherCards);
        $normalCount = collect($weatherCards)->where('operational_status', 'NORMAL')->count();
        $waspadaCount = collect($weatherCards)->where('operational_status', 'WASPADA')->count();
        $alertCount = collect($weatherCards)->where('operational_status', 'ALERT')->count();

        return view('intelligence.maritime', [
            'weatherCards' => $weatherCards,
            'totalNodes' => $totalNodes,
            'normalCount' => $normalCount,
            'waspadaCount' => $waspadaCount,
            'alertCount' => $alertCount,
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

    public function supplyChainNews(): View
    {
        $bulletins = [
            [
                'category' => 'MARITIME CORRIDOR',
                'severity' => 'WARNING',
                'time' => '2 jam lalu',
                'title' => 'Peningkatan Antrean Berth di Pelabuhan Rotterdam & Hamburg',
                'summary' => 'Gelombang kedatangan kapal kontainer dari Asia Tenggara memicu penundaan rata-rata 14–18 jam di terminal laut Utara.',
                'impact' => 'Rute Southeast Asia → Europe',
            ],
            [
                'category' => 'WEATHER ADVISORY',
                'severity' => 'HIGH',
                'time' => '5 jam lalu',
                'title' => 'Badai Musim Dingin di Koridor Midwest Amerika Serikat',
                'summary' => 'Jalur truk darat menuju Chicago Intermodal mengalami penundaan hingga 28 jam pada beberapa konvoi logistik.',
                'impact' => 'Los Angeles → Chicago Corridor',
            ],
            [
                'category' => 'CUSTOMS & COMPLIANCE',
                'severity' => 'INFO',
                'time' => '1 hari lalu',
                'title' => 'Pembaruan Format Manifest Elektronik ASEAN Single Window',
                'summary' => 'Eksportir dan mitra ekspedisi diimbau memverifikasi HS Code dan sertifikat fitosanitari sebelum keberangkatan dari Tanjung Priok & Singapura.',
                'impact' => 'ASEAN Intra-Regional Ports',
            ],
            [
                'category' => 'PORT TELEMETRY',
                'severity' => 'SUCCESS',
                'time' => '1 hari lalu',
                'title' => 'Operasional Pelabuhan Tanjung Priok & Tanjung Perak Lancar',
                'summary' => 'Kecepatan angin dan tinggi gelombang berada pada batas aman pelayaran dengan utilisasi crane terminal 82%.',
                'impact' => 'Indonesia Domestic & Export Hubs',
            ],
        ];

        return view('intelligence.news', [
            'bulletins' => $bulletins,
        ]);
    }
}
