<?php

declare(strict_types=1);

namespace App\Infrastructure\Logging;

use Illuminate\Support\Facades\Log;

final class NotificationLogContext
{
    /**
     * @return array{request_uuid: string|null, subscriber_id: string|null, notification_id: string|null, channel: string|null, priority: string|null}
     */
    public static function defaults(
        ?string $requestUuid = null,
        ?string $subscriberId = null,
        ?string $notificationId = null,
        ?string $channel = null,
        ?string $priority = null,
    ): array {
        $shared = Log::sharedContext();

        return [
            'request_uuid' => $requestUuid ?? ($shared['request_uuid'] ?? null),
            'subscriber_id' => $subscriberId ?? ($shared['subscriber_id'] ?? null),
            'notification_id' => $notificationId ?? ($shared['notification_id'] ?? null),
            'channel' => $channel ?? ($shared['channel'] ?? null),
            'priority' => $priority ?? ($shared['priority'] ?? null),
        ];
    }
}
