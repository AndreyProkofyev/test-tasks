<?php

declare(strict_types=1);

namespace App\Domain\Notification\Port;

use App\Domain\Notification\Channel;
use App\Domain\Notification\Priority;

interface NotificationQueue
{
    public function dispatchSend(
        string $notificationId,
        Channel $channel,
        Priority $priority,
        string $requestUuid,
    ): void;

    public function dispatchDeliverySimulation(
        string $notificationId,
        Priority $priority,
        string $requestUuid,
    ): void;
}
