<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use App\Domain\Exception\InvalidStatusTransition;
use App\Domain\Notification\Channel;
use App\Domain\Notification\NotificationStatus;
use App\Domain\Notification\Priority;
use App\Infrastructure\Persistence\Eloquent\NotificationModel;
use App\Jobs\SendNotificationJob;
use Tests\Support\NotificationTestCase;

/** ADR 0008 — InvalidStatusTransition: fail + report, no dropped */
final class InvalidStatusTransitionNotificationTest extends NotificationTestCase
{
    public function test_failed_on_invalid_status_transition_does_not_mark_dropped(): void
    {
        $response = $this->postBulk(
            recipientIds: ['sub-ist'],
            idempotencyKey: 'idem-ist-1',
        );

        $response->assertAccepted();

        $notificationId = $response->json('notification_ids.0');
        $this->assertIsString($notificationId);

        NotificationModel::query()->whereKey($notificationId)->update([
            'status' => NotificationStatus::Queued->value,
            'sent_at' => null,
            'delivered_at' => null,
            'dropped_at' => null,
        ]);

        $job = new SendNotificationJob(
            notificationId: $notificationId,
            channel: Channel::Sms,
            notificationPriority: Priority::Marketing,
            requestUuid: 'ist-uuid',
        );

        $job->failed(new InvalidStatusTransition('Cannot transition notification from delivered to sent'));

        $this->assertSame(
            NotificationStatus::Queued->value,
            NotificationModel::query()->whereKey($notificationId)->value('status'),
        );
    }
}
