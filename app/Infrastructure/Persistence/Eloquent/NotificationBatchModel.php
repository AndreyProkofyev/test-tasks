<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $channel
 * @property string $priority
 * @property string $body
 * @property string $idempotency_key
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class NotificationBatchModel extends Model
{
    public $incrementing = false;

    protected $table = 'notification_batches';

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'channel',
        'priority',
        'body',
        'idempotency_key',
    ];

    public function notifications(): HasMany
    {
        return $this->hasMany(NotificationModel::class, 'batch_id');
    }
}
