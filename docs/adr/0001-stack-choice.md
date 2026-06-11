# ADR 0001: Stack choice — Notification Service

Date: 2026-06-10 (revalidation)  
Status: **Accepted**  
Accepted: 2026-06-10 (gate [`REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md))  
Decision ID: **D-stack**  
Previous: draft 2026-06-10; Accepted 2026-06-09

## Context

Тестовое задание Умная Логистика `132849981`: микросервис уведомлений с очередями, идемпотентностью, интеграционными тестами, `docker compose up`.

## Decision drivers

- TZ recommends PHP (Laravel) or Python, PostgreSQL, Kafka or RabbitMQ, Redis.
- Submit deadline: **2–3 working days** — infra must start with one compose command.
- Architect review: stack must support priority queues, persistence, integration tests.
- Resume track: PHP, Laravel, RabbitMQ, PostgreSQL, Redis, PHPUnit (readonly CV `index-resume.md`).
- Laravel 11 security support ended Mar 2026 — operator chose **Laravel 12 + PHP 8.4** (2026-06-10).

## Decision

| Layer | Choice |
|-------|--------|
| Framework | **Laravel 12** |
| PHP | **8.4** (Docker `php:8.4-fpm`) |
| Database | **PostgreSQL** |
| Message broker | **RabbitMQ** |
| Cache | **Redis** — `CACHE_STORE=redis` default; idempotency via port |
| Tests | **PHPUnit** (integration-first) + **ParaTest** (parallel unit) |
| API docs | **l5-swagger** + Postman collection |
| Quality gate | Pint, PHPStan (Larastan L5), Rector dry-run |
| Observability | `request_uuid` logs + optional **Sentry** (DSN empty = no-op) |

### Laravel packages (**locked** — operator 2026-06-10)

See [`../dev/PACKAGES_RESEARCH.md`](../dev/PACKAGES_RESEARCH.md).

| Concern | Package | Status |
|---------|---------|--------|
| RabbitMQ queue driver | `vladimir-yuldashev/laravel-queue-rabbitmq` **v15** | **use** |
| OpenAPI / Swagger UI | `darkaonline/l5-swagger` **11.0.1** | **use** |
| Postman collection | `docs/api/postman/notification-service.json` | **use** (P7 export) |
| Idempotency | Custom Redis + PG (ADR 0003) | no extra package |
| Sentry | `sentry/sentry-laravel` | **use**, disabled without DSN |
| Dev quality | `larastan/larastan`, `rector/rector`, `brianium/paratest` | **use** |

### Infrastructure note

- [`docker-compose.yml`](../../docker-compose.yml) aligned with ADR (B1/B2 closed); runtime verify in P2.
- Services: `notification_service_app`, `notification_service_nginx`, `notification_service_postgres`, `notification_service_redis`, `notification_service_rabbitmq`, `notification_service_worker_transactional`, `notification_service_worker_marketing` (project `notification_service`).
- PHP image: [`docker/php/Dockerfile`](../../docker/php/Dockerfile) — **8.4**.

## Alternatives considered

- **Kafka** — allowed in TZ; deferred — heavier compose for 2–3 day MVP.
- **FastAPI (Python)** — not chosen — PHP/Laravel vacancy track.
- **Laravel 11** — EOL security Mar 2026; rejected for new scaffold.
- **Static OpenAPI only** — valid; rejected — operator wants Swagger UI + Postman.

## Consequences

- (+) Aligns with TZ and supported Laravel 12 lifecycle.
- (+) RabbitMQ + Redis + PG match ADR 0002–0003 patterns.
- (–) More dev dependencies than minimal Laravel MVP.
- (–) Compose + workers must be verified in P2.

## Risks & mitigations

| Risk | Mitigation |
|------|------------|
| RabbitMQ misconfig in compose | Healthchecks; `QUEUE_CONNECTION=rabbitmq` in `.env.example` |
| Package version drift | PACKAGES_RESEARCH Packagist verify date |

## Out of scope

Kafka, FastAPI, Kubernetes, real SMS/Email providers, OpenTelemetry/Jaeger.

## Links

- [`0002-queue-priority.md`](./0002-queue-priority.md) — D-queue
- [`0003-idempotency-reliability.md`](./0003-idempotency-reliability.md) — D-idempotency
- [`0005-observability-logging.md`](./0005-observability-logging.md) — D-observability
- [`0008-exception-handling.md`](./0008-exception-handling.md) — D-exceptions
- TZ: [`../source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md)
- Packages: [`../dev/PACKAGES_RESEARCH.md`](../dev/PACKAGES_RESEARCH.md)
- Roadmap: [`../roadmap/ROADMAP_Notification_Service.md`](../roadmap/ROADMAP_Notification_Service.md)
