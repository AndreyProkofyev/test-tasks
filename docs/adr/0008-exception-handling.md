# ADR 0008: Exception handling & HTTP error mapping

Date: 2026-06-10  
Status: **Accepted**  
Accepted: 2026-06-10 (gate [`REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md))  
Decision ID: **D-exceptions**

## Context

TZ requires retry, terminal `dropped` status, and predictable API errors. Pragmatic Hexagonal: domain exceptions in Domain; HTTP mapping at adapter edge.

Related: [`0003-idempotency-reliability.md`](./0003-idempotency-reliability.md), [`0004-domain-api.md`](./0004-domain-api.md), [`0007-hexagonal-architecture.md`](./0007-hexagonal-architecture.md).

## Decision drivers

- Clear separation: Domain throws, Infrastructure translates I/O, Http maps to JSON.
- Laravel JSON error shape for MVP (not RFC 7807).
- Integration tests: submit bar TZ 1–5; stretch E1–E3, R2/R3, E6/E7; A4 limits + IST policy (27 tests total).

## Decision — taxonomy

```text
App\Domain\Exception\
  DomainException              # marker / base
  InvalidStatusTransition
  NotificationNotFound
  SubscriberNotFound
  IdempotencyConflict          # same key, different payload
  GatewayException
    TransientGatewayException  # retry job
    PermanentGatewayException  # dropped, no retry
  IdempotencyStoreUnavailable  # Redis/PG store failure (fail closed → 503)
```

**Not exceptions:** duplicate idempotency same payload → 200/202 replay; validation → FormRequest 422.

## Decision — HTTP mapping (Laravel JSON)

| Situation | HTTP | Body |
|-----------|------|------|
| FormRequest validation | 422 | `{ message, errors }` |
| Missing `Idempotency-Key` | 400 | `{ message }` |
| Idempotency conflict | 409 | `{ message, error_code: "idempotency_conflict" }` |
| Subscriber not found | 404 | `{ message }` |
| Redis down (fail closed) | 503 | `{ message, error_code: "idempotency_store_unavailable" }` |
| Unexpected bug | 500 | `{ message }` — details in logs + Sentry only |

**Implementation:** Laravel `bootstrap/app.php` `withExceptions()` — not in controllers. Client errors (`404`/`409`/`503`) in `dontReport`; `409` logs `warning` in renderer.

**Job `failed()`:** delegates to `NotificationFailedHandler` (Application); Job uses `resolve()` (Laravel passes only `Throwable` to `failed()`).

## Decision — job mapping

| Exception | Job | DB status |
|-----------|-----|-----------|
| `TransientGatewayException` | Retry per ADR 0003 | `queued` until sent/dropped |
| `PermanentGatewayException` | No retry | `dropped` |
| `InvalidStatusTransition` | Fail + Sentry | investigate |
| Max tries | `failed()` hook | `dropped` + `failed_jobs` |

Gateway `send()` throws only `Transient*` or `Permanent*` — not raw transport errors.

## Decision — logging on errors

- Operational logs: required context per RULE (`request_uuid`, ids, channel, priority).
- 409/503 → log `warning`, no Sentry.
- 500 / unexpected → Sentry tags + log `error`.

## Alternatives considered

1. **RFC 7807 problem+json** — deferred; Laravel default sufficient for MVP.
2. **Catch-all in controllers** — rejected; central mapper only.

## Consequences

- (+) Testable error matrix; aligns with retry/DLQ ADR 0003.
- (–) Exception class discipline required in reviews.

## Links

- Retry/DLQ: [`0003-idempotency-reliability.md`](./0003-idempotency-reliability.md)
- Tests: [`../prompt-rules/SKILL_Notification_Integration_Tests.md`](../prompt-rules/SKILL_Notification_Integration_Tests.md) — variant A tiers
