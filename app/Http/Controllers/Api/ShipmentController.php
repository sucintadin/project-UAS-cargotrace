<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Http\Resources\ShipmentExceptionResource;
use App\Http\Resources\ShipmentResource;
use App\Http\Resources\TrackingEventResource;
use App\Models\Shipment;
use App\Services\ExceptionService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ShipmentController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly TrackingService $trackingService,
        private readonly ExceptionService $exceptionService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Shipment::query()
            ->with(['customer', 'carrier', 'origin', 'destination']);

        if ($user->role === UserRole::Customer) {
            $query->where('customer_id', $user->id);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('reference_code', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%")
                    ->orWhere('current_location_name', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('current_status', $status);
        }

        if ($mode = $request->query('mode')) {
            $query->where('transport_mode', $mode);
        }

        if ($carrierId = $request->query('carrier_id')) {
            $query->where('carrier_id', $carrierId);
        }

        if ($originId = $request->query('origin_id')) {
            $query->where('origin_location_id', $originId);
        }

        if ($destinationId = $request->query('destination_id')) {
            $query->where('destination_location_id', $destinationId);
        }

        if ($request->filled('delayed')) {
            $query->where('is_delayed', filter_var($request->query('delayed'), FILTER_VALIDATE_BOOLEAN));
        }

        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('expected_arrival_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('expected_arrival_at', '<=', $dateTo);
        }

        $allowedSorts = ['created_at', 'expected_arrival_at', 'shipment_number', 'delay_hours', 'current_status'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $dir = strtolower((string) $request->query('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $perPage = min(100, max(5, (int) $request->query('per_page', 15)));

        return ShipmentResource::collection(
            $query->orderBy($sort, $dir)->paginate($perPage)->withQueryString()
        );
    }

    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $this->authorize('create', Shipment::class);

        $shipment = $this->shipmentService->createShipment($request->validated(), $request->user());

        return (new ShipmentResource($shipment))
            ->additional(['message' => 'Shipment created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Shipment $shipment): ShipmentResource
    {
        $this->authorize('view', $shipment);

        $shipment->load(['customer', 'carrier', 'origin', 'destination', 'items', 'trackingEvents.creator', 'exceptions.reporter']);

        return new ShipmentResource($shipment);
    }

    public function update(UpdateShipmentRequest $request, Shipment $shipment): ShipmentResource
    {
        $this->authorize('update', $shipment);

        $updated = $this->shipmentService->updateShipment($shipment, $request->validated(), $request->user());

        return (new ShipmentResource($updated))
            ->additional(['message' => 'Shipment updated successfully.']);
    }

    public function destroy(Request $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('delete', $shipment);

        $this->shipmentService->deleteShipment($shipment, $request->user());

        return response()->json([
            'message' => 'Shipment deleted successfully.',
        ]);
    }

    public function trackingIndex(Shipment $shipment): AnonymousResourceCollection
    {
        $this->authorize('view', $shipment);

        $events = $shipment->trackingEvents()->with(['location', 'creator'])->get();

        return TrackingEventResource::collection($events);
    }

    public function storeTracking(StoreTrackingEventRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('addTracking', $shipment);

        $event = $this->trackingService->addEvent($shipment, $request->validated(), $request->user());

        return (new TrackingEventResource($event))
            ->additional(['message' => 'Tracking event recorded.'])
            ->response()
            ->setStatusCode(201);
    }

    public function exceptionsIndex(Shipment $shipment): AnonymousResourceCollection
    {
        $this->authorize('view', $shipment);

        return ShipmentExceptionResource::collection(
            $shipment->exceptions()->with(['shipment', 'reporter', 'resolver'])->get()
        );
    }

    public function storeException(StoreExceptionRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('reportException', $shipment);

        $exception = $this->exceptionService->reportException($shipment, $request->validated(), $request->user());

        return (new ShipmentExceptionResource($exception))
            ->additional(['message' => 'Shipment exception reported.'])
            ->response()
            ->setStatusCode(201);
    }
}
