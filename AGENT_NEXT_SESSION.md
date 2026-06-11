# AGENT_NEXT_SESSION — Notification Service `132849981`

Быстрый старт следующей сессии (дополняет [`docs/snapshots/`](docs/snapshots/INDEX.md), не заменяет полный snapshot).

**Last-updated:** 2026-06-11 (repo layout + IMPR-NS-03)

## Paste into chat

```text
Канон: @docs/prompt-rules/AGENT_START.md @docs/prompt-rules/INDEX.md @docs/prompt-rules/LOCAL_CONTEXT.md @AGENT_NEXT_SESSION.md
Handoff: @docs/snapshots/2026-06-11_notification-service_context_snapshot.md
Layout: @docs/dev/REPO_LAYOUT.md
ТЗ: @docs/source/TEST_ASSIGNMENT.md
ADR: @docs/adr/README.md
Roadmap: @docs/roadmap/ROADMAP_Notification_Service.md
План: @plans/PLAN.md
Задача: P2 — Makefile, .env.example (compose), make up verify
```

## Статус одной строкой

**ADR Accepted.** Laravel 12 skeleton **в git**. Repo layout: app-only Docker mounts, `docs/prompt-rules/` gitignored. **P2 next:** Makefile + `make up`. Submit README — **P7** ([IMPR-NS-03](docs/improve/IMPR-NS-03_Submit_README_Tasks.md)).

## Первые действия

1. [`docs/prompt-rules/LOCAL_CONTEXT.md`](docs/prompt-rules/LOCAL_CONTEXT.md)
2. `cp .env.example .env` → `Makefile` per ADR 0006 → `make up` (WSL)
3. `.env.example`: pgsql + redis + rabbitmq; composer rabbitmq driver

## Не делать

- Submit README в корне — до P7 (IMPR-NS-03)
- Domain/bulk API — до P2 verify
