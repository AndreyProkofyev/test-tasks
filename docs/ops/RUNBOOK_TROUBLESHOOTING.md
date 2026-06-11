# Troubleshooting — Notification Service

**Format:** symptom → check → fix → verify  
**Theory:** [FAILURE_MODES.md](./FAILURE_MODES.md) · **Day-2 ops:** [RUNBOOK.md](./RUNBOOK.md)

---

## 1. Bulk returns 503 `idempotency_store_unavailable`

**Symptom:** `POST /api/notifications/bulk` → 503, `error_code: idempotency_store_unavailable`.

**Check:**

```bash
docker compose ps notification_service_redis
docker compose exec -T notification_service_app php artisan tinker --execute="Illuminate\Support\Facades\Redis::ping();"
grep IDEMPOTENCY_REDIS_FALLBACK_PG .env
```

**Fix:**

- Start Redis: `docker compose up -d notification_service_redis`
- Or enable PG fallback (degraded): `IDEMPOTENCY_REDIS_FALLBACK_PG=true` in `.env`, restart app

**Verify:** repeat bulk `curl` → 202/200 (not 503).

---

## 2. Notifications stuck in `queued`

**Symptom:** Bulk accepted (202) but history shows `queued`; gateway not called.

**Check:**

```bash
docker compose ps notification_service_worker_marketing notification_service_worker_transactional
docker compose logs --tail=100 notification_service_worker_marketing
docker compose exec -T notification_service_app php artisan queue:failed
```

RabbitMQ UI → queue depth for `notifications.marketing` / `notifications.transactional`.

**Fix:**

- Restart workers: `docker compose restart notification_service_worker_marketing notification_service_worker_transactional`
- Ensure `QUEUE_CONNECTION=rabbitmq` in `.env` (not `sync` outside tests)
- Clear poison message from `failed_jobs` after root cause fixed

**Verify:** `GET /api/subscribers/{id}/notifications` → status progresses to `delivered` (mock).

---

## 3. Transactional waits behind marketing (sanity)

**Symptom:** Transactional bulk slow while marketing backlog is large.

**Check:** RabbitMQ — jobs must land in **separate** queues (`notifications.transactional` vs `notifications.marketing`).

**Fix:** if misconfigured, confirm job `onQueue()` in `BulkSendHandler` and worker service names in `docker-compose.yml`.

**Verify:** integration test `TransactionalPriorityBypassNotificationTest` or manual: enqueue large marketing batch, then transactional — transactional worker consumes without waiting for marketing drain.

---

## 4. Many notifications `dropped`

**Symptom:** History shows `dropped`; gateway permanent failure or invalid address.

**Check:**

```bash
docker compose logs --tail=100 notification_service_worker_marketing | grep -i drop
docker compose exec -T notification_service_app php artisan queue:failed
```

**Fix:** ensure subscriber exists with `channel_address` for requested channel; fix test data / seeder.

**Verify:** resend bulk to valid subscriber → `delivered`.

---

## 5. Jobs in `failed_jobs`

**Symptom:** `php artisan queue:failed` lists `SendNotificationJob` entries.

**Check:** exception message in `failed_jobs` table; worker logs.

**Fix:**

- Transient: fix gateway/dependency, `php artisan queue:retry all` (or specific id)
- Permanent: expect `dropped` status; remove invalid payload

**Verify:** `queue:failed` empty or retried job completes; notification not stuck `queued`.

---

## 6. `make up` fails / unhealthy containers

**Symptom:** `make up` warning; `make ps` shows `unhealthy` or exit non-zero.

**Check:**

```bash
make ps
docker compose logs --tail=50 notification_service_app
ss -tlnp | grep -E '8081|15672'   # port conflicts (WSL)
test -f .env || echo "missing .env"
```

**Fix:**

- `cp .env.example .env`
- Free ports 8081 / 15672
- Rebuild: `docker compose up -d --build`
- WSL path: run from `/mnt/d/projects/learning/practice/vacancy_132849981_notification_service`

**Verify:** `curl http://localhost:8081/up` → 200; `make ps` all healthy (workers may show running without healthcheck).

---

## 7. Redis / PostgreSQL / RabbitMQ unreachable

**Symptom:** 500/503 on API; connection errors in `make logs`.

**Check:**

```bash
docker compose ps
docker compose exec -T notification_service_postgres pg_isready -U notify -d notifications
docker compose exec -T notification_service_app php artisan tinker --execute="DB::connection()->getPdo();"
```

**Fix:** `docker compose up -d` for failed dependency; `make down && make up` for full reset (dev data loss).

**Verify:** `make migrate`; smoke bulk + history `curl`.

---

**Last-updated:** 2026-06-11
