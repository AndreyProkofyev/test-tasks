<?php

declare(strict_types=1);

namespace App\Application\Notification\Dto;

final readonly class BulkSendResult
{
    /**
     * @param  list<string>  $notificationIds
     */
    public function __construct(
        public string $batchId,
        public array $notificationIds,
        public bool $replayed,
    ) {}
}
