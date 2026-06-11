# TZ → ADR traceability — Notification Service `132849981`



**Source TZ:** [`../source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md)  

**Last-updated:** 2026-06-11 (hexagonal + exception alignment)  

**ADR set:** 0001–0008 **Accepted**; Amendments 0003/0004 (2026-06-11)  

**Readiness:** [`../roadmap/STATUS_Project_Readiness.md`](../roadmap/STATUS_Project_Readiness.md)



**Legend — Code column:** `done` = implemented & tested where applicable · `partial` = MVP subset · `gap` = ADR specifies, code missing · `defer` = explicitly post-MVP in ADR/roadmap



---



## Functional requirements



| TZ requirement | ADR | Code | Tests |

|----------------|-----|------|-------|

| API массовой отправки SMS/Email | 0004 | **done** | TZ #1 |

| Приоритезация transactional vs marketing | 0002 | **partial** — separate queues (not sync HTTP) | TZ #2 (queue routing) |

| API истории статусов подписчика | 0004 | **done** | TZ #3 |

| Статусы queued/sent/delivered/dropped | 0004 | **partial** — `dropped` via gateway/address/max-tries; simulator always `delivered` | #1, #3, R2, R3 |



---



## Non-functional requirements



| TZ requirement | ADR | Code | Notes |

|----------------|-----|------|-------|

| Персистентность очереди | 0001, 0002 | **done** | RabbitMQ + workers |

| At-least-once | 0003 | **done** | RMQ + job retries |

| Exactly-once (business) | 0003 A2 | **done** | Idempotency + worker gate |

| Retry шлюзов | 0003 | **done** | `$tries` 5/3; `$backoff` per ADR |

| Дедубликация | 0003 | **done** | Redis NX + PG UNIQUE |

| Интеграционные тесты | 0004, skill | **done** | TZ 1–5, E1–E3, R2/R3, E6/E7 + A4/IST (27 tests) |

| Mock шлюзы | 0004 | **done** | Recording*Gateway |

| docker-compose up | 0001, 0006 | **done** | verified `make up` |



---



## Recommended stack (TZ)



| TZ layer | ADR | Code |

|----------|-----|------|

| Laravel 12 + PHP 8.4 | 0001 | **done** |

| PostgreSQL | 0001 | **done** |

| RabbitMQ | 0001 | **done** |

| Redis | 0001, 0003 | **done** |



---



## Submit (TZ п.1–3)



| TZ deliverable | ADR / docs | Code / repo |

|----------------|------------|-------------|

| Public repo | — | **gap** — operator P7 |

| README + docker-compose | 0006 | **done** — [`README.md`](../../README.md) |

| OpenAPI + Postman | 0001 | **done** — Swagger UI + [`postman/`](../api/postman/) |



---



## ADR amendments — implementation detail



| ADR ref | Requirement | Code |

|---------|-------------|------|

| 0003 A1 | `afterCommit` dispatch | **done** — via `UnitOfWork` port |

| 0003 | Redis 503 / PG fallback | **done** |

| 0003 | `$backoff` arrays | **done** |

| 0003 / 0008 | `failed()` → `dropped` + `failed_jobs` | **done** — `NotificationFailedHandler` + R3 test |

| 0004 A1 | `channel_address` column | **done** |

| 0004 A1 | `recipients[]` optional | **gap** — only `recipient_ids[]` |

| 0004 A1 | address stub `id` | **done** (MVP) |

| 0004 A2 | 202 / 200 / 409 | **done** |

| 0004 A3 | atomic batch 422 | **done** |

| 0004 A4 | limits 1000 / 4096 | **done** |

| 0004 A5 | indexes | **done** — UNIQUE idempotency + `(subscriber_id, created_at)` |

| 0004 A6 | GET pagination | **defer** |

| 0005 | `request_uuid` middleware | **done** |

| 0005 | `priority` in worker logs | **done** — `SendNotificationHandler` via `NotificationLogger` |

| 0005 | Happy-path logs + JSON `notifications.log` | **done** — IMPR-NS-04 |

| 0005 | Log assertion critical path | **done** — `NotificationFlowLoggingNotificationTest` |

| 0007 | Hexagonal layers | **done** (pragmatic) — Application без facades; ports Queue/UnitOfWork/Logger/ErrorReporter |

| 0008 | HTTP exception map | **done** — `dontReport` client errors; 409 warning log |
| 0008 | `InvalidStatusTransition` job policy | **done** — no drop; `ErrorReporter` + `fail()` |



---



## Operator extensions



| Requirement | ADR | Code |

|-------------|-----|------|

| `make verify` | 0006 | **done** — audit + lint + PHPUnit + ParaTest |

| Ops RUNBOOK | IMPR-NS-02 | **done** |

| Quality gate | coding-standard | **done** |



---



## Implementation gaps (code vs ADR — not TZ blockers)



| Priority | Gap | ADR |

|----------|-----|-----|

| Nice | GET pagination (A6) | 0004 |

| Nice | `recipients[]` with address (A1 full) | 0004 |

| Post-MVP | `CacheStore`, `HttpClient`, `Clock` ports | 0007 |

| Post-MVP | `MissingIdempotencyKeyException` (400 via mapper) | 0008 |

| P7 | Public repo URL | — |



Full analysis: [`../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md`](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md)



---



## Resolved (was TBD)



| Item | Status |

|------|--------|

| `docker-compose` runtime verify | **done** P2 |

| HTTP 202 vs 200 bulk | **done** |

| `channel_address`, afterCommit | **done** |

| OpenAPI + Postman | **done** |

| README Quick Start | **done** (draft) |

| `SendNotificationJob::failed()` → `dropped` | **done** — `NotificationFailedHandler` |

| Stretch tests R2/R3/E6/E7 | **done** |
| A4 limits + IST job policy tests | **done** (27 tests total) |

| Hexagonal ports Queue/UnitOfWork/Logger/ErrorReporter | **done** 2026-06-11 |

| 0008 client-error `dontReport` + 409 warning | **done** 2026-06-11 |
| `$backoff` + `$timeout` on `SendNotificationJob` | **done** |
| Bulk limits A4 + duplicate `recipient_ids` | **done** |
| Index `(subscriber_id, created_at)` | **done** |
| `InvalidStatusTransition` job policy | **done** |


