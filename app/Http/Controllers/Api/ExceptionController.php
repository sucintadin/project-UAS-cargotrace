<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateExceptionRequest;
use App\Http\Resources\ShipmentExceptionResource;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ExceptionController extends Controller
{
    public function __construct(
        private readonly ExceptionService $exceptionService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $query = ShipmentException::query()->with(['shipment.carrier', 'reporter', 'resolver']);

        if ($user->role === UserRole::Customer) {
            $query->whereHas('shipment', fn (Builder $q) => $q->where('customer_id', $user->id));
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($severity = $request->query('severity')) {
            $query->where('severity', $severity);
        }

        if ($type = $request->query('exception_type')) {
            $query->where('exception_type', $type);
        }

        return ShipmentExceptionResource::collection(
            $query->orderByDesc('detected_at')->paginate(20)->withQueryString()
        );
    }

    public function update(UpdateExceptionRequest $request, ShipmentException $exception): ShipmentExceptionResource
    {
        $this->authorize('update', $exception);

        $updated = $this->exceptionService->updateException($exception, $request->validated(), $request->user());

        return (new ShipmentExceptionResource($updated))
            ->additional(['message' => 'Exception updated successfully.']);
    }
}
