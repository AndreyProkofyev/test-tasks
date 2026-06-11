# Plan review — Fable lens (`132849981`)

**Date:** 2026-06-11  
**Reviewer role:** independent plan auditor (pre-execution, no code)  
**Protocol:** [`../prompt-rules/SKILL_Plan_Review_MultiModel.md`](../prompt-rules/SKILL_Plan_Review_MultiModel.md) — B) plan разработки (доп. линза **Fable**)  
**Scope:** согласованность PLAN / ROADMAP / ADR 0001–0008 / skill / compose draft

## Inputs reviewed

| Artifact | Path |
|----------|------|
| Agent canon | `docs/prompt-rules/AGENT_START.md`, `docs/prompt-rules/INDEX.md` |
| Plan | `docs/plans/PLAN.md` |
| Roadmap | `docs/roadmap/ROADMAP_Notification_Service.md` |
| Architect gate | `docs/roadmap/REVIEW_Architect_CTO_ADR.md` |
| ADR | `docs/adr/README.md`, `0001`–`0008` |
| Traceability | `docs/dev/TZ_ADR_TRACEABILITY.md` |
| Packages | `docs/dev/PACKAGES_RESEARCH.md` |
| Architecture | `docs/roadmap/ARCHITECTURE.md` |
| Tests | `docs/prompt-rules/SKILL_Notification_Integration_Tests.md` |
| Quality | `docs/coding-standard/Practice_Laravel_Quality_Baseline.md`, `RULE_PHP_Standards.md` |
| Compose draft | `docker-compose.yml` |

Operator decisions (not disputed): Laravel 12 + PHP 8.4, RabbitMQ, Redis cache default, Pragmatic Hexagonal, packages locked, `request_uuid` + `X-Request-Uuid`, retry tx 5 / mkt 3, DLQ = `dropped` + `failed_jobs`, test variant A, gate → Accepted → P2.

---

## Verdict

| Gate | Result |
|------|--------|
| Ready for **architect gate** | **да, с оговорками** |
| Ready for **P2 execute** | **нет** |

**Consensus (Fable agrees):** gate сейчас; P2 только после ADR **Accepted** + compose fix (B1 обязателен; B2 при scaffold).

---

## Blockers (P2 / gate)

| ID | Severity | File | Issue | Recommendation |
|----|----------|------|-------|----------------|
| **B1** | **High (P2)** | `docker-compose.yml:76` | `worker-transactional` имеет `--tries=3`; ADR 0002/0003 требуют **`--tries=5`** для tx-lane | Исправить до старта P2; tracked в ROADMAP P0 exit criteria |
| **B2** | Medium (P2) | `docker-compose.yml` env | Нет `CACHE_STORE=redis`, `SENTRY_LARAVEL_DSN=`, `IDEMPOTENCY_REDIS_FALLBACK_PG=false` | Единый канон: compose `&app_env` или явно «только `.env`» в ADR 0006 |
| **B3** | Medium (P2, не gate) | `docs/plans/` | Стабы `PLAN_P2..P7.md` отсутствуют при ссылках в ROADMAP/PLAN | Создать стабы или убрать из P1 scope |
| **B4** | Gate (процессный) | `REVIEW_Architect_CTO_ADR.md` | Чекбоксы Draft/Accepted пусты — gate не запускался | Следующий шаг оператора/архитектора |

---

## Contradictions / drift

| ADR / PLAN | Other artifact | Severity |
|------------|----------------|----------|
| ADR 0002: tx worker `--tries=5` | compose: `--tries=3` (= B1) | **High** |
| Variant A: E1–E3 post-MVP (skill, ROADMAP P6, PLAN) | ROADMAP **P4 scope**: E1–E3 в обязательный объём фазы | Medium |
| ADR 0003/0008: max tries → `dropped` из `queued` | `ARCHITECTURE.md` FSM: `sent → dropped` «retry exhausted» | Low |
| ADR 0003: mkt backoff `30,120,300` при `$tries=3` | Третье значение backoff недостижимо при 3 попытках | Low |
| Operator: deferred E6, R4 | Skill также deferred **E7 (409)** — не в operator summary | Low |
| ADR 0002 «Consequences» | Bullets про `QUEUE_CONNECTION` / compose внутри секции Consequences | Cosmetic |
| PACKAGES_RESEARCH: версии RMQ, l5-swagger | `sentry/sentry-laravel` без версии Packagist | Cosmetic |

---

## Risks & hidden assumptions

- **At-least-once double-send window:** ack после `sent` + check «still `queued`» не закрывает краш между успехом mock-gateway и записью `sent` — окно остаётся; ADR 0003 формулирует риск как закрытый.
- **Тест 2 (priority bypass)** на реальном RMQ — гонки/flakiness; безопаснее ассертить маршрутизацию + обработку tx при заполненной mkt.
- **`make test --filter=Notification`** — неявная конвенция имён; не зафиксирована как правило.
- **`rabbitmq:3.13`** — community support ended; для тестового не блокер.
- **l5-swagger 11.0.1** требует `laravel/framework ^12.1` — при scaffold проверить L12.1+.
- **Subscriber без phone/email** — mock получает только id; ADR 0004 признаёт (README).

---

## Test scope (variant A)

| Pair | Aligned? |
|------|----------|
| skill ↔ PLAN ↔ ROADMAP ↔ ADR 0008 | **да**, с правкой ROADMAP P4 (E1–E3 = stretch, не обязательный объём фазы) |
| Operator variant A | TZ 1–5 submit; E1–E3/R2–R3 stretch; E6/R4/E7 deferred |

---

## Open questions (critical)

1. **Кто и как исполняет architect gate** — процедура запуска не зафиксирована.
2. **B2:** канон env — compose `environment:` или `.env`?
3. **Тест 2:** порядок по времени или маршрутизация + независимость воркеров?

---

## One-line summary

ADR-комплект согласован и готов к gate с минорными doc-правками; P2 заблокирован B1–B3, критичен только `--tries=5` в compose.

---

## Post-review actions (documentation only)

- [x] This review artifact
- [ ] Pre-P2: fix B1 in `docker-compose.yml`
- [ ] Architect gate: `REVIEW_Architect_CTO_ADR.md` → Accepted
- [ ] Optional: ROADMAP P4 E1–E3 tier; ADR 0003 at-least-once wording

**Related:** [`REVIEW_Plan_MultiModel_Codex_2026-06-11.md`](./REVIEW_Plan_MultiModel_Codex_2026-06-11.md) · [`REVIEW_Plan_MultiModel_Opus_2026-06-11.md`](./REVIEW_Plan_MultiModel_Opus_2026-06-11.md) · [`REVIEW_Architect_CTO_ADR.md`](./REVIEW_Architect_CTO_ADR.md) · [`../snapshots/2026-06-11_notification-service_context_snapshot.md`](../snapshots/2026-06-11_notification-service_context_snapshot.md)

**Last-updated:** 2026-06-11
