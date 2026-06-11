<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use Tests\Support\NotificationTestCase;

/** Post-MVP E1–E3 — API validation and error paths */
final class BulkApiValidationNotificationTest extends NotificationTestCase
{
    public function test_missing_idempotency_key_returns_400(): void
    {
        $response = $this->postJson('/api/notifications/bulk', [
            'channel' => 'sms',
            'body' => 'Hello',
            'priority' => 'marketing',
            'recipient_ids' => ['sub-e1'],
        ]);

        $response->assertStatus(400)
            ->assertJsonPath('message', 'Idempotency-Key header is required');
    }

    public function test_invalid_bulk_body_returns_422(): void
    {
        $response = $this->postJson('/api/notifications/bulk', [
            'channel' => 'telegram',
            'body' => '',
            'priority' => 'marketing',
            'recipient_ids' => [],
        ], [
            'Idempotency-Key' => 'idem-e2',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['channel', 'body', 'recipient_ids']);
    }

    public function test_unknown_subscriber_history_returns_404(): void
    {
        $response = $this->getJson('/api/subscribers/unknown-subscriber-e3/notifications');

        $response->assertNotFound();
    }

    public function test_too_many_recipients_returns_422(): void
    {
        $recipientIds = array_map(
            callback: static fn (int $index): string => sprintf('sub-%04d', $index),
            array: range(start: 1, end: 1001),
        );

        $response = $this->postJson('/api/notifications/bulk', [
            'channel' => 'sms',
            'body' => 'Hello',
            'priority' => 'marketing',
            'recipient_ids' => $recipientIds,
        ], [
            'Idempotency-Key' => 'idem-a4-recipients',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['recipient_ids']);
    }

    public function test_body_exceeding_4096_bytes_returns_422(): void
    {
        $response = $this->postJson('/api/notifications/bulk', [
            'channel' => 'sms',
            'body' => str_repeat(string: 'a', times: 4097),
            'priority' => 'marketing',
            'recipient_ids' => ['sub-a4-body'],
        ], [
            'Idempotency-Key' => 'idem-a4-body',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['body']);
    }

    public function test_duplicate_recipient_ids_returns_422(): void
    {
        $response = $this->postJson('/api/notifications/bulk', [
            'channel' => 'sms',
            'body' => 'Hello',
            'priority' => 'marketing',
            'recipient_ids' => ['sub-dup', 'sub-dup'],
        ], [
            'Idempotency-Key' => 'idem-a4-dup',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['recipient_ids.1']);
    }
}
