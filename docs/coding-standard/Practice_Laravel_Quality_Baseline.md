# Practice Laravel quality baseline — Notification Service

**Scope:** `vacancy_132849981_notification_service` MVP submit.

## Tools (submit gate)

| Tool | When | Command (WSL) |
|------|------|---------------|
| **Composer audit** | Before commit / submit | `make audit` |
| **Laravel Pint** | Before commit / submit | `make pint` |
| **PHPStan** (Larastan L5) | Before submit | `make phpstan` |
| **Rector** dry-run | Before submit | `make rector` |
| **PHPUnit** integration | After feature slice | `make test` |
| **ParaTest** | Unit / isolated | `make test-parallel` |
| **Full gate** | P6 / pre-submit | `make verify` |

## Code rules

- **Validation:** FormRequest on API; no `$guarded = []`.
- **Queues:** `QUEUE_CONNECTION=rabbitmq` in `.env.example`.
- **Cache:** `CACHE_STORE=redis` default.
- **Architecture:** ADR 0007 ports; ADR 0008 exceptions.
- **Secrets:** none — [`RULE_Security_NoSecrets.md`](../prompt-rules/RULE_Security_NoSecrets.md).
- **PHP:** [`RULE_PHP_Standards.md`](./RULE_PHP_Standards.md).

## Verify block

After `make verify`, emit artifact per [`RULE_Test_Artifacts.md`](../prompt-rules/RULE_Test_Artifacts.md).

## Last-updated

2026-06-10 — full quality gate
