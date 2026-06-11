<?php

declare(strict_types=1);

namespace App\Infrastructure\Observability;

use App\Domain\Exception\Port\ErrorReporter;
use Sentry\State\HubInterface;
use Throwable;

final readonly class SentryErrorReporter implements ErrorReporter
{
    public function __construct(
        private HubInterface $sentry,
    ) {}

    public function report(Throwable $throwable): void
    {
        $this->sentry->captureException(exception: $throwable);
    }
}
