# Project readiness — Notification Service `132849981`



**Last-updated:** 2026-06-11 (ADR gaps closed — pre-submit)  

**Purpose:** единая панель прогресса (roadmap, plan, ADR, ТЗ).  

**Handoff:** [`../snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md`](../snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md)  

**Sources:** [`ROADMAP_Notification_Service.md`](./ROADMAP_Notification_Service.md) · [`../plans/PLAN.md`](../plans/PLAN.md) · [`../adr/README.md`](../adr/README.md)



---



## Summary



| Metric | Value | Notes |

|--------|-------|-------|

| **Roadmap execution** | **~90%** | P0–P6 done; P7 partial |

| **MVP code** | **~97%** | ADR Should gaps closed |

| **Quality gate** | **100%** | `make verify` green — **27 tests** |

| **ADR quality** | **8 / 10** | synced with code |

| **ADR ↔ TZ alignment** | **9 / 10** | fast lane = separate queue (ADR) |

| **Code ↔ ADR** | **~97%** | see [`TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md) § gaps |



---



## Roadmap execution by phase



| Phase | Name | Status | Weight | Done |

|-------|------|--------|--------|------|

| P0 | ADR & traceability | **done** | 12.5% | 12.5% |

| P1 | Docs sync & gate | **done** | 12.5% | 12.5% |

| P2 | Environment | **done** | 12.5% | 12.5% |

| P3 | Domain & DB | **done** | 12.5% | 12.5% |

| P4 | Bulk & queue | **done** | 12.5% | 12.5% |

| P5 | History & delivery | **done*** | 12.5% | ~11% |

| P6 | Tests & quality | **done** | 12.5% | 12.5% |

| P7 | Submit | **partial** | 12.5% | ~6% |

| **Total** | | | **100%** | **~90%** |



\*P5: pagination ADR 0004 A6 **not implemented** — deferred.



### MVP delivery (effort-weighted)



| Phase | Effort share | Status | Contribution |

|-------|--------------|--------|--------------|

| P0–P1 | 15% | done | 15% |

| P2 | 10% | done | 10% |

| P3 | 15% | done | 15% |

| P4 | 25% | done | 25% |

| P5 | 15% | done* | ~13% |

| P6 | 15% | done | 15% |

| P7 | 5% | partial | ~3% |

| **Total** | 100% | | **~98%** code; **~80%** submit packaging |



---



## Verified (evidence)



| Check | Result |

|-------|--------|

| `make verify` | green |

| `composer audit` | no advisories |

| `make test` / `make test-parallel` | 27 / 27 |

| `make up` + `:8081/up` | 200 |

| Swagger UI | `/api/documentation` |



---



## Closed since gate



- P2–P6 implementation (MVP code + tests + quality gate)

- Ops: RUNBOOK, TROUBLESHOOTING, FAILURE_MODES

- Submit docs draft: README, Postman, l5-swagger

- Hexagonal ports + 0008 exception policy

- `$backoff` / `$timeout`, bulk A4 limits, index A5, IST job policy



## Open (non-blocking → P7 / post-MVP)



| Item | Status |

|------|--------|

| Public repo URL | pending |

| Git commit | pending (operator) |

| ADR 0004 A6 pagination | deferred |

| `recipients[]` full A1 | nice-to-have |

| Post-MVP 0007: CacheStore, HttpClient, Clock | deferred |

| `GET /ready` readiness | **done** — PG + Redis + RMQ |



---



## Related



- Traceability + code column: [`../dev/TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md)

- Improve backlog: [`../improve/README.md`](../improve/README.md)


