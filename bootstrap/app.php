<?php

use App\Domain\Exception\IdempotencyConflict;
use App\Domain\Exception\IdempotencyStoreUnavailable;
use App\Domain\Exception\SubscriberNotFound;
use App\Http\Middleware\RequestUuidMiddleware;
use App\Infrastructure\Logging\NotificationLogContext;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            RequestUuidMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport([
            IdempotencyConflict::class,
            IdempotencyStoreUnavailable::class,
            SubscriberNotFound::class,
        ]);

        $exceptions->render(function (SubscriberNotFound $exception, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => $exception->getMessage()], 404);
            }

            return null;
        });

        $exceptions->render(function (IdempotencyConflict $exception, Request $request) {
            if ($request->is('api/*')) {
                Log::warning('idempotency.conflict', [
                    ...NotificationLogContext::defaults(),
                    'message' => $exception->getMessage(),
                    'idempotency_key' => $request->header('Idempotency-Key'),
                ]);

                return response()->json([
                    'message' => $exception->getMessage(),
                    'error_code' => 'idempotency_conflict',
                ], 409);
            }

            return null;
        });

        $exceptions->render(function (IdempotencyStoreUnavailable $exception, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => $exception->getMessage(),
                    'error_code' => 'idempotency_store_unavailable',
                ], 503);
            }

            return null;
        });
    })->create();
