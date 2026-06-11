# Context snapshot — Notification Service `132849981` — 2026-06-11 (session 2)

**Scope:** repo layout (app vs docs vs Docker), path canon `docs/prompt-rules/`, IMPR-NS-03 submit README backlog.  
**Project root (WSL):** `/mnt/d/projects/learning/practice/vacancy_132849981_notification_service`  
**Branch:** `NOTIFY-SERVICE`  
**Readiness:** [`../roadmap/STATUS_Project_Readiness.md`](../roadmap/STATUS_Project_Readiness.md)

## Progress (percentages)

| Metric | % |
|--------|---|
| Roadmap execution (P0–P7) | **~28%** (+ repo layout, L12 skeleton committed) |
| MVP delivery (effort-weighted) | **~22%** |
| ADR quality & completeness | **8 / 10** |
| ADR ↔ TZ alignment | **9 / 10** |

## Current status

| Area | State |
|------|--------|
| ТЗ | [`docs/source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md) |
| ADR | 0001–0008 **Accepted** |
| Laravel skeleton | **Committed** (`fa7fee1`) — vendor gitignored |
| `docker-compose.yml` | Selective Laravel bind-mounts; `.env` mount; nginx volumes explicit; `docker compose config` **OK** |
| `.dockerignore` | `docs/`, `plans/`, `.cursor/`, `.idea/`, `docker/` excluded from build context |
| Agent canon | `docs/prompt-rules/` — **gitignored**, not in container |
| `docs/dev/REPO_LAYOUT.md` | **Added** — zones table |
| `Makefile` | **Нет** (P2) |
| `.env.example` | Default Laravel sqlite — **needs ADR compose values** (P2) |
| Submit README (ТЗ п. 2) | **Нет** — backlog [IMPR-NS-03](../improve/IMPR-NS-03_Submit_README_Tasks.md), target P7 |
| `make up` verify | **Not run** this session |

## Operator decisions (locked)

- Public submit: clone → `make up` or `docker compose up` per README (P7).
- `docs/prompt-rules/` local only; not in Docker image/mounts.
- TZ submit bar variant A; trace `request_uuid`.
- Commits: operator asks; convention `type(NOTIFY-SERVICE): summary`.

## Verified this session

- `docs/prompt-rules/` on disk; root `prompt-rules/` removed.
- `docker compose config --quiet` passes (WSL).
- Path refs updated in AGENTS, README, `.cursor/`, `docs/adr`, `docs/roadmap`, `plans/`.

## Remaining work (ordered)

1. **P2** — `Makefile` (ADR 0006), `.env.example` (pgsql/redis/rmq), `make up` smoke, rabbitmq composer package (workers need it).
2. **P3–P6** — domain, API, tests per ROADMAP.
3. **P7** — submit README + Swagger/Postman ([IMPR-NS-03](../improve/IMPR-NS-03_Submit_README_Tasks.md)).
4. **IMPR-NS-02** — `docs/ops/RUNBOOK.md`.

## Blockers

- **Workers:** `queue:work rabbitmq` without `vladimir-yuldashev/laravel-queue-rabbitmq` (or ADR package) — workers fail on fresh `up` until P2 packages.
- **`.env`:** must exist before `up` (`cp .env.example .env`) — bind-mount file.

## Uncommitted changes (this session)

`.dockerignore`, `docker-compose.yml`, `.gitignore`, `docs/dev/REPO_LAYOUT.md`, path canon updates, `docs/improve/IMPR-NS-03_*`, ROADMAP/IMPR index, snapshot/skills.

## Prompt-rules / skills delta

| File | Change |
|------|--------|
| `.cursor/skills/laravel-stack-practice/SKILL.md` | Repo layout overlay: `.dockerignore`, selective mounts, `.env` |
| `.cursor/skills/practice-project-lifecycle/SKILL.md` | `docs/prompt-rules/`, REPO_LAYOUT, IMPR-NS-03 |
| `docs/prompt-rules/SKILL_Session_Handoff.md` | Repo zones, submit README pointer |
| `docs/prompt-rules/INDEX.md` | REPO_LAYOUT + IMPR-NS-03 in handoff table |

## Canon entrypoints

```text
Канон: @docs/prompt-rules/AGENT_START.md @docs/prompt-rules/INDEX.md @docs/prompt-rules/LOCAL_CONTEXT.md
Handoff: @docs/snapshots/2026-06-11_notification-service_context_snapshot.md
Layout: @docs/dev/REPO_LAYOUT.md
ТЗ: @docs/source/TEST_ASSIGNMENT.md
ADR: @docs/adr/README.md
План: @plans/PLAN.md
Improve: @docs/improve/IMPR-NS-03_Submit_README_Tasks.md
Задача: P2 — Makefile, .env.example, make up verify
```

**Last-updated:** 2026-06-11 (repo layout + IMPR-NS-03 + skills)
