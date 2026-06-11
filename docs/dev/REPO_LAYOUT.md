# Repository layout — app vs docs vs Docker

**Last-updated:** 2026-06-10 (pre-commit hygiene)

## Zones

| Zone | Path | Git | Docker build context | Container mount |
|------|------|-----|----------------------|-----------------|
| **Laravel app** | `app/`, `config/`, `routes/`, `public/`, `tests/`, … | yes | **excluded** (bind-mount dev model) | **yes** — `x-laravel-volumes` |
| **Planning docs** | `docs/` (except `prompt-rules/`) | yes | excluded | **no** |
| **Agent canon** | `docs/prompt-rules/` | **no** (`.gitignore`) | excluded | **no** |
| **Inspections** | `inspections/` | **no** (`.gitignore`) | excluded | **no** |
| **Infra** | `docker/php/entrypoint.sh` | yes | **COPY** (only app file in image) | entrypoint in image |
| **Infra config** | `docker/nginx/`, `docker-compose.yml` | yes | excluded | nginx config mounted |
| **IDE / Cursor** | `.cursor/` | **no** (`.gitignore`) | excluded | **no** |

## Image vs runtime

`docker/php/Dockerfile` copies **only** `docker/php/entrypoint.sh`. PHP-FPM image has no baked-in Laravel code.

Application code enters the container via **bind mounts** in [`docker-compose.yml`](../../docker-compose.yml) (`x-laravel-volumes`). `.dockerignore` keeps the build context small — see [`.dockerignore`](../../.dockerignore).

**Removed:** `_scaffold/` — temporary staging during initial scaffold; not used post-MVP.

## Rationale

PHP-FPM and workers need only the Laravel tree at runtime. ADR, roadmap, plans, agent rules, and PHPStorm exports stay on the host for developers and Cursor.

## Agent entrypoints

- Committed: `docs/adr/`, `docs/plans/PLAN.md`, `AGENTS.md`, `docs/snapshots/`
- Local only: `AGENT_NEXT_SESSION.md`, `docs/prompt-rules/`, `inspections/`, `.cursor/`

## CRLF note

Editing PHP on Windows may introduce CRLF → `make pint` fails. Fix:

```bash
docker compose exec -T notification_service_app vendor/bin/pint
```
