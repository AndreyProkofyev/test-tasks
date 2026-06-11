<?php

declare(strict_types=1);

namespace App\Domain\Notification\Port;

use App\Domain\Notification\Channel;
use App\Domain\Notification\NotificationStatus;
use App\Domain\Notification\Priority;

interface NotificationRepository
{
    /**
     * @param  list<string>  $subscriberIds
     * @return array{batch_id: string, notification_ids: list<string>}
     */
    public function createBulk(
        string $idempotencyKey,
        Channel $channel,
        Priority $priority,
        string $body,
        array $subscriberIds,
    ): array;

    public function findNotificationIdsByBatchId(string $batchId): array;

    public function findBySubscriberId(string $subscriberId): array;

    public function findStatus(string $notificationId): ?NotificationStatus;

    public function updateStatus(string $notificationId, NotificationStatus $status): void;

    public function findChannelAddress(string $subscriberId, Channel $channel): ?string;

    /**
     * @return array{subscriber_id: string, body: string, channel: Channel}|null
     */
    public function findForSend(string $notificationId): ?array;

    /**
     * @return array{batch_id: string, channel: string, priority: string, body: string, recipient_ids: list<string>}|null
     */
    public function findBatchByIdempotencyKey(string $idempotencyKey): ?array;

    /**
     * @return array{priority: string}|null
     */
    public function findBatchByNotificationId(string $notificationId): ?array;
}
