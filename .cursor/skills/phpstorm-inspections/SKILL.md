---
name: phpstorm-inspections
description: PHPStorm Inspect Code export, parse_report.py, and interpretation for notification service 132849981. Use when user asks to check inspections/ or IDE warnings.
---

# PHPStorm inspections (notification service)

**Canon:** [`../../../docs/dev/PHPSTORM.md`](../../../docs/dev/PHPSTORM.md) · [`../../../inspections/README.md`](../../../inspections/README.md)

## When to use

- User mentions `@inspections`, `parse_report`, PHPStorm warnings
- After code changes — optional IDE pass (submit bar = `make verify`)

## Operator setup (P1 — one-time)

1. **PHP 8.4** + Composer in IDE settings.
2. Mark **`tests/`** → **Test Sources Root** (fixes 14× false PSR-4 on `Tests\`).
3. Custom scope **Notification Service — inspect** — see PHPSTORM.md (no `vendor/`).
4. **Inspect Code** on that scope → **Export** XML → `inspections/*.xml`.

## Parse report (WSL)

```bash
cd /mnt/d/projects/learning/practice/vacancy_132849981_notification_service
make inspect-report
# or: python3 inspections/parse_report.py [--all] [--format xml]
```

| Flag | Meaning |
|------|---------|
| default | `CHANGED_PREFIXES` only (app hex layers + tests + bootstrap) |
| `--all` | full export incl. migrations noise |

## Clean before re-export

```bash
cd inspections
find . -maxdepth 1 -type f ! -name 'parse_report.py' ! -name 'README.md' ! -name '.gitignore' -delete
```

## Post-inspection code priorities (status)

| Pri | Item | Status |
|-----|------|--------|
| P0 | Submit not blocked — `make verify` | **done** |
| P1 | Test Sources Root + inspect scope | **operator** — PHPSTORM.md |
| P2 | `return null` in `bootstrap/app.php` render closures | **done** |
| P3 | `@property` on Eloquent models | **done** |

## How to read results (2026-06-10 export)

| Severity | Typical finding | Action |
|----------|-----------------|--------|
| **WARNING** PSR-4 on `tests/` | False positive | P1 IDE only |
| WEAK Unhandled exceptions | ADR 0008 — domain throws | **ignore** unless changing exception map |
| WEAK PhpUnused | tests, DI, framework | ignore |
| WEAK Multiple definitions | `Controller` vs vendor | ignore |
| WEAK DuplicatedCode | Laravel skeleton migrations | ignore |

**Actionable WARNING in `app/`:** expect **0** after P2/P3/readonly.

## Git

- Вся папка `inspections/` — **gitignored**; не пушить на GitHub.

## Quality gate (canon)

```bash
make verify   # audit → pint → phpstan → rector → test → test-parallel (27 tests)
```

PHPStorm ≠ submit bar.

## Handoff

[`../../../docs/snapshots/2026-06-10_notification-service_pre-commit-hygiene_context_snapshot.md`](../../../docs/snapshots/2026-06-10_notification-service_pre-commit-hygiene_context_snapshot.md)
