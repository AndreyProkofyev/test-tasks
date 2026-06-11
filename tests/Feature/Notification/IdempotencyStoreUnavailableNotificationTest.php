<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use App\Domain\Notification\Port\IdempotencyStore;
use Tests\Support\NotificationTestCase;
use Tests\Support\UnavailableIdempotencyStore;

/** E6 — idempotency store unavailable returns 503 (fail closed) */
final class IdempotencyStoreUnavailableNotificationTest extends NotificationTestCase
{
    public function test_idempotency_store_unavailable_returns_503(): void
    {
        $this->app->instance(
            abstract: IdempotencyStore::class,
            instance: new UnavailableIdempotencyStore,
        );

        $response = $this->postBulk(
            recipientIds: ['sub-redis-down'],
            idempotencyKey: 'idem-redis-down',
        );

        $response->assertStatus(503)
            ->assertJsonPath('error_code', 'idempotency_store_unavailable');
    }
}
