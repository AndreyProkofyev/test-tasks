<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Application\Notification\SimulateDeliveryHandler;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

final class SimulateDeliveryJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $notificationId,
        public readonly string $requestUuid,
    ) {}

    public function handle(SimulateDeliveryHandler $handler): void
    {
        $handler->handle(
            notificationId: $this->notificationId,
            requestUuid: $this->requestUuid,
        );
    }
}
