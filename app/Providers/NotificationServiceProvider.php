<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Exception\Port\ErrorReporter;
use App\Domain\Notification\Port\EmailGateway;
use App\Domain\Notification\Port\IdempotencyStore;
use App\Domain\Notification\Port\NotificationLogger;
use App\Domain\Notification\Port\NotificationQueue;
use App\Domain\Notification\Port\NotificationRepository;
use App\Domain\Notification\Port\SmsGateway;
use App\Domain\Notification\Port\SubscriberRepository;
use App\Domain\Notification\Port\UnitOfWork;
use App\Infrastructure\Gateway\RecordingEmailGateway;
use App\Infrastructure\Gateway\RecordingSmsGateway;
use App\Infrastructure\Idempotency\InMemoryIdempotencyStore;
use App\Infrastructure\Idempotency\RedisIdempotencyStore;
use App\Infrastructure\Logging\LaravelNotificationLogger;
use App\Infrastructure\Observability\NoopErrorReporter;
use App\Infrastructure\Observability\SentryErrorReporter;
use App\Infrastructure\Persistence\EloquentNotificationRepository;
use App\Infrastructure\Persistence\EloquentSubscriberRepository;
use App\Infrastructure\Persistence\LaravelUnitOfWork;
use App\Infrastructure\Queue\LaravelNotificationQueue;
use Illuminate\Support\ServiceProvider;

final class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(RecordingSmsGateway::class);
        $this->app->singleton(RecordingEmailGateway::class);
        $this->app->singleton(InMemoryIdempotencyStore::class);

        $this->app->bind(SmsGateway::class, RecordingSmsGateway::class);
        $this->app->bind(EmailGateway::class, RecordingEmailGateway::class);
        $this->app->bind(NotificationQueue::class, LaravelNotificationQueue::class);
        $this->app->bind(UnitOfWork::class, LaravelUnitOfWork::class);
        $this->app->bind(NotificationLogger::class, LaravelNotificationLogger::class);

        $this->app->bind(IdempotencyStore::class, function ($app): IdempotencyStore {
            return match ((string) config('idempotency.driver', 'redis')) {
                'memory' => $app->make(InMemoryIdempotencyStore::class),
                default => $app->make(RedisIdempotencyStore::class),
            };
        });

        $this->app->bind(NotificationRepository::class, EloquentNotificationRepository::class);
        $this->app->bind(SubscriberRepository::class, EloquentSubscriberRepository::class);

        $this->app->bind(ErrorReporter::class, function ($app): ErrorReporter {
            $dsn = (string) config('sentry.dsn', '');

            if ($dsn === '') {
                return $app->make(NoopErrorReporter::class);
            }

            return $app->make(SentryErrorReporter::class);
        });
    }
}
