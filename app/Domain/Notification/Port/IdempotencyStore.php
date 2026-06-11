<?php

declare(strict_types=1);

namespace App\Domain\Notification\Port;

interface IdempotencyStore
{
    /**
     * @param  array<string, mixed>  $payloadFingerprint
     */
    public function remember(string $idempotencyKey, array $payloadFingerprint, string $batchId): void;

    /**
     * @param  array<string, mixed>  $payloadFingerprint
     * @return array{batch_id: string}|null
     */
    public function find(string $idempotencyKey, array $payloadFingerprint): ?array;

    /**
     * @param  array<string, mixed>  $payloadFingerprint
     */
    public function hasConflict(string $idempotencyKey, array $payloadFingerprint): bool;
}
