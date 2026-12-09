<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_serves_public_landing_page_with_globe_and_public_portal(): void
    {
        $this->seed();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('CargoTrace')
            ->assertSee('Pengiriman Laut')
            ->assertSee('landingGlobe3d')
            ->assertSee('Dari PT:')
            ->assertSee('Jalur:')
            ->assertSee('Berita Logistik')
            ->assertSee('Dalam Negeri')
            ->assertSee('Luar Negeri');

        $this->getJson('/realtime/public-news')
            ->assertStatus(200)
            ->assertJsonStructure([
                'server_time',
                'items' => [
                    '*' => ['scope', 'category', 'title', 'summary', 'image'],
                ],
            ]);

        $this->get('/?mode=sea&q=SHP-')
            ->assertStatus(200)
            ->assertSee('Kargo Laut');

        $this->get('/portal')->assertStatus(200);
    }
}
