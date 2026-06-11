<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $channel
 * @property string $channel_address
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class SubscriberModel extends Model
{
    public $incrementing = false;

    protected $table = 'subscribers';

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'channel',
        'channel_address',
    ];
}
