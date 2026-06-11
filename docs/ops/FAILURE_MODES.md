# Failure modes — Notification Service `132849981`

**Status:** canonical ops reference (MVP)  
**Last-updated:** 2026-06-11  
**Scope:** documented reactions to outages, partial failures, and retries — per Accepted ADR 0001–0008.

**Sources:** [ADR 0002](../adr/0002-queue-priority.md) · [0003](../adr/0003-idempotency-reliability.md) (incl. Amendments) · [0004](../adr/0004-domain-api.md) · [0008](../adr/0008-exception-handling.md) · [IMPR-NS-01](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md)

**Companion:** [RUNBOOK.md](./RUNBOOK.md) · [RUNBOOK_TROUBLESHOOTING.md](./RUNBOOK_TROUBLESHOOTING.md)

---

## Overview

```mermaid
flowchart TB
  subgraph http [HTTP POST bulk]
    H1[Validation]
    H2[Redis idempotency]
    H3[PG transaction]
    H4[afterCommit dispatch]
  end
  subgraph broker [RabbitMQ]
    R1[Publish]
    R2[Consumer retry]
  end
  subgraph worker [SendNotificationJob]
    W1[Status gate queued]
    W2[Gateway send]
    W3[Retry or drop]
  end

  H1 -->|422| client[Client]
  H2 -->|503 default| client
  H2 -->|PG fallback flag| H3
  H3 -->|5xx| client
  H3 --> H4
  H4 --> R1
  R1 --> W1
  W1 --> W2
  W2 --> W3
  W3 -->|transient| R2
  W3 -->|permanent or max tries| dropped[dropped + failed_jobs]
```

Transport is **at-least-once**. Business **exactly-once** for a successful `send()` is enforced by idempotency layers (ADR 0003 A2).

---

## Environment flags

| Variable | Default (compose) | Effect |
|----------|-------------------|--------|
| `CACHE_STORE` | `redis` | Laravel cache backend |
| `IDEMPOTENCY_REDIS_FALLBACK_PG` | `false` | Redis down on bulk → **503** |
| `IDEMPOTENCY_REDIS_FALLBACK_PG` | `true` | Redis down → PG-only idempotency lookup + warning log |
| `SENTRY_LARAVEL_DSN` | empty | Sentry no-op |
| `QUEUE_CONNECTION` | `rabbitmq` | Async delivery |

---

## 1. HTTP — `POST /api/notifications/bulk`

| Failure | System reaction | HTTP | Client action |
|---------|-----------------|------|---------------|
| Invalid body, limits, duplicate ids in one request | **Atomic batch** — nothing persisted | **422** | Fix payload |
| Missing `Idempotency-Key` | Reject | **400** | Send header |
| Same key, **different** payload | Conflict | **409** `idempotency_conflict` | New key or fix body |
| Same key, **same** payload (replay) | Return stored batch; **no** re-enqueue | **200** | Safe retry |
| New bulk accepted | Enqueue after PG commit | **202** | Poll history / wait async |
| **Redis unavailable** (idempotency, default) | Fail closed | **503** `idempotency_store_unavailable` | Retry later |
| Redis unavailable + `IDEMPOTENCY_REDIS_FALLBACK_PG=true` | PG lookup only | 200/202/409 as normal | Retry; weaker race protection |
| Redis OK, **PG commit fails** | Roll back Redis key (DEL) or wait TTL | **5xx** | Retry with same key |
| **Parallel POST**, same key + payload | One winner (Redis NX / PG UNIQUE) | Loser → **200** replay | — |
| Replay after Redis TTL (24h), batch in PG | Read from PG | **200** | — |
| Replay after TTL, no PG batch | New batch | **202** | Keep keys within TTL |

**Limits (ADR 0004 A4):** ≤1000 recipients; body ≤4096 bytes UTF-8 → **422** if exceeded.

---

## 2. Redis

### Roles in MVP

| Role | Mechanism | On failure |
|------|-----------|------------|
| **Idempotency** | `SET idempotency:{key} NX EX 86400` | See §1 — **503** or PG fallback |
| **Laravel cache** (`CACHE_STORE=redis`) | Framework `Cache::` | **Not separately specified in ADR** — implement P2+; expect connection errors unless wrapped |

### Cache warm-up

No dedicated warm-up in MVP:

- Idempotency keys are created on first successful bulk accept (write-through).
- After Redis restart, keys are empty; **PG `idempotency_key` UNIQUE** remains source of truth for replays.
- NX layer repopulates on new accepts after Redis recovery.

### Rate limiting

Redis-based rate limits — **out of MVP** (roadmap). Not a failure mode for submit bar.

---

## 3. PostgreSQL

| Failure | Reaction | Recovery |
|---------|----------|----------|
| Unavailable during bulk POST | Transaction rolls back → **5xx** | Client retry |
| Unavailable during worker | Job fails; RMQ redelivers | Retry until max tries → `dropped` + `failed_jobs` |
| UNIQUE violation on `idempotency_key` | Treat as idempotent win / replay path | **200** to client |
| **Crash after commit, before job dispatch** (ADR 0003 A1) | Rows `queued` in PG; **no jobs** in RMQ | Client replay same `Idempotency-Key` → **200**; or ops `queue:retry` / manual dispatch |
| **Crash after dispatch** | At-least-once delivery | Worker status gate (§5) |

**Post-MVP:** transactional outbox table; reconciliation job for stuck `queued` — not in MVP.

---

## 4. RabbitMQ

| Failure | Reaction |
|---------|----------|
| Broker down at `afterCommit` dispatch | Stuck `queued` (same as PG gap above) |
| Marketing backlog growth | **Does not block** transactional lane — separate queue `notifications.transactional` + dedicated worker (ADR 0002) |
| Worker crash mid-job | Message redelivered (at-least-once) |
| Transient processing errors | Job retry with backoff |
| Max attempts exhausted | `notifications.status = dropped` + Laravel **`failed_jobs`** |
| Poison / bad payload | No RabbitMQ DLX in MVP — terminal state via app DLQ |

### Retry policy (ADR 0003)

| Lane | `$tries` | Backoff (sec) |
|------|----------|---------------|
| `transactional` | 5 | 5, 30, 120, 300 |
| `marketing` | 3 | 30, 120, 300 |

Timeout: 90s per attempt. Retry only on `TransientGatewayException`.

---

## 5. Worker and mock gateway

| Failure | Reaction | Retry? |
|---------|----------|--------|
| `notifications.status !== queued` before send | Skip gateway call (idempotent no-op) | N/A |
| `TransientGatewayException` | Re-queue with backoff | Yes |
| `PermanentGatewayException` | `status = dropped` | No |
| Success → DB `sent`, then delivery simulator | `delivered` or `dropped` (P5) | Per simulator rules |
| `InvalidStatusTransition` | Job fail + Sentry | Investigate |
| Max `$tries` | `failed()` → `dropped` + `failed_jobs` | No |

**Business exactly-once (ADR 0003 A2):** at most one successful gateway `send()` per `(idempotency_key, subscriber_id)` despite HTTP/worker/gateway retries.

Mock gateway: idempotent by `notification_id` (no double side effect in tests).

---

## 6. `GET /api/subscribers/{id}/notifications`

| Failure | Reaction |
|---------|----------|
| Unknown subscriber | **404** |
| PostgreSQL down | **500** (generic mapper) |

Pagination: ADR 0004 A6 — specify in P5 implementation.

---

## 7. Observability on failures

| Event | Log | Sentry |
|-------|-----|--------|
| 409, 503 | `warning` + `request_uuid` | No |
| 500 / unexpected | `error` + context | Yes (if DSN set) |
| Job dropped / `failed_jobs` | `warning` with `notification_id`, lane | Optional |

Required log context: `request_uuid`, `subscriber_id`, `notification_id`, `channel`, `priority` (ADR 0005).

---

## 8. Infrastructure startup (compose)

`docker-compose.yml` uses `depends_on` + **healthchecks** for postgres, redis, rabbitmq — app/workers start after dependencies report healthy. This reduces cold-start races; it is **not** a runtime fallback if a service fails later.

| Service | Healthcheck |
|---------|-------------|
| postgres | `pg_isready` |
| redis | `redis-cli ping` |
| rabbitmq | `rabbitmq-diagnostics ping` |

---

## 9. Fallback summary

| Component | Fallback? | Default behaviour |
|-----------|-----------|-------------------|
| Redis (idempotency) | Optional → PG | **503 fail closed** |
| Redis (Laravel cache) | Not documented | Connection error unless handled in code |
| PostgreSQL | No | 5xx / job retry → drop |
| RabbitMQ | Retry only | At-least-once; manual `queue:failed` |
| Gateway (transient) | Retry + backoff | Up to lane `$tries` |
| Gateway (permanent) | No | `dropped` |
| PG → RMQ dispatch gap | Partial | Client idempotent replay; outbox post-MVP |
| Circuit breaker | No | Not in MVP |
| Auth / rate limit | N/A | Out of MVP |

---

## 10. Operator playbooks (MVP)

### Stuck `queued` (batch in PG, no progress)

1. Check workers: `docker compose ps`, `make logs`.
2. Check RabbitMQ management (:15672): queue depth for `notifications.transactional` / `notifications.marketing`.
3. Client **replay** bulk with same `Idempotency-Key` → expect **200** (no duplicate send).
4. Ops: `php artisan queue:failed` / `queue:retry` for jobs in `failed_jobs`.

### Redis down during traffic

- Default: bulk returns **503** — clients backoff.
- Emergency (non-default): set `IDEMPOTENCY_REDIS_FALLBACK_PG=true` and restart app — PG-only path; monitor warnings.

### Idempotency store split-brain

- Prefer **PG** as audit truth for replay responses.
- Do not delete `notification_batches` rows manually without understanding client replay semantics.

---

## 11. Deferred (post-MVP / P6 docs)

| Item | Target |
|------|--------|
| `GET /health` (alias liveness) | optional — use `/up` |
| Failure-path sequence in ADR 0005 | Link here |
| Reconciliation job for old `queued` | ADR 0003 A1 |
| Transactional outbox table | ADR 0003 A1 |
| Circuit breaker on gateway | IMPR §4 |
| Graceful worker shutdown (SIGTERM) | IMPR §4 |

---

## Related

- ADR index: [`../adr/README.md`](../adr/README.md)
- Traceability: [`../dev/TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md)
- Improve gaps: [`../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md`](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md)
- Roadmap P2 ops: [`../roadmap/ROADMAP_Notification_Service.md`](../roadmap/ROADMAP_Notification_Service.md)
