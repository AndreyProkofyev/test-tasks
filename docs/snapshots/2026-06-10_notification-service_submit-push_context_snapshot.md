# Context snapshot — Notification Service `132849981` — 2026-06-10 (submit / push)

**Scope:** MVP ready for public push; `make test` + `make test-parallel` green (**29 tests**); MIT LICENSE; remote configured.

**Project root (WSL):** `/mnt/d/projects/learning/practice/vacancy_132849981_notification_service`  
**Branch:** `NOTIFY-SERVICE`  
**Public remote:** `git@github.com:AndreyProkofyev/test-tasks.git` (origin)

## Progress

| Metric | Value |
|--------|-------|
| MVP code | **~97%** |
| Quality gate | **29/29** PHPUnit + ParaTest (2026-06-10) |
| `/ready` | **done** |
| P7 submit | **commit + push pending** (operator) |

## Verified (evidence)

| Check | Result |
|-------|--------|
| `make test` | **29 passed** (89 assertions) |
| `make test-parallel` | **29 passed** (89 assertions) |
| `curl :8081/ready` | ready — database, redis, rabbitmq ok |
| `git remote origin` | `git@github.com:AndreyProkofyev/test-tasks.git` |

## Git policy (local-only, do not push)

| Path | Reason |
|------|--------|
| `docs/prompt-rules/` | agent canon |
| `AGENT_NEXT_SESSION.md` | session handoff |
| `inspections/` | PHPStorm exports |
| `.env` | secrets |

## Submit artifacts

| Item | Path |
|------|------|
| LICENSE | `LICENSE` (MIT) |
| README | Quick Start, API, ops |
| Ops | `docs/ops/RUNBOOK.md`, `docs/scripts/smoke-e2e.sh` |
| Swagger | `:8081/api/documentation` |
| Postman | `docs/api/postman/notification-service.json` |

## Routes (TZ)

| Method | Path |
|--------|------|
| POST | `/api/notifications/bulk` |
| GET | `/api/subscribers/{id}/notifications` |
| GET | `/up` | liveness |
| GET | `/ready` | readiness (PG + Redis + RMQ) |

## Push workflow (operator)

```bash
cd /mnt/d/projects/learning/practice/vacancy_132849981_notification_service
# stage + commit (see AGENT handoff / chat)
git push -u origin NOTIFY-SERVICE
# or merge to main on GitHub then push main
```

## Deferred (non-blocking)

- GET pagination A6
- `recipients[]` optional field
- Post-MVP ports: CacheStore, HttpClient, Clock

## Prompt-rules / skills delta

| File | Change |
|------|--------|
| `LICENSE` | MIT |
| `.gitignore` | `/inspections/` entire folder |
| Skills | 29 tests, `/ready`, `make smoke`, GitHub remote |
| `docs/snapshots/*` | this file |

## Paste into chat

```text
Handoff: @docs/snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md
Remote: git@github.com:AndreyProkofyev/test-tasks.git
Задача: commit → push NOTIFY-SERVICE
```
