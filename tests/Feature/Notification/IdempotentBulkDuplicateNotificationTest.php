<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use App\Infrastructure\Persistence\Eloquent\NotificationBatchModel;
use Tests\Support\NotificationTestCase;

/** TZ scenario 5 — idempotent duplicate bulk request */
final class IdempotentBulkDuplicateNotificationTest extends NotificationTestCase
{
    public function test_duplicate_idempotency_key_replays_without_duplicate_gateway_calls(): void
    {
        $payload = [
            'channel' => 'sms',
            'body' => 'Same payload',
            'priority' => 'marketing',
            'recipient_ids' => ['sub-dup'],
        ];

        $first = $this->postJson('/api/notifications/bulk', $payload, [
            'Idempotency-Key' => 'idem-dup-key',
        ]);

        $first->assertAccepted();
        $firstGatewayCalls = count($this->recordingSmsGateway()->calls());

        $second = $this->postJson('/api/notifications/bulk', $payload, [
            'Idempotency-Key' => 'idem-dup-key',
        ]);

        $second->assertOk()
            ->assertJsonPath('batch_id', $first->json('batch_id'))
            ->assertJsonPath('notification_ids', $first->json('notification_ids'));

        $this->assertSame($firstGatewayCalls, count($this->recordingSmsGateway()->calls()));
        $this->assertSame(1, NotificationBatchModel::query()->count());
    }
}
