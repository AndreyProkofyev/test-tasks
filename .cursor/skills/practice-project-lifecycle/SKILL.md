---
name: practice-project-lifecycle
description: Lifecycle for notification service practice sandbox — README, PLAN, scaffold, verify, CV boundary. Use when starting or resuming vacancy 132849981 work.
---

# Practice project lifecycle (notification service)

**Full skill:** [`../../../docs/prompt-rules/SKILL_Practice_Project_Lifecycle.md`](../../../docs/prompt-rules/SKILL_Practice_Project_Lifecycle.md)

## When to use

- Resume work on `vacancy_132849981_notification_service`
- Phase planning, submit prep, handoff

## Always also load

- [`../../../docs/prompt-rules/RULE_Project_TZ_Readonly.md`](../../../docs/prompt-rules/RULE_Project_TZ_Readonly.md)
- Local handoff (gitignored): [`../../../AGENT_NEXT_SESSION.md`](../../../AGENT_NEXT_SESSION.md)
- Layout: [`../../../docs/dev/REPO_LAYOUT.md`](../../../docs/dev/REPO_LAYOUT.md)
- Latest handoff: [`../../../docs/snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md`](../../../docs/snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md)

## Pre-commit hygiene (2026-06-10)

| Item | Status |
|------|--------|
| `_scaffold/` | **removed** — was staging only |
| `.gitignore` / `.dockerignore` | aligned with bind-mount model |
| `inspections/` | **local only** — entire folder gitignored |

## Phase status (2026-06-10)

| Phase | Status |
|-------|--------|
| P0–P1 ADR | **done** |
| P2 Environment | **done** |
| P3 Domain & DB | **done** |
| P4 Bulk & queue | **done** (A4 validation) |
| P5 History & delivery | **done** (pagination A6 deferred) |
| P6 Tests & quality | **done** — 29 tests, `make verify` |
| Inspections | P2/P3 code **done**; P1 IDE — operator |
| P7 Submit | **pending** — commit + push `git@github.com:AndreyProkofyev/test-tasks.git` |

## Key artifacts

| Topic | Path |
|-------|------|
| Plan | [`docs/plans/PLAN.md`](../../../docs/plans/PLAN.md) |
| Submit README | [`README.md`](../../../README.md) |
| Traceability | [`docs/dev/TZ_ADR_TRACEABILITY.md`](../../../docs/dev/TZ_ADR_TRACEABILITY.md) |
| Readiness | [`docs/roadmap/STATUS_Project_Readiness.md`](../../../docs/roadmap/STATUS_Project_Readiness.md) |
| PHPStorm | [`docs/dev/PHPSTORM.md`](../../../docs/dev/PHPSTORM.md) |
| Repo layout | [`docs/dev/REPO_LAYOUT.md`](../../../docs/dev/REPO_LAYOUT.md) |
| Inspections | [`inspections/README.md`](../../../inspections/README.md) |
| Snapshots | [`docs/snapshots/INDEX.md`](../../../docs/snapshots/INDEX.md) |

## Git

- Branch: `NOTIFY-SERVICE`
- Remote: `git@github.com:AndreyProkofyev/test-tasks.git`
- Commits: **only when operator asks**
- **Do not push:** `docs/prompt-rules/`, `AGENT_NEXT_SESSION.md`, `inspections/`, `.env`

## Do not

- Copy CV mock snippets into tree
- Commit `vendor/`, `.env`, secrets
- Re-scaffold Docker without reason
