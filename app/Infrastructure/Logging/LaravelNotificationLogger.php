<?php

declare(strict_types=1);

namespace App\Infrastructure\Logging;

use App\Domain\Notification\Port\NotificationLogger;
use Illuminate\Support\Facades\Log;

final readonly class LaravelNotificationLogger implements NotificationLogger
{
    public function withContext(array $context): void
    {
        Log::withContext(context: $context);
    }

    public function info(string $message, array $context = []): void
    {
        Log::info(message: $message, context: $context);
    }

    public function warning(string $message, array $context = []): void
    {
        Log::warning(message: $message, context: $context);
    }
}
