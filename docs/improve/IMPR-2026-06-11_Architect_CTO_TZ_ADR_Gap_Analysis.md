# IMPR — Architect / CTO: пробелы ТЗ и ADR (gap analysis)

**ID:** `IMPR-NS-01`  
**Status:** **partially addressed** — P0/P1 patched in ADR 0003/0004 Amendments (2026-06-11); P2+ items remain backlog  
**Priority:** Should (усиливает submit и ответы на architect review)  
**Date:** 2026-06-11  
**Scope:** Notification Service `132849981` — анализ [`../source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md) vs ADR 0001–0008

**Sources:** [`../source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md) · [`../adr/README.md`](../adr/README.md) · [`../dev/TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md) · [`../roadmap/REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md)

**Related ADR:** [0002](../adr/0002-queue-priority.md) · [0003](../adr/0003-idempotency-reliability.md) · [0004](../adr/0004-domain-api.md) · [0005](../adr/0005-observability-logging.md) · [0006](../adr/0006-ops-makefile.md)

---

## Контекст

ТЗ — skill-check на async + reliability. ADR закрывают **submit bar** и прошли gate. Этот документ фиксирует пробелы **системного дизайна** (highload, distributed systems), которые на проверке обычно добивают уточняющими вопросами.

```mermaid
flowchart TB
  subgraph tz["ТЗ — не сказано явно"]
    T1[Subscriber / contact]
    T2[Auth + rate limits]
    T3[SLO + partial failure]
    T4[Webhooks + compliance]
  end
  subgraph adr_gap["ADR — закрыть до/во время кода"]
    A1[Outbox / afterCommit]
    A2[200 vs 202 + pagination]
    A3[Subscriber address]
    A4[Idempotency races]
  end
  subgraph adr_plus["ADR — усилить для review"]
    B1[Health /ready]
    B2[Worker prefetch]
    B3[Failure diagrams]
    B4[Exactly-once definition]
  end
  tz --> adr_gap
  adr_gap --> adr_plus
```

---

## Индекс по фичам

| Feature | TZ § | ADR | Раздел |
|---------|------|-----|--------|
| Массовая рассылка | bulk API | 0004 | [§1 Bulk send](#1-bulk-send-массовая-рассылка) |
| Приоритезация | transactional vs marketing | 0002 | [§2 Priority lanes](#2-priority-lanes-приоритезация) |
| Статусы и история | FSM, subscriber history | 0004 | [§3 Status & history](#3-status--history-статусы-и-история) |
| Надёжность | at-least-once, retry | 0003 | [§4 Reliability](#4-reliability-надёжность) |
| Идемпотентность | dedup | 0003, 0008 | [§5 Idempotency](#5-idempotency-идемпотентность) |
| Mock gateways | провайдеры-заглушки | 0004, 0007 | [§6 Gateways](#6-gateways-mock-провайдеры) |
| Observability | implicit | 0005 | [§7 Observability](#7-observability) |
| Ops & deploy | docker-compose | 0001, 0006 | [§8 Ops](#8-ops--deploy) |
| Security & compliance | — | — | [§9 Security](#9-security--compliance) |
| Cross-cutting | — | 0007 | [§10 Cross-cutting](#10-cross-cutting-архитектура) |

---

## 1. Bulk send (массовая рассылка)

**ADR:** [0004-domain-api.md](../adr/0004-domain-api.md) · `POST /api/notifications/bulk`

### Упущено в ТЗ

| Пробел | Почему важно |
|--------|--------------|
| Лимиты bulk | Max `recipient_ids[]`, max `body` size — не заданы |
| Частичный успех | Batch атомарный или каждое уведомление независимо? Ответ при 80/20? |
| Одиночная отправка | Только bulk — нет «одно уведомление одному» |
| HTTP семантика | Sync `200` vs async `202` — не определено |
| Версионирование API | `/api/v1/...` не упомянуто |

### Упущено в ADR

| Пробел | Заметка |
|--------|---------|
| **200 vs 202** | Допускается в 0003/0008, решение не зафиксировано (TBD P4) |
| **Batch atomicity** | Один невалидный recipient — весь batch `422` или skip? |
| **Max recipients / body** | Roadmap P4 — не в ADR |

### Улучшения ADR

- Зафиксировать в **0004**: `POST bulk → 202 Accepted`; idempotent replay → `200 OK`.
- Добавить лимиты MVP (например `recipient_ids` ≤ 1000, body ≤ 4 KB) — даже как soft validation.

**Target:** P4 · ADR 0004 patch

---

## 2. Priority lanes (приоритезация)

**ADR:** [0002-queue-priority.md](../adr/0002-queue-priority.md)

### Упущено в ТЗ

| Пробел | Почему важно |
|--------|--------------|
| SLO transactional | «Без задержек» без цифр (p99 &lt; 5s?) |
| Backpressure | Переполнение marketing backlog — поведение не описано |
| Масштабирование | N worker'ов, fair dispatch — не обсуждается |

### Упущено в ADR

| Пробел | Заметка |
|--------|---------|
| **Worker tuning** | prefetch, `--sleep`, горизонтальное масштабирование tx workers |
| **Compose status** | 0002 consequences: «compose unverified» — расходится с gate B1/B2 |

### Улучшения ADR

- Таблица в **0002**: prefetch tx=1 (latency) vs mkt=10 (throughput); max instances.
- Синхронизировать consequences с фактом verify compose.

**Target:** P4 · ADR 0002 patch

---

## 3. Status & history (статусы и история)

**ADR:** [0004-domain-api.md](../adr/0004-domain-api.md) · `GET /api/subscribers/{id}/notifications`

### Упущено в ТЗ

| Пробел | Почему важно |
|--------|--------------|
| Пагинация | «История всех» без cursor/offset/limit/sort |
| Webhook callback | Нет уведомления вызывающему сервису при смене статуса |
| Data retention | Срок хранения body и статусов |
| Ordering | Порядок сообщений одному subscriber |

### Упущено в ADR

| Пробел | Заметка |
|--------|---------|
| **Pagination contract** | «Paginated» без `page`/`per_page`/`sort` (TBD P5) |
| **DeliveredSimulator** | Sync в том же job vs отдельный job/event — не специфицирован |
| **DB indexes** | `(subscriber_id, created_at)`, `status` — не в ADR |

### Улучшения ADR

- **0004**: `?page=&per_page=20&sort=-created_at`.
- Явно: `SimulateDelivery` — отдельный delayed job (ближе к real provider callback).
- Секция indexes в **0004** или migration note в P3.

**Target:** P5 · ADR 0004 patch

---

## 4. Reliability (надёжность)

**ADR:** [0003-idempotency-reliability.md](../adr/0003-idempotency-reliability.md)

### Упущено в ТЗ

| Пробел | Почему важно |
|--------|--------------|
| Exactly-once | Размыто: HTTP, job, gateway или провайдер? |
| TTL в очереди | Сколько marketing может лежать в backlog? |
| Poison messages | Поведение после исчерпания retry — только implicit |

### Упущено в ADR

| Пробел | Заметка |
|--------|---------|
| **Transactional Outbox** | PG insert → RMQ dispatch: crash между шагами → batch `queued`, jobs нет |
| **Exactly-once definition** | Worker check `status === queued` есть; gateway retry + duplicate `send()` не формализован |
| **Reconciliation** | Stuck `queued` старше N минут — нет job/runbook |
| **Circuit breaker** | Только retry; нет degrade при длительном outage gateway |
| **Graceful shutdown** | SIGTERM: дождаться ack или requeue? |

### Улучшения ADR

- Секция **«Consistency boundaries»** в **0003**: `DB::afterCommit()` dispatch (MVP) или outbox table (post-MVP).
- Абзац **exactly-once business**:

  > Не более одного успешного `sent` на `(idempotency_key, subscriber_id)` при любых retry HTTP и worker; transport at-least-once допустим при идемпотентном gateway или dedup по `notification_id` на send.

- Post-MVP note: reconciliation job для `queued` &gt; N min.

**Target:** P4 · ADR 0003 patch (**P0**)

---

## 5. Idempotency (идемпотентность)

**ADR:** [0003](../adr/0003-idempotency-reliability.md) · [0008](../adr/0008-exception-handling.md)

### Упущено в ТЗ

| Пробел | Почему важно |
|--------|--------------|
| Механизм | «Дедубликация» без header, TTL, scope ключа |

### Упущено в ADR

| Пробел | Заметка |
|--------|---------|
| **Race: parallel POST** | Два одновременных запроса с одним `Idempotency-Key` — кто побеждает, что второму до PG commit |
| **Redis ↔ PG consistency** | Порядок SET NX vs INSERT — edge cases |

### Улучшения ADR

- Матрица гонок в **0003**:

  | Сценарий | Поведение |
  |----------|-----------|
  | Parallel same key, same payload | Один winner (PG UNIQUE / Redis NX); второй — replay или 409 до commit |
  | Redis OK, PG fail | Rollback Redis или TTL; fail closed |
  | Replay after TTL expired | Новый batch или 409 — зафиксировать |

**Target:** P4 · ADR 0003 patch (**P0**)

---

## 6. Gateways (mock провайдеры)

**ADR:** [0004](../adr/0004-domain-api.md) · [0007](../adr/0007-hexagonal-architecture.md)

### Упущено в ТЗ

| Пробел | Почему важно |
|--------|--------------|
| Contact resolution | Как SMS/Email channel получает phone/email из subscriber id? |
| Delivery confirmation | «Подтверждено провайдером» — контракт webhook не задан |

### Упущено в ADR

| Пробел | Заметка |
|--------|---------|
| **Subscriber = external id only** | Gateway получает id вместо адреса — разрыв для SMS/Email domain |
| **Gateway idempotency** | Mock всегда ok; real provider — не обсуждается |

### Улучшения ADR

- **0004**: `subscribers.channel_address` (phone/email), upsert при bulk.
- Mock gateway: `send(subscriberId, channelAddress, body)` — порт в **0007**.

**Target:** P3/P4 · ADR 0004 patch (**P0**)

---

## 7. Observability

**ADR:** [0005-observability-logging.md](../adr/0005-observability-logging.md)

### Упущено в ТЗ

| Пробел | Почему важно |
|--------|--------------|
| Метрики | Throughput, queue depth, DLQ rate — только implicit |
| Distributed trace | Нет требования (ADR: no OTel — OK) |

### Упущено в ADR

| Пробел | Заметка |
|--------|---------|
| **Failure-path diagrams** | Только happy path в sequence |
| **Basic metrics** | Нет counters даже log-based |

### Улучшения ADR

- ~~Sequence failure paths~~ → **[`docs/ops/FAILURE_MODES.md`](../ops/FAILURE_MODES.md)** (2026-06-11); optional cross-link in ADR 0005 P6.
- MVP counters (log или Prometheus stub): `notifications_sent_total{channel,priority,status}`.

**Target:** P6 · ADR 0005 patch

---

## 8. Ops & deploy

**ADR:** [0001](../adr/0001-stack-choice.md) · [0006](../adr/0006-ops-makefile.md)

### Упущено в ТЗ

| Пробел | Почему важно |
|--------|--------------|
| Health/readiness | Liveness для оркестрации |
| Runbook инцидентов | Stuck queued, poison message, Redis split-brain |

### Упущено в ADR

| Пробел | Заметка |
|--------|---------|
| **Health endpoints** | `/health`, `/ready` (postgres, redis, rmq) |
| **Rate limiting** | ТЗ: Redis для «контроля лимитов» — ADR/roadmap: out of MVP |

### Улучшения ADR

- Короткая секция в **0006** или отдельный **0009** (operational readiness):
  - `GET /health` → 200
  - `GET /ready` → ping PG + Redis + RMQ
- README: runbook «stuck queued» → reconciliation (post-MVP).

**Target:** P2/P6 · ADR 0006 patch

---

## 9. Security & compliance

**ADR:** нет отдельного ADR

### Упущено в ТЗ

| Пробел | Почему важно |
|--------|--------------|
| AuthN/AuthZ | Кто может слать bulk? |
| PII / retention | Хранение body, GDPR/right-to-be-forgotten |
| Opt-out marketing | Compliance для маркетинговых рассылок |
| Audit trail | Кто инициировал batch, service-id |

### Упущено в ADR

| Пробел | Заметка |
|--------|---------|
| **Security ADR** | Нет API key / internal-only — для test OK, не задокументировано |
| **Rate limiting** | Намёк в ТЗ (Redis limits) — явно out of MVP в roadmap |

### Улучшения ADR

- **Out of scope** в 0001 или короткий **0009-security**: MVP = open API в docker; production = API key / mTLS (post-MVP).
- Ссылка на `RULE_Security_NoSecrets` — уже в 0004/0005; добавить «no auth in MVP by design».

**Target:** docs only · optional ADR 0009

---

## 10. Cross-cutting (архитектура)

**ADR:** [0007-hexagonal-architecture.md](../adr/0007-hexagonal-architecture.md)

### Упущено в ТЗ

| Пробел | Почему важно |
|--------|--------------|
| Масштабирование сервиса | Horizontal scale, multi-region — не для test |

### Упущено в ADR

| Пробел | Заметка |
|--------|---------|
| **Testing adapters** | `NotificationQueue` → sync; `IdempotencyStore` → Array — в skill, не в ADR |
| **ADR format** | `Out of scope` только в 0001; versioning при revalidation |

### Улучшения ADR

- **0007**: таблица test doubles (sync queue, array cache).
- **README ADR**: матрица «TZ gap → ADR decision → post-MVP» (частично в traceability TBD).

**Target:** P3/P6 · ADR 0007 + README patch

---

## Сводная таблица приоритетов

| Приоритет | Действие | Feature | Effort |
|-----------|----------|---------|--------|
| **P0** | Outbox / `afterCommit` в ADR 0003 | Reliability | ~30 min docs |
| **P0** | `channel_address` subscriber в ADR 0004 | Gateways | ~15 min |
| **P1** | Lock 202/200 + pagination в ADR 0004 | Bulk, History | ~20 min |
| **P1** | Idempotency race matrix в ADR 0003 | Idempotency | ~30 min |
| **P2** | Health `/ready` в ADR 0006 | Ops | ~1 h code+docs |
| **P2** | Worker prefetch в ADR 0002 | Priority | docs |
| **P2** | Failure diagrams в ADR 0005 | Observability | docs |
| **P3** | Security ADR stub | Security | docs |

---

## Вердикт

Для **2–3 дневного MVP submit** ADR **достаточны** (gate Accepted). Для **демонстрации senior / highload** на проверке слабые места: **outbox**, **модель subscriber/contact**, **открытые 200/202**, **security / rate-limit story** (ТЗ намекает на Redis limits). Закрытие **P0–P1** документально (~1–2 ч) даёт больше, чем смена стека.

---

## Связанные артефакты

| Artifact | Path |
|----------|------|
| Open items (roadmap) | [`../roadmap/ROADMAP_Notification_Service.md`](../roadmap/ROADMAP_Notification_Service.md) § Open items |
| Traceability gaps | [`../dev/TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md) § Gaps / TBD |
| Gate review | [`../roadmap/REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md) |
| Improve index | [`README.md`](./README.md) |

**Last-updated:** 2026-06-11
