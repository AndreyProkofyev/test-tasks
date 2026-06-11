<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Idempotency store driver
    |--------------------------------------------------------------------------
    |
    | memory — tests / local without Redis
    | redis  — ADR 0003 production default
    |
    */

    'driver' => env('IDEMPOTENCY_DRIVER', 'redis'),

    'redis_connection' => env('IDEMPOTENCY_REDIS_CONNECTION', 'default'),

    'redis_prefix' => env('IDEMPOTENCY_REDIS_PREFIX', 'idempotency:'),

    'ttl_seconds' => (int) env('IDEMPOTENCY_TTL_SECONDS', 86400),

    'redis_fallback_pg' => filter_var(
        env('IDEMPOTENCY_REDIS_FALLBACK_PG', false),
        FILTER_VALIDATE_BOOL,
    ),

];
