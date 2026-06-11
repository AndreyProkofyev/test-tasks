<?php

declare(strict_types=1);

namespace Tests\Unit\Infrastructure;

use App\Infrastructure\Idempotency\IdempotencyFingerprint;
use PHPUnit\Framework\TestCase;

final class IdempotencyFingerprintTest extends TestCase
{
    public function test_same_payload_produces_stable_hash(): void
    {
        $payload = [
            'channel' => 'sms',
            'priority' => 'marketing',
            'body' => 'Hello',
            'recipient_ids' => ['a', 'b'],
        ];

        $this->assertSame(
            IdempotencyFingerprint::hash(payload: $payload),
            IdempotencyFingerprint::hash(payload: $payload),
        );
    }

    public function test_different_payload_produces_different_hash(): void
    {
        $first = IdempotencyFingerprint::hash(payload: [
            'channel' => 'sms',
            'priority' => 'marketing',
            'body' => 'Hello',
            'recipient_ids' => ['a'],
        ]);

        $second = IdempotencyFingerprint::hash(payload: [
            'channel' => 'sms',
            'priority' => 'marketing',
            'body' => 'Hello',
            'recipient_ids' => ['b'],
        ]);

        $this->assertNotSame($first, $second);
    }
}
