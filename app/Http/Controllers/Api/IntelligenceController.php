<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CargoNotification;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\DashboardMetricsService;
use App\Services\ExternalIntelligenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IntelligenceController extends Controller
{
    public function __construct(
        private readonly DashboardMetricsService $dashboardMetricsService,
        private readonly ExternalIntelligenceService $externalService,
    ) {}

    public function dashboardMetrics(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->dashboardMetricsService->getOrbitDashboardData($request->user()),
        ]);
    }

    public function geocode(Request $request): JsonResponse
    {
        $query = (string) $request->query('q', '');
        $result = $this->externalService->geocode($query);

        return response()->json($result, $result['ok'] ? 200 : 422);
    }

    public function weather(Request $request): JsonResponse
    {
        $locations = Location::query()->where('is_monitored', true)->orderBy('id')->get();
        $weather = $this->externalService->getMaritimeWeatherForLocations($locations);

        return response()->json(['data' => $weather]);
    }

    public function exchangeRates(Request $request): JsonResponse
    {
        $base = (string) $request->query('base', 'USD');

        return response()->json($this->externalService->getExchangeRates($base));
    }

    public function publicTrack(string $shipmentNumber): JsonResponse
    {
        $shipment = Shipment::query()
            ->with(['carrier', 'origin', 'destination', 'trackingEvents'])
            ->where('shipment_number', $shipmentNumber)
            ->first();

        if (! $shipment) {
            return response()->json([
                'message' => 'Shipment not found.',
            ], 404);
        }

        return response()->json([
            'data' => [
                'shipment_number' => $shipment->shipment_number,
                'transport_mode' => $shipment->transport_mode,
                'current_status' => $shipment->current_status->value,
                'current_location_name' => $shipment->current_location_name,
                'current_latitude' => $shipment->current_latitude,
                'current_longitude' => $shipment->current_longitude,
                'origin' => $shipment->origin?->only(['name', 'city', 'country', 'latitude', 'longitude']),
                'destination' => $shipment->destination?->only(['name', 'city', 'country', 'latitude', 'longitude']),
                'carrier' => $shipment->carrier?->only(['name', 'code']),
                'expected_arrival_at' => $shipment->expected_arrival_at?->toIso8601String(),
                'estimated_arrival_at' => $shipment->estimated_arrival_at?->toIso8601String(),
                'is_delayed' => $shipment->is_delayed,
                'delay_hours' => $shipment->delay_hours,
                'delay_severity' => $shipment->delay_severity->value,
                'timeline' => $shipment->trackingEvents->map(fn ($e): array => [
                    'event_type' => $e->event_type,
                    'status_after' => $e->status_after->value,
                    'location_name' => $e->location_name,
                    'occurred_at' => $e->occurred_at?->toIso8601String(),
                    'description' => $e->description,
                    'is_exception' => $e->is_exception,
                ])->values(),
            ],
        ]);
    }

    public function notifications(Request $request): JsonResponse
    {
        $items = CargoNotification::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(15)
            ->get();

        return response()->json([
            'data' => $items,
            'unread_count' => CargoNotification::query()
                ->where('user_id', $request->user()->id)
                ->whereNull('read_at')
                ->count(),
        ]);
    }

    public function markNotificationRead(Request $request, CargoNotification $notification): JsonResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $notification->update(['read_at' => now()]);

        return response()->json(['message' => 'Notification marked as read.']);
    }

    public function markAllNotificationsRead(Request $request): JsonResponse
    {
        CargoNotification::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['message' => 'All notifications marked as read.']);
    }
}
