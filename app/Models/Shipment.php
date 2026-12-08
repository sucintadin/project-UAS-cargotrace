<?php

namespace App\Models;

use App\Enums\DelaySeverity;
use App\Enums\ShipmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'shipment_number',
        'reference_code',
        'customer_id',
        'shipper_company',
        'consignee_company',
        'carrier_id',
        'origin_location_id',
        'destination_location_id',
        'transport_mode',
        'route_corridor',
        'vessel_or_fleet_name',
        'cargo_type',
        'cargo_manifest',
        'total_weight_kg',
        'total_volume_cbm',
        'declared_value_usd',
        'current_status',
        'current_location_name',
        'current_latitude',
        'current_longitude',
        'expected_departure_at',
        'actual_departure_at',
        'expected_arrival_at',
        'estimated_arrival_at',
        'actual_arrival_at',
        'is_delayed',
        'delay_hours',
        'delay_severity',
        'delay_reason',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'current_status' => ShipmentStatus::class,
            'delay_severity' => DelaySeverity::class,
            'total_weight_kg' => 'float',
            'total_volume_cbm' => 'float',
            'declared_value_usd' => 'float',
            'current_latitude' => 'float',
            'current_longitude' => 'float',
            'delay_hours' => 'float',
            'is_delayed' => 'boolean',
            'expected_departure_at' => 'datetime',
            'actual_departure_at' => 'datetime',
            'expected_arrival_at' => 'datetime',
            'estimated_arrival_at' => 'datetime',
            'actual_arrival_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function origin(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('occurred_at', 'asc')->orderBy('id', 'asc');
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class)->orderBy('detected_at', 'desc');
    }

    public function openExceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class)->whereIn('status', ['OPEN', 'INVESTIGATING']);
    }
}
