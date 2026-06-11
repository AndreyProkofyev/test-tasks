<?php

declare(strict_types=1);

namespace Tests\Unit\Domain;

use App\Domain\Notification\NotificationStatus;
use App\Domain\Notification\NotificationStatusTransition;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class NotificationStatusTransitionTest extends TestCase
{
    #[DataProvider('allowedTransitionsProvider')]
    public function test_allows_valid_transitions(
        NotificationStatus $from,
        NotificationStatus $to,
    ): void {
        $this->assertTrue(NotificationStatusTransition::canTransition(from: $from, to: $to));
    }

    #[DataProvider('forbiddenTransitionsProvider')]
    public function test_rejects_invalid_transitions(
        NotificationStatus $from,
        NotificationStatus $to,
    ): void {
        $this->assertFalse(NotificationStatusTransition::canTransition(from: $from, to: $to));
    }

    public static function allowedTransitionsProvider(): array
    {
        return [
            'queued to sent' => [NotificationStatus::Queued, NotificationStatus::Sent],
            'queued to dropped' => [NotificationStatus::Queued, NotificationStatus::Dropped],
            'sent to delivered' => [NotificationStatus::Sent, NotificationStatus::Delivered],
            'sent to dropped' => [NotificationStatus::Sent, NotificationStatus::Dropped],
        ];
    }

    public static function forbiddenTransitionsProvider(): array
    {
        return [
            'delivered is terminal' => [NotificationStatus::Delivered, NotificationStatus::Sent],
            'dropped is terminal' => [NotificationStatus::Dropped, NotificationStatus::Queued],
            'skip sent' => [NotificationStatus::Queued, NotificationStatus::Delivered],
        ];
    }
}
