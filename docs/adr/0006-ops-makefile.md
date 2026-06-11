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
| `make migrate` | `docker compose exec -T app php artisan migrate --force` |
| `make test` | `docker compose exec -T app php artisan test --filter=Notification` — integration, sequential |
| `make test-parallel` | `docker compose exec -T app php artisan test --parallel` — unit / isolated feature |
| `make pint` | `docker compose exec -T app vendor/bin/pint --test` |
| `make phpstan` | `docker compose exec -T app vendor/bin/phpstan analyse` |
| `make rector` | `docker compose exec -T app vendor/bin/rector process --dry-run` |
| `make lint` | `pint` → `phpstan` → `rector` |
| `make verify` | `lint` + `test` + `test-parallel` — submit gate (P6) |
| `make shell` | `docker compose exec app bash` |

Makefile file created in **P2** (after ADR Accepted).

### Compose services

`app`, `nginx` (:8081), `postgres`, `redis`, `rabbitmq` (:15672 management), `worker-transactional` (`--tries=5`), `worker-marketing` (`--tries=3`).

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
