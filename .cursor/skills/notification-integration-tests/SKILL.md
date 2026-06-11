---
name: notification-integration-tests
description: PHPUnit integration scenarios for notification service TZ submit checklist — bulk send, priority bypass, status history, retry, idempotency. Both PHPUnit and ParaTest must pass (29 tests).
---

# Notification integration tests

**Full skill:** [`../../../docs/prompt-rules/SKILL_Notification_Integration_Tests.md`](../../../docs/prompt-rules/SKILL_Notification_Integration_Tests.md)

## When to use

- Writing or running tests (P3–P6)
- Verifying MVP against TEST_ASSIGNMENT
- Pre-commit / pre-submit gate

## Prerequisites

- Stack up: `make up`
- Container: `notification_service_app`
- Base: `tests/Support/NotificationTestCase.php` — `queue.default=sync`, `idempotency.driver=memory`

## Run (WSL)

```bash
cd /mnt/d/projects/learning/practice/vacancy_132849981_notification_service
make test              # PHPUnit — 29 tests
make test-parallel     # ParaTest — 29 tests
make verify            # audit + lint + both runners (submit gate)
make smoke             # docs/scripts/smoke-e2e.sh
```

**Both runners must be green** before submit.

## Test matrix

| Tier | Scenarios | Required submit? |
|------|-----------|------------------|
| Submit bar | TZ **1–5** | **yes** |
| Post-MVP | **E1–E3**, **A4** | no (done) |
| Stretch | **R2, R3, E6, E7**, IST | no (done) |
| Unit | FSM, fingerprint, job policy | via full suite |

### TZ mapping

| # | Scenario | Test |
|---|----------|------|
| 1 | Marketing bulk → gateway | `BulkSendMarketingNotificationTest` |
| 2 | Transactional bypass | `TransactionalPriorityBypassNotificationTest` |
| 3 | Subscriber history | `SubscriberNotificationHistoryNotificationTest` |
| 4 | Gateway retry | `GatewayRetryNotificationTest` |
| 5 | Idempotent duplicate | `IdempotentBulkDuplicateNotificationTest` |
| E1–E3 | 400/422/404 | `BulkApiValidationNotificationTest` |
| A4 | 1000 recipients / 4096 body / distinct | `BulkApiValidationNotificationTest` |
| R2 | Permanent → dropped | `PermanentGatewayNotificationTest` |
| R3 | Max tries → `failed_jobs` | `MaxTriesFailedJobsNotificationTest` |
| E6 | Idempotency store 503 | `IdempotencyStoreUnavailableNotificationTest` |
| E7 | Idempotency conflict 409 | `IdempotencyConflictNotificationTest` |
| Health | `/ready` probe | `ReadyProbeNotificationTest` |
| Logging | ADR 0005 context | `NotificationFlowLoggingNotificationTest` |
| IST | Invalid transition in job | `InvalidStatusTransitionNotificationTest` |

### Unit

| Test | Focus |
|------|-------|
| `NotificationStatusTransitionTest` | FSM |
| `IdempotencyFingerprintTest` | canonical hash |
| `SendNotificationJobTest` | backoff, IST policy |

## R3 pitfall

`MaxTriesFailedJobsNotificationTest` — use `travel()` between marketing backoff `[30,120,300]`; `queue.database` for `failed_jobs`.

## TZ filter (optional)

```bash
docker compose exec -T notification_service_app php artisan test --filter=Notification
```

## Related

- [`../../docs/coding-standard/Practice_Laravel_Quality_Baseline.md`](../../docs/coding-standard/Practice_Laravel_Quality_Baseline.md)
- Handoff: [`../../docs/snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md`](../../docs/snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md)
