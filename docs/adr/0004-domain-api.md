# ADR 0004: Domain model, statuses & API

Date: 2026-06-10 (revalidation)  
Status: **Accepted**  
Accepted: 2026-06-10 (gate [`REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md))  
Decision IDs: **D-domain**, **D-api**, **D-gateways**  
Previous: draft 2026-06-10; Accepted 2026-06-09

## Context

TZ functional requirements: bulk SMS/Email API, subscriber notification history with delivery statuses, mock gateways, integration tests covering queue → DB status → provider call.

## Decision drivers

- Minimal schema for 2–3 day MVP.
- Four statuses from TZ must appear in API.
- Clean architecture signal for anonymous architect — ports for gateways without over-engineering.
- **No UI** for MVP (operator decision 2026-06-10) — REST API + OpenAPI/Postman only.

## Decision — entities

| Entity | Purpose |
|--------|---------|
| `subscribers` | Recipient identity (`id` from caller) + `channel_address` (phone or email) — see [Amendments § A1](#amendments-2026-06-11) |
| `notification_batches` | One bulk request: `channel`, `priority`, `body`, `idempotency_key`, timestamps |
| `notifications` | Per recipient: `batch_id`, `subscriber_id`, `channel`, `body`, `status`, timestamps |

Relations: batch has many notifications; subscriber has many notifications.

## Decision — status FSM

| Status (RU / code) | Meaning |
|--------------------|---------|
| **в очереди** / `queued` | Accepted, awaiting send |
| **отправлено** / `sent` | Handed to gateway mock |
| **доставлено** / `delivered` | Confirmed by provider (mock callback/job) |
| **отброшено** / `dropped` | Terminal failure (invalid address, retries exhausted) |

```text
queued → sent → delivered
queued → dropped
sent → dropped
```

**Mock delivery:** after `sent`, async job/event simulates provider callback → `delivered` or `dropped` for integration tests.

## Decision — API

| Method | Path | Body / params |
|--------|------|-----------------|
| POST | `/api/notifications/bulk` | `channel` (`sms`\|`email`), `body`, `recipient_ids[]`, `priority` (`transactional`\|`marketing`); header `Idempotency-Key` |
| GET | `/api/subscribers/{id}/notifications` | Paginated list: id, channel, body snippet, status, timestamps |

Response bulk: `batch_id`, `notification_ids[]` (or embedded list).

## Decision — gateways (D-gateways)

- Interfaces: `SmsGateway`, `EmailGateway` (application or domain port).
- Implementations: **mock** in infrastructure layer — log + configurable success/failure for tests.
- DI binding in Laravel service provider; no real Twilio/SMTP in MVP.

```mermaid
sequenceDiagram
  participant API as BulkController
  participant Job as SendNotificationJob
  participant GW as MockGateway
  participant DB as PostgreSQL

  API->>DB: create batch + notifications queued
  API->>Job: dispatch queue by priority
  Job->>GW: send
  GW-->>Job: ok
  Job->>DB: status sent
  Job->>Job: DeliveredSimulator
  Job->>DB: status delivered
```

## Alternatives considered

1. **Single `notifications` table, no batch** — weaker bulk idempotency story. Rejected.
2. **Webhook callbacks from real providers** — out of scope; mock async job sufficient.
3. **Hexagonal package layout** — deferred; **Pragmatic Hexagonal** in [`0007-hexagonal-architecture.md`](./0007-hexagonal-architecture.md).

## Consequences

- (+) Direct traceability to TZ endpoints and statuses.
- (+) Integration tests can assert full chain (see skill).
- (–) `channel_address` is PII — never log full value ([`RULE_Security_NoSecrets`](../../../prompt-rules/RULE_Security_NoSecrets.md)).

## Risks & mitigations

| Risk | Mitigation |
|------|------------|
| PII in logs | Log ids and status only — [`../../../prompt-rules/RULE_Security_NoSecrets.md`](../../../prompt-rules/RULE_Security_NoSecrets.md) |
| OpenAPI drift | Generate from routes or maintain alongside scaffold |

## Links

- Stack: [`0001-stack-choice.md`](./0001-stack-choice.md)
- Queues: [`0002-queue-priority.md`](./0002-queue-priority.md)
- Idempotency: [`0003-idempotency-reliability.md`](./0003-idempotency-reliability.md)
- Quality: [`../coding-standard/Practice_Laravel_Quality_Baseline.md`](../coding-standard/Practice_Laravel_Quality_Baseline.md)
- Gap analysis: [`../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md`](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md)

---

## Amendments (2026-06-11)

**Trigger:** [`IMPR-NS-01`](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md) — P0/P1 doc hardening. **Status remains Accepted**; no new services or ADR.

### A1 — Subscriber contact (`channel_address`)

SMS/Email gateways need a routable address, not only caller `subscriber_id`.

| Column | Type | Notes |
|--------|------|-------|
| `subscribers.id` | string/uuid | External id from bulk `recipient_ids[]` |
| `subscribers.channel` | `sms` \| `email` | Must match bulk request channel |
| `subscribers.channel_address` | string | E.164 phone or RFC5322 email |

**Bulk POST** accepts optional `recipients[]` objects `{ "id", "address" }` **or** legacy `recipient_ids[]` only:

- If `recipients[]` provided — upsert `subscribers` with `channel_address` from payload.
- If only `recipient_ids[]` — upsert with `channel_address = id` (MVP stub for tests); production callers should send `address`.

**Gateway port signature** (hex unchanged):

```text
send(notificationId, channelAddress, body): void
```

`SmsGateway` / `EmailGateway` implementations receive resolved `channel_address` from application layer (not raw subscriber id alone).

### A2 — HTTP semantics (`POST /api/notifications/bulk`)

| Case | Status | Body |
|------|--------|------|
| New bulk enqueued | **202 Accepted** | `batch_id`, `notification_ids[]` |
| Idempotent replay (same `Idempotency-Key` + payload) | **200 OK** | Same ids as first success; no re-dispatch |
| Same key, different payload | **409 Conflict** | per ADR 0008 |
| Validation failure | **422 Unprocessable Entity** | per ADR 0008 |

### A3 — Batch validation (atomicity)

Validation runs **before** any DB write or enqueue:

- **Atomic batch:** one invalid recipient → entire request **422** (no partial batch).
- Rules: unknown channel, empty `body`, invalid `channel_address` format, duplicate `recipient_ids` in one request, limits (A4).

### A4 — MVP limits (soft validation)

| Field | Limit |
|-------|-------|
| `recipient_ids` / `recipients` count | **≤ 1000** per request |
| `body` length | **≤ 4096** bytes (UTF-8) |

Returns **422** when exceeded. Post-MVP: configurable via env.

### A5 — Database indexes (P3 migrations)

| Table | Index | Purpose |
|-------|-------|---------|
| `notifications` | `(subscriber_id, created_at DESC)` | GET history |
| `notifications` | `(status)` | ops queries / tests |
| `notification_batches` | UNIQUE `(idempotency_key)` | dedup (ADR 0003) |

### A6 — History API (deferred detail)

Pagination contract (`?page=&per_page=20&sort=-created_at`) and **separate** `SimulateDeliveryJob` (delayed after `sent`) — specify in **P5 amendment** or PLAN_P5; sequence diagram above remains valid until P5 refines delivery simulation.

**Supersedes** Consequences bullet «subscriber id only stub» (2026-06-10) — replaced by A1.
