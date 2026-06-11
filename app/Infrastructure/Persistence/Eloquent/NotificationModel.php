<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $batch_id
 * @property string $subscriber_id
 * @property string $channel
 * @property string $body
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $sent_at
 * @property Carbon|null $delivered_at
 * @property Carbon|null $dropped_at
 * @property-read NotificationBatchModel|null $batch
 */
final class NotificationModel extends Model
{
    public $incrementing = false;

    protected $table = 'notifications';

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'batch_id',
        'subscriber_id',
        'channel',
        'body',
        'status',
        'sent_at',
        'delivered_at',
        'dropped_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'sent_at' => 'datetime',
            'delivered_at' => 'datetime',
            'dropped_at' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(NotificationBatchModel::class, 'batch_id');
    }
}
