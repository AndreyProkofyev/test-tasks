# IMPR-NS-03 — Submit README (clone → `make up`)

**Status:** **partial** — README/Swagger/Postman draft; public repo pending  
**Priority:** Must (P7 submit; черновик секций — с P6)  
**Date:** 2026-06-11  
**TZ:** [`../source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md) — «Как сдавать результат», п. 2  
**Roadmap:** P7 [`ROADMAP_Notification_Service.md`](../roadmap/ROADMAP_Notification_Service.md) · `../plans/PLAN_P7_Submit.md` (planned)

---

## Целевое состояние

Публичный репозиторий (GitHub/GitLab). Проверяющий:

```text
git clone <repo-url>
cd <repo>
cp .env.example .env          # если нет make init
make up                       # или: docker compose up -d --build
make migrate                  # после появления domain-миграций
curl http://localhost:8081    # smoke
```

Без `docs/prompt-rules/`, CV-путей и внутренних agent-артефактов в operator-facing части README.

---

## Task 1 — Корневой `README.md` (Quick Start)

**ID:** `IMPR-NS-03-T1`  
**Status:** **open**

**Goal:** выполнить ТЗ п. 2 — пошаговая инструкция запуска через `docker-compose`.

### Scope (содержание)

| Раздел | Notes |
|--------|-------|
| **Требования** | Docker Engine + Docker Compose v2 |
| **Клонирование** | `git clone`, `cd` |
| **Первый запуск** | `cp .env.example .env`; `docker compose up -d --build` **или** `make up` (ADR 0006) |
| **APP_KEY** | `make key-generate` / `docker compose exec app php artisan key:generate` |
| **Миграции** | `make migrate` (когда schema готова) |
| **Проверка** | HTTP `:8081`, RabbitMQ management `:15672` |
| **Тесты** | `make test` / `make verify` (P6+) |
| **Стек** | Laravel, PostgreSQL, RabbitMQ, Redis — одной командой `docker compose up` (ТЗ NFR) |

### Не включать в submit-часть

- `docs/prompt-rules/` (gitignored)
- Пути CV / learning sandbox
- Внутренний статус спринта (P2/P3…)

### Exit criteria

- [ ] README начинается с **Quick Start** (reviewer-first)
- [ ] Документированы оба варианта: `make up` и `docker compose up -d --build`
- [ ] Шаг `cp .env.example .env` явно указан (bind-mount `.env` в compose)
- [ ] Порты и URL сервисов перечислены
- [ ] Ссылка на ops: [`docs/ops/RUNBOOK.md`](../ops/RUNBOOK.md) (IMPR-NS-02)
- [ ] ROADMAP P7 exit: reviewer clone → `make up` без ручных правок кода

**Target phase:** **P7** (финал) · черновик секции допустим в **P6**

---

## Task 2 — API-документация в README (ТЗ п. 3)

**ID:** `IMPR-NS-03-T2`  
**Status:** **open**

**Goal:** ТЗ п. 3 — описание API для тестирования (Swagger / Postman).

### Scope

| Artifact | Status |
|----------|--------|
| OpenAPI (l5-swagger) | planned P4–P6 |
| `docs/api/postman/` collection | planned P7 |
| README § **API** | ссылка на `/api/documentation` и Postman |

### Exit criteria

- [ ] README содержит ссылку на Swagger UI
- [ ] README содержит ссылку на Postman-коллекцию (или инструкцию импорта)
- [ ] Примеры `curl` для bulk + subscriber history (минимум)

**Target phase:** **P7**

---

## Task 3 — Разделение internal vs submit README

**ID:** `IMPR-NS-03-T3`  
**Status:** **open**

**Goal:** один корневой README для публичного repo; внутренняя разработка — через `docs/` (в т.ч. `docs/plans/`), `AGENTS.md`.

### Decision

- Корневой `README.md` = **для проверяющего** (ТЗ submit)
- ADR / roadmap / agent — ссылки в § «Development» или отдельные пути в `docs/`, без перегруза Quick Start

### Exit criteria

- [ ] Quick Start — первый экран README
- [ ] Architecture links — ниже или в `docs/adr/README.md`
- [ ] [`REPO_LAYOUT.md`](../dev/REPO_LAYOUT.md) не дублируется в README (только при необходимости для контрибьюторов)

**Target phase:** **P7**

---

## Dependencies

```text
P2 Makefile + compose verify (IMPR-NS-02) → команды в README актуальны
P2 .env.example (postgres/redis/rmq) → шаг cp .env корректен
P6 make verify green → README может обещать make test
P4+ OpenAPI → IMPR-NS-03-T2
```

## Related

- [`IMPR-NS-02_Ops_Runbook_Tasks.md`](./IMPR-NS-02_Ops_Runbook_Tasks.md) — RUNBOOK, troubleshooting
- [`../adr/0006-ops-makefile.md`](../adr/0006-ops-makefile.md) — Makefile targets
- [`../dev/REPO_LAYOUT.md`](../dev/REPO_LAYOUT.md) — app vs docs в Docker

**Last-updated:** 2026-06-11
