<?php

declare(strict_types=1);

namespace Tests\Feature\Health;

use Tests\TestCase;

final class ReadyProbeNotificationTest extends TestCase
{
    public function test_ready_returns_ok_when_dependencies_available(): void
    {
        $response = $this->getJson('/ready');

        $response->assertOk()
            ->assertJsonPath('status', 'ready')
            ->assertJsonStructure([
                'status',
                'checks' => [
                    'database',
                    'redis',
                    'rabbitmq',
                ],
            ]);

        $this->assertSame('ok', $response->json('checks.database.status'));
        $this->assertSame('ok', $response->json('checks.redis.status'));
        $this->assertContains(
            $response->json('checks.rabbitmq.status'),
            ['ok', 'skipped'],
        );
    }
}
