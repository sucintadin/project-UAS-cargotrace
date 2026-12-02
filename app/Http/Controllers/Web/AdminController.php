<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Shipment;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\AuditService;
use App\Services\EtaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
        private readonly EtaService $etaService,
    ) {}

    public function users(): View
    {
        return view('admin.users', [
            'users' => User::query()->orderBy('role')->orderBy('name')->paginate(20),
            'roles' => UserRole::cases(),
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'company_name' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'company_name' => $validated['company_name'] ?? null,
            'is_active' => true,
        ]);

        $this->auditService->log($request->user(), 'user.created', 'User', $user->id, "Admin created user {$user->email} ({$user->role->value})");

        return back()->with('success', "Pengguna {$user->name} berhasil dibuat.");
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['required', 'boolean'],
        ]);

        $old = ['role' => $user->role->value, 'is_active' => $user->is_active];
        $user->update($validated);

        $this->auditService->log($request->user(), 'user.updated', 'User', $user->id, "Updated role/status for {$user->email}", $old, $validated);

        return back()->with('success', "Hak akses pengguna {$user->name} diperbarui.");
    }

    public function auditLogs(): View
    {
        $logs = AuditLog::query()->with('user')->orderByDesc('created_at')->paginate(25);

        return view('admin.audit-logs', ['logs' => $logs]);
    }

    public function settings(): View
    {
        return view('admin.settings', [
            'delayThreshold' => $this->etaService->getThresholdHours(),
            'groupScenario' => SystemSetting::getValue('group_scenario_name', config('cargotrace.group_scenario')),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delay_threshold_hours' => ['required', 'numeric', 'min:0', 'max:240'],
            'group_scenario_name' => ['required', 'string', 'max:255'],
        ]);

        $oldThreshold = $this->etaService->getThresholdHours();
        $newThreshold = (float) $validated['delay_threshold_hours'];

        SystemSetting::setValue('delay_threshold_hours', (string) $newThreshold, $request->user()->id);
        SystemSetting::setValue('group_scenario_name', $validated['group_scenario_name'], $request->user()->id);

        // Recalculate all shipments deterministically against the new group threshold
        Shipment::query()->chunkById(100, function ($shipments) use ($newThreshold): void {
            foreach ($shipments as $shipment) {
                $this->etaService->recalculateShipment($shipment, $newThreshold);
            }
        });

        $this->auditService->log(
            $request->user(),
            'settings.updated',
            'SystemSetting',
            null,
            "Updated delay threshold from {$oldThreshold}h to {$newThreshold}h",
            ['delay_threshold_hours' => $oldThreshold],
            ['delay_threshold_hours' => $newThreshold]
        );

        return back()->with('success', "Konfigurasi threshold ({$newThreshold} jam) disimpan dan seluruh ETA pengiriman dievaluasi ulang.");
    }
}
