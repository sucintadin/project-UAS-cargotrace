<?php

namespace App\Providers;

use App\Enums\ExceptionStatus;
use App\Enums\UserRole;
use App\Models\CargoNotification;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Policies\ShipmentExceptionPolicy;
use App\Policies\ShipmentPolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::policy(Shipment::class, ShipmentPolicy::class);
        Gate::policy(ShipmentException::class, ShipmentExceptionPolicy::class);

        View::composer('layouts.app', function ($view): void {
            $user = Auth::user();
            if (! $user) {
                return;
            }

            $exceptionQuery = ShipmentException::query()->whereIn('status', [
                ExceptionStatus::Open->value,
                ExceptionStatus::Investigating->value,
            ]);

            if ($user->role === UserRole::Customer) {
                $exceptionQuery->whereHas('shipment', fn (Builder $q) => $q->where('customer_id', $user->id));
            }

            $openExceptionsBadge = $exceptionQuery->count();

            $notifications = CargoNotification::query()
                ->where('user_id', $user->id)
                ->latest()
                ->limit(8)
                ->get();

            $unreadNotificationsCount = CargoNotification::query()
                ->where('user_id', $user->id)
                ->whereNull('read_at')
                ->count();

            $view->with([
                'openExceptionsBadge' => $openExceptionsBadge,
                'headerNotifications' => $notifications,
                'unreadNotificationsCount' => $unreadNotificationsCount,
                'modalCustomers' => $user->isStaff()
                    ? User::query()->where('role', UserRole::Customer->value)->orderBy('name')->get()
                    : collect(),
                'modalCarriers' => $user->isStaff()
                    ? Carrier::query()->where('is_active', true)->orderBy('name')->get()
                    : collect(),
                'modalLocations' => $user->isStaff()
                    ? Location::query()->orderBy('name')->get()
                    : collect(),
            ]);
        });
    }
}
