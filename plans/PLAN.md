# PLAN — Notification Service (`132849981`)

Last updated: 2026-06-11  
Status: **Ready for scaffold** — plan execution **25%**, artifact **~68%** ([`STATUS_Project_Readiness.md`](../docs/roadmap/STATUS_Project_Readiness.md))  
Handoff: [`docs/snapshots/2026-06-11_notification-service_context_snapshot.md`](../docs/snapshots/2026-06-11_notification-service_context_snapshot.md)  
Gate: [`docs/roadmap/REVIEW_Architect_CTO_ADR.md`](../docs/roadmap/REVIEW_Architect_CTO_ADR.md) — **Accepted** 2026-06-10  
ADR Amendments: 0003/0004 (IMPR P0/P1, 2026-06-11)  
Next: **P2 Environment** (Laravel 12 scaffold, Makefile, `make up`)

## Requirements

Изначальные требования работодателя: [`docs/source/TEST_ASSIGNMENT.md`](../docs/source/TEST_ASSIGNMENT.md) (из PDF).  
CV readonly (воронка, HR, чеклист сдачи): `D:/Dropbox/wOrk/CV/vacancy/test-assignments/132849981/TEST_ASSIGNMENT.md`

## Architecture

Decisions: [`docs/adr/README.md`](../docs/adr/README.md) (0001–0008 **Accepted**; quality **8/10**, TZ match **9/10**).  
**Roadmap:** [`docs/roadmap/ROADMAP_Notification_Service.md`](../docs/roadmap/ROADMAP_Notification_Service.md) · readiness [`STATUS_Project_Readiness.md`](../docs/roadmap/STATUS_Project_Readiness.md)  
**ADR gate:** [`docs/roadmap/REVIEW_Architect_CTO_ADR.md`](../docs/roadmap/REVIEW_Architect_CTO_ADR.md)  
Traceability: [`docs/dev/TZ_ADR_TRACEABILITY.md`](../docs/dev/TZ_ADR_TRACEABILITY.md)  
Packages (locked): [`docs/dev/PACKAGES_RESEARCH.md`](../docs/dev/PACKAGES_RESEARCH.md)  
Agent canon (primary): [`docs/prompt-rules/INDEX.md`](../docs/prompt-rules/INDEX.md) · sync: [`docs/prompt-rules/SYNC_MANIFEST.md`](../docs/prompt-rules/SYNC_MANIFEST.md).

## Phase index

| Phase | Doc | Status |
|-------|-----|--------|
| P0 | ADR draft | **done** (0001–0008) |
| P1 | Roadmap + sync + gate | **done** (Accepted 2026-06-10) |
| P2 | `plans/PLAN_P2_Environment.md` | **next** |
| P3 | `plans/PLAN_P3_Domain.md` | planned |
| P4 | `plans/PLAN_P4_BulkQueue.md` | planned |
| P5 | `plans/PLAN_P5_HistoryDelivery.md` | planned |
| P6 | `plans/PLAN_P6_TestsQuality.md` | planned |
| P7 | `plans/PLAN_P7_Submit.md` | planned |

## MVP (implements ADR)

1. **POST** `/api/notifications/bulk` — see ADR 0004; priority + `Idempotency-Key` (ADR 0003)
2. **GET** `/api/subscribers/{id}/notifications` — ADR 0004
3. Workers: `notifications.transactional` vs `notifications.marketing` — ADR 0002
4. Redis idempotency — ADR 0003
5. Mock `SmsGateway`, `EmailGateway` — ADR 0004
6. PHPUnit integration — TZ **1–5** submit bar; [`SKILL_Notification_Integration_Tests`](../docs/prompt-rules/SKILL_Notification_Integration_Tests.md) (E1–E3, R2–R3 post-MVP)

## Scaffold order (after ADR Accepted — P2+)

1. `docker-compose.yml` — app, postgres, redis, rabbitmq (ADR 0001, PHP 8.4)
2. Laravel **12** skeleton, `.env.example`
3. Migrations — entities ADR 0004
4. Bulk API + jobs + workers ADR 0002–0003
5. Integration tests — TZ scenarios **1–5** (submit bar); see skill for E/R tiers
6. README runbook + OpenAPI (l5-swagger) + Postman

## Out of scope

Kafka, K8s, real SMS/Email providers — ADR 0001.

## Verification (target P6)

```bash
cd /mnt/d/projects/learning/practice/vacancy_132849981_notification_service
make up
make migrate
make verify   # lint + TZ tests 1-5 + test-parallel (P6 submit bar)
```

Quality: [`docs/coding-standard/Practice_Laravel_Quality_Baseline.md`](../docs/coding-standard/Practice_Laravel_Quality_Baseline.md), [`RULE_PHP_Standards.md`](../docs/coding-standard/RULE_PHP_Standards.md).

## Submit checklist

ТЗ: [`docs/source/TEST_ASSIGNMENT.md`](../docs/source/TEST_ASSIGNMENT.md)  
CV (воронка): `D:/Dropbox/wOrk/CV/vacancy/test-assignments/132849981/TEST_ASSIGNMENT.md`
