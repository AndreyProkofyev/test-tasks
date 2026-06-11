<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use App\Domain\Notification\NotificationStatus;
use App\Infrastructure\Persistence\Eloquent\NotificationModel;
use Tests\Support\NotificationTestCase;

/** TZ scenario 1 — mass marketing send */
final class BulkSendMarketingNotificationTest extends NotificationTestCase
{
    public function test_marketing_bulk_enqueues_processes_and_calls_sms_gateway(): void
    {
        $response = $this->postBulk(
            recipientIds: ['sub-1', 'sub-2'],
            channel: 'sms',
            priority: 'marketing',
            body: 'Promo text',
            idempotencyKey: 'idem-marketing-1',
        );

        $response->assertAccepted()
            ->assertJsonStructure(['batch_id', 'notification_ids']);

        $notificationIds = $response->json('notification_ids');
        $this->assertCount(2, $notificationIds);

        foreach ($notificationIds as $notificationId) {
            $this->assertSame(
                NotificationStatus::Delivered->value,
                NotificationModel::query()->whereKey($notificationId)->value('status'),
            );
        }

        $this->assertCount(2, $this->recordingSmsGateway()->calls());
    }
}
