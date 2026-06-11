# ADR 0007: Architecture — Pragmatic Hexagonal

Date: 2026-06-10  
Status: **Accepted**  
Accepted: 2026-06-10 (gate [`REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md))  
Decision ID: **D-arch**

## Context

Core business logic must not depend on Laravel. Framework is an outer adapter. Stack: **Laravel 12** + PHP 8.4.

Related: [`0004-domain-api.md`](./0004-domain-api.md), [`0008-exception-handling.md`](./0008-exception-handling.md).

## Decision

**Style:** Hexagonal (Ports & Adapters), **Pragmatic** profile.

| Layer | Folder | Depends on | Contains |
|-------|--------|------------|----------|
| **Domain** | `App\Domain\` | pure PHP | Enums, FSM, domain exceptions, **port interfaces** |
| **Application** | `App\Application\` | Domain + ports | Use case handlers, DTOs |
| **Infrastructure** | `App\Infrastructure\` | ports | Eloquent, Redis, RMQ, mocks, Sentry adapter, log enricher |
| **Adapters** | `Http\`, `Jobs\`, `Console\` | Application | Thin inbound; `RequestUuidMiddleware` |

### Port interfaces (mandatory)

| Port | Default adapter | Alternatives |
|------|-----------------|--------------|
| `SmsGateway` / `EmailGateway` | Mock | Http (PSR-18) |
| `NotificationRepository` | Eloquent | — |
| `IdempotencyStore` | Redis | Pg fallback |
| `NotificationQueue` | Laravel → RabbitMQ | sync (tests) |
| `CacheStore` (PSR-16 wrap) | Redis | Array (tests) |
| `HttpClient` (PSR-18) | Symfony/Laravel | Mock |
| `Clock` | System | Frozen (tests) |
| `ErrorReporter` | Sentry / noop | Log-only |
| `UnitOfWork` | Laravel `DB` transaction | — |
| `NotificationLogger` | Laravel `Log` | noop (tests) |

**Code (2026-06-11):** `NotificationQueue`, `UnitOfWork`, `NotificationLogger`, `ErrorReporter` wired in `NotificationServiceProvider`. **Deferred:** `CacheStore`, `HttpClient`, `Clock` (post-MVP / real gateways).

### Test doubles (integration tests)

| Port | Test override | Where |
|------|---------------|-------|
| `IdempotencyStore` | `memory` driver | `NotificationTestCase` → `config idempotency.driver` |
| `NotificationQueue` | `sync` queue | `NotificationTestCase` → `config queue.default` |
| `SmsGateway` / `EmailGateway` | `Recording*` | DI singleton, reset in `setUp` |
| `UnitOfWork` | real (sqlite) | `RefreshDatabase` |
| `ErrorReporter` | noop (empty DSN) | compose / `.env.example` |

### Dependency rules

1. **Forbidden** in Domain/Application: `Illuminate\*`, Eloquent, facades, `Sentry\*`.
2. Jobs delegate to Application handlers only.
3. `declare(strict_types=1)` on all new PHP files.
4. Named arguments for 2+ params — [`RULE_Named_Arguments_New_Code.md`](../prompt-rules/RULE_Named_Arguments_New_Code.md).

### Design patterns — agent process

Before non-trivial slices: propose pattern (Command/Handler, Strategy, State, Repository) with pros/cons; operator confirms on architectural forks.

## Alternatives considered

| Option | Verdict |
|--------|---------|
| Minimal | Rejected |
| Strict (`src/`) | Deferred post-MVP |
| Onion (label only) | Not used |

## Links

- [`0005-observability-logging.md`](./0005-observability-logging.md)
- [`../roadmap/ARCHITECTURE.md`](../roadmap/ARCHITECTURE.md)
- Coding: [`../coding-standard/RULE_PHP_Standards.md`](../coding-standard/RULE_PHP_Standards.md)
