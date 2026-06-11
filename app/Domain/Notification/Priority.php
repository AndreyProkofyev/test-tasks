<?php

declare(strict_types=1);

namespace App\Domain\Notification;

enum Priority: string
{
    case Transactional = 'transactional';
    case Marketing = 'marketing';

    public function queueName(): string
    {
        return match ($this) {
            self::Transactional => 'notifications.transactional',
            self::Marketing => 'notifications.marketing',
        };
    }
}
