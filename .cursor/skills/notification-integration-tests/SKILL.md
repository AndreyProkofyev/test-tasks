---
name: notification-integration-tests
description: PHPUnit integration scenarios for notification service TZ submit checklist — bulk send, priority bypass, status history, retry, idempotency.
---

# Notification integration tests

**Full skill:** [`../../../docs/prompt-rules/SKILL_Notification_Integration_Tests.md`](../../../docs/prompt-rules/SKILL_Notification_Integration_Tests.md)

## When to use

- Writing or running integration tests before/after scaffold
- Verifying MVP against TEST_ASSIGNMENT checklist

## Run (WSL)

```bash
cd /mnt/d/projects/learning/practice/vacancy_132849981_notification_service
docker compose exec -T app php artisan test --filter=Notification
# P6: make verify
```

## Related

- [`../../plans/PLAN.md`](../../plans/PLAN.md)
- [`../../docs/coding-standard/Practice_Laravel_Quality_Baseline.md`](../../docs/coding-standard/Practice_Laravel_Quality_Baseline.md)
