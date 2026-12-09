<?php

use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ExceptionWebController;
use App\Http\Controllers\Web\MasterDataController;
use App\Http\Controllers\Web\PublicPortalController;
use App\Http\Controllers\Web\ShipmentWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'home'])->name('home');

Route::get('/portal', [PublicPortalController::class, 'index'])->name('public.portal');
Route::get('/portal/pulse/{shipmentNumber}', [PublicPortalController::class, 'pulse'])->name('public.portal.pulse');
Route::get('/realtime/public-news', [DashboardController::class, 'realtimePublicNews'])->name('realtime.public-news');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Monitoring Armada
    Route::get('/dashboard', [DashboardController::class, 'orbit'])->name('dashboard');
    Route::get('/fleet-tracking', [DashboardController::class, 'fleetTracking'])->name('fleet.tracking');
    Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');

    // Real-time 1-second telemetry JSON feeds (session-authenticated)
    Route::get('/realtime/orbit', [DashboardController::class, 'realtimeOrbit'])->name('realtime.orbit');
    Route::get('/realtime/fleet', [DashboardController::class, 'realtimeFleet'])->name('realtime.fleet');
    Route::get('/realtime/maritime', [DashboardController::class, 'realtimeMaritime'])->name('realtime.maritime');
    Route::get('/realtime/news', [DashboardController::class, 'realtimeNews'])->name('realtime.news');
    Route::get('/realtime/shipments/{shipment}', [DashboardController::class, 'realtimeShipment'])->name('realtime.shipment');

    // Shipments
    Route::get('/shipments', [ShipmentWebController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [ShipmentWebController::class, 'create'])
        ->middleware('role:admin,operator')
        ->name('shipments.create');
    Route::post('/shipments', [ShipmentWebController::class, 'store'])
        ->middleware('role:admin,operator')
        ->name('shipments.store');
    Route::get('/shipments/{shipment}', [ShipmentWebController::class, 'show'])->name('shipments.show');
    Route::get('/shipments/{shipment}/edit', [ShipmentWebController::class, 'edit'])
        ->middleware('role:admin,operator')
        ->name('shipments.edit');
    Route::put('/shipments/{shipment}', [ShipmentWebController::class, 'update'])
        ->middleware('role:admin,operator')
        ->name('shipments.update');
    Route::delete('/shipments/{shipment}', [ShipmentWebController::class, 'destroy'])
        ->middleware('role:admin,operator')
        ->name('shipments.destroy');
    Route::post('/shipments/{shipment}/tracking', [ShipmentWebController::class, 'storeTracking'])
        ->middleware('role:admin,operator')
        ->name('shipments.tracking.store');
    Route::post('/shipments/{shipment}/exceptions', [ShipmentWebController::class, 'storeException'])
        ->middleware('role:admin,operator')
        ->name('shipments.exceptions.store');

    // Peringatan Anomali
    Route::get('/exceptions', [ExceptionWebController::class, 'index'])->name('exceptions.index');
    Route::patch('/exceptions/{exception}', [ExceptionWebController::class, 'update'])
        ->middleware('role:admin,operator')
        ->name('exceptions.update');

    // Radar Intelijen
    Route::get('/intelligence/maritime', [DashboardController::class, 'maritime'])->name('intelligence.maritime');
    Route::get('/intelligence/currency', [DashboardController::class, 'currency'])->name('intelligence.currency');
    Route::get('/intelligence/news', [DashboardController::class, 'supplyChainNews'])->name('intelligence.news');

    // Master Data
    Route::get('/carriers', [MasterDataController::class, 'carriers'])->name('carriers.index');
    Route::post('/carriers', [MasterDataController::class, 'storeCarrier'])
        ->middleware('role:admin')
        ->name('carriers.store');
    Route::delete('/carriers/{carrier}', [MasterDataController::class, 'destroyCarrier'])
        ->middleware('role:admin')
        ->name('carriers.destroy');

    Route::get('/locations', [MasterDataController::class, 'locations'])->name('locations.index');
    Route::post('/locations', [MasterDataController::class, 'storeLocation'])
        ->middleware('role:admin')
        ->name('locations.store');
    Route::delete('/locations/{location}', [MasterDataController::class, 'destroyLocation'])
        ->middleware('role:admin')
        ->name('locations.destroy');
    Route::get('/locations/geocode', [MasterDataController::class, 'geocodeLookup'])->name('locations.geocode');

    // Notifications read action
    Route::post('/notifications/read-all', [DashboardController::class, 'markAllNotificationsRead'])->name('notifications.read-all');

    // Tata Kelola (Admin Only)
    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function (): void {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    });
});
