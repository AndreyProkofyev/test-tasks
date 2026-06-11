<?php

declare(strict_types=1);

namespace Tests\Unit\Jobs;

use App\Domain\Notification\Channel;
use App\Domain\Notification\Priority;
use App\Jobs\SendNotificationJob;
use PHPUnit\Framework\TestCase;

final class SendNotificationJobTest extends TestCase
{
    public function test_transactional_job_retry_policy_matches_adr_0003(): void
    {
        $job = new SendNotificationJob(
            notificationId: 'ntf-1',
            channel: Channel::Sms,
            notificationPriority: Priority::Transactional,
            requestUuid: 'uuid-1',
        );

        $this->assertSame(5, $job->tries);
        $this->assertSame(90, $job->timeout);
        $this->assertSame([5, 30, 120, 300], $job->backoff);
    }

    public function test_marketing_job_retry_policy_matches_adr_0003(): void
    {
        $job = new SendNotificationJob(
            notificationId: 'ntf-2',
            channel: Channel::Sms,
            notificationPriority: Priority::Marketing,
            requestUuid: 'uuid-2',
        );

        $this->assertSame(3, $job->tries);
        $this->assertSame(90, $job->timeout);
        $this->assertSame([30, 120, 300], $job->backoff);
    }
}
