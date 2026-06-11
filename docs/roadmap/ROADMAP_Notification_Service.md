# Roadmap — Notification Service (`132849981`)

**Status:** active — **P2 next** (execution **25%**, see [`STATUS_Project_Readiness.md`](./STATUS_Project_Readiness.md))  
**Last-updated:** 2026-06-11  
**Plan review (4/4):** multimodel done; gate **Accepted** 2026-06-10; ADR Amendments 0003/0004 (2026-06-11)  
**TZ:** [`../source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md)  
**ADR:** [`../adr/README.md`](../adr/README.md) (0001–0008 **Accepted**, gate 2026-06-10)  
**Architecture:** [`ARCHITECTURE.md`](./ARCHITECTURE.md)  
**Gate:** [`REVIEW_Architect_CTO_ADR.md`](./REVIEW_Architect_CTO_ADR.md)  
**Improve (TZ/ADR gaps):** [`../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md`](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md) · index [`../improve/README.md`](../improve/README.md)

## Principles

- **ADR before code** — application scaffold only after architect gate → ADR **Accepted**.
- **TDD-first** — integration scenarios from [`../prompt-rules/SKILL_Notification_Integration_Tests.md`](../prompt-rules/SKILL_Notification_Integration_Tests.md).
- **WSL-first** — docker compose via Makefile ([`../adr/0006-ops-makefile.md`](../adr/0006-ops-makefile.md)).
- **Pragmatic Hexagonal** — [`../adr/0007-hexagonal-architecture.md`](../adr/0007-hexagonal-architecture.md).

## Phase overview

```mermaid
flowchart LR
  P0[P0_ADR_draft] --> P1[P1_docs_gate]
  P1 --> P2[P2_environment]
  P2 --> P3[P3_domain]
  P3 --> P4[P4_bulk_queue]
  P4 --> P5[P5_history_delivery]
  P4 --> P6[P6_tests_quality]
  P5 --> P6
  P6 --> P7[P7_submit]
```

| Phase | Name | Primary deliverable | Plan file |
|-------|------|---------------------|-----------|
| **P0** | ADR & traceability | Draft ADR 0001–0008, packages locked | [`../plans/PLAN.md`](../plans/PLAN.md) |
| **P1** | Docs sync & gate | Sync chat decisions; REVIEW checklist | this file + REVIEW |
| **P2** | Environment | `make up`, L12 + PHP 8.4, Makefile | `../plans/PLAN_P2_Environment.md` (planned) |
| **P3** | Domain & DB | Migrations, Domain ports, hex layout | `../plans/PLAN_P3_Domain.md` (planned) |
| **P4** | Bulk & queue | POST bulk, idempotency, RMQ workers | `../plans/PLAN_P4_BulkQueue.md` (planned) |
| **P5** | History & delivery | GET history, mock gateways, FSM sim | `../plans/PLAN_P5_HistoryDelivery.md` (planned) |
| **P6** | Tests & quality | TZ + E/R scenarios, `make verify` | `../plans/PLAN_P6_TestsQuality.md` (planned) |
| **P7** | Submit | README, Swagger, Postman, public repo | `../plans/PLAN_P7_Submit.md` (planned) |

---

## P0 — ADR draft & traceability

**Goal:** Architecture decisions documented before implementation.

**Scope:**

- ADR 0001–0008 in **draft**
- [`../dev/TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md)
- [`../dev/PACKAGES_RESEARCH.md`](../dev/PACKAGES_RESEARCH.md) — operator lock:
  - `vladimir-yuldashev/laravel-queue-rabbitmq` v15
  - `darkaonline/l5-swagger` + Postman collection
- [`ARCHITECTURE.md`](./ARCHITECTURE.md) diagrams

**Exit criteria:**

- [x] ADR 0001–0008 draft in repo (Pass 1 sync 2026-06-10)
- [x] Packages locked
- [x] `docker-compose.yml` worker `--tries=5/3` + `CACHE_STORE=redis` (Pass 2 B1, 2026-06-11)

**Status:** P0 done; Pass 2 complete.

---

## P1 — Docs sync & architect gate prep

**Goal:** Single canon in git; ready for anonymous architect review.

**Scope:**

- Pass 1 + **Pass 2** sync (ADR, RULE, handoff README/AGENT_NEXT_SESSION/skill, ADR 0008 test tiers)
- This roadmap + [`REVIEW_Architect_CTO_ADR.md`](./REVIEW_Architect_CTO_ADR.md)
- Phase plan stubs `../plans/PLAN_P2..P7.md`

**Exit criteria:**

- [x] All ADR reflect chat decisions (Pass 1 sync)
- [x] REVIEW checklist complete → **Accepted** (2026-06-10)
- [x] `../plans/PLAN.md` links roadmap

**Status:** **done** (gate Accepted; IMPR P0/P1 → ADR Amendments).

---

## P2 — Environment

**Goal:** One-command stack; empty Laravel 12 app boots.

**Prerequisites:** ADR **Accepted** ([`REVIEW_Architect_CTO_ADR.md`](./REVIEW_Architect_CTO_ADR.md)).

**Scope:**

- Verify [`../../docker-compose.yml`](../../docker-compose.yml) — PHP 8.4, postgres, redis, rabbitmq, nginx, workers (tx `--tries=5`, mkt `--tries=3`)
- **Makefile** per ADR 0006: `up`, `down`, `migrate`, `test`, `lint`, `verify`
- Laravel 12 skeleton, `.env.example`:
  - `CACHE_STORE=redis`
  - `QUEUE_CONNECTION=rabbitmq`
  - `SENTRY_LARAVEL_DSN=` (empty)
  - `IDEMPOTENCY_REDIS_FALLBACK_PG=false`
- Composer packages (locked list in PACKAGES_RESEARCH)
- Folder layout per ADR 0007: `Domain/`, `Application/`, `Infrastructure/`
- `docs/ops/RUNBOOK.md` draft · [`docs/ops/FAILURE_MODES.md`](../ops/FAILURE_MODES.md) (failure matrix)

**Exit criteria:**

- [ ] `make up` — all services healthy (WSL)
- [ ] `make migrate` — empty schema or welcome migration
- [ ] `make pint` passes on skeleton
- [ ] Sentry no-op without DSN
- [ ] README «quick start» черновик (финал — P7 [IMPR-NS-03-T1](../improve/IMPR-NS-03_Submit_README_Tasks.md))

**Out of scope:** business API, domain migrations.

---

## P3 — Domain & database

**Goal:** Schema and ports; no HTTP yet.

**Scope:**

- Migrations: `subscribers`, `notification_batches`, `notifications`, `failed_jobs` (Laravel default)
- Domain enums: `Channel`, `Priority`, `NotificationStatus`
- Port interfaces: gateways, repository, idempotency, queue, cache, clock
- `declare(strict_types=1)` on all new PHP
- `subscribers`: `id`, `channel`, `channel_address` per ADR 0004 **A1**; indexes per **A5**

**Exit criteria:**

- [ ] `make migrate` creates ADR 0004 schema
- [ ] PHPStan passes on Domain/Application skeleton
- [ ] Unit tests for FSM / enum transitions (optional slice)

**ADR:** 0004, 0007, 0008.

---

## P4 — Bulk API & queue

**Goal:** TZ bulk send + priority lanes + idempotency.

**Scope:**

- `POST /api/notifications/bulk` — FormRequest, `Idempotency-Key`, `request_uuid` middleware
- `BulkSendNotificationsHandler` (Application)
- Redis idempotency + PG unique; replay same response
- Dispatch to `notifications.transactional` | `notifications.marketing`
- `SendNotificationJob` — retry policy per lane, gateway mock, status `queued` → `sent`
- Integration tests: scenarios 1, 2, 5 + E1–E3, R1 (partial)

**Exit criteria:**

- [ ] Bulk enqueues per recipient; transactional bypasses marketing backlog (test 2)
- [ ] Idempotent duplicate returns same batch (test 5)
- [ ] Workers process jobs; mock gateway invoked
- [ ] Logs contain `request_uuid`

**ADR:** 0002, 0003, 0005, 0008.

---

## P5 — History & delivery simulation

**Goal:** Subscriber history API + full FSM.

**Scope:**

- `GET /api/subscribers/{id}/notifications` — pagination per ADR 0004 **A6** (`page`, `per_page`, `sort`)
- `ProcessNotificationSend` + delivery simulator job (`sent` → `delivered` | `dropped`)
- Mock gateway: transient/permanent failure modes for retry tests
- Status history in API matches TZ four states

**Exit criteria:**

- [ ] GET returns history with statuses (test 3)
- [ ] Retry transient → success (TZ test 4)
- [ ] Mock delivery sim: `sent` → `delivered` | `dropped`

**Tests R2/R3** (permanent drop, `failed_jobs`) — post-MVP tier; implementation in P5, tests optional until P6 stretch.

**ADR:** 0004, 0003, 0008.

---

## P6 — Tests & quality gate

**Goal:** Submit-ready automated verification.

**Test scope (operator 2026-06-10 — variant A):**

| Tier | Scenarios | Required for P7 submit? |
|------|-----------|-------------------------|
| **Submit bar** | TZ **1–5** + `make verify` | **yes** |
| **Post-MVP wins** | E1–E3, R2–R3 | no (before P7 if time) |
| **Deferred** | E6, R4 | no (unless extra time) |

**Scope:**

- `make verify` = `lint` + `test` (TZ 1–5) + `test-parallel` (unit)
- Log assertion `request_uuid` — at least one path (post-MVP or TZ #1)
- OpenAPI / l5-swagger route

**Exit criteria (submit):**

- [ ] TZ scenarios 1–5 green via `make test`
- [ ] `make verify` green in Docker
- [ ] Test artifact per `RULE_Test_Artifacts.md`
- [ ] Swagger UI loads (local)

**Stretch (not blocking submit):** E1–E3, R2–R3.

**ADR:** 0006, docs/coding-standard.

---

## P7 — Submit

**Goal:** TZ deliverables for employer.

**Scope:**

- README: `docker-compose up`, Makefile, env vars — [IMPR-NS-03](../improve/IMPR-NS-03_Submit_README_Tasks.md); Sentry, `queue:failed` в ops
- Swagger + [`../api/postman/`](../api/postman/) collection (create dir)
- Public GitHub/GitLab remote (operator TBD)
- Final architect self-review against REVIEW checklist

**Exit criteria:**

- [ ] Reviewer can clone → `make up` → `make verify` → call bulk API
- [ ] OpenAPI + Postman linked in README
- [ ] No secrets in repo

---

## Dependencies & parallelism

```text
P0 ──► P1 ──► [ADR Accepted] ──► P2 ──► P3 ──► P4 ──► P5
                                      └──► P6 (start after P4 smoke tests)
P5 ──► P6 ──► P7
```

- **P6** may start integration tests incrementally from **P4** (TDD).
- **P7** docs can draft README during P6.

---

## Stack summary (locked)

| Layer | Choice |
|-------|--------|
| Framework | Laravel **12** |
| PHP | **8.4** (Docker) |
| DB | PostgreSQL |
| Broker | RabbitMQ (`laravel-queue-rabbitmq` v15) |
| Cache | Redis (`CACHE_STORE=redis`) |
| API docs | l5-swagger + Postman |
| Quality | Pint, PHPStan L5, Rector, ParaTest |
| Observability | `request_uuid` logs + optional Sentry |

---

## Open items (non-blocking)

Detail and priorities: [`../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md`](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md) (`IMPR-NS-01`).

| Item | Target phase |
|------|----------------|
| Pagination contract (offset/limit) | P5 PLAN (0004 A6 deferred) |
| ~~HTTP 200 vs 202 bulk response~~ | **done** — ADR 0004 A2 |
| ~~Max recipients / body size~~ | **done** — ADR 0004 A4 |
| ~~Outbox / `afterCommit` (PG → RMQ)~~ | **done** — ADR 0003 A1 (`afterCommit`; outbox post-MVP) |
| ~~Subscriber `channel_address`~~ | **done** — ADR 0004 A1 |
| Idempotency race matrix | **done** — ADR 0003 A3 |
| Exactly-once business definition | **done** — ADR 0003 A2 |
| Batch atomicity 422 | **done** — ADR 0004 A3 |
| DB indexes | **done** — ADR 0004 A5 |
| Public repo URL | P7 operator |
| Rate limiting | out of MVP |
| **Ops:** `docs/ops/` structure (README, RUNBOOK) | P2 · [IMPR-NS-02-T1](../improve/IMPR-NS-02_Ops_Runbook_Tasks.md) |
| **Submit README** (clone → `make up`, API links) | P7 · [IMPR-NS-03](../improve/IMPR-NS-03_Submit_README_Tasks.md) |
| **Troubleshooting runbook** | P2/P6 · [IMPR-NS-02-T2](../improve/IMPR-NS-02_Ops_Runbook_Tasks.md) |

---

## Related

- Master plan: [`../plans/PLAN.md`](../plans/PLAN.md)
- Traceability: [`../dev/TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md)
- Improve backlog: [`../improve/README.md`](../improve/README.md) · [IMPR-NS-01 TZ/ADR gap analysis](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md)
- Readiness: [`STATUS_Project_Readiness.md`](./STATUS_Project_Readiness.md)
- Handoff: [`../snapshots/2026-06-11_notification-service_context_snapshot.md`](../snapshots/2026-06-11_notification-service_context_snapshot.md)
