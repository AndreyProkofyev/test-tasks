<?php

declare(strict_types=1);

namespace App\Infrastructure\Idempotency;

final readonly class IdempotencyFingerprint
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public static function hash(array $payload): string
    {
        return hash('sha256', json_encode($payload, JSON_THROW_ON_ERROR));
    }
}
