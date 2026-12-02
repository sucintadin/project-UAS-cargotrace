<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Location;
use App\Services\AuditService;
use App\Services\ExternalIntelligenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MasterDataController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
        private readonly ExternalIntelligenceService $externalService,
    ) {}

    public function carriers(): View
    {
        $carriers = Carrier::query()->withCount('shipments')->orderBy('name')->get();

        return view('master.carriers', ['carriers' => $carriers]);
    }

    public function storeCarrier(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:24', 'unique:carriers,code'],
            'transport_mode' => ['required', Rule::in(['sea', 'road', 'air', 'multimodal'])],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'on_time_target_pct' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        $carrier = Carrier::query()->create($validated + ['is_active' => true]);
        $this->auditService->log($request->user(), 'carrier.created', 'Carrier', $carrier->id, "Created carrier {$carrier->name}");

        return back()->with('success', "Mitra ekspedisi {$carrier->name} berhasil ditambahkan.");
    }

    public function destroyCarrier(Request $request, Carrier $carrier): RedirectResponse
    {
        if ($carrier->shipments()->exists()) {
            return back()->withErrors(['carrier' => 'Tidak dapat menghapus mitra yang masih memiliki data pengiriman.']);
        }

        $name = $carrier->name;
        $id = $carrier->id;
        $carrier->delete();
        $this->auditService->log($request->user(), 'carrier.deleted', 'Carrier', $id, "Deleted carrier {$name}");

        return back()->with('success', "Mitra ekspedisi {$name} dihapus.");
    }

    public function locations(): View
    {
        $locations = Location::query()->orderByDesc('is_monitored')->orderBy('name')->get();

        return view('master.locations', ['locations' => $locations]);
    }

    public function storeLocation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:24', 'unique:locations,code'],
            'city' => ['required', 'string', 'max:120'],
            'country' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(['sea_port', 'inland_hub', 'airport', 'warehouse'])],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'is_monitored' => ['nullable', 'boolean'],
        ]);

        $location = Location::query()->create([
            ...$validated,
            'timezone' => $validated['timezone'] ?: 'UTC',
            'is_monitored' => $request->boolean('is_monitored'),
        ]);

        $this->auditService->log($request->user(), 'location.created', 'Location', $location->id, "Created location {$location->name}");

        return back()->with('success', "Pelabuhan / Hub {$location->name} berhasil ditambahkan.");
    }

    public function destroyLocation(Request $request, Location $location): RedirectResponse
    {
        if ($location->originShipments()->exists() || $location->destinationShipments()->exists()) {
            return back()->withErrors(['location' => 'Lokasi masih digunakan pada rute pengiriman aktif/historis.']);
        }

        $name = $location->name;
        $id = $location->id;
        $location->delete();
        $this->auditService->log($request->user(), 'location.deleted', 'Location', $id, "Deleted location {$name}");

        return back()->with('success', "Lokasi {$name} dihapus.");
    }

    public function geocodeLookup(Request $request): JsonResponse
    {
        $result = $this->externalService->geocode((string) $request->query('q', ''));

        return response()->json($result, $result['ok'] ? 200 : 422);
    }
}
