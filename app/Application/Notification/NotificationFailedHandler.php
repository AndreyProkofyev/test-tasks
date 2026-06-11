<?php

declare(strict_types=1);

namespace App\Application\Notification;

use App\Domain\Notification\NotificationStatus;
use App\Domain\Notification\Port\NotificationLogger;
use App\Domain\Notification\Port\NotificationRepository;

final readonly class NotificationFailedHandler
{
    public function __construct(
        private NotificationRepository $notifications,
        private NotificationLogger $logger,
    ) {}

    public function handle(string $notificationId, string $requestUuid): void
    {
        $status = $this->notifications->findStatus(notificationId: $notificationId);

        if ($status !== NotificationStatus::Queued) {
            return;
        }

        $notification = $this->notifications->findForSend(notificationId: $notificationId);
        $batch = $this->notifications->findBatchByNotificationId(notificationId: $notificationId);

        $this->logger->withContext(context: [
            'request_uuid' => $requestUuid,
            'subscriber_id' => $notification['subscriber_id'] ?? null,
            'notification_id' => $notificationId,
            'channel' => $notification !== null ? $notification['channel']->value : null,
            'priority' => $batch['priority'] ?? null,
        ]);

        $this->notifications->updateStatus(
            notificationId: $notificationId,
            status: NotificationStatus::Dropped,
        );

        $this->logger->info(message: 'notification.dropped', context: [
            'reason' => 'max_tries_exhausted',
        ]);
    }
}
