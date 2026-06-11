<?php

declare(strict_types=1);

namespace Tests\Feature\Notification;

use Illuminate\Log\Events\MessageLogged;
use Illuminate\Support\Facades\Event;
use Tests\Support\NotificationTestCase;

/** ADR 0005 / IMPR-NS-04 — operational logs on critical path */
final class NotificationFlowLoggingNotificationTest extends NotificationTestCase
{
    public function test_bulk_send_emits_notification_sent_with_required_context(): void
    {
        Event::fake(eventsToFake: [MessageLogged::class]);

        $this->postBulk(
            recipientIds: ['sub-log-1'],
            channel: 'sms',
            priority: 'marketing',
            body: 'Log test',
            idempotencyKey: 'idem-log-1',
            requestUuid: '00000000-0000-4000-8000-0000000000aa',
        )->assertAccepted();

        Event::assertDispatched(
            MessageLogged::class,
            fn (MessageLogged $event): bool => $event->level === 'info'
                && $event->message === 'notification.sent'
                && ($event->context['request_uuid'] ?? null) === '00000000-0000-4000-8000-0000000000aa'
                && ($event->context['subscriber_id'] ?? null) === 'sub-log-1'
                && is_string($event->context['notification_id'] ?? null)
                && ($event->context['channel'] ?? null) === 'sms'
                && ($event->context['priority'] ?? null) === 'marketing',
        );

        Event::assertDispatched(
            MessageLogged::class,
            fn (MessageLogged $event): bool => $event->level === 'info'
                && $event->message === 'gateway.mock.sent'
                && is_string($event->context['notification_id'] ?? null)
                && ($event->context['gateway_status'] ?? null) === 'ok',
        );
    }
}
