# ADR 0003: Idempotency & reliability

Date: 2026-06-10 (revalidation)  
Status: **Accepted**  
Accepted: 2026-06-10 (gate [`REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md))  
Decision IDs: **D-idempotency**, **D-retry**  
Previous: draft 2026-06-10; Accepted 2026-06-09

## Context

TZ non-functional requirements: persistent broker, at-least-once, business dedup, retry on gateway failure, idempotency on duplicate HTTP.

## Decision drivers

- Duplicate bulk POST must not double-send to recipients.
- Worker crash after gateway send but before ack must be recoverable.
- Redis in stack for fast dedup; PG for audit.
- Transactional traffic needs more aggressive retry (operator 2026-06-10).

## Decision — idempotency

| Topic | Choice |
|-------|--------|
| Idempotency key | HTTP header **`Idempotency-Key`** (required for bulk POST) |
| Fast dedup | Redis `SET idempotency:{key} NX EX 86400` (24h TTL) |
| Audit | PG `notification_batches.idempotency_key` UNIQUE |
| Duplicate (same payload) | **200/202** replay — same `batch_id` + notification ids; no re-enqueue |
| Conflict (same key, different payload) | **409** — see [`0008-exception-handling.md`](./0008-exception-handling.md) |
| At-least-once ack | RabbitMQ ack **after** gateway mock success + DB status `sent` |
| Worker idempotency | Check notification still `queued` before gateway call |

### Redis unavailable on bulk POST

| Mode | Env | Behavior |
|------|-----|----------|
| **Default** | `IDEMPOTENCY_REDIS_FALLBACK_PG=false` | **503** fail closed |
| **Fallback** | `IDEMPOTENCY_REDIS_FALLBACK_PG=true` | PG lookup; log warning |

## Decision — retry policy

| Parameter | `transactional` | `marketing` |
|-----------|-----------------|-------------|
| `$tries` | **5** | **3** |
| `$timeout` | 90 sec | 90 sec |
| `$backoff` (sec) | **5, 30, 120, 300** | **30, 120, 300** |
| Retry on | `TransientGatewayException` only | same |
| No retry | `PermanentGatewayException` → `dropped` immediately | same |
| Max attempts | `dropped` in PG + Laravel `failed_jobs` | same |

## Decision — DLQ (MVP)

| Layer | Storage | Purpose |
|-------|---------|---------|
| **Business DLQ** | PG `notifications.status = dropped` | TZ-visible terminal failure |
| **Ops DLQ** | Laravel **`failed_jobs`** | `queue:failed`, `queue:retry` |

**No** RabbitMQ DLX / `.dlq` queues in MVP (post-MVP option).

## Alternatives considered

1. **Hash body without header** — rejected.
2. **Redis only** — rejected.
3. **RMQ native DLQ** — deferred; app-level DLQ sufficient for MVP.

## Consequences

- (+) Matches TZ; testable (scenarios 4–5, R1–R3).
- (–) Clients must send `Idempotency-Key`.
- (–) Two Redis fallback paths need tests when flag enabled.

## Risks & mitigations

| Risk | Mitigation |
|------|------------|
| Redis unavailable | Fail closed default; optional PG fallback |
| Double send on worker retry | Status check before gateway; idempotency at job level |

## Links

- Queues: [`0002-queue-priority.md`](./0002-queue-priority.md)
- Exceptions: [`0008-exception-handling.md`](./0008-exception-handling.md)
- Domain: [`0004-domain-api.md`](./0004-domain-api.md)
- Gap analysis: [`../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md`](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md)
- Ops matrix: [`../ops/FAILURE_MODES.md`](../ops/FAILURE_MODES.md)

---

## Amendments (2026-06-11)

**Trigger:** [`IMPR-NS-01`](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md) — P0/P1 doc hardening. **Status remains Accepted**; no new components or ADR.

### A1 — Consistency boundary (PG → RMQ dispatch)

MVP uses a **single DB transaction** for batch + notifications insert, then dispatches jobs **only after commit**:

```text
DB::transaction(fn () => create batch + notifications [queued])
DB::afterCommit(fn () => dispatch SendNotificationJob per notification)
```

| Failure | Visible state |
|---------|----------------|
| Crash **before** commit | No batch row; client may retry with same `Idempotency-Key` |
| Crash **after** commit, **before** dispatch | Batch + `queued` rows exist; jobs missing until client replay or manual `queue:retry` (post-MVP: reconciliation job) |
| Crash **after** dispatch | At-least-once worker delivery; worker idempotency applies |

**Out of MVP (no architecture change now):** dedicated **transactional outbox** table — post-MVP option if reconciliation becomes operational burden.

### A2 — Exactly-once (business semantics)

Transport remains **at-least-once** (RabbitMQ + worker retry). **Business exactly-once** means:

> At most **one successful `sent`** (and thus one gateway `send()` with side effect) per `(idempotency_key, subscriber_id)` for a given bulk intent, under duplicate HTTP, worker retry, and gateway transient failure.

Enforcement layers (unchanged stack):

1. HTTP — `Idempotency-Key` + PG `notification_batches.idempotency_key` UNIQUE + Redis NX.
2. Worker — process only if `notifications.status === queued` before gateway call; skip if already `sent`/`delivered`/`dropped`.
3. Gateway mock — idempotent by `notification_id` (log + no double side effect in tests).

TZ wording «exactly-once на уровне бизнес-логики» = **A2**, not broker exactly-once.

### A3 — Idempotency race matrix

| Scenario | Behavior |
|----------|----------|
| **Parallel POST**, same key, same payload | One winner via Redis `SET NX` and/or PG UNIQUE on `idempotency_key`; loser waits or reads committed batch → **200** replay (see ADR 0004 A2). Optional **409** only if payload hash differs mid-flight. |
| **Parallel POST**, same key, different payload | First commit wins; second → **409 Conflict** ([`0008`](./0008-exception-handling.md)). |
| Redis OK, **PG commit fails** | Roll back Redis key (DEL) or let TTL expire; return **5xx**; client may retry. |
| **Replay** after Redis TTL (24h), PG row exists | **200** replay from PG; no re-enqueue. |
| **Replay** after TTL, PG row absent | Treat as new bulk (new batch) — document in API; prefer clients reuse key within TTL. |

### A4 — HTTP status codes (cross-ref 0004)

| Case | Status |
|------|--------|
| New bulk accepted | **202 Accepted** — ADR 0004 A2 |
| Idempotent replay (same key + payload) | **200 OK** — same `batch_id` / notification ids |

Table in § Decision — idempotency row «Duplicate» defers detail to this amendment + 0004.
