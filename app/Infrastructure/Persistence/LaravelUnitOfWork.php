<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Notification\Port\UnitOfWork;
use Illuminate\Support\Facades\DB;

final readonly class LaravelUnitOfWork implements UnitOfWork
{
    public function transaction(callable $callback): mixed
    {
        return DB::transaction(callback: $callback);
    }

    public function afterCommit(callable $callback): void
    {
        DB::afterCommit(callback: $callback);
    }
}
