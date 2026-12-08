<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\ExternalIntelligenceService;
use App\Services\RealtimeTelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function __construct(
        private readonly RealtimeTelemetryService $realtimeService,
        private readonly ExternalIntelligenceService $externalService,
    ) {}

    public function index(Request $request): View
    {
        $queryNumber = trim((string) $request->query('tracking_number', ''));
        $shipment = null;

        if ($queryNumber !== '') {
            $shipment = Shipment::query()
                ->with(['carrier', 'origin', 'destination', 'items', 'trackingEvents'])
                ->where('shipment_number', $queryNumber)
                ->first();
        }

        $sampleNumbers = Shipment::query()
            ->whereIn('shipment_number', ['SHP-2026-001280', 'SHP-2026-001284', 'SHP-2026-001291'])
            ->pluck('shipment_number')
            ->all();

        $liveWeather = [];
        if ($shipment) {
            $locs = collect([$shipment->origin, $shipment->destination])->filter();
            $liveWeather = $this->externalService->getMaritimeWeatherForLocations($locs);
        }

        return view('public.portal', [
            'queryNumber' => $queryNumber,
            'shipment' => $shipment,
            'sampleNumbers' => $sampleNumbers,
            'initialPulse' => $shipment ? $this->realtimeService->getShipmentPulse($shipment) : null,
            'liveWeather' => $liveWeather,
        ]);
    }

    public function pulse(string $shipmentNumber): JsonResponse
    {
        $shipment = Shipment::query()
            ->with(['origin', 'destination', 'carrier'])
            ->where('shipment_number', $shipmentNumber)
            ->firstOrFail();

        return response()->json($this->realtimeService->getShipmentPulse($shipment));
    }
}
