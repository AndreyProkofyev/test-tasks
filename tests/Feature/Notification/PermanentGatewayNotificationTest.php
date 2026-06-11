<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use App\Domain\Exception\PermanentGatewayException;
use App\Domain\Notification\NotificationStatus;
use App\Infrastructure\Persistence\Eloquent\NotificationModel;
use Tests\Support\NotificationTestCase;

/** R2 — permanent gateway failure marks dropped without retry exhaustion */
final class PermanentGatewayNotificationTest extends NotificationTestCase
{
    public function test_permanent_gateway_failure_marks_notification_dropped(): void
    {
        $this->recordingSmsGateway()->failNextWith(new PermanentGatewayException('invalid address'));

        $response = $this->postBulk(
            recipientIds: ['sub-permanent'],
            idempotencyKey: 'idem-permanent-1',
        );

        $response->assertAccepted();

        $notificationId = $response->json('notification_ids.0');
        $this->assertIsString($notificationId);

        $this->assertSame(
            NotificationStatus::Dropped->value,
            NotificationModel::query()->whereKey($notificationId)->value('status'),
        );
    }
}
