# Laravel packages research — Notification Service

**Purpose:** facts for ADR 0001.  
**Verified:** Packagist (2026-06-10).  
**Status:** **locked** (operator 2026-06-10)

## Decision summary

| Package | Decision |
|---------|----------|
| `vladimir-yuldashev/laravel-queue-rabbitmq` v15 | **use** |
| `darkaonline/l5-swagger` 11.0.1 | **use** |
| Postman `docs/api/postman/notification-service.json` | **use** (P7) |
| `sentry/sentry-laravel` | **use** (DSN empty = no-op) |
| `larastan/larastan`, `rector/rector`, `brianium/paratest` | **use** (dev, submit gate) |
| Idempotency middleware packages | **not used** — custom per ADR 0003 |

---

## Queue — RabbitMQ

| Field | Value |
|-------|--------|
| Package | `vladimir-yuldashev/laravel-queue-rabbitmq` |
| Latest | **v15.0.0** (2026-05-22) |
| Laravel | `^10\|^11\|^12\|^13` |
| Status | **locked — use** |

---

## API documentation

| Field | Value |
|-------|--------|
| Package | `darkaonline/l5-swagger` **11.0.1** |
| Laravel | `^13 \|\| ^12.1 \|\| ^11.44` |
| Postman | export to `docs/api/postman/` |
| Status | **locked — use both** |

---

## Observability

| Approach | Status |
|----------|--------|
| Laravel `Log` + `RequestUuidMiddleware` | **use** (ADR 0005) |
| `sentry/sentry-laravel` | **use**, optional DSN |
| OpenTelemetry | **out of MVP** |

---

## Quality / tests

| Tool | Status |
|------|--------|
| PHPUnit | **use** |
| Laravel Pint | **use** — submit gate |
| Larastan (PHPStan L5) | **use** — submit gate |
| Rector dry-run | **use** — submit gate |
| ParaTest | **use** — `make test-parallel` |

---

## Composer commands (P2 scaffold)

```text
composer require vladimir-yuldashev/laravel-queue-rabbitmq
composer require darkaonline/l5-swagger
composer require sentry/sentry-laravel
composer require --dev brianium/paratest larastan/larastan rector/rector
```

## References

- ADR: [0001](../adr/0001-stack-choice.md)–[0008](../adr/0008-exception-handling.md)
- Traceability: [TZ_ADR_TRACEABILITY.md](./TZ_ADR_TRACEABILITY.md)
