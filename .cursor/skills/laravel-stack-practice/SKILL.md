---
name: laravel-stack-practice
description: Scaffold Laravel 12 notification service with PostgreSQL, Redis, RabbitMQ, Docker in learning/practice/vacancy_132849981_notification_service. Use for docker compose up, queue workers, integration tests, make verify.
---

# Laravel stack practice (notification service)

**Full skill:** [`../../../docs/prompt-rules/SKILL_Laravel_Stack_Practice.md`](../../../docs/prompt-rules/SKILL_Laravel_Stack_Practice.md)

## When to use

- Laravel **12** + PHP **8.4** notification service MVP
- `make up`, workers, `make verify` (submit gate)
- Code changes in `app/` — **not** Docker unless broken

## Always also load

- [`../../../docs/prompt-rules/RULE_Practice_Development.md`](../../../docs/prompt-rules/RULE_Practice_Development.md)
- [`../wsl-shell-execution/SKILL.md`](../wsl-shell-execution/SKILL.md)
- [`../notification-integration-tests/SKILL.md`](../notification-integration-tests/SKILL.md)
- Layout: [`../../../docs/dev/REPO_LAYOUT.md`](../../../docs/dev/REPO_LAYOUT.md)
- Handoff: [`../../../docs/snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md`](../../../docs/snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md)

## Docker model

| Layer | Content |
|-------|---------|
| **Image** | PHP 8.4-FPM + `docker/php/entrypoint.sh` only |
| **Runtime** | Laravel tree via bind-mount (`x-laravel-volumes`) |
| **Not in container** | `docs/`, `.cursor/`, `inspections/`, agent canon |

Build context slimmed by [`.dockerignore`](../../../.dockerignore) — excludes `vendor/`, `tests/`, full app tree.

## Compose naming

| Item | Value |
|------|--------|
| Project | `notification_service` |
| App service | `notification_service_app` |
| HTTP | http://localhost:8081 |
| Swagger | http://localhost:8081/api/documentation |

**Do not** rename containers back to `vacancy_*`.

## Bootstrap

| Step | Command / note |
|------|----------------|
| First run | `cp .env.example .env && make up` |
| `.env` hosts | `notification_service_postgres`, `_redis`, `_rabbitmq` |
| Queues | `notifications.transactional` / `notifications.marketing` |
| Idempotency prod | `IDEMPOTENCY_DRIVER=redis` |
| Idempotency tests | `IDEMPOTENCY_DRIVER=memory` in `phpunit.xml` |

## Hexagonal layout (MVP)

| Ports | Adapters (examples) |
|-------|---------------------|
| `NotificationQueue` | Laravel queue adapter |
| `UnitOfWork` | Eloquent transaction |
| `NotificationLogger` | Monolog/context |
| `ErrorReporter` | Sentry/null |

Handlers (`BulkSendHandler`, `SendNotificationHandler`) — **no facades**; inject ports.

## Quality tooling (bind-mounted)

| Tool | Path / command |
|------|----------------|
| PHPStan | `config/phpstan.neon` — `make phpstan` |
| Rector | `bootstrap/rector.php` — **not** `config/rector.php` |
| Pint | `make pint` |
| Composer audit | `make audit` |
| OpenAPI | `php artisan l5-swagger:generate` |
| PHPStorm report | `make inspect-report` |

## Verify gate

```bash
make verify   # audit → pint → phpstan → rector → test → test-parallel
```

Both **PHPUnit** and **ParaTest** — **29 tests** each — must be green.

## Probes

| URL | Role |
|-----|------|
| `/up` | liveness |
| `/ready` | readiness — PG + Redis + RabbitMQ |

## Submit remote

Public repo: `git@github.com:AndreyProkofyev/test-tasks.git` — branch `NOTIFY-SERVICE`.

## Laravel pitfalls

| Wrong | Right |
|-------|-------|
| `failed(Throwable, Handler $h)` on job | `resolve(NotificationFailedHandler::class)` in `failed()` |
| `config/rector.php` | `bootstrap/rector.php` |
| DI in `SendNotificationJob::failed()` second param | Laravel does not inject it |
| CRLF after Windows edits | `docker compose exec -T notification_service_app vendor/bin/pint` |
| `/inspections/` in root `.gitignore` | entire folder local — do not commit |

## Composer project identity

```json
"name": "notification-service/notification-service",
"description": "Notification service"
```

## Plan

[`../../../docs/plans/PLAN.md`](../../../docs/plans/PLAN.md)
