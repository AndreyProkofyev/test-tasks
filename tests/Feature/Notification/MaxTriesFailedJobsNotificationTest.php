<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use App\Domain\Exception\TransientGatewayException;
use App\Domain\Notification\NotificationStatus;
use App\Infrastructure\Persistence\Eloquent\NotificationModel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\Support\NotificationTestCase;

/** R3 — max job tries → dropped + failed_jobs row */
final class MaxTriesFailedJobsNotificationTest extends NotificationTestCase
{
    public function test_max_tries_marks_dropped_and_records_failed_job(): void
    {
        config(['queue.default' => 'database']);

        $this->recordingSmsGateway()->failOnAttempt(attempt: 1, exception: new TransientGatewayException('timeout'));
        $this->recordingSmsGateway()->failOnAttempt(attempt: 2, exception: new TransientGatewayException('timeout'));
        $this->recordingSmsGateway()->failOnAttempt(attempt: 3, exception: new TransientGatewayException('timeout'));

        $response = $this->postBulk(
            recipientIds: ['sub-max-tries'],
            priority: 'marketing',
            idempotencyKey: 'idem-max-tries-1',
        );

        $response->assertAccepted();

        $notificationId = $response->json('notification_ids.0');
        $this->assertIsString($notificationId);

        $marketingBackoffSeconds = [30, 120];

        foreach ($marketingBackoffSeconds as $seconds) {
            Artisan::call('queue:work', [
                'connection' => 'database',
                '--queue' => 'notifications.marketing',
                '--once' => true,
                '--tries' => 3,
            ]);

            $this->travel($seconds)->seconds();
        }

        Artisan::call('queue:work', [
            'connection' => 'database',
            '--queue' => 'notifications.marketing',
            '--once' => true,
            '--tries' => 3,
        ]);

        $this->assertSame(
            NotificationStatus::Dropped->value,
            NotificationModel::query()->whereKey($notificationId)->value('status'),
        );

        $this->assertSame(1, DB::table('failed_jobs')->count());
    }
}
