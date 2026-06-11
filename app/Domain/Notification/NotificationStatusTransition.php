<?php

declare(strict_types=1);

namespace App\Domain\Notification;

use App\Domain\Exception\InvalidStatusTransition;

final class NotificationStatusTransition
{
    /** @var array<string, list<NotificationStatus>> */
    private const array ALLOWED = [
        'queued' => [NotificationStatus::Sent, NotificationStatus::Dropped],
        'sent' => [NotificationStatus::Delivered, NotificationStatus::Dropped],
    ];

    public static function canTransition(NotificationStatus $from, NotificationStatus $to): bool
    {
        $allowed = self::ALLOWED[$from->value] ?? [];

        return in_array($to, $allowed, true);
    }

    public static function assertCanTransition(NotificationStatus $from, NotificationStatus $to): void
    {
        if (! self::canTransition(from: $from, to: $to)) {
            throw new InvalidStatusTransition(
                message: sprintf('Cannot transition notification from %s to %s', $from->value, $to->value),
            );
        }
    }
}
