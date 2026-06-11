# Notification Service — Умная Логистика `132849981`



Last updated: 2026-06-10 (ADR Accepted → P2)



| | |

|--|--|

| **HH ID** | [132849981](https://hh.ru/vacancy/132849981) |

| **Компания** | ООО Умная Логистика |

| **Цель** | Тестовое: микросервис массовых уведомлений |

| **Приоритет спринта** | **P1** (после P0 РБК) |

| **Срок** | 2–3 рабочих дня с 2026-06-09 |



## Изначальные требования



| Артефакт | Путь |

|----------|------|

| ТЗ (markdown, для разработки) | [`docs/source/TEST_ASSIGNMENT.md`](docs/source/TEST_ASSIGNMENT.md) |

| Оригинал PDF | [`docs/source/test-task-notification-service.pdf`](docs/source/test-task-notification-service.pdf) |



## Канон CV (ТЗ и воронка)



- ТЗ: `D:/Dropbox/wOrk/CV/vacancy/test-assignments/132849981/TEST_ASSIGNMENT.md`

- Handoff: `D:/Dropbox/wOrk/CV/vacancy/test-assignments/132849981/HANDOFF_learning_windows.md`

- PDF: `D:/Dropbox/wOrk/CV/vacancy/test-assignments/132849981/source/`



## Architecture & agent



| Artifact | Path |

|----------|------|

| ADR (0001–0008) | [`docs/adr/README.md`](docs/adr/README.md) |

| Roadmap | [`docs/roadmap/ROADMAP_Notification_Service.md`](docs/roadmap/ROADMAP_Notification_Service.md) |

| ADR gate | [`docs/roadmap/REVIEW_Architect_CTO_ADR.md`](docs/roadmap/REVIEW_Architect_CTO_ADR.md) |

| Agent / skills | [`docs/prompt-rules/INDEX.md`](docs/prompt-rules/INDEX.md) |

| Coding bar | [`docs/coding-standard/INDEX.md`](docs/coding-standard/INDEX.md) |

| MVP plan | [`plans/PLAN.md`](plans/PLAN.md) |



Стек: **Laravel 12**, PHP **8.4**, PostgreSQL, **RabbitMQ**, Redis, PHPUnit — [`docs/adr/0001-stack-choice.md`](docs/adr/0001-stack-choice.md)



## Статус



- **Ready for scaffold** — roadmap/plan **25%**; MVP **~18%** — [`docs/roadmap/STATUS_Project_Readiness.md`](docs/roadmap/STATUS_Project_Readiness.md)

- ADR **Accepted** (8/10 quality, 9/10 TZ match); код **нет** → P2 next.



## Следующий шаг



```text

Корень: D:\projects\learning\practice\vacancy_132849981_notification_service\

1. P2: docker compose + Laravel 12 scaffold (plans/PLAN_P2_Environment.md)

2. P3+: domain, bulk API, tests per ROADMAP

Старт чата: docs/prompt-rules/AGENT_START.md

```



Публичный repo для сдачи — отдельный remote (GitHub/GitLab), URL фиксируется в CV `vacancy/index.md`.


