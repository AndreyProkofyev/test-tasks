# Runbook — Notification Service (day-2 ops)

**Scope:** local Docker stack (`notification_service_*` containers).  
**ADR:** [0006](../adr/0006-ops-makefile.md) · **Troubleshooting:** [RUNBOOK_TROUBLESHOOTING.md](./RUNBOOK_TROUBLESHOOTING.md)

---

## Prerequisites

- Docker Engine + Docker Compose v2
- WSL recommended on Windows
- Project root: clone → `cp .env.example .env`

---

## Start / stop

```bash
make up          # build, wait healthy, migrate
make ps          # container status
make logs        # tail app + workers
make down        # stop stack
```

Equivalent without Makefile:

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec -T notification_service_app php artisan migrate --force
```

---

## Services

| Container | Role | URL / port |
|-----------|------|------------|
| `notification_service_nginx` | HTTP | http://localhost:8081 |
| `notification_service_app` | PHP-FPM, artisan | internal |
| `notification_service_postgres` | DB `notifications` | internal |
| `notification_service_redis` | cache, idempotency | internal |
| `notification_service_rabbitmq` | queues | management http://localhost:15672 |
| `notification_service_worker_transactional` | queue `notifications.transactional` (`--tries=5`) | — |
| `notification_service_worker_marketing` | queue `notifications.marketing` (`--tries=3`) | — |

| Probe | URL | Meaning |
|-------|-----|---------|
| Liveness | `http://localhost:8081/up` | PHP-FPM / app process alive → **200** |
| Readiness | `http://localhost:8081/ready` | PG + Redis + RabbitMQ (when `QUEUE_CONNECTION=rabbitmq`) → **200** or **503** |

```bash
curl -s http://localhost:8081/ready | jq .
```

---

## Database

```bash
make migrate
docker compose exec -T notification_service_app php artisan migrate:status
```

Domain tables: `subscribers`, `notification_batches`, `notifications` (+ Laravel `failed_jobs`).

---

## Queues & workers

Workers start with `make up`. Verify:

```bash
docker compose ps notification_service_worker_transactional notification_service_worker_marketing
docker compose logs --tail=50 notification_service_worker_marketing
```

Inspect RabbitMQ: http://localhost:15672 (guest/guest — **local dev only**).

Failed jobs:

```bash
docker compose exec -T notification_service_app php artisan queue:failed
```

---

## API documentation

Generate / refresh OpenAPI (after code changes):

```bash
docker compose exec -T notification_service_app php artisan l5-swagger:generate
```

| Resource | URL |
|----------|-----|
| Swagger UI | http://localhost:8081/api/documentation |
| OpenAPI JSON | http://localhost:8081/docs/api-docs.json |

Postman: import [`../api/postman/notification-service.json`](../api/postman/notification-service.json).

---

## Tests & quality

```bash
make test           # PHPUnit — full suite, sequential
make test-parallel  # ParaTest — same suite, parallel (4 workers)
make audit            # composer audit (no vulnerability advisories)
make verify           # audit + pint + phpstan + rector + test + test-parallel
make smoke            # E2E HTTP smoke (RabbitMQ + Redis) — docs/scripts/smoke-e2e.sh
```

Both `make test` and `make test-parallel` must pass before submit (same 27 tests, different runners).

---

## Shell access

```bash
make shell
# inside container:
php artisan route:list
php artisan config:show idempotency
```

---

## Key environment variables

| Variable | Default | Notes |
|----------|---------|-------|
| `QUEUE_CONNECTION` | `rabbitmq` | async delivery in dev |
| `IDEMPOTENCY_DRIVER` | `redis` | `memory` only in PHPUnit |
| `IDEMPOTENCY_REDIS_FALLBACK_PG` | `false` | `true` → PG fallback when Redis down |
| `SENTRY_LARAVEL_DSN` | empty | no-op without DSN |

See [FAILURE_MODES.md](./FAILURE_MODES.md) for outage behaviour.

**Last-updated:** 2026-06-11
