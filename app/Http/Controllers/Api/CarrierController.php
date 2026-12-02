<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarrierResource;
use App\Models\Carrier;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class CarrierController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return CarrierResource::collection(
            Carrier::query()->orderBy('name')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:24', 'unique:carriers,code'],
            'transport_mode' => ['required', Rule::in(['sea', 'road', 'air', 'multimodal'])],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'website' => ['nullable', 'url', 'max:255'],
            'on_time_target_pct' => ['nullable', 'numeric', 'between:0,100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $carrier = Carrier::query()->create($validated);

        $this->auditService->log($request->user(), 'carrier.created', 'Carrier', $carrier->id, "Created carrier {$carrier->name}");

        return (new CarrierResource($carrier))->response()->setStatusCode(201);
    }

    public function show(Carrier $carrier): CarrierResource
    {
        return new CarrierResource($carrier);
    }

    public function update(Request $request, Carrier $carrier): CarrierResource
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'code' => ['sometimes', 'string', 'max:24', Rule::unique('carriers', 'code')->ignore($carrier->id)],
            'transport_mode' => ['sometimes', Rule::in(['sea', 'road', 'air', 'multimodal'])],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'website' => ['nullable', 'url', 'max:255'],
            'on_time_target_pct' => ['nullable', 'numeric', 'between:0,100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $carrier->update($validated);

        $this->auditService->log($request->user(), 'carrier.updated', 'Carrier', $carrier->id, "Updated carrier {$carrier->name}");

        return new CarrierResource($carrier);
    }

    public function destroy(Request $request, Carrier $carrier): JsonResponse
    {
        if ($carrier->shipments()->exists()) {
            return response()->json([
                'message' => 'Cannot delete carrier with active or historical shipments.',
            ], 422);
        }

        $name = $carrier->name;
        $id = $carrier->id;
        $carrier->delete();

        $this->auditService->log($request->user(), 'carrier.deleted', 'Carrier', $id, "Deleted carrier {$name}");

        return response()->json(['message' => 'Carrier deleted.']);
    }
}
