<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Notification\Channel;
use App\Domain\Notification\NotificationStatus;
use App\Domain\Notification\NotificationStatusTransition;
use App\Domain\Notification\Port\NotificationRepository;
use App\Domain\Notification\Priority;
use App\Infrastructure\Persistence\Eloquent\NotificationBatchModel;
use App\Infrastructure\Persistence\Eloquent\NotificationModel;
use App\Infrastructure\Persistence\Eloquent\SubscriberModel;
use Illuminate\Support\Str;

final readonly class EloquentNotificationRepository implements NotificationRepository
{
    public function createBulk(
        string $idempotencyKey,
        Channel $channel,
        Priority $priority,
        string $body,
        array $subscriberIds,
    ): array {
        $batch = NotificationBatchModel::query()->create([
            'id' => (string) Str::uuid(),
            'channel' => $channel->value,
            'priority' => $priority->value,
            'body' => $body,
            'idempotency_key' => $idempotencyKey,
        ]);

        $notificationIds = [];

        foreach ($subscriberIds as $subscriberId) {
            $notification = NotificationModel::query()->create([
                'id' => (string) Str::uuid(),
                'batch_id' => $batch->id,
                'subscriber_id' => $subscriberId,
                'channel' => $channel->value,
                'body' => $body,
                'status' => NotificationStatus::Queued->value,
            ]);

            $notificationIds[] = $notification->id;
        }

        return [
            'batch_id' => $batch->id,
            'notification_ids' => $notificationIds,
        ];
    }

    public function findNotificationIdsByBatchId(string $batchId): array
    {
        return NotificationModel::query()
            ->where('batch_id', $batchId)
            ->orderBy('created_at')
            ->pluck('id')
            ->all();
    }

    public function findBySubscriberId(string $subscriberId): array
    {
        return NotificationModel::query()
            ->where('subscriber_id', $subscriberId)
            ->orderByDesc('created_at')
            ->get()
            ->map(static fn (NotificationModel $model): array => [
                'id' => $model->id,
                'channel' => $model->channel,
                'body' => $model->body,
                'status' => $model->status,
                'created_at' => $model->created_at?->toIso8601String(),
                'sent_at' => $model->sent_at?->toIso8601String(),
                'delivered_at' => $model->delivered_at?->toIso8601String(),
                'dropped_at' => $model->dropped_at?->toIso8601String(),
            ])
            ->all();
    }

    public function findStatus(string $notificationId): ?NotificationStatus
    {
        $status = NotificationModel::query()->whereKey($notificationId)->value('status');

        return $status === null ? null : NotificationStatus::from($status);
    }

    public function updateStatus(string $notificationId, NotificationStatus $status): void
    {
        $current = $this->findStatus(notificationId: $notificationId);

        if (! $current instanceof NotificationStatus) {
            return;
        }

        NotificationStatusTransition::assertCanTransition(
            from: $current,
            to: $status,
        );

        $timestamps = match ($status) {
            NotificationStatus::Sent => ['sent_at' => now()],
            NotificationStatus::Delivered => ['delivered_at' => now()],
            NotificationStatus::Dropped => ['dropped_at' => now()],
            default => [],
        };

        NotificationModel::query()->whereKey($notificationId)->update([
            'status' => $status->value,
            ...$timestamps,
        ]);
    }

    public function findChannelAddress(string $subscriberId, Channel $channel): ?string
    {
        return SubscriberModel::query()
            ->whereKey($subscriberId)
            ->where('channel', $channel->value)
            ->value('channel_address');
    }

    public function findForSend(string $notificationId): ?array
    {
        $model = NotificationModel::query()->whereKey($notificationId)->first();

        if ($model === null) {
            return null;
        }

        return [
            'subscriber_id' => $model->subscriber_id,
            'body' => $model->body,
            'channel' => Channel::from($model->channel),
        ];
    }

    public function findBatchByIdempotencyKey(string $idempotencyKey): ?array
    {
        $batch = NotificationBatchModel::query()
            ->where('idempotency_key', $idempotencyKey)
            ->first();

        if ($batch === null) {
            return null;
        }

        return [
            'batch_id' => $batch->id,
            'channel' => $batch->channel,
            'priority' => $batch->priority,
            'body' => $batch->body,
            'recipient_ids' => NotificationModel::query()
                ->where('batch_id', $batch->id)
                ->orderBy('created_at')
                ->pluck('subscriber_id')
                ->all(),
        ];
    }

    public function findBatchByNotificationId(string $notificationId): ?array
    {
        $batchId = NotificationModel::query()->whereKey($notificationId)->value('batch_id');

        if (! is_string($batchId) || $batchId === '') {
            return null;
        }

        $priority = NotificationBatchModel::query()->whereKey($batchId)->value('priority');

        if (! is_string($priority) || $priority === '') {
            return null;
        }

        return ['priority' => $priority];
    }
}
