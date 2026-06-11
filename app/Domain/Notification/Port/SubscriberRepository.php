<?php

declare(strict_types=1);

namespace App\Domain\Notification\Port;

use App\Domain\Notification\Channel;

interface SubscriberRepository
{
    public function upsert(string $subscriberId, Channel $channel, string $channelAddress): void;

    public function exists(string $subscriberId): bool;
}
