# IMPR-NS-02 — Ops & troubleshooting runbook (tasks)

**Status:** **done** (2026-06-11)  
**Priority:** Should (P2–P6; не блокирует scaffold, нужно для submit README и ops-зрелости)  
**Date:** 2026-06-11  
**Roadmap:** P2 [`RUNBOOK.md`](../ops/RUNBOOK.md) · [`FAILURE_MODES.md`](../ops/FAILURE_MODES.md) already exists

---

## Task 1 — Создать `docs/ops/` (структура ops)

**ID:** `IMPR-NS-02-T1`  
**Status:** **partial** — [`FAILURE_MODES.md`](../ops/FAILURE_MODES.md) done 2026-06-11

**Goal:** единая ops-зона в репозитории для публичного submit (без `docs/prompt-rules/`).

### Scope

| Artifact | Status | Notes |
|----------|--------|-------|
| [`docs/ops/FAILURE_MODES.md`](../ops/FAILURE_MODES.md) | done | матрица отказов и реакций |
| [`docs/ops/README.md`](../ops/README.md) | **todo** | индекс ops-доков |
| [`docs/ops/RUNBOOK.md`](../ops/RUNBOOK.md) | **todo** | day-2: `make up`, migrate, workers, logs (ADR 0006) |
| Ссылка в корневом `README.md` | **todo** | секция Ops / Troubleshooting — см. [IMPR-NS-03-T1](./IMPR-NS-03_Submit_README_Tasks.md) (P7) |
| Ссылка в ADR 0006 | partial | FAILURE_MODES linked |

### Exit criteria

- [ ] `docs/ops/README.md` — оглавление ops
- [ ] `docs/ops/RUNBOOK.md` — черновик operational runbook (не troubleshooting)
- [ ] Корневой README ссылается на `docs/ops/`
- [ ] ROADMAP P2 exit: ops docs перечислены

**Target phase:** **P2** (вместе с Makefile verify)

---

## Task 2 — Runbook troubleshooting

**ID:** `IMPR-NS-02-T2`  
**Status:** **open**

**Goal:** пошаговый troubleshooting для проверяющего и оператора — симптом → диагностика → действие.

### Scope (содержание)

| Симптом | Раздел |
|---------|--------|
| Bulk **503** `idempotency_store_unavailable` | Redis down, fallback flag |
| Batch **queued**, статус не двигается | stuck dispatch, workers, RMQ depth |
| Transactional ждёт за marketing | priority lanes (должно не воспроизводиться — sanity check) |
| Много **dropped** | gateway permanent, invalid address |
| Jobs в **`failed_jobs`** | `queue:failed`, retry policy |
| **`make up` / health** | compose, WSL, порты 8081/15672 |
| Redis / PG / RMQ недоступны | dependency failure playbook |

### Формат

- Отдельный файл **[`docs/ops/RUNBOOK_TROUBLESHOOTING.md`](../ops/RUNBOOK_TROUBLESHOOTING.md)** **или** раздел в `RUNBOOK.md` § Troubleshooting
- Перекрёстные ссылки на [`FAILURE_MODES.md`](../ops/FAILURE_MODES.md) (теория) → runbook (практика)
- Команды через **Makefile** / `docker compose` (ADR 0006)

### Exit criteria

- [ ] Минимум 5 сценариев: stuck queued, 503 Redis, failed_jobs, worker down, compose unhealthy
- [ ] Каждый сценарий: **симптом → проверка → fix → verify**
- [ ] Ссылка из корневого README и `docs/ops/README.md`

**Target phase:** **P2** (черновик) · **P6** (после интеграционных тестов — уточнить реальными командами)

---

## Dependencies

```text
FAILURE_MODES.md (done) → RUNBOOK.md → RUNBOOK_TROUBLESHOOTING
P2 Makefile + make up verify → команды в runbook актуальны
```

## Related

- [`IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md`](./IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md) §8 Ops
- [`../roadmap/ROADMAP_Notification_Service.md`](../roadmap/ROADMAP_Notification_Service.md) P2, P7

**Last-updated:** 2026-06-11
