# ADR 0006: OPS — Makefile, compose lifecycle, WSL runbook

Date: 2026-06-10  
Status: **Accepted**  
Accepted: 2026-06-10 (gate [`REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md))  
Decision ID: **D-ops**

## Context

TZ requires `docker-compose up` one-liner and README runbook. Operator: **Makefile + compose wrappers**, WSL-first.

[`docker-compose.yml`](../../docker-compose.yml) — aligned with ADR 0002/0003; `make up` verify in P2.

## Decision

| Topic | Choice |
|-------|--------|
| Primary interface | **Makefile** at project root |
| Compose file | `docker-compose.yml` |
| Shell | WSL bash |
| Documented in | [`docs/ops/RUNBOOK.md`](../ops/RUNBOOK.md) (P2) · [`docs/ops/FAILURE_MODES.md`](../ops/FAILURE_MODES.md) + `README.md` |

### Makefile targets

| Target | Action |
|--------|--------|
| `make up` | `docker compose up -d` |
| `make down` | `docker compose down` |
| `make logs` | `docker compose logs -f --tail=100` |
| `make migrate` | `docker compose exec -T notification_service_app php artisan migrate --force` |
| `make test` | `php artisan test` — full suite, **PHPUnit sequential** |
| `make test-parallel` | `php artisan test --parallel` — same suite, **ParaTest** (4 workers) |
| `make audit` | `docker compose exec -T notification_service_app composer audit` |
| `make pint` | `docker compose exec -T notification_service_app vendor/bin/pint --test` |
| `make phpstan` | `docker compose exec -T notification_service_app vendor/bin/phpstan analyse` |
| `make rector` | `docker compose exec -T notification_service_app vendor/bin/rector process --dry-run` |
| `make lint` | `audit` → `pint` → `phpstan` → `rector` |
| `make verify` | `lint` + `test` + `test-parallel` — submit gate (P6) |
| `make smoke` | E2E HTTP smoke via [`docs/scripts/smoke-e2e.sh`](../scripts/smoke-e2e.sh) |
| `make shell` | `docker compose exec notification_service_app bash` |

Makefile file created in **P2** (after ADR Accepted).

### Compose services

`notification_service_app`, `notification_service_nginx` (:8081), `notification_service_postgres`, `notification_service_redis`, `notification_service_rabbitmq` (:15672 management), `notification_service_worker_transactional` (`--tries=5`), `notification_service_worker_marketing` (`--tries=3`). Compose project: `notification_service`.

## Alternatives considered

1. **Shell scripts only** — rejected; Makefile preferred.
2. **Laravel Sail** — not chosen; explicit TZ infra list.
3. **k8s** — out of scope.

## Consequences

- (+) Reviewer UX: `make up`, `make verify`.
- (–) Compose must be verified in P2.

## Risks & mitigations

| Risk | Mitigation |
|------|------------|
| CRLF / PowerShell | WSL-only docs; SKILL_WSL_Shell_Execution |

## Links

- Stack: [`0001-stack-choice.md`](./0001-stack-choice.md)
- Quality: [`../coding-standard/Practice_Laravel_Quality_Baseline.md`](../coding-standard/Practice_Laravel_Quality_Baseline.md)
- Roadmap P2: [`../roadmap/ROADMAP_Notification_Service.md`](../roadmap/ROADMAP_Notification_Service.md)
