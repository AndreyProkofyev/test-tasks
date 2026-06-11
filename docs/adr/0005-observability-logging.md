# ADR 0005: Observability — logging, request_uuid & Sentry

Date: 2026-06-10  
Status: **Accepted**  
Accepted: 2026-06-10 (gate [`REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md))  
Decision ID: **D-observability**

## Context

TZ requires debuggable async chain (queue → DB → gateway). Operator decisions (2026-06-10): structured logging with **`request_uuid`**, optional **Sentry**, no OpenTelemetry in MVP.

Project rule: [`../../prompt-rules/RULE_Logging_Context_Minimum.md`](../../prompt-rules/RULE_Logging_Context_Minimum.md).

## Decision drivers

- Trace bulk request through HTTP → jobs → mock gateway without PII.
- MVP 2–3 days — framework logging + optional Sentry sufficient.
- Architect expects operational discipline.

## Decision — logging

| Topic | Choice |
|-------|--------|
| Trace ID (log key) | **`request_uuid`** — one key across HTTP → job → gateway |
| HTTP header | **`X-Request-Uuid`** — client may send; echo in response |
| Middleware | **`RequestUuidMiddleware`** — generates UUID v4 if header absent |
| Implementation | Laravel `Log` + `Log::withContext()`; PSR-3 at Infrastructure boundary |
| Required context | `request_uuid`, `subscriber_id`, `notification_id`, `channel`, `priority` |
| Log channel | `stack` default; optional `notifications` in `config/logging.php` |
| Format | JSON context array per log line |
| Out of scope | OpenTelemetry, Jaeger, ELK |

**Deprecated:** `correlation_id`, `X-Correlation-Id` — do not use in new code.

```mermaid
flowchart LR
  http[BulkAPI] --> mw[RequestUuidMiddleware]
  mw --> logCtx[LogContext]
  mw --> dispatch[DispatchJob]
  dispatch --> worker[SendJob]
  worker --> gw[MockGateway]
  worker --> logCtx
  gw --> logCtx
```

## Decision — Sentry (optional, P2 install)

| Topic | Choice |
|-------|--------|
| Package | `sentry/sentry-laravel` |
| Default | `SENTRY_LARAVEL_DSN=` empty → **no-op** |
| Scope level | **B:** exceptions + tags `request_uuid`, `subscriber_id`, `notification_id`, `channel`, `priority` |
| Tracing | `SENTRY_TRACES_SAMPLE_RATE=0` in MVP |
| Hexagonal rule | `Sentry\*` only in Infrastructure / middleware — not Domain/Application |

## Alternatives considered

1. **OpenTelemetry** — rejected for MVP.
2. **Sentry breadcrumbs (level C)** — deferred; tags sufficient.
3. **`correlation_id` naming** — renamed to `request_uuid` for clarity.

## Consequences

- (+) Searchable traces via `request_uuid` in logs and Sentry.
- (–) No distributed trace UI without Sentry DSN.
- (–) Job must restore `request_uuid` in `handle()`.

## Risks & mitigations

| Risk | Mitigation |
|------|------------|
| Lost uuid across queue | Pass `requestUuid` in job constructor |
| PII in logs/Sentry | ids only — RULE_Security_NoSecrets |

## Links

- Stack: [`0001-stack-choice.md`](./0001-stack-choice.md)
- Exceptions: [`0008-exception-handling.md`](./0008-exception-handling.md)
- Hexagonal: [`0007-hexagonal-architecture.md`](./0007-hexagonal-architecture.md)
