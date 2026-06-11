<?php

declare(strict_types=1);

namespace App\Infrastructure\Gateway;

use App\Domain\Exception\GatewayException;
use App\Domain\Notification\Port\NotificationLogger;
use App\Domain\Notification\Port\SmsGateway;

final class RecordingSmsGateway implements SmsGateway
{
    /** @var list<array{notification_id: string, channel_address: string, body: string}> */
    private array $calls = [];

    private ?GatewayException $nextException = null;

    private int $attempt = 0;

    /** @var array<int, GatewayException> */
    private array $failuresByAttempt = [];

    public function __construct(
        private readonly NotificationLogger $logger,
    ) {}

    public function send(string $notificationId, string $channelAddress, string $body): void
    {
        $this->attempt++;

        if (isset($this->failuresByAttempt[$this->attempt])) {
            throw $this->failuresByAttempt[$this->attempt];
        }

        if ($this->nextException instanceof GatewayException) {
            $exception = $this->nextException;
            $this->nextException = null;

            throw $exception;
        }

        $this->calls[] = [
            'notification_id' => $notificationId,
            'channel_address' => $channelAddress,
            'body' => $body,
        ];

        $this->logger->info(message: 'gateway.mock.sent', context: [
            'notification_id' => $notificationId,
            'gateway_status' => 'ok',
        ]);
    }

    public function failNextWith(GatewayException $exception): void
    {
        $this->nextException = $exception;
    }

    public function failOnAttempt(int $attempt, GatewayException $exception): void
    {
        $this->failuresByAttempt[$attempt] = $exception;
    }

    /** @return list<array{notification_id: string, channel_address: string, body: string}> */
    public function calls(): array
    {
        return $this->calls;
    }

    public function reset(): void
    {
        $this->calls = [];
        $this->nextException = null;
        $this->attempt = 0;
        $this->failuresByAttempt = [];
    }
}
