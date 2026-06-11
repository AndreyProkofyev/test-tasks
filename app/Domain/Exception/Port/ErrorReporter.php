<?php

declare(strict_types=1);

namespace App\Domain\Exception\Port;

use Throwable;

interface ErrorReporter
{
    public function report(Throwable $throwable): void;
}
