# Context snapshot — Notification Service `132849981` — 2026-06-10 (pre-commit hygiene)

**Scope:** Repo hygiene before operator commit — `_scaffold/` removed; `.gitignore` / `.dockerignore` tightened; `make verify` green (**27 tests**). **No git commit** yet.

**Project root (WSL):** `/mnt/d/projects/learning/practice/vacancy_132849981_notification_service`  
**Branch:** `NOTIFY-SERVICE`

**Prior handoff:** [`2026-06-10_notification-service_post-inspection_context_snapshot.md`](./2026-06-10_notification-service_post-inspection_context_snapshot.md)

## Progress

| Metric | Value | Notes |
|--------|-------|-------|
| Roadmap execution | **~90%** | P7 submit partial |
| MVP code | **~97%** | unchanged |
| Quality gate | **100%** | `make verify` green (pint CRLF fixed) |
| Repo hygiene | **done** | ignore files aligned with bind-mount model |

## Delta this session

| Change | Detail |
|--------|--------|
| `_scaffold/` | **deleted** by operator — was staging only, not needed post-MVP |
| `.gitignore` | removed `/_scaffold/`; removed `/inspections/` (was blocking `parse_report.py` + `README`) |
| `.dockerignore` | build context = only `docker/php/entrypoint.sh`; excludes `docs/`, `vendor/`, `tests/`, `inspections/`, full Laravel tree |
| Pint | CRLF on tests/routes fixed via `vendor/bin/pint` in container |

## Docker / git zones

| Path | Git | Image build context | Container runtime |
|------|-----|---------------------|-------------------|
| `app/`, `config/`, `tests/`, … | yes | **excluded** | bind-mount (`x-laravel-volumes`) |
| `docs/` | yes | excluded | not mounted |
| `docs/prompt-rules/` | **no** (gitignore) | excluded | not mounted |
| `inspections/*.xml` | **no** (`inspections/.gitignore`) | excluded | not mounted |
| `inspections/parse_report.py`, `README.md` | **yes** (trackable) | excluded | not mounted |
| `docker/php/entrypoint.sh` | yes | **only COPY** into image | in image |

Canon: [`docs/dev/REPO_LAYOUT.md`](../dev/REPO_LAYOUT.md)

## Verified (evidence)

| Check | Result |
|-------|--------|
| `make verify` | exit 0 — after pint line-ending fix |
| `docker compose build notification_service_app` | OK — slim context |
| `git check-ignore inspections/parse_report.py` | **not ignored** |
| `git check-ignore inspections/foo.xml` | ignored |

## Current status (unchanged from post-inspection)

- MVP hexagonal, 27 tests, PHPStorm P1 IDE optional
- Submit path: **review → commit (operator) → P7 public repo**

## Remaining before commit

1. Operator review
2. `git add` — include `inspections/parse_report.py`, `README.md`, `.gitignore`, `.dockerignore` if desired
3. Commit on request: `type(NOTIFY-SERVICE): summary`
4. P7 public remote

## Pitfalls

| Issue | Mitigation |
|-------|------------|
| CRLF after Windows edits | `docker compose exec -T notification_service_app vendor/bin/pint` |
| `/inspections/` in root `.gitignore` | breaks tracking tools — use `inspections/.gitignore` for `*.xml` only |
| Expecting `docs/` in container | never mounted — by design |

## Prompt-rules / skills delta

| File | Change |
|------|--------|
| `docs/dev/REPO_LAYOUT.md` | zones table + dockerignore model |
| `.cursor/skills/laravel-stack-practice/SKILL.md` | Docker zones, CRLF/pint |
| `.cursor/skills/wsl-shell-execution/SKILL.md` | pint fix, build context |
| `.cursor/skills/practice-project-lifecycle/SKILL.md` | pre-commit hygiene, no `_scaffold` |
| `AGENT_NEXT_SESSION.md` | pointer → this snapshot |

## Paste into chat

```text
Канон: @docs/prompt-rules/AGENT_START.md @docs/prompt-rules/INDEX.md @AGENT_NEXT_SESSION.md
Handoff: @docs/snapshots/2026-06-10_notification-service_pre-commit-hygiene_context_snapshot.md
ТЗ: @docs/source/TEST_ASSIGNMENT.md
Layout: @docs/dev/REPO_LAYOUT.md
Задача: commit по запросу → P7 public repo
```
