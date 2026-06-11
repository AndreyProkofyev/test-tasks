# Context snapshot — Notification Service `132849981` — 2026-06-10

> **Superseded** by [`2026-06-11_notification-service_context_snapshot.md`](./2026-06-11_notification-service_context_snapshot.md) (multimodel review + Pass 2).

**Scope:** handoff перед паузой; оператор вернётся в следующей сессии.  
**Project root (WSL):** `/mnt/d/projects/learning/practice/vacancy_132849981_notification_service`

## Current status

| Area | State |
|------|--------|
| ТЗ | [`docs/source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md) из PDF |
| ADR | 0001–0004 **Accepted** (2026-06-09) — **ожидает revalidation** по решению оператора |
| `docs/plans/PLAN.md` | Status **Planning** — scaffold не начат |
| Laravel / app code | **Нет** |
| `docker-compose.yml` | Черновик на диске, **не verified** |
| `docs/prompt-rules/` | **48** `.md` — локальный канон + [`SYNC_MANIFEST.md`](../prompt-rules/SYNC_MANIFEST.md) (37 verbatim sync) |
| `LOCAL_CONTEXT.md` | **Нет** (есть только `LOCAL_CONTEXT.example.md`) |
| Public GitHub repo | **TBD** (код в learning tree) |

## Verified facts (evidence)

- PDF ТЗ скопирован и конвертирован в MD (`docs/source/`).
- Prompt-rules синхронизированы из `ai/documents/docs/prompt-rules` + `learning/prompt-rules` (2026-06-10).
- Scaffold **остановлен** по запросу оператора до согласования плана.
- Composer в WSL не найден; `composer create-project` не выполнялся.

## Operator decisions (2026-06-10)

| Topic | Decision |
|-------|----------|
| ADR 0001–0004 | **Пересмотр** (draft → re-Accepted) + пакеты Laravel |
| Repository | **learning tree only**; GitHub позже |
| UI | **Нет** — API + OpenAPI/Postman |
| Logging | `correlation_id` + [`RULE_Logging_Context_Minimum.md`](../prompt-rules/RULE_Logging_Context_Minimum.md) |
| OPS/CLI | **Makefile** + compose wrappers, WSL-first |
| Подход | TDD-first, стенографист (только факты) |

## Plans (Cursor) — not executed

| Plan | Purpose |
|------|---------|
| `tz_pdf_to_md` | **Done** — TEST_ASSIGNMENT.md + README links |
| `sync_prompt-rules_skills` | **Done** — 37 files + INDEX + SYNC_MANIFEST |
| `adr_roadmap_notification` | **Approved, pending execute** — ADR revalidation, roadmap P0–P7, architect gate |

## Remaining work (ordered)

1. Создать `docs/prompt-rules/LOCAL_CONTEXT.md` из example.
2. **Итерация ADR roadmap (P0):** draft ADR 0001–0004, новые 0005 (logging), 0006 (ops/Makefile), `docs/dev/TZ_ADR_TRACEABILITY.md`, `docs/dev/PACKAGES_RESEARCH.md` (Packagist verify, TBD до обсуждения).
3. Обсуждение Laravel-пакетов с оператором (без галлюцинаций).
4. `docs/roadmap/ROADMAP_Notification_Service.md` + architect/CTO review.
5. Фазовые `docs/plans/PLAN_P*.md` — после Accepted ADR.
6. **Только после gate:** P2 Environment (compose, Makefile) → код.

## Blockers

- Нет блокеров от оператора. ADR revalidation и packages research — **следующий шаг по согласованию**.

## Shell incidents

- `composer` not found in WSL host — использовать Docker composer image или PHP в контейнере (см. `SKILL_Composer_Docker_Memory.md`).
- Ранний `docker compose` / `composer create-project` прерваны — не считать verified.

## Canon entrypoints (next session)

```text
Канон: @docs/prompt-rules/AGENT_START.md @docs/prompt-rules/INDEX.md @docs/snapshots/INDEX.md
ТЗ: @docs/source/TEST_ASSIGNMENT.md
ADR: @docs/adr/README.md
План: @docs/plans/PLAN.md
Handoff: @docs/snapshots/2026-06-10_notification-service_context_snapshot.md
Задача: продолжить ADR roadmap (P0) или execute по решению оператора
```

## Prompt-rules delta (this session)

| File | Change |
|------|--------|
| `docs/source/TEST_ASSIGNMENT.md` | created from PDF |
| `README.md`, `docs/plans/PLAN.md`, `AGENTS.md`, `docs/adr/README.md` | TZ + canon links |
| `prompt-rules/SYNC_MANIFEST.md` | created |
| `prompt-rules/INDEX.md` | restructured — local primary |
| `prompt-rules/*` (37 files) | verbatim sync ai + learning |
| `prompt-rules/AGENT_START.md` | local canon template |
| `docs/snapshots/INDEX.md` | created (handoff) |
| `prompt-rules/SKILL_Session_Handoff.md` | created (project handoff skill) |

**Last-updated:** 2026-06-10
