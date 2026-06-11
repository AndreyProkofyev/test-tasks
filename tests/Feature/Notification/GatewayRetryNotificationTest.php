<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use App\Application\Notification\SendNotificationHandler;
use App\Domain\Exception\TransientGatewayException;
use App\Domain\Notification\Channel;
use App\Domain\Notification\NotificationStatus;
use App\Domain\Notification\Priority;
use App\Infrastructure\Persistence\Eloquent\NotificationModel;
use Tests\Support\NotificationTestCase;

/** TZ scenario 4 — transient gateway failure then success */
final class GatewayRetryNotificationTest extends NotificationTestCase
{
    public function test_transient_gateway_failure_then_retry_marks_notification_sent(): void
    {
        $response = $this->postBulk(
            recipientIds: ['sub-retry'],
            idempotencyKey: 'idem-retry-1',
        );

        $response->assertAccepted();

        $notificationId = $response->json('notification_ids.0');
        $this->assertIsString($notificationId);

        NotificationModel::query()->whereKey($notificationId)->update([
            'status' => NotificationStatus::Queued->value,
            'sent_at' => null,
            'delivered_at' => null,
        ]);

        $this->recordingSmsGateway()->reset();
        $this->recordingSmsGateway()->failNextWith(new TransientGatewayException('gateway timeout'));

        $handler = $this->app->make(SendNotificationHandler::class);

        try {
            $handler->handle(
                notificationId: $notificationId,
                channel: Channel::Sms,
                priority: Priority::Marketing,
                requestUuid: 'retry-uuid',
            );
            $this->fail('Expected TransientGatewayException');
        } catch (TransientGatewayException) {
            // expected on first attempt
        }

        $this->assertSame(
            NotificationStatus::Queued->value,
            NotificationModel::query()->whereKey($notificationId)->value('status'),
        );

        $handler->handle(
            notificationId: $notificationId,
            channel: Channel::Sms,
            priority: Priority::Marketing,
            requestUuid: 'retry-uuid',
        );

        $status = NotificationModel::query()->whereKey($notificationId)->value('status');

        $this->assertContains(
            $status,
            [NotificationStatus::Sent->value, NotificationStatus::Delivered->value],
            'Retry should progress past queued (sync queue may also run delivery simulation)',
        );

        $this->assertCount(1, $this->recordingSmsGateway()->calls());
    }
}
