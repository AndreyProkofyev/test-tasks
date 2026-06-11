<?php

declare(strict_types=1);

namespace App\Infrastructure\Health;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis;
use Throwable;
use VladimirYuldashev\LaravelQueueRabbitMQ\Queue\RabbitMQQueue;

final readonly class DependencyReadinessChecker
{
    /**
     * @return array<string, array{status: string}>
     */
    public function checks(): array
    {
        return [
            'database' => $this->checkDatabase(),
            'redis' => $this->checkRedis(),
            'rabbitmq' => $this->checkRabbitMq(),
        ];
    }

    public function isReady(): bool
    {
        foreach ($this->checks() as $check) {
            if (! in_array($check['status'], ['ok', 'skipped'], true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array{status: string}
     */
    private function checkDatabase(): array
    {
        try {
            DB::connection()->selectOne('select 1 as ok');

            return ['status' => 'ok'];
        } catch (Throwable) {
            return ['status' => 'fail'];
        }
    }

    /**
     * @return array{status: string}
     */
    private function checkRedis(): array
    {
        try {
            $connectionName = (string) config('idempotency.redis_connection', 'default');
            Redis::connection($connectionName)->ping();

            return ['status' => 'ok'];
        } catch (Throwable) {
            return ['status' => 'fail'];
        }
    }

    /**
     * @return array{status: string}
     */
    private function checkRabbitMq(): array
    {
        if (config('queue.default') !== 'rabbitmq') {
            return ['status' => 'skipped'];
        }

        try {
            $queue = Queue::connection('rabbitmq');

            if ($queue instanceof RabbitMQQueue) {
                $queue->getChannel();
            }

            return ['status' => 'ok'];
        } catch (Throwable) {
            return ['status' => 'fail'];
        }
    }
}
