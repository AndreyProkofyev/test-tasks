<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Application\Notification\NotificationFailedHandler;
use App\Application\Notification\SendNotificationHandler;
use App\Domain\Exception\InvalidStatusTransition;
use App\Domain\Exception\Port\ErrorReporter;
use App\Domain\Notification\Channel;
use App\Domain\Notification\Priority;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

final class SendNotificationJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    public int $timeout = 90;

    /** @var list<int> */
    public array $backoff = [5, 30, 120, 300];

    public function __construct(
        public readonly string $notificationId,
        public readonly Channel $channel,
        /**
         * Not named `priority` — laravel-queue-rabbitmq maps job::$priority to AMQP message priority (int).
         */
        public readonly Priority $notificationPriority,
        public readonly string $requestUuid,
    ) {
        if ($notificationPriority === Priority::Transactional) {
            $this->tries = 5;
            $this->backoff = [5, 30, 120, 300];
        } else {
            $this->tries = 3;
            $this->backoff = [30, 120, 300];
        }
    }

    public function handle(SendNotificationHandler $handler): void
    {
        try {
            $handler->handle(
                notificationId: $this->notificationId,
                channel: $this->channel,
                priority: $this->notificationPriority,
                requestUuid: $this->requestUuid,
            );
        } catch (InvalidStatusTransition $exception) {
            resolve(ErrorReporter::class)->report(throwable: $exception);
            $this->fail($exception);
        }
    }

    public function failed(?Throwable $exception): void
    {
        if ($exception instanceof InvalidStatusTransition) {
            resolve(ErrorReporter::class)->report(throwable: $exception);

            return;
        }

        resolve(NotificationFailedHandler::class)->handle(
            notificationId: $this->notificationId,
            requestUuid: $this->requestUuid,
        );
    }
}
