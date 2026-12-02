<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_redirects_guests_to_login_and_serves_public_portal(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/portal')->assertStatus(200);
    }
}
