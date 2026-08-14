<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthorized_request_to_api_is_blocked(): void
    {
        // Requests that expect JSON should get a 401 Unauthorized response from Sanctum
        $response = $this->getJson('/api/produk');
        $response->assertStatus(401);
    }

    public function test_authorized_user_can_access_api(): void
    {
        $user = User::factory()->create();

        // actingAs defaults to Sanctum's guard if using actingAs($user, 'sanctum')
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/produk');
        $response->assertStatus(200);
    }
}
