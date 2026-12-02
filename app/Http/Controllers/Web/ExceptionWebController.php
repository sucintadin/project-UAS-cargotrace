<?php

namespace App\Http\Controllers\Web;

use App\Enums\ExceptionStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateExceptionRequest;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExceptionWebController extends Controller
{
    public function __construct(
        private readonly ExceptionService $exceptionService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = ShipmentException::query()->with(['shipment.carrier', 'reporter', 'resolver']);

        if ($user->role === UserRole::Customer) {
            $query->whereHas('shipment', fn (Builder $q) => $q->where('customer_id', $user->id));
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        } elseif (! $request->has('show_all')) {
            // Default view highlights OPEN & INVESTIGATING first, matching Screenshot 2
            $query->orderByRaw("CASE status WHEN 'OPEN' THEN 1 WHEN 'INVESTIGATING' THEN 2 ELSE 3 END");
        }

        if ($severity = $request->query('severity')) {
            $query->where('severity', $severity);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('exception_type', 'like', "%{$search}%")
                    ->orWhereHas('shipment', fn (Builder $sq) => $sq->where('shipment_number', 'like', "%{$search}%"));
            });
        }

        $exceptions = $query->orderByDesc('detected_at')->paginate(15)->withQueryString();

        return view('exceptions.index', [
            'exceptions' => $exceptions,
            'statuses' => ExceptionStatus::cases(),
        ]);
    }

    public function update(UpdateExceptionRequest $request, ShipmentException $exception): RedirectResponse
    {
        $this->authorize('update', $exception);

        $this->exceptionService->updateException($exception, $request->validated(), $request->user());

        return back()->with('success', 'Status pengecualian berhasil diperbarui.');
    }
}
