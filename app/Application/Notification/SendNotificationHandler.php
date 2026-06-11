<?php

declare(strict_types=1);

namespace App\Application\Notification;

use App\Domain\Exception\PermanentGatewayException;
use App\Domain\Notification\Channel;
use App\Domain\Notification\NotificationStatus;
use App\Domain\Notification\Port\EmailGateway;
use App\Domain\Notification\Port\NotificationLogger;
use App\Domain\Notification\Port\NotificationQueue;
use App\Domain\Notification\Port\NotificationRepository;
use App\Domain\Notification\Port\SmsGateway;
use App\Domain\Notification\Priority;

final readonly class SendNotificationHandler
{
    public function __construct(
        private NotificationRepository $notifications,
        private SmsGateway $smsGateway,
        private EmailGateway $emailGateway,
        private NotificationQueue $notificationQueue,
        private NotificationLogger $logger,
    ) {}

    public function handle(
        string $notificationId,
        Channel $channel,
        Priority $priority,
        string $requestUuid,
    ): void {
        $status = $this->notifications->findStatus(notificationId: $notificationId);

        if ($status !== NotificationStatus::Queued) {
            return;
        }

        $notification = $this->notifications->findForSend(notificationId: $notificationId);

        if ($notification === null) {
            return;
        }

        $channelAddress = $this->notifications->findChannelAddress(
            subscriberId: $notification['subscriber_id'],
            channel: $channel,
        );

        if ($channelAddress === null) {
            $this->logger->withContext(context: [
                'request_uuid' => $requestUuid,
                'subscriber_id' => $notification['subscriber_id'],
                'notification_id' => $notificationId,
                'channel' => $channel->value,
                'priority' => $priority->value,
            ]);
            $this->notifications->updateStatus(
                notificationId: $notificationId,
                status: NotificationStatus::Dropped,
            );
            $this->logger->info(message: 'notification.dropped', context: [
                'reason' => 'missing_channel_address',
            ]);

            return;
        }

        $this->logger->withContext(context: [
            'request_uuid' => $requestUuid,
            'subscriber_id' => $notification['subscriber_id'],
            'notification_id' => $notificationId,
            'channel' => $channel->value,
            'priority' => $priority->value,
        ]);

        try {
            match ($channel) {
                Channel::Sms => $this->smsGateway->send(
                    notificationId: $notificationId,
                    channelAddress: $channelAddress,
                    body: $notification['body'],
                ),
                Channel::Email => $this->emailGateway->send(
                    notificationId: $notificationId,
                    channelAddress: $channelAddress,
                    body: $notification['body'],
                ),
            };
        } catch (PermanentGatewayException) {
            $this->notifications->updateStatus(
                notificationId: $notificationId,
                status: NotificationStatus::Dropped,
            );
            $this->logger->info(message: 'notification.dropped', context: [
                'reason' => 'permanent_gateway_failure',
            ]);

            return;
        }

        $this->notifications->updateStatus(
            notificationId: $notificationId,
            status: NotificationStatus::Sent,
        );
        $this->logger->info(message: 'notification.sent');

        $this->notificationQueue->dispatchDeliverySimulation(
            notificationId: $notificationId,
            priority: $priority,
            requestUuid: $requestUuid,
        );
    }
}
