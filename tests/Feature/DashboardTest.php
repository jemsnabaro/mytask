<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test get dashboard with authenticated user.
     */
    public function test_get_dashboard_with_token(): void
    {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'role' => 'user',
            'status' => 'active',
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/dashboard');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'user' => ['id', 'name', 'email', 'role', 'status'],
                'dashboard' => ['message', 'stats'],
            ])
            ->assertJson([
                'user' => [
                    'id' => $user->id,
                    'name' => 'John Doe',
                    'email' => 'john@example.com',
                ],
                'dashboard' => [
                    'message' => 'Welcome to your dashboard',
                ],
            ]);
    }

    /**
     * Test access dashboard without token.
     */
    public function test_access_dashboard_without_token(): void
    {
        $response = $this->getJson('/api/dashboard');

        $response->assertStatus(401);
    }

    /**
     * Test access dashboard with invalid token.
     */
    public function test_access_dashboard_with_invalid_token(): void
    {
        $response = $this->withHeader('Authorization', 'Bearer invalid_token')
            ->getJson('/api/dashboard');

        $response->assertStatus(401);
    }
}
