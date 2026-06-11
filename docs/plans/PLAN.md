# PLAN — Notification Service (`132849981`)



Last updated: 2026-06-11  

Status: **Pre-submit** — execution **~90%**, artifact **~80%** ([`STATUS_Project_Readiness.md`](../roadmap/STATUS_Project_Readiness.md))  

Handoff: [`../snapshots/2026-06-11_notification-service_pre-submit_context_snapshot.md`](../snapshots/2026-06-11_notification-service_pre-submit_context_snapshot.md)  

Gate: [`../roadmap/REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md) — **Accepted** 2026-06-10  

ADR Amendments: 0003/0004 (IMPR P0/P1, 2026-06-11)  

Next: **operator review** → commit → **P7** public repo



## Requirements



Изначальные требования работодателя: [`../source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md) (из PDF).  

CV readonly (воронка, HR, чеклист сдачи): `D:/Dropbox/wOrk/CV/vacancy/test-assignments/132849981/TEST_ASSIGNMENT.md`



## Architecture



Decisions: [`../adr/README.md`](../adr/README.md) (0001–0008 **Accepted**; quality **8/10**, TZ match **9/10**).  

**Roadmap:** [`../roadmap/ROADMAP_Notification_Service.md`](../roadmap/ROADMAP_Notification_Service.md) · readiness [`STATUS_Project_Readiness.md`](../roadmap/STATUS_Project_Readiness.md)  

**Traceability:** [`../dev/TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md) (TZ + **code implementation** column)  

Packages (locked): [`../dev/PACKAGES_RESEARCH.md`](../dev/PACKAGES_RESEARCH.md)



## Phase index



| Phase | Doc | Status |

|-------|-----|--------|

| P0 | ADR draft | **done** (0001–0008) |

| P1 | Roadmap + sync + gate | **done** |

| P2 | Environment | **done** — `make up`, `notification_service_*` |

| P3 | Domain & DB | **done** — migrations, FSM, ports |

| P4 | Bulk & queue | **done** — API, Redis idempotency, workers |

| P5 | History & delivery | **done** — GET history, `SimulateDeliveryJob` (pagination **deferred**) |

| P6 | Tests & quality | **done** — `make verify` green (audit, lint, 27+27 tests) |

| P7 | Submit | **partial** — README/ops/Swagger/Postman; **public repo pending** |



## MVP (implements ADR) — code status



| # | Item | Status |

|---|------|--------|

| 1 | `POST /api/notifications/bulk` | **done** |

| 2 | `GET /api/subscribers/{id}/notifications` | **done** (no pagination) |

| 3 | Workers transactional / marketing | **done** |

| 4 | Redis idempotency + `afterCommit` | **done** |

| 5 | Mock gateways | **done** |

| 6 | TZ tests **1–5** + E1–E3 | **done** |

| 7 | Swagger + Postman | **done** |



Known **code vs ADR** gaps (non-blocking): `recipients[]`, GET pagination A6, post-MVP ports — see [`TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md) § Implementation gaps.



## Verification



```bash

cd /mnt/d/projects/learning/practice/vacancy_132849981_notification_service

make up

make migrate

make verify   # audit + lint + PHPUnit + ParaTest (27 tests each)

```



Quality: [`../coding-standard/Practice_Laravel_Quality_Baseline.md`](../coding-standard/Practice_Laravel_Quality_Baseline.md)



## Submit checklist



| Item | Status |

|------|--------|

| ТЗ функционал + NFR | **done** (см. traceability) |

| README + docker-compose | **done** (draft) |

| OpenAPI + Postman | **done** |

| Public repo URL | **pending** (operator, P7) |

| Git commit | **pending** (operator) |



ТЗ: [`../source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md)


