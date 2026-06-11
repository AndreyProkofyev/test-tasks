<?php

declare(strict_types=1);

namespace App\Domain\Notification\Port;

interface UnitOfWork
{
    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public function transaction(callable $callback): mixed;

    public function afterCommit(callable $callback): void;
}
