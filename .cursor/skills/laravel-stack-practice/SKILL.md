---
name: laravel-stack-practice
description: Scaffold Laravel 12 notification service with PostgreSQL, Redis, RabbitMQ, Docker in learning/practice/vacancy_132849981_notification_service. Use for docker compose up, queue workers, integration tests.
---

# Laravel stack practice (notification service)

**Full skill:** [`../../../docs/prompt-rules/SKILL_Laravel_Stack_Practice.md`](../../../docs/prompt-rules/SKILL_Laravel_Stack_Practice.md)

## When to use

- Laravel **12** + PHP **8.4** scaffold for notification service MVP (after ADR Accepted)
- `docker compose up`, queue workers, `make test` / `make verify`

## Always also load

- [`../../../docs/prompt-rules/RULE_Practice_Development.md`](../../../docs/prompt-rules/RULE_Practice_Development.md)
- [`../wsl-shell-execution/SKILL.md`](../wsl-shell-execution/SKILL.md)
- [`../notification-integration-tests/SKILL.md`](../notification-integration-tests/SKILL.md)

## Notification service overlay (`132849981`)

**Layout:** [`../../../docs/dev/REPO_LAYOUT.md`](../../../docs/dev/REPO_LAYOUT.md) — PHP/nginx get Laravel tree only; `docs/`, `.cursor/`, `plans/` stay on host.

| Topic | Rule |
|-------|------|
| Build context | [`.dockerignore`](../../../.dockerignore) excludes `docs/`, infra meta |
| Runtime mounts | `docker-compose.yml` `x-laravel-volumes` — not `.:/var/www/html` |
| `.env` | `cp .env.example .env` **before** `up` (file bind-mount) |
| Agent canon | `docs/prompt-rules/` — gitignored, never in image |
| First boot | entrypoint runs `composer install` if `vendor/` missing |
| Verify | `docker compose config` then `docker compose up -d --build` (WSL) |

**P2 gap:** `.env.example` still sqlite defaults; align DB/Redis/RMQ with compose. Workers need rabbitmq driver package before healthy queue workers.
