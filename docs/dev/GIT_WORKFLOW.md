# Git workflow — Notification Service `132849981`

**Branch / task:** `NOTIFY-SERVICE`  
**Shell:** WSL bash first.

## Conventional Commits

Spec: [Conventional Commits 1.0.0 (RU)](https://www.conventionalcommits.org/ru/v1.0.0/#%d1%81%d0%bf%d0%b5%d1%86%d0%b8%d1%84%d0%b8%d0%ba%d0%b0%d1%86%d0%b8%d1%8f)

```text
<type>(NOTIFY-SERVICE): <description>

[optional body]

[optional footer(s)]
```

**Scope is always `NOTIFY-SERVICE`** (branch = task name).

Types: `feat`, `fix`, `docs`, `style`, `refactor`, `perf`, `test`, `build`, `ci`, `chore`, `ops`.

## Line endings

| Layer | Policy |
|-------|--------|
| Repo | [`.gitattributes`](../../.gitattributes) — LF |
| Local (once) | `git config --local core.autocrlf false` + `core.eol lf` |

Commits from **WSL only** on Windows.

## Initial commits (bootstrap)

| # | Message |
|---|---------|
| 1 | `docs(NOTIFY-SERVICE): add ADR roadmap and project planning artifacts` |
| 2 | `build(NOTIFY-SERVICE): add compose stack for PHP postgres redis rabbitmq` |
| 3 | `chore(NOTIFY-SERVICE): add Laravel 12 skeleton without vendor` |

**Last-updated:** 2026-06-11
