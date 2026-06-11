<?php

declare(strict_types=1);

namespace App\Domain\Notification\Port;

interface EmailGateway
{
    public function send(string $notificationId, string $channelAddress, string $body): void;
}
