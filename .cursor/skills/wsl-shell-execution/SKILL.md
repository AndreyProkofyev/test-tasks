---
name: wsl-shell-execution
description: Run docker compose and PHPUnit in this practice project via WSL bash on Windows. Use when docker, shell quoting fails, or CRLF breaks bash scripts.
---

# WSL shell execution (notification service)

**Full skill:** [`../../../docs/prompt-rules/SKILL_WSL_Shell_Execution.md`](../../../docs/prompt-rules/SKILL_WSL_Shell_Execution.md)

## When to use

- Any `docker compose` / `make` under this project on Windows
- PowerShell quoting fails → WSL bash
- `entrypoint.sh`: **LF only** (CRLF breaks exec)

## Project root (WSL)

```bash
cd /mnt/d/projects/learning/practice/vacancy_132849981_notification_service
```

## Makefile targets

| Command | Action |
|---------|--------|
| `make up` | env + build + wait healthy + migrate |
| `make down` / `make ps` / `make logs` | lifecycle |
| `make shell` | bash in `notification_service_app` |
| `make migrate` | domain migrations |
| `make audit` | `composer audit` (no advisories) |
| `make test` | PHPUnit sequential — **29 tests** |
| `make test-parallel` | ParaTest — **29 tests** |
| `make verify` | audit + pint + phpstan + rector + test + test-parallel |
| `make smoke` | `docs/scripts/smoke-e2e.sh` |
| `make inspect-report` | `python3 inspections/parse_report.py` |
| `vendor/bin/pint` (fix CRLF) | `docker compose exec -T notification_service_app vendor/bin/pint` |

`APP_SERVICE=notification_service_app` in Makefile.

**Docker build:** image COPYs only `entrypoint.sh`; app code is bind-mounted — see [`REPO_LAYOUT.md`](../../../docs/dev/REPO_LAYOUT.md).

## Direct exec

```bash
docker compose exec -T notification_service_app php artisan test
docker compose exec -T notification_service_app composer audit
docker compose exec -T notification_service_app php artisan l5-swagger:generate
```

## CRLF fix

```bash
sed -i 's/\r$//' docker/php/entrypoint.sh
docker compose up -d --build notification_service_app
```

## Port conflicts

Stop old `vacancy_132849981_notification_service-*` stack if 8081/15672 busy.

## Handoff

[`../../../docs/snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md`](../../../docs/snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md)
