# PHP standards — Notification Service MVP

**Scope:** all new PHP in `vacancy_132849981_notification_service`.  
**ADR:** [0007](../adr/0007-hexagonal-architecture.md), [0008](../adr/0008-exception-handling.md).

## Mandatory

| Rule | Enforcement |
|------|-------------|
| `declare(strict_types=1);` | every new `.php` file |
| PSR-1 / PSR-12 | Laravel Pint (`make pint`) |
| Named args (2+ params) | [RULE_Named_Arguments_New_Code](../../prompt-rules/RULE_Named_Arguments_New_Code.md) |
| Domain/Application without `Illuminate\*` | PHPStan + review |
| Port interfaces for external I/O | ADR 0007 |

## PSR usage

| PSR | Use |
|-----|-----|
| PSR-3 | Logger at Infrastructure boundary |
| PSR-11 | Laravel container at composition root only |
| PSR-16 | `CacheStore` port |
| PSR-18 | `HttpClient` port for future real gateways |

## Modern PHP 8.4 (when applicable)

Enums, `match`, `readonly` classes, constructor promotion, `json_validate()`, `#[\Override]`, typed class constants — not cargo-cult.

## Algorithm complexity (document in ADR/hot path)

| Flow | Target |
|------|--------|
| Idempotency check | O(1) Redis NX |
| Bulk N recipients | O(N) batch insert |
| Subscriber history | O(K) page size, indexed |
| Priority routing | O(1) enum map |

## Design patterns

Agent proposes pattern + pros/cons before architectural forks; operator confirms.

## Last-updated

2026-06-10
