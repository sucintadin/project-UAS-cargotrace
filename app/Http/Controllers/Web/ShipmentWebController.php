<?php

namespace App\Http\Controllers\Web;

use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ExceptionService;
use App\Services\ExternalIntelligenceService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipmentWebController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly TrackingService $trackingService,
        private readonly ExceptionService $exceptionService,
        private readonly ExternalIntelligenceService $externalService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Shipment::query()->with(['customer', 'carrier', 'origin', 'destination', 'openExceptions']);

        if ($user->role === UserRole::Customer) {
            $query->where('customer_id', $user->id);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('reference_code', 'like', "%{$search}%")
                    ->orWhere('shipper_company', 'like', "%{$search}%")
                    ->orWhere('consignee_company', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%")
                    ->orWhere('route_corridor', 'like', "%{$search}%")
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

        if ($destId = $request->query('destination_id')) {
            $query->where('destination_location_id', $destId);
        }

        if ($request->query('delayed') === '1') {
            $query->where('is_delayed', true);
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

        $shipments = $query->orderBy($sort, $dir)->paginate(15)->withQueryString();

        return view('shipments.index', [
            'shipments' => $shipments,
            'carriers' => Carrier::query()->orderBy('name')->get(),
            'locations' => Location::query()->orderBy('name')->get(),
            'statuses' => ShipmentStatus::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Shipment::class);

        return view('shipments.create', [
            'customers' => User::query()->where('role', UserRole::Customer->value)->orderBy('name')->get(),
            'carriers' => Carrier::query()->where('is_active', true)->orderBy('name')->get(),
            'locations' => Location::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreShipmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Shipment::class);

        $shipment = $this->shipmentService->createShipment($request->validated(), $request->user());

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', "Pengiriman {$shipment->shipment_number} berhasil dibuat.");
    }

    public function show(Shipment $shipment): View
    {
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'trackingEvents.creator',
            'exceptions.reporter',
            'exceptions.resolver',
        ]);

        $locs = collect([$shipment->origin, $shipment->destination])->filter();
        $liveWeather = $this->externalService->getMaritimeWeatherForLocations($locs);

        return view('shipments.show', [
            'shipment' => $shipment,
            'locations' => Location::query()->orderBy('name')->get(),
            'allowedTransitions' => $shipment->current_status->allowedTransitions(),
            'liveWeather' => $liveWeather,
        ]);
    }

    public function edit(Shipment $shipment): View
    {
        $this->authorize('update', $shipment);

        return view('shipments.edit', [
            'shipment' => $shipment,
            'customers' => User::query()->where('role', UserRole::Customer->value)->orderBy('name')->get(),
            'carriers' => Carrier::query()->orderBy('name')->get(),
            'locations' => Location::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateShipmentRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('update', $shipment);

        $this->shipmentService->updateShipment($shipment, $request->validated(), $request->user());

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', "Pengiriman {$shipment->shipment_number} berhasil diperbarui.");
    }

    public function destroy(Request $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('delete', $shipment);

        $number = $shipment->shipment_number;
        $this->shipmentService->deleteShipment($shipment, $request->user());

        return redirect()
            ->route('shipments.index')
            ->with('success', "Pengiriman {$number} dihapus.");
    }

    public function storeTracking(StoreTrackingEventRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('addTracking', $shipment);

        $this->trackingService->addEvent($shipment, $request->validated(), $request->user());

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Event pelacakan historis berhasil ditambahkan.');
    }

    public function storeException(StoreExceptionRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('reportException', $shipment);

        $this->exceptionService->reportException($shipment, $request->validated(), $request->user());

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Peringatan anomali / exception berhasil dilaporkan.');
    }
}
