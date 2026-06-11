<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Domain\Exception\IdempotencyStoreUnavailable;
use App\Domain\Notification\Port\IdempotencyStore;

final readonly class UnavailableIdempotencyStore implements IdempotencyStore
{
    public function remember(string $idempotencyKey, array $payloadFingerprint, string $batchId): void
    {
        throw new IdempotencyStoreUnavailable('Idempotency store unavailable');
    }

    public function find(string $idempotencyKey, array $payloadFingerprint): ?array
    {
        throw new IdempotencyStoreUnavailable('Idempotency store unavailable');
    }

    public function hasConflict(string $idempotencyKey, array $payloadFingerprint): bool
    {
        throw new IdempotencyStoreUnavailable('Idempotency store unavailable');
    }
}
