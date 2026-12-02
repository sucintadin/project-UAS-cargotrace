<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CargoNotification;
use App\Models\Shipment;
use App\Services\DashboardMetricsService;
use App\Services\ExternalIntelligenceService;
use App\Services\RealtimeTelemetryService;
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

    public function home(Request $request): RedirectResponse
    {
        return $request->user()
            ? redirect()->route('dashboard')
            : redirect()->route('login');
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

    public function realtimeShipment(Shipment $shipment): JsonResponse
    {
        $this->authorize('view', $shipment);

        return response()->json($this->realtimeService->getShipmentPulse($shipment));
    }
}
