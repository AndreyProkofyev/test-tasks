<?php

declare(strict_types=1);

namespace App\Infrastructure\Observability;

use App\Domain\Exception\Port\ErrorReporter;
use Throwable;

final readonly class NoopErrorReporter implements ErrorReporter
{
    public function report(Throwable $throwable): void
    {
        // no-op when Sentry DSN is empty
    }
}
