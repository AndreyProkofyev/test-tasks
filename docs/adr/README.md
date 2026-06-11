# ADR — Notification Service (`132849981`)



Architecture decisions for test assignment submit. Read in order for architect review.



**Agent skill:** [`../prompt-rules/SKILL_ADR_Notification_Service.md`](../prompt-rules/SKILL_ADR_Notification_Service.md)



## Status (2026-06-11)

**Architect gate passed.** All ADR **Accepted** (2026-06-10). **Amendments** on [0003](./0003-idempotency-reliability.md) / [0004](./0004-domain-api.md) (2026-06-11).

ADR documents remain the **spec**; **code implementation** status: [`../dev/TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md). Readiness: [`../roadmap/STATUS_Project_Readiness.md`](../roadmap/STATUS_Project_Readiness.md).



Traceability: [`../dev/TZ_ADR_TRACEABILITY.md`](../dev/TZ_ADR_TRACEABILITY.md)  

Packages (locked): [`../dev/PACKAGES_RESEARCH.md`](../dev/PACKAGES_RESEARCH.md)  

Roadmap: [`../roadmap/ROADMAP_Notification_Service.md`](../roadmap/ROADMAP_Notification_Service.md)  

Improve (TZ/ADR gaps, by feature): [`../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md`](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md) · index [`../improve/README.md`](../improve/README.md)



## Decision drivers



- TZ: bulk notifications, priority traffic, delivery statuses, idempotency, integration tests, `docker compose up`.

- Anonymous architect review — explicit trade-offs required.

- MVP window: 2–3 working days.



## Index



| ADR | Title | Status | Decision IDs |

|-----|-------|--------|--------------|

| [0001-stack-choice.md](./0001-stack-choice.md) | Stack choice (L12, PHP 8.4) | **Accepted** | D-stack |

| [0002-queue-priority.md](./0002-queue-priority.md) | Queue topology & priority | **Accepted** | D-queue |

| [0003-idempotency-reliability.md](./0003-idempotency-reliability.md) | Idempotency, retry, DLQ | **Accepted** | D-idempotency, D-retry |

| [0004-domain-api.md](./0004-domain-api.md) | Domain, API, gateways | **Accepted** | D-domain, D-api, D-gateways |

| [0005-observability-logging.md](./0005-observability-logging.md) | `request_uuid`, Sentry | **Accepted** | D-observability |

| [0006-ops-makefile.md](./0006-ops-makefile.md) | OPS Makefile & compose | **Accepted** | D-ops |

| [0007-hexagonal-architecture.md](./0007-hexagonal-architecture.md) | Pragmatic Hexagonal | **Accepted** | D-arch |

| [0008-exception-handling.md](./0008-exception-handling.md) | Exceptions & HTTP map | **Accepted** | D-exceptions |



## Reading order



1. **0001** — stack, packages locked.

2. **0002** — transactional vs marketing lanes.

3. **0003** — idempotency, retry, DLQ.

4. **0004** — data model, API, mocks.

5. **0005** — `request_uuid` logging, Sentry.

6. **0006** — Makefile / WSL runbook.

7. **0007** — Hexagonal boundaries.

8. **0008** — exception taxonomy.



## Related



- Architecture diagrams: [`../roadmap/ARCHITECTURE.md`](../roadmap/ARCHITECTURE.md)

- Gate: [`../roadmap/REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md)

- Improve (TZ/ADR gaps): [`../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md`](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md) · index [`../improve/README.md`](../improve/README.md)

- Plan: [`../plans/PLAN.md`](../plans/PLAN.md)



**Last-updated:** 2026-06-11 — Amendments 0003/0004; readiness scores in STATUS_Project_Readiness

