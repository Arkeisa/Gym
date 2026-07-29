<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_health_endpoint_returns_ok(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'API is running.',
                'data' => [
                    'service' => 'supermarket-api',
                    'status' => 'healthy',
                ],
            ]);
    }

    public function test_health_endpoint_has_correct_structure(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['service', 'status'],
            ]);
    }
}
