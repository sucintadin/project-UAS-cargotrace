<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LocationResource;
use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return LocationResource::collection(
            Location::query()->orderBy('name')->get()
        );
    }

    public function store(Request $request): JsonResponse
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

        $location = Location::query()->create($validated);

        $this->auditService->log($request->user(), 'location.created', 'Location', $location->id, "Created location {$location->name}");

        return (new LocationResource($location))->response()->setStatusCode(201);
    }

    public function show(Location $location): LocationResource
    {
        return new LocationResource($location);
    }

    public function update(Request $request, Location $location): LocationResource
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'code' => ['sometimes', 'string', 'max:24', Rule::unique('locations', 'code')->ignore($location->id)],
            'city' => ['sometimes', 'string', 'max:120'],
            'country' => ['sometimes', 'string', 'max:120'],
            'type' => ['sometimes', Rule::in(['sea_port', 'inland_hub', 'airport', 'warehouse'])],
            'latitude' => ['sometimes', 'numeric', 'between:-90,90'],
            'longitude' => ['sometimes', 'numeric', 'between:-180,180'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'is_monitored' => ['nullable', 'boolean'],
        ]);

        $location->update($validated);

        $this->auditService->log($request->user(), 'location.updated', 'Location', $location->id, "Updated location {$location->name}");

        return new LocationResource($location);
    }

    public function destroy(Request $request, Location $location): JsonResponse
    {
        if ($location->originShipments()->exists() || $location->destinationShipments()->exists()) {
            return response()->json([
                'message' => 'Cannot delete location referenced by shipments.',
            ], 422);
        }

        $name = $location->name;
        $id = $location->id;
        $location->delete();

        $this->auditService->log($request->user(), 'location.deleted', 'Location', $id, "Deleted location {$name}");

        return response()->json(['message' => 'Location deleted.']);
    }
}
