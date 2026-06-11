# ADR 0002: Queue topology & priority lanes

Date: 2026-06-10 (revalidation)  
Status: **Accepted**  
Accepted: 2026-06-10 (gate [`REVIEW_Architect_CTO_ADR.md`](../roadmap/REVIEW_Architect_CTO_ADR.md))  
Decision ID: **D-queue**  
Previous: draft 2026-06-10; Accepted 2026-06-09

## Context

TZ requires **transactional** notifications at **highest priority** — sent **outside the marketing queue**, ahead of marketing bulk. Broker must persist messages (reliability).

## Decision drivers

- «Вне очереди» in TZ = **must not wait behind marketing backlog**, not synchronous HTTP.
- At-least-once delivery and retry require broker-backed workers ([`0003-idempotency-reliability.md`](./0003-idempotency-reliability.md)).
- MVP operability: two queues easier than RabbitMQ priority headers alone.

## Decision

| Priority | Behavior | RabbitMQ queue | Worker |
|----------|----------|----------------|--------|
| `transactional` | Fast lane — never blocked by marketing backlog | `notifications.transactional` | Dedicated worker `--tries=5` |
| `marketing` | Standard async bulk | `notifications.marketing` | Dedicated worker `--tries=3` |

**Routing:** `POST /api/notifications/bulk` validates `priority` and dispatches jobs to the matching queue.

**Worker commands (compose draft):**

```text
worker-transactional: queue:work rabbitmq --queue=notifications.transactional --tries=5 --timeout=90
worker-marketing:     queue:work rabbitmq --queue=notifications.marketing     --tries=3 --timeout=90
```

Retry backoff details: [`0003-idempotency-reliability.md`](./0003-idempotency-reliability.md).

```mermaid
flowchart LR
  bulkApi[POST_bulk] --> router[PriorityRouter]
  router -->|transactional| txQ[tx_queue]
  router -->|marketing| mktQ[marketing_queue]
  txQ --> txWorker[TxWorker_tries5]
  mktQ --> mktWorker[MktWorker_tries3]
  txWorker --> gateway[SmsOrEmailGateway]
  mktWorker --> gateway
  gateway --> pg[(PostgreSQL_status)]
```

## Alternatives considered

1. **Synchronous send in HTTP controller** — weak at-least-once. Rejected.
2. **Single queue + RabbitMQ message priority** — harder in Laravel. Rejected for MVP.
3. **Kafka partitions** — deferred in [`0001-stack-choice.md`](./0001-stack-choice.md).

## Consequences

- (+) Clear separation for integration test «priority bypass».
- (+) Transactional lane gets more retry attempts (operator 2026-06-10).
- (–) Two worker processes required.

- Laravel: `QUEUE_CONNECTION=rabbitmq`; package `vladimir-yuldashev/laravel-queue-rabbitmq` v15.
- Compose: [`docker-compose.yml`](../../docker-compose.yml) — **unverified**.

## Risks & mitigations

| Risk | Mitigation |
|------|------------|
| Marketing flood starves tx | Separate worker per tx queue |
| Job lost before ack | At-least-once + retry in ADR 0003 |

## Links

- Stack: [`0001-stack-choice.md`](./0001-stack-choice.md)
- Reliability: [`0003-idempotency-reliability.md`](./0003-idempotency-reliability.md)
- Tests: skill scenario 2
