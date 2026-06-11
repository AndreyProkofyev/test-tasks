<?php

declare(strict_types=1);

namespace App\Application\Notification;

use App\Application\Notification\Dto\BulkSendCommand;
use App\Application\Notification\Dto\BulkSendResult;
use App\Domain\Exception\IdempotencyConflict;
use App\Domain\Notification\Port\IdempotencyStore;
use App\Domain\Notification\Port\NotificationLogger;
use App\Domain\Notification\Port\NotificationQueue;
use App\Domain\Notification\Port\NotificationRepository;
use App\Domain\Notification\Port\SubscriberRepository;
use App\Domain\Notification\Port\UnitOfWork;

final readonly class BulkSendHandler
{
    public function __construct(
        private IdempotencyStore $idempotencyStore,
        private NotificationRepository $notifications,
        private SubscriberRepository $subscribers,
        private UnitOfWork $unitOfWork,
        private NotificationQueue $notificationQueue,
        private NotificationLogger $logger,
    ) {}

    public function handle(BulkSendCommand $command): BulkSendResult
    {
        $fingerprint = $command->fingerprint();

        if ($this->idempotencyStore->hasConflict(
            idempotencyKey: $command->idempotencyKey,
            payloadFingerprint: $fingerprint,
        )) {
            throw new IdempotencyConflict('Idempotency key conflict');
        }

        $existing = $this->idempotencyStore->find(
            idempotencyKey: $command->idempotencyKey,
            payloadFingerprint: $fingerprint,
        );

        if ($existing !== null) {
            $this->logger->withContext(context: [
                'request_uuid' => $command->requestUuid,
                'subscriber_id' => null,
                'notification_id' => null,
                'channel' => $command->channel->value,
                'priority' => $command->priority->value,
            ]);
            $this->logger->info(message: 'notification.bulk.replayed', context: [
                'batch_id' => $existing['batch_id'],
            ]);

            return new BulkSendResult(
                batchId: $existing['batch_id'],
                notificationIds: $this->notifications->findNotificationIdsByBatchId(batchId: $existing['batch_id']),
                replayed: true,
            );
        }

        $created = $this->unitOfWork->transaction(callback: function () use ($command): array {
            foreach ($command->recipientIds as $recipientId) {
                $this->subscribers->upsert(
                    subscriberId: $recipientId,
                    channel: $command->channel,
                    channelAddress: $recipientId,
                );
            }

            return $this->notifications->createBulk(
                idempotencyKey: $command->idempotencyKey,
                channel: $command->channel,
                priority: $command->priority,
                body: $command->body,
                subscriberIds: $command->recipientIds,
            );
        });

        $this->unitOfWork->afterCommit(callback: function () use ($command, $fingerprint, $created): void {
            $this->idempotencyStore->remember(
                idempotencyKey: $command->idempotencyKey,
                payloadFingerprint: $fingerprint,
                batchId: $created['batch_id'],
            );

            foreach ($created['notification_ids'] as $notificationId) {
                $this->notificationQueue->dispatchSend(
                    notificationId: $notificationId,
                    channel: $command->channel,
                    priority: $command->priority,
                    requestUuid: $command->requestUuid,
                );
            }
        });

        $this->logger->withContext(context: [
            'request_uuid' => $command->requestUuid,
            'subscriber_id' => null,
            'notification_id' => null,
            'channel' => $command->channel->value,
            'priority' => $command->priority->value,
        ]);
        $this->logger->info(message: 'notification.bulk.accepted', context: [
            'batch_id' => $created['batch_id'],
            'recipient_count' => count($command->recipientIds),
        ]);

        return new BulkSendResult(
            batchId: $created['batch_id'],
            notificationIds: $created['notification_ids'],
            replayed: false,
        );
    }
}
