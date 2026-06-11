<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Notification\Channel;
use App\Domain\Notification\Port\SubscriberRepository;
use App\Infrastructure\Persistence\Eloquent\SubscriberModel;

final readonly class EloquentSubscriberRepository implements SubscriberRepository
{
    public function upsert(string $subscriberId, Channel $channel, string $channelAddress): void
    {
        SubscriberModel::query()->updateOrCreate(
            attributes: ['id' => $subscriberId],
            values: [
                'channel' => $channel->value,
                'channel_address' => $channelAddress,
            ],
        );
    }

    public function exists(string $subscriberId): bool
    {
        return SubscriberModel::query()->whereKey($subscriberId)->exists();
    }
}
