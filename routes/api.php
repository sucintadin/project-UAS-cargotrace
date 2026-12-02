<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarrierController;
use App\Http\Controllers\Api\ExceptionController;
use App\Http\Controllers\Api\IntelligenceController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Web\DashboardController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/public/track/{shipmentNumber}', [IntelligenceController::class, 'publicTrack']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/dashboard/metrics', [IntelligenceController::class, 'dashboardMetrics']);
    Route::get('/realtime/pulse', [DashboardController::class, 'realtimeOrbit']);

    Route::get('/shipments', [ShipmentController::class, 'index']);
    Route::post('/shipments', [ShipmentController::class, 'store'])->middleware('role:admin,operator');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show']);
    Route::match(['put', 'patch'], '/shipments/{shipment}', [ShipmentController::class, 'update'])->middleware('role:admin,operator');
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])->middleware('role:admin,operator');

    Route::get('/shipments/{shipment}/tracking', [ShipmentController::class, 'trackingIndex']);
    Route::post('/shipments/{shipment}/tracking', [ShipmentController::class, 'storeTracking'])->middleware('role:admin,operator');

    Route::get('/shipments/{shipment}/exceptions', [ShipmentController::class, 'exceptionsIndex']);
    Route::post('/shipments/{shipment}/exceptions', [ShipmentController::class, 'storeException'])->middleware('role:admin,operator');

    Route::get('/exceptions', [ExceptionController::class, 'index']);
    Route::patch('/exceptions/{exception}', [ExceptionController::class, 'update'])->middleware('role:admin,operator');

    Route::get('/carriers', [CarrierController::class, 'index']);
    Route::get('/carriers/{carrier}', [CarrierController::class, 'show']);
    Route::post('/carriers', [CarrierController::class, 'store'])->middleware('role:admin');
    Route::match(['put', 'patch'], '/carriers/{carrier}', [CarrierController::class, 'update'])->middleware('role:admin');
    Route::delete('/carriers/{carrier}', [CarrierController::class, 'destroy'])->middleware('role:admin');

    Route::get('/locations', [LocationController::class, 'index']);
    Route::get('/locations/{location}', [LocationController::class, 'show']);
    Route::post('/locations', [LocationController::class, 'store'])->middleware('role:admin');
    Route::match(['put', 'patch'], '/locations/{location}', [LocationController::class, 'update'])->middleware('role:admin');
    Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->middleware('role:admin');

    Route::get('/intelligence/geocode', [IntelligenceController::class, 'geocode']);
    Route::get('/intelligence/weather', [IntelligenceController::class, 'weather']);
    Route::get('/intelligence/exchange-rates', [IntelligenceController::class, 'exchangeRates']);

    Route::get('/notifications', [IntelligenceController::class, 'notifications']);
    Route::post('/notifications/{notification}/read', [IntelligenceController::class, 'markNotificationRead']);
    Route::post('/notifications/read-all', [IntelligenceController::class, 'markAllNotificationsRead']);
});
