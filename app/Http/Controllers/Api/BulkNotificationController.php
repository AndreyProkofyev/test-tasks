<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Application\Notification\BulkSendHandler;
use App\Application\Notification\Dto\BulkSendCommand;
use App\Domain\Notification\Channel;
use App\Domain\Notification\Priority;
use App\Http\Controllers\Controller;
use App\Http\Middleware\RequestUuidMiddleware;
use App\Http\Requests\BulkNotificationRequest;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

final class BulkNotificationController extends Controller
{
    #[OA\Post(path: '/notifications/bulk', operationId: 'notificationsBulk', description: 'Creates a notification batch and enqueues per-recipient jobs. Requires `Idempotency-Key` header.', summary: 'Send bulk notifications', requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: '#/components/schemas/BulkNotificationRequest'),
    ), tags: ['Notifications'], parameters: [
        new OA\Parameter(
            name: 'Idempotency-Key',
            in: 'header',
            required: true,
            schema: new OA\Schema(type: 'string'),
        ),
        new OA\Parameter(
            name: 'X-Request-Uuid',
            in: 'header',
            required: false,
            schema: new OA\Schema(type: 'string', format: 'uuid'),
        ),
    ], responses: [
        new OA\Response(
            response: 202,
            description: 'Accepted — new batch created',
            content: new OA\JsonContent(ref: '#/components/schemas/BulkNotificationResponse'),
        ),
        new OA\Response(
            response: 200,
            description: 'Replay — same idempotency key and payload',
            content: new OA\JsonContent(ref: '#/components/schemas/BulkNotificationResponse'),
        ),
        new OA\Response(
            response: 400,
            description: 'Missing Idempotency-Key header',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
        new OA\Response(
            response: 422,
            description: 'Validation error',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
        new OA\Response(
            response: 409,
            description: 'Idempotency key conflict (different payload)',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
        new OA\Response(
            response: 503,
            description: 'Idempotency store unavailable (Redis down, fallback disabled)',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
    ])]
    public function __invoke(
        BulkNotificationRequest $request,
        BulkSendHandler $handler,
    ): JsonResponse {
        $idempotencyKey = $request->header('Idempotency-Key');

        if (! is_string($idempotencyKey) || $idempotencyKey === '') {
            return response()->json(['message' => 'Idempotency-Key header is required'], 400);
        }

        $requestUuid = (string) $request->attributes->get(RequestUuidMiddleware::ATTRIBUTE);

        $result = $handler->handle(new BulkSendCommand(
            idempotencyKey: $idempotencyKey,
            requestUuid: $requestUuid,
            channel: Channel::from($request->string('channel')->toString()),
            priority: Priority::from($request->string('priority')->toString()),
            body: $request->string('body')->toString(),
            recipientIds: $request->input('recipient_ids'),
        ));

        $status = $result->replayed ? 200 : 202;

        return response()->json([
            'batch_id' => $result->batchId,
            'notification_ids' => $result->notificationIds,
        ], $status);
    }
}
