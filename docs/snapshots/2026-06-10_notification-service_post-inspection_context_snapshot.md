# Context snapshot — Notification Service `132849981` — 2026-06-10 (post-inspection / skills)

**Scope:** MVP complete; ADR Should/Nice gaps closed; `make verify` green (**27 tests**); PHPStorm inspection triaged; skills + handoff updated. **No git commit** — operator review → commit → P7 public repo.

**Project root (WSL):** `/mnt/d/projects/learning/practice/vacancy_132849981_notification_service`  
**Branch:** `NOTIFY-SERVICE`

## Progress

| Metric | Value | Notes |
|--------|-------|-------|
| Roadmap execution (P0–P7) | **~90%** | P7 submit packaging partial |
| MVP code | **~97%** | hexagonal ports, stretch tests, bulk A4 |
| Quality gate | **100%** | `make verify` green |
| PHPStorm (scoped) | **advisory** | 0 actionable app WARNING; 14 false PSR-4 on tests (P1 IDE) |
| ADR ↔ code | **~97%** | see [`TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md) |

```mermaid
flowchart LR
  P0[P0 ADR] --> P1[P1 Gate]
  P1 --> P2[P2 Env]
  P2 --> P3[P3 Domain]
  P3 --> P4[P4 Bulk]
  P4 --> P5[P5 History]
  P5 --> P6[P6 Quality]
  P6 --> P7[P7 Submit]
  P6 --> INS[Inspections triaged]

  style P0 fill:#2d6a4f,color:#fff
  style P1 fill:#2d6a4f,color:#fff
  style P2 fill:#2d6a4f,color:#fff
  style P3 fill:#2d6a4f,color:#fff
  style P4 fill:#2d6a4f,color:#fff
  style P5 fill:#40916c,color:#fff
  style P6 fill:#52b788,color:#000
  style INS fill:#52b788,color:#000
  style P7 fill:#e9c46a,color:#000
```

## Current status

| Area | State |
|------|--------|
| ТЗ | [`docs/source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md) |
| ADR | 0001–0008 Accepted + amendments |
| Plan | [`docs/plans/PLAN.md`](../plans/PLAN.md) |
| Application | Hexagonal MVP — ports/adapters, no facades in handlers |
| Tests | **27** — TZ 1–5, E1–E3, R2/R3, E6/E7, A4, IST, unit |
| Inspections | [`inspections/`](../../inspections/) + `make inspect-report` |
| IDE setup | [`docs/dev/PHPSTORM.md`](../dev/PHPSTORM.md) — P1 pending operator |
| Git | Large WIP **uncommitted** |

## Verified (evidence)

| Check | Result |
|-------|--------|
| `make verify` | exit 0 — audit, pint, phpstan L5, rector, test, test-parallel |
| PHPUnit / ParaTest | **27 passed** each |
| `parse_report.py` (scoped) | 115 issues; **0** actionable WARNING in `app/` |
| Inspection export | 16 XML (clean scope, no CSS/vendor) |

### Test matrix

| Tier | Scenarios | Status |
|------|-----------|--------|
| Submit bar | TZ **1–5** | green |
| Post-MVP | **E1–E3** | green |
| Stretch | **R2, R3, E6, E7** | green |
| ADR A4 bulk limits | max 1000, body 4096, distinct ids | green |
| IST job policy | `InvalidStatusTransition` → `fail()`, not drop | green |
| Unit | FSM, fingerprint, `SendNotificationJob` policy | green |

### PHPStorm triage (latest export)

| Fixed in code | Was |
|---------------|-----|
| `PhpClassCanBeReadonly` | 7 → **0** |
| `PhpInconsistentReturnPoints` (`bootstrap/app.php`) | 3 → **0** |
| `PhpUndefinedField` (Eloquent) | 6 → **0** |
| Remaining WARNING | 14× PSR-4 on `tests/` — **P1 IDE** |
| Noise | unhandled exceptions (ADR 0008), PhpUnused, duplicate Controller |

## Architecture snapshot

| Layer | Key pieces |
|-------|------------|
| Domain | FSM, exceptions, value objects |
| Application | `BulkSendHandler`, `SendNotificationHandler`, `GetSubscriberNotificationsHandler`, `NotificationFailedHandler` |
| Ports | `NotificationQueue`, `UnitOfWork`, `NotificationLogger`, `ErrorReporter` |
| Infrastructure | Eloquent repos, `RedisIdempotencyStore`, recording gateways |
| Jobs | `SendNotificationJob` — `$timeout=90`, category `$backoff`, IST catch |
| HTTP | bulk POST, subscriber GET history |
| Exceptions | `bootstrap/app.php` — `dontReport` client errors, 409 warning |

## Laravel pitfalls (locked)

| Pitfall | Correct approach |
|---------|------------------|
| `SendNotificationJob::failed(Throwable, Handler)` | Laravel does not DI second arg — `resolve(NotificationFailedHandler::class)` |
| `config/rector.php` | Breaks boot — use `bootstrap/rector.php` |
| R3 max-tries test | `travel()` between backoff delays; `queue.database` |
| Compose names | `notification_service_*` — not `vacancy_*` |

## Remaining work (ordered)

1. **Operator:** P1 PHPStorm (Test Sources Root) — optional green IDE report
2. **Code review** + Q&A
3. **Git commit** — on operator request (`type(NOTIFY-SERVICE): summary`)
4. **P7** public submit repo + CV URL
5. Deferred: GET pagination A6, `/ready`, `CacheStore`/`HttpClient`/`Clock` ports

## Blockers

- None for local dev / `make verify`
- Submit: review → commit → public remote

## Prompt-rules / skills delta (this session)

| File | Change |
|------|--------|
| `.cursor/skills/phpstorm-inspections/SKILL.md` | **new** — export, parse, triage |
| `.cursor/skills/laravel-stack-practice/SKILL.md` | 27 tests, pitfalls, ports, inspect-report |
| `.cursor/skills/notification-integration-tests/SKILL.md` | full matrix, A4/IST/R3 notes |
| `.cursor/skills/practice-project-lifecycle/SKILL.md` | ~97% MVP, inspections, `docs/plans/` |
| `.cursor/skills/wsl-shell-execution/SKILL.md` | `make inspect-report` |
| `docs/prompt-rules/SKILL_PHPStorm_Inspections.md` | **new** |
| `docs/prompt-rules/SKILL_Notification_Integration_Tests.md` | stretch done, 27 tests |
| `docs/prompt-rules/INDEX.md` | inspection skill + handoff pointer |
| `AGENT_NEXT_SESSION.md` | post-inspection handoff |
| `docs/snapshots/INDEX.md`, `MASTER_SUMMARY.md` | latest → this file |

## Paste into chat

```text
Канон: @docs/prompt-rules/AGENT_START.md @docs/prompt-rules/INDEX.md @AGENT_NEXT_SESSION.md
Handoff: @docs/snapshots/2026-06-10_notification-service_post-inspection_context_snapshot.md
ТЗ: @docs/source/TEST_ASSIGNMENT.md
Inspections: @inspections/README.md @.cursor/skills/phpstorm-inspections/SKILL.md
Задача: review → commit по запросу → P7 public repo
```
