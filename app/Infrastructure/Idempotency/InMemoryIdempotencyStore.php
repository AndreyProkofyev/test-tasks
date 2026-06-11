<?php

declare(strict_types=1);

namespace App\Infrastructure\Idempotency;

use App\Domain\Notification\Port\IdempotencyStore;

final class InMemoryIdempotencyStore implements IdempotencyStore
{
    /** @var array<string, array{fingerprint: string, batch_id: string}> */
    private array $entries = [];

    public function remember(string $idempotencyKey, array $payloadFingerprint, string $batchId): void
    {
        $this->entries[$idempotencyKey] = [
            'fingerprint' => $this->fingerprint(payloadFingerprint: $payloadFingerprint),
            'batch_id' => $batchId,
        ];
    }

    public function find(string $idempotencyKey, array $payloadFingerprint): ?array
    {
        $entry = $this->entries[$idempotencyKey] ?? null;

        if ($entry === null) {
            return null;
        }

        if ($entry['fingerprint'] !== $this->fingerprint(payloadFingerprint: $payloadFingerprint)) {
            return null;
        }

        return ['batch_id' => $entry['batch_id']];
    }

    public function hasConflict(string $idempotencyKey, array $payloadFingerprint): bool
    {
        $entry = $this->entries[$idempotencyKey] ?? null;

        if ($entry === null) {
            return false;
        }

        return $entry['fingerprint'] !== $this->fingerprint(payloadFingerprint: $payloadFingerprint);
    }

    /**
     * @param  array<string, mixed>  $payloadFingerprint
     */
    private function fingerprint(array $payloadFingerprint): string
    {
        return IdempotencyFingerprint::hash(payload: $payloadFingerprint);
    }
}
