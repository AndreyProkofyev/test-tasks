<?php

declare(strict_types=1);

namespace App\Domain\Notification\Port;

interface NotificationLogger
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function withContext(array $context): void;

    /**
     * @param  array<string, mixed>  $context
     */
    public function info(string $message, array $context = []): void;

    /**
     * @param  array<string, mixed>  $context
     */
    public function warning(string $message, array $context = []): void;
}
