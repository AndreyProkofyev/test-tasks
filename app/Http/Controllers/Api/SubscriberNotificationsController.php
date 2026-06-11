<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Application\Notification\GetSubscriberNotificationsHandler;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

final class SubscriberNotificationsController extends Controller
{
    #[OA\Get(path: '/subscribers/{subscriberId}/notifications', operationId: 'subscriberNotifications', description: 'Returns delivery history for a subscriber (statuses: queued, sent, delivered, dropped).', summary: 'Subscriber notification history', tags: ['Notifications'], parameters: [
        new OA\Parameter(
            name: 'subscriberId',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'string'),
        ),
    ], responses: [
        new OA\Response(
            response: 200,
            description: 'Notification history',
            content: new OA\JsonContent(ref: '#/components/schemas/SubscriberNotificationsResponse'),
        ),
        new OA\Response(
            response: 404,
            description: 'Subscriber not found',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
    ])]
    public function __invoke(
        string $subscriberId,
        GetSubscriberNotificationsHandler $handler,
    ): JsonResponse {
        return response()->json([
            'data' => $handler->handle(subscriberId: $subscriberId),
        ]);
    }
}
