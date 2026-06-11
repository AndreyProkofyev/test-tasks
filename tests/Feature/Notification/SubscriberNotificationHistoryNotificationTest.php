<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use Tests\Support\NotificationTestCase;

/** TZ scenario 3 — subscriber notification history */
final class SubscriberNotificationHistoryNotificationTest extends NotificationTestCase
{
    public function test_subscriber_history_returns_status_transitions(): void
    {
        $this->postBulk(
            recipientIds: ['subscriber-42'],
            channel: 'email',
            priority: 'marketing',
            body: 'History test',
            idempotencyKey: 'idem-history-1',
        );

        $response = $this->getJson('/api/subscribers/subscriber-42/notifications');

        $response->assertOk()
            ->assertJsonPath('data.0.status', 'delivered')
            ->assertJsonStructure([
                'data' => [
                    ['id', 'channel', 'body', 'status', 'created_at'],
                ],
            ]);
    }
}
