# Architecture — Notification Service (`132849981`)

Mermaid diagrams for architect review. **Status:** aligns with **Accepted** ADR 0001–0008 (gate 2026-06-10).

**Sources:** [`../source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md), [`../adr/README.md`](../adr/README.md)  
**Mermaid canon:** [`../../prompt-rules/RULE_Mermaid_GitLab_Docs.md`](../../prompt-rules/RULE_Mermaid_GitLab_Docs.md)

---

## 1. Infrastructure (docker compose, MVP)

Single repository microservice. **No UI** (ADR 0004). Compose draft [`docker-compose.yml`](../../docker-compose.yml) — not verified yet.

```mermaid
flowchart TB
  subgraph ops["OPS WSL"]
    mk["Makefile"]
    mk -->|"make up"| compose["docker compose"]
  end

  subgraph stack["Notification Service stack"]
    nginx["nginx :8081"]
    app["Laravel 12 app PHP 8.4"]
    pg[("PostgreSQL")]
    redis[("Redis")]
    rmq[("RabbitMQ")]
    wtx["worker-transactional"]
    wmkt["worker-marketing"]
  end

  compose --> stack
  nginx --> app
  app --> pg
  app --> redis
  app --> rmq
  wtx --> rmq
  wmkt --> rmq
  wtx --> app
  wmkt --> app
```

| Service | Role |
|---------|------|
| `nginx` | HTTP entry (port 8081 draft) |
| `app` | Laravel API + dispatch |
| `postgres` | subscribers, batches, notifications |
| `redis` | idempotency fast path |
| `rabbitmq` | persistent queues |
| `worker-transactional` | queue `notifications.transactional` — `--tries=5` |
| `worker-marketing` | queue `notifications.marketing` — `--tries=3` |

---

## 2. Logical architecture (components)

```mermaid
flowchart LR
  subgraph external["Вне сервиса"]
    client["Вызывающий сервис"]
  end

  subgraph api["HTTP API Laravel"]
    bulk["POST /api/notifications/bulk"]
    hist["GET /api/subscribers/id/notifications"]
    uuidMw["RequestUuidMiddleware"]
  end

  subgraph application["Application layer"]
    router["PriorityRouter use case"]
    idem["IdempotencyService port"]
    bulkUC["BulkSendNotifications"]
    listUC["ListSubscriberNotifications"]
    sendUC["ProcessNotificationSend"]
  end

  subgraph domain["Domain layer pure PHP"]
    enums["Enums FSM"]
    ports["Port interfaces"]
  end

  subgraph data["Data and messaging"]
    pg[("PostgreSQL")]
    redis[("Redis dedup")]
    rmq[("RabbitMQ")]
  end

  subgraph gateways["Mock gateways"]
    sms["SmsGateway mock"]
    email["EmailGateway mock"]
  end

  client -->|"Idempotency-Key"| bulk
  client --> hist
  bulk --> uuidMw
  uuidMw --> bulkUC
  bulkUC --> idem
  bulkUC --> router
  bulkUC --> enums
  bulkUC --> ports
  listUC --> ports
  idem --> redis
  idem --> pg
  router --> rmq
  rmq --> sendUC
  sendUC --> sms
  sendUC --> email
  sendUC --> pg
  sendUC --> ports
  hist --> listUC
  listUC --> pg
```

**Layers (ADR 0007):** Domain + Application without `Illuminate\*`; Infrastructure implements ports; Http/Jobs are thin adapters.

**ADR mapping:** architecture [`0007`](../adr/0007-hexagonal-architecture.md), exceptions [`0008`](../adr/0008-exception-handling.md), API [`0004`](../adr/0004-domain-api.md), queues [`0002`](../adr/0002-queue-priority.md), idempotency [`0003`](../adr/0003-idempotency-reliability.md), logging [`0005`](../adr/0005-observability-logging.md).

---

## 3. Bulk send flow (sequence)

```mermaid
sequenceDiagram
  participant Client as "Вызывающий сервис"
  participant API as "Bulk API"
  participant Redis as "Redis"
  participant PG as "PostgreSQL"
  participant RMQ as "RabbitMQ"
  participant Worker as "Worker"
  participant GW as "Mock Gateway"

  Client->>API: POST bulk + Idempotency-Key
  API->>Redis: SET idempotency NX
  API->>PG: batch + notifications queued
  API->>RMQ: dispatch by priority
  API-->>Client: batch_id + notification_ids

  RMQ->>Worker: SendNotificationJob
  Worker->>PG: status check queued
  Worker->>GW: send
  GW-->>Worker: ok
  Worker->>PG: status sent
  Worker->>Worker: SimulateDelivery
  Worker->>PG: status delivered or dropped
```

---

## 4. Notification status FSM (ADR 0004)

```mermaid
stateDiagram-v2
  [*] --> queued: "принято"
  queued --> sent: "шлюз mock"
  sent --> delivered: "callback sim"
  queued --> dropped: "ошибка"
  sent --> dropped: "retry exhausted"
  delivered --> [*]
  dropped --> [*]
```

| Code | RU (TZ) |
|------|---------|
| `queued` | в очереди |
| `sent` | отправлено |
| `delivered` | доставлено |
| `dropped` | отброшено |

---

## 5. Priority lanes (ADR 0002)

```mermaid
flowchart LR
  bulkApi["POST bulk"] --> router["PriorityRouter"]
  router -->|"transactional"| txQ["notifications.transactional"]
  router -->|"marketing"| mktQ["notifications.marketing"]
  txQ --> txWorker["TxWorker"]
  mktQ --> mktWorker["MktWorker"]
  txWorker --> gateway["SmsOrEmailGateway mock"]
  mktWorker --> gateway
  gateway --> pg[("PostgreSQL status")]
```

Transactional lane must not wait behind marketing backlog (TZ: «вне очереди» — fast lane, not synchronous HTTP).

---

**Last-updated:** 2026-06-10
