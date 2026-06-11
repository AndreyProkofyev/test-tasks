<?php

declare(strict_types=1);

namespace App\Infrastructure\Idempotency;

use App\Domain\Exception\IdempotencyStoreUnavailable;
use App\Domain\Notification\Port\IdempotencyStore;
use App\Domain\Notification\Port\NotificationRepository;
use App\Infrastructure\Logging\NotificationLogContext;
use Illuminate\Contracts\Redis\Factory as RedisFactory;
use Illuminate\Redis\Connections\Connection;
use Illuminate\Support\Facades\Log;
use Throwable;

final readonly class RedisIdempotencyStore implements IdempotencyStore
{
    public function __construct(
        private RedisFactory $redis,
        private NotificationRepository $notifications,
    ) {}

    public function remember(string $idempotencyKey, array $payloadFingerprint, string $batchId): void
    {
        $fingerprint = IdempotencyFingerprint::hash(payload: $payloadFingerprint);
        $payload = json_encode(
            value: ['fingerprint' => $fingerprint, 'batch_id' => $batchId],
            flags: JSON_THROW_ON_ERROR,
        );

        try {
            $stored = $this->connection()->command('set', [
                $this->redisKey(idempotencyKey: $idempotencyKey),
                $payload,
                ['nx', 'ex' => $this->ttlSeconds()],
            ]);

            if ($stored === false || $stored === null) {
                return;
            }
        } catch (Throwable $exception) {
            if ($this->pgFallbackEnabled()) {
                Log::warning('idempotency.redis.remember_failed', [
                    ...NotificationLogContext::defaults(),
                    'error' => $exception->getMessage(),
                ]);

                return;
            }

            throw new IdempotencyStoreUnavailable('Idempotency store unavailable', $exception->getCode(), previous: $exception);
        }
    }

    public function find(string $idempotencyKey, array $payloadFingerprint): ?array
    {
        $fingerprint = IdempotencyFingerprint::hash(payload: $payloadFingerprint);

        try {
            $raw = $this->connection()->get($this->redisKey(idempotencyKey: $idempotencyKey));

            if (is_string($raw) && $raw !== '') {
                /** @var array{fingerprint: string, batch_id: string} $decoded */
                $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);

                if ($decoded['fingerprint'] === $fingerprint) {
                    return ['batch_id' => $decoded['batch_id']];
                }

                return null;
            }
        } catch (Throwable $exception) {
            if (! $this->pgFallbackEnabled()) {
                throw new IdempotencyStoreUnavailable('Idempotency store unavailable', $exception->getCode(), previous: $exception);
            }

            Log::warning('idempotency.redis.find_failed', [
                ...NotificationLogContext::defaults(),
                'error' => $exception->getMessage(),
            ]);
        }

        return $this->findInPg(idempotencyKey: $idempotencyKey, fingerprint: $fingerprint);
    }

    public function hasConflict(string $idempotencyKey, array $payloadFingerprint): bool
    {
        $fingerprint = IdempotencyFingerprint::hash(payload: $payloadFingerprint);

        try {
            $raw = $this->connection()->get($this->redisKey(idempotencyKey: $idempotencyKey));

            if (is_string($raw) && $raw !== '') {
                /** @var array{fingerprint: string, batch_id: string} $decoded */
                $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);

                return $decoded['fingerprint'] !== $fingerprint;
            }
        } catch (Throwable $exception) {
            if (! $this->pgFallbackEnabled()) {
                throw new IdempotencyStoreUnavailable('Idempotency store unavailable', $exception->getCode(), previous: $exception);
            }

            Log::warning('idempotency.redis.conflict_check_failed', [
                ...NotificationLogContext::defaults(),
                'error' => $exception->getMessage(),
            ]);
        }

        $batch = $this->notifications->findBatchByIdempotencyKey(idempotencyKey: $idempotencyKey);

        if ($batch === null) {
            return false;
        }

        return $this->batchFingerprint(batch: $batch) !== $fingerprint;
    }

    /**
     * @return array{batch_id: string}|null
     */
    private function findInPg(string $idempotencyKey, string $fingerprint): ?array
    {
        $batch = $this->notifications->findBatchByIdempotencyKey(idempotencyKey: $idempotencyKey);

        if ($batch === null) {
            return null;
        }

        if ($this->batchFingerprint(batch: $batch) !== $fingerprint) {
            return null;
        }

        return ['batch_id' => $batch['batch_id']];
    }

    /**
     * @param  array{batch_id: string, channel: string, priority: string, body: string, recipient_ids: list<string>}  $batch
     */
    private function batchFingerprint(array $batch): string
    {
        return IdempotencyFingerprint::hash(payload: [
            'channel' => $batch['channel'],
            'priority' => $batch['priority'],
            'body' => $batch['body'],
            'recipient_ids' => $batch['recipient_ids'],
        ]);
    }

    private function connection(): Connection
    {
        return $this->redis->connection(
            name: (string) config('idempotency.redis_connection', 'default'),
        );
    }

    private function redisKey(string $idempotencyKey): string
    {
        return config('idempotency.redis_prefix', 'idempotency:').$idempotencyKey;
    }

    private function ttlSeconds(): int
    {
        return (int) config('idempotency.ttl_seconds', 86400);
    }

    private function pgFallbackEnabled(): bool
    {
        return (bool) config('idempotency.redis_fallback_pg', false);
    }
}
