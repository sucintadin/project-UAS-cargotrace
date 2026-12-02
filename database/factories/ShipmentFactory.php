<?php

namespace Database\Factories;

use App\Enums\DelaySeverity;
use App\Enums\ShipmentStatus;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shipment>
 */
class ShipmentFactory extends Factory
{
    public function definition(): array
    {
        $expectedDeparture = now()->subDays(5);
        $expectedArrival = now()->addDays(5);

        return [
            'shipment_number' => 'SHP-2026-'.fake()->unique()->numerify('#####'),
            'reference_code' => 'REF-'.strtoupper(fake()->bothify('??####')),
            'customer_id' => User::factory()->customer(),
            'carrier_id' => Carrier::factory(),
            'origin_location_id' => Location::factory(),
            'destination_location_id' => Location::factory(),
            'transport_mode' => fake()->randomElement(['sea', 'road']),
            'cargo_type' => fake()->randomElement(['Electronics', 'Industrial Machinery', 'Medical Supplies', 'Automotive Parts']),
            'total_weight_kg' => fake()->randomFloat(2, 500, 24000),
            'total_volume_cbm' => fake()->randomFloat(2, 4, 68),
            'declared_value_usd' => fake()->randomFloat(2, 5000, 250000),
            'current_status' => ShipmentStatus::Created,
            'current_location_name' => 'Origin Facility',
            'current_latitude' => 1.2644,
            'current_longitude' => 103.8220,
            'expected_departure_at' => $expectedDeparture,
            'expected_arrival_at' => $expectedArrival,
            'estimated_arrival_at' => $expectedArrival,
            'is_delayed' => false,
            'delay_hours' => 0,
            'delay_severity' => DelaySeverity::None,
        ];
    }
}
