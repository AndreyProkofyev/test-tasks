<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final readonly class RequestUuidMiddleware
{
    public const string HEADER = 'X-Request-Uuid';

    public const string ATTRIBUTE = 'request_uuid';

    public function handle(Request $request, Closure $next): Response
    {
        $requestUuid = $request->header(self::HEADER);

        if (! is_string($requestUuid) || $requestUuid === '') {
            $requestUuid = (string) Str::uuid();
        }

        $request->attributes->set(self::ATTRIBUTE, $requestUuid);

        Log::withContext([
            'request_uuid' => $requestUuid,
            'subscriber_id' => null,
            'notification_id' => null,
            'channel' => null,
            'priority' => null,
        ]);

        $response = $next($request);
        $response->headers->set(self::HEADER, $requestUuid);

        return $response;
    }
}
