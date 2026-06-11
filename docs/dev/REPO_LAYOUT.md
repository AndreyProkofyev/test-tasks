# Repository layout — app vs docs vs Docker

**Last-updated:** 2026-06-11

## Zones

| Zone | Path | Git | Docker build | Container mount |
|------|------|-----|--------------|-----------------|
| **Laravel app** | `app/`, `config/`, `routes/`, `public/`, … | yes | yes (if COPY) | **yes** — selective bind mounts |
| **Planning docs** | `docs/` (except `prompt-rules/`) | yes | **no** (`.dockerignore`) | **no** |
| **Agent canon** | `docs/prompt-rules/` | **no** (gitignore) | **no** | **no** |
| **Plans** | `plans/` | yes | no | no |
| **Infra** | `docker/`, `docker-compose.yml` | yes | no (dockerignore) | nginx config only |
| **IDE** | `.cursor/`, `.idea/` | partial / no | no | no |

## Rationale

PHP-FPM and workers need only the Laravel tree. ADR, roadmap, and agent rules stay on the host for developers and Cursor — not inside `/var/www/html` at runtime.

See [`.dockerignore`](../../.dockerignore) and [`docker-compose.yml`](../../docker-compose.yml) (`x-laravel-volumes`).

## Agent entrypoints

- Committed: `docs/adr/`, `plans/PLAN.md`, `AGENTS.md`
- Local only: `docs/prompt-rules/LOCAL_CONTEXT.md`
