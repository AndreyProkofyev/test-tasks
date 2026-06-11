<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use App\Jobs\SendNotificationJob;
use Illuminate\Support\Facades\Queue;
use Tests\Support\NotificationTestCase;

/** TZ scenario 2 — transactional lane separate from marketing */
final class TransactionalPriorityBypassNotificationTest extends NotificationTestCase
{
    public function test_transactional_bulk_dispatches_to_transactional_queue(): void
    {
        Queue::fake();

        $this->postBulk(
            recipientIds: ['sub-m1'],
            priority: 'marketing',
            idempotencyKey: 'idem-priority-mkt',
        );

        Queue::assertPushedOn('notifications.marketing', SendNotificationJob::class);

        $this->postBulk(
            recipientIds: ['sub-t1'],
            priority: 'transactional',
            idempotencyKey: 'idem-priority-tx',
        );

        Queue::assertPushedOn('notifications.transactional', SendNotificationJob::class);
    }
}
