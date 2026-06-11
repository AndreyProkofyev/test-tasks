<?php

declare(strict_types=1);

namespace App\Application\Notification\Dto;

use App\Domain\Notification\Channel;
use App\Domain\Notification\Priority;

final readonly class BulkSendCommand
{
    /**
     * @param  list<string>  $recipientIds
     */
    public function __construct(
        public string $idempotencyKey,
        public string $requestUuid,
        public Channel $channel,
        public Priority $priority,
        public string $body,
        public array $recipientIds,
    ) {}

    /** @return array<string, mixed> */
    public function fingerprint(): array
    {
        return [
            'channel' => $this->channel->value,
            'priority' => $this->priority->value,
            'body' => $this->body,
            'recipient_ids' => $this->recipientIds,
        ];
    }
}
