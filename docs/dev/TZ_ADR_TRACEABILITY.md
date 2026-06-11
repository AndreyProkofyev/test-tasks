# TZ → ADR traceability — Notification Service `132849981`



**Source TZ:** [`../source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md)  

**Last-updated:** 2026-06-11  

**ADR set status:** 0001–0008 **Accepted** (gate 2026-06-10); Amendments 0003/0004 (2026-06-11). Scores: [`STATUS_Project_Readiness.md`](../roadmap/STATUS_Project_Readiness.md).



## Functional requirements



| TZ requirement | ADR | Decision ID | Coverage |

|----------------|-----|-------------|----------|

| API массовой отправки SMS/Email | [0004](../adr/0004-domain-api.md) | D-api, D-domain | covered |

| Приоритезация transactional vs marketing | [0002](../adr/0002-queue-priority.md) | D-queue | covered (fast lane) |

| API истории статусов подписчика | [0004](../adr/0004-domain-api.md) | D-api | covered |

| Статусы queued/sent/delivered/dropped | [0004](../adr/0004-domain-api.md) | D-domain | covered |



## Non-functional requirements



| TZ requirement | ADR | Decision ID | Coverage |

|----------------|-----|-------------|----------|

| Персистентность очереди | [0001](../adr/0001-stack-choice.md), [0002](../adr/0002-queue-priority.md) | D-stack, D-queue | covered |

| At-least-once | [0003](../adr/0003-idempotency-reliability.md) | D-retry | covered |

| Exactly-once business level | [0003](../adr/0003-idempotency-reliability.md) | D-idempotency | covered |

| Retry шлюзов | [0003](../adr/0003-idempotency-reliability.md) | D-retry | tx 5 / mkt 3 |

| Дедубликация | [0003](../adr/0003-idempotency-reliability.md) | D-idempotency | Idempotency-Key |

| Интеграционные тесты | [0004](../adr/0004-domain-api.md), skill | D-gateways | covered |

| Mock шлюзы | [0004](../adr/0004-domain-api.md) | D-gateways | covered |

| docker-compose up | [0001](../adr/0001-stack-choice.md), [0006](../adr/0006-ops-makefile.md) | D-stack, D-ops | compose aligned; runtime verify P2 |



## Recommended stack (TZ)



| TZ layer | ADR choice | Notes |

|----------|------------|-------|

| PHP Laravel | [0001](../adr/0001-stack-choice.md) **L12, PHP 8.4** | |

| PostgreSQL | [0001](../adr/0001-stack-choice.md) | |

| RabbitMQ | [0001](../adr/0001-stack-choice.md) | yuldashev driver |

| Redis | [0001](../adr/0001-stack-choice.md), [0003](../adr/0003-idempotency-reliability.md) | cache + dedup |



## Submit (TZ)



| TZ deliverable | ADR / docs | Status |

|----------------|------------|--------|

| Public repo | — | TBD |

| README + docker-compose | [0006](../adr/0006-ops-makefile.md) | P2 |

| OpenAPI + Postman | [0001](../adr/0001-stack-choice.md), [PACKAGES_RESEARCH](./PACKAGES_RESEARCH.md) | **locked** |



## Operator extensions



| Requirement | ADR | Notes |

|-------------|-----|-------|

| `request_uuid` logging | [0005](../adr/0005-observability-logging.md) | X-Request-Uuid |

| Sentry optional | [0005](../adr/0005-observability-logging.md) | DSN empty |

| Makefile / WSL | [0006](../adr/0006-ops-makefile.md) | make verify |

| No UI | [0004](../adr/0004-domain-api.md) | API-only |

| Pragmatic Hexagonal | [0007](../adr/0007-hexagonal-architecture.md) | D-arch |

| Exceptions + HTTP map | [0008](../adr/0008-exception-handling.md) | D-exceptions |

| PSR, strict_types, quality gate | [docs/coding-standard](../coding-standard/RULE_PHP_Standards.md) | Pint/PHPStan/Rector |

| DLQ dropped + failed_jobs | [0003](../adr/0003-idempotency-reliability.md) | no RMQ DLX MVP |
| Test submit bar | skill, [0006](../adr/0006-ops-makefile.md) | TZ 1–5 + make verify; E1–E3/R2–R3 stretch |



## Gaps / TBD

Full analysis (by feature): [`../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md`](../improve/IMPR-2026-06-11_Architect_CTO_TZ_ADR_Gap_Analysis.md) (`IMPR-NS-01`).

| Item | Owner | Next step |

|------|-------|-----------|

| `docker-compose.yml` verified | P2 | after Accepted; **B1/B2** per plan review 2026-06-11 |
| Plan review (multimodel 4/4) | docs | [`REVIEW_Plan_MultiModel_Codex_2026-06-11.md`](../roadmap/REVIEW_Plan_MultiModel_Codex_2026-06-11.md), [`REVIEW_Plan_MultiModel_Opus_2026-06-11.md`](../roadmap/REVIEW_Plan_MultiModel_Opus_2026-06-11.md), [`REVIEW_Plan_MultiModel_Fable_2026-06-11.md`](../roadmap/REVIEW_Plan_MultiModel_Fable_2026-06-11.md); GPT in [`REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md) |

| Public GitHub remote | operator | P7 |

| API pagination | P5 plan | ADR 0004 A6 deferred |
| HTTP 202 vs 200 bulk | ADR 0004 A2 | **addressed** 2026-06-11 |
| `channel_address`, afterCommit, idempotency races | ADR 0003/0004 Amendments | **addressed** 2026-06-11 |

