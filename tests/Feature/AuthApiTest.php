<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_login_via_api(): void
    {
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'Rina Wijaya',
            'email' => 'rina@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'company_name' => 'PT Samudra Jaya',
        ]);

        $registerResponse->assertStatus(201)
            ->assertJsonPath('user.role', UserRole::Customer->value)
            ->assertJsonStructure(['token', 'user']);

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'rina@example.com',
            'password' => 'secret1234',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_invalid_login_returns_401_and_unauthenticated_api_request_returns_401(): void
    {
        User::factory()->create([
            'email' => 'ops@example.com',
            'password' => 'valid-password',
        ]);

        $this->postJson('/api/login', [
            'email' => 'ops@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(401);

        $this->getJson('/api/shipments')->assertStatus(401);
        $this->getJson('/api/user')->assertStatus(401);
    }
}
