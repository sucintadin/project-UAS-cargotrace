<?php

namespace Tests\Feature;

use App\Enums\ShipmentStatus;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ShipmentLifecycleAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_create_shipment_or_view_other_customers_shipment(): void
    {
        $customerA = User::factory()->customer()->create();
        $customerB = User::factory()->customer()->create();
        $carrier = Carrier::factory()->create();
        $origin = Location::factory()->create();
        $dest = Location::factory()->create();

        $shipmentB = Shipment::factory()->create([
            'customer_id' => $customerB->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
        ]);

        Sanctum::actingAs($customerA);

        $this->postJson('/api/shipments', [
            'customer_id' => $customerA->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
            'transport_mode' => 'sea',
            'cargo_type' => 'Electronics',
            'expected_departure_at' => now()->toIso8601String(),
            'expected_arrival_at' => now()->addDays(4)->toIso8601String(),
        ])->assertStatus(403);

        $this->getJson("/api/shipments/{$shipmentB->id}")->assertStatus(403);
    }

    public function test_operator_can_create_shipment_append_historical_tracking_and_is_blocked_on_invalid_transitions(): void
    {
        $operator = User::factory()->operator()->create();
        $customer = User::factory()->customer()->create();
        $carrier = Carrier::factory()->create();
        $origin = Location::factory()->create(['name' => 'Tanjung Priok']);
        $dest = Location::factory()->create(['name' => 'Port of Rotterdam']);

        Sanctum::actingAs($operator);

        $createRes = $this->postJson('/api/shipments', [
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
            'transport_mode' => 'sea',
            'cargo_type' => 'Industrial Turbines',
            'expected_departure_at' => now()->subDays(2)->toIso8601String(),
            'expected_arrival_at' => now()->addDays(5)->toIso8601String(),
        ]);

        $createRes->assertStatus(201)->assertJsonPath('data.current_status', 'CREATED');
        $shipmentId = $createRes->json('data.id');

        // Invalid jump directly from CREATED -> DELIVERED must fail with 422
        $this->postJson("/api/shipments/{$shipmentId}/tracking", [
            'status_after' => ShipmentStatus::Delivered->value,
            'location_name' => 'Port of Rotterdam',
            'description' => 'Invalid skip jump',
        ])->assertStatus(422);

        // Valid lifecycle progression: CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED
        $t1 = now()->addMinutes(5);
        $this->postJson("/api/shipments/{$shipmentId}/tracking", [
            'status_after' => 'BOOKED',
            'location_name' => 'Tanjung Priok',
            'occurred_at' => $t1->toIso8601String(),
            'description' => 'Space confirmed.',
        ])->assertStatus(201);

        // Out-of-order timestamp before latest event must fail with 422
        $this->postJson("/api/shipments/{$shipmentId}/tracking", [
            'status_after' => 'PICKED_UP',
            'location_name' => 'Tanjung Priok',
            'occurred_at' => $t1->copy()->subMinutes(10)->toIso8601String(),
            'description' => 'Backdated event.',
        ])->assertStatus(422);

        $this->postJson("/api/shipments/{$shipmentId}/tracking", [
            'status_after' => 'PICKED_UP',
            'location_name' => 'Tanjung Priok Gate',
            'occurred_at' => $t1->copy()->addMinutes(10)->toIso8601String(),
            'description' => 'Loaded onto vessel.',
        ])->assertStatus(201);

        $this->postJson("/api/shipments/{$shipmentId}/tracking", [
            'status_after' => 'IN_TRANSIT',
            'location_name' => 'Suez Canal',
            'occurred_at' => $t1->copy()->addMinutes(20)->toIso8601String(),
            'estimated_arrival_at' => now()->addDays(7)->toIso8601String(),
            'description' => 'Vessel passing Suez checkpoint with delay.',
        ])->assertStatus(201);

        $this->postJson("/api/shipments/{$shipmentId}/tracking", [
            'status_after' => 'DELIVERED',
            'location_name' => 'Port of Rotterdam',
            'occurred_at' => $t1->copy()->addMinutes(30)->toIso8601String(),
            'description' => 'Delivered to consignee.',
        ])->assertStatus(201);

        // Terminal status DELIVERED cannot revert to IN_TRANSIT
        $this->postJson("/api/shipments/{$shipmentId}/tracking", [
            'status_after' => 'IN_TRANSIT',
            'location_name' => 'Port of Rotterdam',
            'occurred_at' => $t1->copy()->addMinutes(40)->toIso8601String(),
            'description' => 'Illegal rollback.',
        ])->assertStatus(422);

        // Historical tracking events are preserved (5 events total: CREATED + 4 added)
        $this->getJson("/api/shipments/{$shipmentId}/tracking")
            ->assertStatus(200)
            ->assertJsonCount(5, 'data');
    }

    public function test_operator_can_report_and_resolve_exception_while_customer_cannot(): void
    {
        $operator = User::factory()->operator()->create();
        $customer = User::factory()->customer()->create();
        $shipment = Shipment::factory()->create(['customer_id' => $customer->id]);

        Sanctum::actingAs($operator);
        $reportRes = $this->postJson("/api/shipments/{$shipment->id}/exceptions", [
            'exception_type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'description' => 'Inspection hold at port gate.',
            'delay_impact_hours' => 18,
        ]);

        $reportRes->assertStatus(201)->assertJsonPath('data.status', 'OPEN');
        $exceptionId = $reportRes->json('data.id');

        Sanctum::actingAs($customer);
        $this->patchJson("/api/exceptions/{$exceptionId}", [
            'status' => 'RESOLVED',
        ])->assertStatus(403);

        Sanctum::actingAs($operator);
        $this->patchJson("/api/exceptions/{$exceptionId}", [
            'status' => 'RESOLVED',
            'resolution_notes' => 'Documents cleared.',
        ])->assertStatus(200)->assertJsonPath('data.status', 'RESOLVED');
    }
}
