# IMPR-NS-04 — Observability logging (ADR 0005 closure)

**Status:** **done** (2026-06-11)  
**Priority:** Should (P6 — submit polish, не блокирует TZ API)  
**Date:** 2026-06-11  
**ADR:** [0005-observability-logging.md](../adr/0005-observability-logging.md)  
**Rule:** [RULE_Logging_Context_Minimum.md](../prompt-rules/RULE_Logging_Context_Minimum.md)

---

## Context

Аудит `storage/logs` (2026-06-11): инфраструктура пишет в `laravel.log` + `notifications.log`, но happy path (`make smoke`) не оставлял operational записей; gateway mock молчал; `notifications.log` — LineFormatter, не JSON; Redis fallback — `request_uuid: null`.

---

## Tasks

| ID | Задача | Status |
|----|--------|--------|
| T1 | `NotificationLogger::info()` + события worker (sent / delivered / dropped) | **done** |
| T2 | Gateway mock: `gateway.mock.sent` (без PII) | **done** |
| T3 | `notifications` channel → `JsonFormatter` | **done** |
| T4 | `RedisIdempotencyStore` — `request_uuid` из `Log::sharedContext()` | **done** |
| T5 | `idempotency.conflict` — полный контекст ADR | **done** |
| T6 | Feature-тест `Log::fake()` на bulk → sent | **done** |
| T7 | `SimulateDeliveryJob` — propagate `requestUuid` | **done** |
| T8 | `notification.bulk.accepted` / `replayed` на HTTP | **done** |

**Deferred (post-MVP):** Sentry scope tags (`request_uuid`, …) в `SentryErrorReporter`; log-based counters (`notifications_sent_total`).

---

## Exit criteria

- [x] `make smoke` оставляет строки в `storage/logs/notifications.log` (JSON lines)
- [x] Записи содержат `request_uuid`, `subscriber_id`, `notification_id`, `channel`, `priority` на critical path
- [x] `make verify` green (27+27)
- [x] Нет PII (`channel_address`) в логах

---

## Related

- Gap analysis §7: [IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md](./IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md)
- Ops: [RUNBOOK.md](../ops/RUNBOOK.md) § Tests & quality (`make smoke`)

**Last-updated:** 2026-06-11
