<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExternalIntelligenceAndWebPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_geocoding_api_handles_success_and_provider_failures_gracefully(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::sequence()
                ->push([
                    [
                        'display_name' => 'Port of Tanjung Priok, Jakarta, Indonesia',
                        'lat' => '-6.1025',
                        'lon' => '106.8806',
                        'address' => ['city' => 'Jakarta', 'country' => 'Indonesia'],
                    ],
                ], 200)
                ->push([], 503),
        ]);

        $this->getJson('/api/intelligence/geocode?q=Tanjung+Priok')
            ->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('results.0.city', 'Jakarta');

        $this->getJson('/api/intelligence/geocode?q=UnknownNowhereHub')
            ->assertStatus(422)
            ->assertJsonPath('ok', false);
    }

    public function test_primary_cosmic_web_pages_render_for_authenticated_admin_and_customer_is_blocked_from_admin(): void
    {
        $this->seed();

        $admin = User::query()->where('email', 'admin@cargotrace.io')->firstOrFail();
        $customer = User::query()->where('email', 'customer@cargotrace.io')->firstOrFail();

        $this->actingAs($admin);
        $this->get('/dashboard')->assertStatus(200)->assertSee('Radar Rute Orbit');
        $this->get('/fleet-tracking')->assertStatus(200)->assertSee('Global Fleet Radar');
        $this->get('/shipments')->assertStatus(200)->assertSee('Manajemen Muatan');
        $this->get('/analytics')->assertStatus(200)->assertSee('Laporan Kinerja');
        $this->get('/exceptions')->assertStatus(200)->assertSee('Peringatan Anomali');
        $this->get('/intelligence/maritime')->assertStatus(200)->assertSee('Kondisi Maritim');
        $this->get('/intelligence/currency?base=USD')
            ->assertStatus(200)
            ->assertSee('Kurs Valuta Seluruh Dunia')
            ->assertSee('SAR')
            ->assertSee('MYR')
            ->assertSee('KRW');
        $this->get('/admin/settings')->assertStatus(200)->assertSee('Konfigurasi SLA');

        $this->getJson('/realtime/orbit')->assertStatus(200)->assertJsonStructure(['server_time', 'metrics', 'headline']);
        $this->getJson('/realtime/fleet')->assertStatus(200)->assertJsonStructure(['server_time', 'items']);
        $this->getJson('/realtime/maritime')->assertStatus(200)->assertJsonStructure(['server_time', 'cards']);
        $this->getJson('/realtime/news')->assertStatus(200)->assertJsonStructure(['server_time', 'items']);

        $sampleShipment = Shipment::query()->firstOrFail();
        $this->get("/shipments/{$sampleShipment->id}")
            ->assertStatus(200)
            ->assertSee($sampleShipment->shipment_number)
            ->assertSee('Detail Barang');
        $this->getJson("/realtime/shipments/{$sampleShipment->id}")
            ->assertStatus(200)
            ->assertJsonStructure(['server_time', 'current_lat', 'current_lng', 'heading_deg', 'progress_pct', 'remaining_km']);
        $this->getJson("/portal/pulse/{$sampleShipment->shipment_number}")
            ->assertStatus(200)
            ->assertJsonStructure(['server_time', 'current_lat', 'current_lng', 'heading_deg', 'progress_pct', 'remaining_km']);

        $this->actingAs($customer);
        $this->get('/admin/settings')->assertStatus(403);
        $this->get('/admin/users')->assertStatus(403);
        $this->get('/portal?tracking_number=SHP-2026-001284')->assertStatus(200)->assertSee('SHP-2026-001284');
    }
}
