<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use Tests\Support\NotificationTestCase;

/** E7 — same Idempotency-Key with different payload returns 409 */
final class IdempotencyConflictNotificationTest extends NotificationTestCase
{
    public function test_same_idempotency_key_different_payload_returns_409(): void
    {
        $this->postBulk(
            recipientIds: ['sub-conflict'],
            body: 'First payload',
            idempotencyKey: 'idem-conflict-key',
        )->assertAccepted();

        $response = $this->postBulk(
            recipientIds: ['sub-conflict'],
            body: 'Different payload',
            idempotencyKey: 'idem-conflict-key',
        );

        $response->assertStatus(409)
            ->assertJsonPath('error_code', 'idempotency_conflict');
    }
}
