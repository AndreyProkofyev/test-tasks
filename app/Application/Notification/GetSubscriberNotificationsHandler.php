<?php

declare(strict_types=1);

namespace App\Application\Notification;

use App\Domain\Exception\SubscriberNotFound;
use App\Domain\Notification\Port\NotificationRepository;
use App\Domain\Notification\Port\SubscriberRepository;

final readonly class GetSubscriberNotificationsHandler
{
    public function __construct(
        private SubscriberRepository $subscribers,
        private NotificationRepository $notifications,
    ) {}

    public function handle(string $subscriberId): array
    {
        if (! $this->subscribers->exists(subscriberId: $subscriberId)) {
            throw new SubscriberNotFound(sprintf('Subscriber %s not found', $subscriberId));
        }

        return $this->notifications->findBySubscriberId(subscriberId: $subscriberId);
    }
}
