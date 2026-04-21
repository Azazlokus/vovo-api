<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_health_returns_200_when_all_services_ok(): void
    {
        $this->getJson('/api/health')
            ->assertStatus(200)
            ->assertJsonPath('message', 'ok')
            ->assertJsonPath('data.database', 'ok')
            ->assertJsonPath('data.cache', 'ok');
    }
}
