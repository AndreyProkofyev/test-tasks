# Context snapshot — Notification Service `132849981` — 2026-06-11 (P2 environment ready)

**Scope:** Docker/compose bootstrap verified; service naming `notification_service_*`; handoff to domain/P3 agent.  
**Project root (WSL):** `/mnt/d/projects/learning/practice/vacancy_132849981_notification_service`  
**Branch:** `NOTIFY-SERVICE`  
**Readiness:** [`../roadmap/STATUS_Project_Readiness.md`](../roadmap/STATUS_Project_Readiness.md)

## Progress (percentages)

| Metric | % |
|--------|---|
| Roadmap execution (P0–P7) | **~38%** (P2 environment **verified**) |
| MVP delivery (effort-weighted) | **~28%** |
| ADR quality & completeness | **8 / 10** |
| ADR ↔ TZ alignment | **9 / 10** |

## Current status

| Area | State |
|------|--------|
| ТЗ | [`docs/source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md) |
| ADR | 0001–0008 **Accepted** |
| Laravel 12 skeleton | In tree; `vendor/` gitignored |
| **Docker / compose** | **Verified** — `make down && make up` exit 0 (WSL, 2026-06-11) |
| Compose project | `name: notification_service` (no `vacancy_*` prefix) |
| Container names | `notification_service_app`, `_nginx`, `_postgres`, `_redis`, `_rabbitmq`, `_worker_*` |
| `Makefile` | **Done** — `APP_SERVICE=notification_service_app`; `up` → wait-app → migrate |
| `.env.example` | pgsql + redis + rabbitmq hosts aligned with compose service names |
| README | Quick Start section (internal; submit polish P7 / IMPR-NS-03) |
| HTTP smoke | `curl :8081/up` → **200** |
| TZ one-liner | **Accepted interim** — `make up` (= env + compose + migrate); pure `docker compose up` polish at P7 |
| Domain code (parallel agent) | WIP uncommitted — `app/Domain/`, migrations, `routes/api.php`, tests |

## Operator decisions (locked)

- Compose naming: **`notification_service_*`** — do not revert to `vacancy_132849981_*` container names.
- TZ one-liner: OK via `make up` until MVP submit; refine at P7.
- `docs/prompt-rules/` local only; not in Docker image/mounts.
- Commits: operator asks; convention `type(NOTIFY-SERVICE): summary`.

## Verified this session

| Check | Result |
|-------|--------|
| `docker compose config` | OK |
| `make down && make up` | exit 0 |
| `make ps` | 7/7 Up |
| `notification_service_app` health | healthy |
| `php artisan migrate --force` | OK (`Nothing to migrate` on existing DB) |
| `php artisan db:show` | pgsql → `notifications` |
| `artisan cache:clear` | OK |
| `curl http://localhost:8081/up` | **200** |
| RabbitMQ management `:15672` | **200** |

## Infra fixes applied (for agents)

1. **entrypoint.sh** — `composer install`, `key:generate`, `migrate`, `storage/` chown for www-data (bind-mount).
2. **Dockerfile** — `sys_temp_dir`, FPM `clear_env=no`, PHP 8.4 deprecation ini.
3. **entrypoint CRLF** — must stay LF (`.gitattributes`: `*.sh text eol=lf`).
4. **Workers** — `healthcheck: disable` (no php-fpm on :9000).
5. **Old stack** — remove `vacancy_132849981_notification_service-*` containers if port 15672/8081 conflict.

## Remaining work (ordered)

1. **P3+ (parallel agent)** — domain, bulk API, workers wiring — env **ready**, use `make test` / `make shell`.
2. **P6** — `make verify` green.
3. **P7** — submit README polish, TZ pure one-liner optional ([IMPR-NS-03](../improve/IMPR-NS-03_Submit_README_Tasks.md)).
4. **IMPR-NS-02** — `docs/ops/RUNBOOK.md`.

## Blockers

- **Нет** для разработки в Docker. Sync local `.env` with `.env.example` if DB connection fails (compose `environment:` overrides stale `.env` for most vars).

## Uncommitted changes (git facts)

Modified: `docker-compose.yml`, `Makefile`, `docker/php/*`, `.env.example`, `README.md`, ADR 0001/0006, skills, domain WIP (`app/`, `database/migrations/`, `routes/api.php`, `tests/`).  
Not committed — operator has not requested commit.

## Prompt-rules / skills delta

| File | Change |
|------|--------|
| `.cursor/skills/laravel-stack-practice/SKILL.md` | P2 done: service names, `make up`, entrypoint bootstrap |
| `.cursor/skills/wsl-shell-execution/SKILL.md` | CRLF, `make` targets, service name |
| `.cursor/skills/practice-project-lifecycle/SKILL.md` | P2 gate passed; next P3+ |
| `.cursor/skills/notification-integration-tests/SKILL.md` | `notification_service_app` exec |
| `AGENT_NEXT_SESSION.md` | Environment ready notice for parallel agent |

## Canon entrypoints

```text
Канон: @docs/prompt-rules/AGENT_START.md @docs/prompt-rules/INDEX.md @AGENT_NEXT_SESSION.md
Handoff: @docs/snapshots/2026-06-11_notification-service_environment-ready_context_snapshot.md
Layout: @docs/dev/REPO_LAYOUT.md
ТЗ: @docs/source/TEST_ASSIGNMENT.md
ADR: @docs/adr/README.md
План: @docs/plans/PLAN.md
Задача (domain agent): P3+ — API, migrations, tests; окружение готово: make up
```

**Last-updated:** 2026-06-11 — P2 environment verified, compose rename
