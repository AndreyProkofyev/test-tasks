<?php

declare(strict_types=1);

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'BulkNotificationRequest',
    required: ['channel', 'body', 'priority', 'recipient_ids'],
    properties: [
        new OA\Property(property: 'channel', type: 'string', example: 'sms', enum: ['sms', 'email']),
        new OA\Property(property: 'body', type: 'string', example: 'Your parcel is ready'),
        new OA\Property(property: 'priority', type: 'string', example: 'marketing', enum: ['transactional', 'marketing']),
        new OA\Property(
            property: 'recipient_ids',
            type: 'array',
            items: new OA\Items(type: 'string'),
            example: ['subscriber-1', 'subscriber-2'],
        ),
    ],
)]
#[OA\Schema(
    schema: 'BulkNotificationResponse',
    required: ['batch_id', 'notification_ids'],
    properties: [
        new OA\Property(property: 'batch_id', type: 'string', format: 'uuid'),
        new OA\Property(
            property: 'notification_ids',
            type: 'array',
            items: new OA\Items(type: 'string', format: 'uuid'),
        ),
    ],
)]
#[OA\Schema(
    schema: 'NotificationHistoryItem',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'channel', type: 'string', enum: ['sms', 'email']),
        new OA\Property(property: 'body', type: 'string'),
        new OA\Property(property: 'status', type: 'string', enum: ['queued', 'sent', 'delivered', 'dropped']),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'sent_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'delivered_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'dropped_at', type: 'string', format: 'date-time', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'SubscriberNotificationsResponse',
    properties: [
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/NotificationHistoryItem'),
        ),
    ],
)]
#[OA\Schema(
    schema: 'ErrorResponse',
    properties: [
        new OA\Property(property: 'message', type: 'string'),
        new OA\Property(property: 'error_code', type: 'string', nullable: true),
    ],
)]
class ApiSchemas {}
