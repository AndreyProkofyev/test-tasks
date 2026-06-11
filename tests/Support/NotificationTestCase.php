<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Domain\Notification\Port\IdempotencyStore;
use App\Infrastructure\Gateway\RecordingEmailGateway;
use App\Infrastructure\Gateway\RecordingSmsGateway;
use App\Infrastructure\Idempotency\InMemoryIdempotencyStore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

abstract class NotificationTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'queue.default' => 'sync',
            'idempotency.driver' => 'memory',
        ]);

        $this->app->make(RecordingSmsGateway::class)->reset();
        $this->app->make(RecordingEmailGateway::class)->reset();
        $this->resetIdempotencyStore();
    }

    /**
     * @param  list<string>  $recipientIds
     */
    protected function postBulk(
        array $recipientIds,
        string $channel = 'sms',
        string $priority = 'marketing',
        string $body = 'Hello',
        ?string $idempotencyKey = null,
        ?string $requestUuid = null,
    ) {
        $headers = [
            'Idempotency-Key' => $idempotencyKey ?? (string) Str::uuid(),
        ];

        if ($requestUuid !== null) {
            $headers['X-Request-Uuid'] = $requestUuid;
        }

        return $this->postJson('/api/notifications/bulk', [
            'channel' => $channel,
            'body' => $body,
            'priority' => $priority,
            'recipient_ids' => $recipientIds,
        ], $headers);
    }

    protected function recordingSmsGateway(): RecordingSmsGateway
    {
        return $this->app->make(RecordingSmsGateway::class);
    }

    protected function recordingEmailGateway(): RecordingEmailGateway
    {
        return $this->app->make(RecordingEmailGateway::class);
    }

    private function resetIdempotencyStore(): void
    {
        $store = new InMemoryIdempotencyStore;
        $this->app->instance(InMemoryIdempotencyStore::class, $store);
        $this->app->instance(IdempotencyStore::class, $store);
    }
}
