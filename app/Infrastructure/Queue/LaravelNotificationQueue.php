<?php

declare(strict_types=1);

namespace App\Infrastructure\Queue;

use App\Domain\Notification\Channel;
use App\Domain\Notification\Port\NotificationQueue;
use App\Domain\Notification\Priority;
use App\Jobs\SendNotificationJob;
use App\Jobs\SimulateDeliveryJob;
use Illuminate\Support\Facades\Bus;

final readonly class LaravelNotificationQueue implements NotificationQueue
{
    public function dispatchSend(
        string $notificationId,
        Channel $channel,
        Priority $priority,
        string $requestUuid,
    ): void {
        Bus::dispatch((new SendNotificationJob(
            notificationId: $notificationId,
            channel: $channel,
            notificationPriority: $priority,
            requestUuid: $requestUuid,
        ))->onQueue(queue: $priority->queueName()));
    }

    public function dispatchDeliverySimulation(
        string $notificationId,
        Priority $priority,
        string $requestUuid,
    ): void {
        Bus::dispatch((new SimulateDeliveryJob(
            notificationId: $notificationId,
            requestUuid: $requestUuid,
        ))->onQueue(queue: $priority->queueName()));
    }
}
