# AGENTS — Notification Service (`132849981`)

Operational layer for Cursor in this practice sandbox.

## Canon entrypoints

- [`docs/prompt-rules/INDEX.md`](docs/prompt-rules/INDEX.md)
- [`docs/prompt-rules/AGENT_START.md`](docs/prompt-rules/AGENT_START.md)
- [`docs/prompt-rules/CLAUDE.md`](docs/prompt-rules/CLAUDE.md)
- Parent learning repo: [`../../prompt-rules/INDEX.md`](../../prompt-rules/INDEX.md) (Practice section)

## Cursor (deployed)

- [`/.cursor/rules/notification-service-practice.mdc`](.cursor/rules/notification-service-practice.mdc)
- [`/.cursor/rules/named-arguments-new-code.mdc`](.cursor/rules/named-arguments-new-code.mdc)
- Skills: `laravel-stack-practice`, `wsl-shell-execution`, `practice-project-lifecycle`, `named-arguments-new-code`, `notification-integration-tests`, `phpstorm-inspections`

## Artifacts

| Path | Role |
|------|------|
| [`docs/source/TEST_ASSIGNMENT.md`](docs/source/TEST_ASSIGNMENT.md) | Изначальные требования (из PDF) |
| [`docs/prompt-rules/INDEX.md`](docs/prompt-rules/INDEX.md) | **Primary** agent canon (local) |
| [`docs/prompt-rules/SYNC_MANIFEST.md`](docs/prompt-rules/SYNC_MANIFEST.md) | Upstream sync registry |
| [`docs/snapshots/INDEX.md`](docs/snapshots/INDEX.md) | Session handoff (latest snapshot) |
| [`docs/adr/`](docs/adr/) | Architecture decisions (0001–0004) |
| [`docs/plans/PLAN.md`](docs/plans/PLAN.md) | MVP scope, scaffold gate |
| [`docs/coding-standard/`](docs/coding-standard/) | Pint + PHPUnit bar for submit |

## CV (readonly)

- TZ (primary в проекте): [`docs/source/TEST_ASSIGNMENT.md`](docs/source/TEST_ASSIGNMENT.md)
- TZ CV (воронка): `D:/Dropbox/wOrk/CV/vacancy/test-assignments/132849981/TEST_ASSIGNMENT.md`
- Handoff: `D:/Dropbox/wOrk/CV/vacancy/test-assignments/132849981/HANDOFF_learning_windows.md`

## Git

- **Committed:** this file (`AGENTS.md`), `docs/snapshots/` (handoff history).
- **Local only (gitignore):** `AGENT_NEXT_SESSION.md`, `inspections/` (PHPStorm exports + tooling).
- Public submit repo: `git@github.com:AndreyProkofyev/test-tasks.git` (branch `NOTIFY-SERVICE`).
- Commits only when user asks.
- **Do not push:** `docs/prompt-rules/`, `AGENT_NEXT_SESSION.md`, `inspections/`, `.cursor/`, `.env`.

## Commands

- WSL-first for `docker compose` — see learning [`SKILL_WSL_Shell_Execution.md`](../../prompt-rules/SKILL_WSL_Shell_Execution.md).

**Last-updated:** 2026-06-10 — submit push; handoff [`docs/snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md`](docs/snapshots/2026-06-10_notification-service_submit-push_context_snapshot.md)
