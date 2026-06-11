# Context snapshot — Notification Service `132849981` — 2026-06-11 (pre-submit / code review)

**Scope:** MVP implemented; `make verify` green; Swagger + ops docs + submit README draft; **no git commit** yet — operator review next.  
**Project root (WSL):** `/mnt/d/projects/learning/practice/vacancy_132849981_notification_service`  
**Branch:** `NOTIFY-SERVICE`  
**Readiness panel (stale):** [`../roadmap/STATUS_Project_Readiness.md`](../roadmap/STATUS_Project_Readiness.md) — update after commit

## Progress

| Metric | Value | Notes |
|--------|-------|-------|
| Roadmap execution (P0–P7) | **~85%** | P7 submit packaging partial |
| MVP code | **~90%** | API, workers, idempotency, tests |
| Quality gate | **100%** | `make verify` green (2026-06-11 session) |
| ADR quality | **8 / 10** | unchanged |
| ADR ↔ TZ | **9 / 10** | unchanged |

```mermaid
flowchart LR
  P0[P0 ADR] --> P1[P1 Gate]
  P1 --> P2[P2 Env]
  P2 --> P3[P3 Domain]
  P3 --> P4[P4 Bulk]
  P4 --> P5[P5 History]
  P5 --> P6[P6 Quality]
  P6 --> P7[P7 Submit]

  style P0 fill:#2d6a4f,color:#fff
  style P1 fill:#2d6a4f,color:#fff
  style P2 fill:#2d6a4f,color:#fff
  style P3 fill:#2d6a4f,color:#fff
  style P4 fill:#2d6a4f,color:#fff
  style P5 fill:#40916c,color:#fff
  style P6 fill:#52b788,color:#000
  style P7 fill:#e9c46a,color:#000
```

## Current status

| Area | State |
|------|--------|
| ТЗ | [`docs/source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md) |
| ADR | 0001–0008 **Accepted** + Amendments 0003/0004 |
| Docker / compose | **Verified** — `notification_service_*`, `make up` green |
| Application | Hexagonal MVP — bulk API, history, jobs, Redis idempotency |
| Swagger | l5-swagger 11 — `:8081/api/documentation` |
| Ops docs | RUNBOOK + TROUBLESHOOTING + FAILURE_MODES |
| README | Submit-first draft (Quick Start, API, curl, ops links) |
| Postman | `docs/api/postman/notification-service.json` |
| `composer.json` | `notification-service/notification-service`, description `Notification service` |
| Git | **~98 files changed, not committed** — operator review → then commit |

## Verified this session (evidence)

| Check | Result |
|-------|--------|
| `make verify` | **exit 0** — audit + pint + phpstan L5 + rector + test + test-parallel |
| `composer audit` | No security vulnerability advisories |
| `make test` | **17 passed** (PHPUnit sequential) |
| `make test-parallel` | **17 passed** (ParaTest, 4 workers) |
| `make migrate` | Nothing to migrate (domain schema applied) |
| Swagger UI | `curl :8081/api/documentation` → **200** |
| OpenAPI JSON | `:8081/docs/api-docs.json` — Notification Service API |

### Test matrix (submit)

| Tier | Scenarios | Status |
|------|-----------|--------|
| Submit bar | TZ **1–5** | green |
| Post-MVP | **E1–E3** (400/422/404) | green |
| Stretch | R2/R3, E6/E7 | not implemented |
| Unit | FSM + IdempotencyFingerprint | green |

## Operator decisions (locked)

- Compose: **`notification_service_*`** — do not revert to `vacancy_*`.
- Commits: **only when operator asks**; format `type(NOTIFY-SERVICE): summary`.
- `docs/prompt-rules/` — gitignored, not in container.
- Quality configs in **bind-mounted** paths: `config/phpstan.neon`, `bootstrap/rector.php` (not root `rector.php` in container; not `config/rector.php` — breaks Laravel boot).
- Mermaid in chat/docs: gradient style — [`.cursor/rules/mermaid-gradient-style.mdc`](../../.cursor/rules/mermaid-gradient-style.mdc).

## Architecture snapshot (code)

| Layer | Key paths |
|-------|-----------|
| Domain | `app/Domain/Notification/*`, exceptions, FSM |
| Application | `BulkSendHandler`, `SendNotificationHandler`, `GetSubscriberNotificationsHandler` |
| Infrastructure | Eloquent repos, `RedisIdempotencyStore`, recording gateways |
| HTTP | `POST /api/notifications/bulk`, `GET /api/subscribers/{id}/notifications` |
| Jobs | `SendNotificationJob`, `SimulateDeliveryJob` |
| Idempotency | Redis `SET NX EX` + `DB::afterCommit`; tests use `memory` |

## Remaining work (ordered)

1. **Operator code review** + Q&A (current step).
2. **Git commit** — on operator request.
3. **Public submit repo** + URL in CV.
4. Optional stretch: R2/R3 tests, GET pagination (ADR 0004 A6), E6/E7, sync `PLAN.md` / `STATUS_Project_Readiness.md`.

## Blockers

- **Нет** для локальной разработки и verify.
- Submit blocked on: review → commit → public remote.

## Uncommitted changes (git facts)

Branch `NOTIFY-SERVICE`; large WIP: `app/`, `tests/`, `config/`, `bootstrap/rector.php`, `composer.json`/`lock`, `Makefile`, `README.md`, `docs/ops/*`, `docs/api/postman/*`, `.cursor/skills/*`, OpenAPI classes, migration, routes, quality tooling. **Not committed.**

## Prompt-rules / `.cursor/skills` delta

| File | Change |
|------|--------|
| `.cursor/skills/laravel-stack-practice/SKILL.md` | P6 verify, swagger, audit, quality paths |
| `.cursor/skills/notification-integration-tests/SKILL.md` | Test matrix, verify gate, handoff pointer |
| `.cursor/skills/practice-project-lifecycle/SKILL.md` | Phase P3–P6 done; P7 partial |
| `.cursor/skills/wsl-shell-execution/SKILL.md` | `make audit`, full verify |
| `.cursor/rules/mermaid-gradient-style.mdc` | Gradient Mermaid (operator preference) |
| `AGENT_NEXT_SESSION.md` | Pre-submit / review handoff |
| `docs/snapshots/INDEX.md` | Latest → this file |
| `docs/snapshots/MASTER_SUMMARY.md` | Pre-submit summary |

## Canon entrypoints — next session

```text
Канон: @docs/prompt-rules/AGENT_START.md @docs/prompt-rules/INDEX.md @AGENT_NEXT_SESSION.md
Handoff: @docs/snapshots/2026-06-11_notification-service_pre-submit_context_snapshot.md
Layout: @docs/dev/REPO_LAYOUT.md
ТЗ: @docs/source/TEST_ASSIGNMENT.md
ADR: @docs/adr/README.md
README: @README.md
Задача: code review → вопросы оператора → commit по запросу → public push (P7)
```

**Last-updated:** 2026-06-11 (pre-submit, post Swagger/ops/verify)
