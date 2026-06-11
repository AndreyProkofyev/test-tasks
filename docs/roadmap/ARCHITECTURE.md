# Architecture — Notification Service (`132849981`)

Mermaid diagrams for architect review. **Status:** aligns with **Accepted** ADR 0001–0008 (gate 2026-06-10).

**Sources:** [`../source/TEST_ASSIGNMENT.md`](../source/TEST_ASSIGNMENT.md), [`../adr/README.md`](../adr/README.md)  
**Mermaid canon:** [`../prompt-rules/RULE_Mermaid_GitLab_Docs.md`](../prompt-rules/RULE_Mermaid_GitLab_Docs.md)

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

  subgraph api["HTTP adapters"]
    bulk["POST /api/notifications/bulk"]
    hist["GET /api/subscribers/id/notifications"]
    uuidMw["RequestUuidMiddleware"]
  end

  subgraph application["Application handlers"]
    bulkH["BulkSendHandler"]
    listH["GetSubscriberNotificationsHandler"]
    sendH["SendNotificationHandler"]
    failH["NotificationFailedHandler"]
  end

  subgraph domain["Domain ports"]
    ports["Gateway Repo Idempotency Queue UnitOfWork Logger"]
  end

  subgraph infra["Infrastructure adapters"]
    pg[("PostgreSQL Eloquent")]
    redis[("Redis idempotency")]
    rmq[("LaravelNotificationQueue")]
    sms["RecordingSmsGateway"]
    email["RecordingEmailGateway"]
  end

  subgraph jobs["Job adapters"]
    sendJob["SendNotificationJob"]
    simJob["SimulateDeliveryJob"]
  end

  client -->|"Idempotency-Key"| bulk
  client --> hist
  bulk --> uuidMw --> bulkH
  hist --> listH
  bulkH --> ports
  listH --> ports
  ports --> pg
  ports --> redis
  ports --> rmq
  rmq --> sendJob --> sendH
  sendH --> sms
  sendH --> email
  sendH --> pg
  sendJob -->|"max tries"| failH
  sendH --> simJob

  style domain fill:#2d6a4f,color:#fff
  style ports fill:#2d6a4f,color:#fff
  style bulkH fill:#40916c,color:#fff
  style listH fill:#40916c,color:#fff
  style sendH fill:#40916c,color:#fff
  style failH fill:#40916c,color:#fff
  style pg fill:#2d6a4f,color:#fff
  style redis fill:#2d6a4f,color:#fff
  style sms fill:#2d6a4f,color:#fff
  style email fill:#2d6a4f,color:#fff
  style bulk fill:#52b788,color:#000
  style hist fill:#52b788,color:#000
  style uuidMw fill:#52b788,color:#000
  style rmq fill:#52b788,color:#000
  style sendJob fill:#52b788,color:#000
  style simJob fill:#52b788,color:#000
  style client fill:#e9c46a,color:#000
  style api fill:#40916c,color:#fff
  style application fill:#40916c,color:#fff
  style infra fill:#2d6a4f,color:#fff
  style jobs fill:#52b788,color:#000
```

**Layers (ADR 0007):** Application without `Illuminate\*` facades; Infrastructure implements ports (`LaravelUnitOfWork`, `LaravelNotificationQueue`, `LaravelNotificationLogger`); Http/Jobs delegate to Application handlers.

**ADR mapping:** architecture [`0007`](../adr/0007-hexagonal-architecture.md), exceptions [`0008`](../adr/0008-exception-handling.md), API [`0004`](../adr/0004-domain-api.md), queues [`0002`](../adr/0002-queue-priority.md), idempotency [`0003`](../adr/0003-idempotency-reliability.md), logging [`0005`](../adr/0005-observability-logging.md).

---

## 3. Class diagram (hexagonal, ADR 0007)

Ports, handlers, and adapters as in `app/` (MVP). Post-MVP ports `CacheStore`, `HttpClient`, `Clock` — see ADR 0007, not shown.

```mermaid
classDiagram
  direction TB

  class BulkNotificationController {
    +store()
  }
  class SubscriberNotificationsController {
    +index()
  }
  class SendNotificationJob {
    +handle()
    +failed()
  }
  class SimulateDeliveryJob {
    +handle()
  }

  class BulkSendHandler {
    <<readonly>>
    +handle()
  }
  class SendNotificationHandler {
    <<readonly>>
    +handle()
  }
  class GetSubscriberNotificationsHandler {
    <<readonly>>
    +handle()
  }
  class NotificationFailedHandler {
    <<readonly>>
    +handle()
  }
  class SimulateDeliveryHandler {
    <<readonly>>
    +handle()
  }

  class BulkSendCommand {
    <<dto>>
  }
  class BulkSendResult {
    <<dto>>
  }

  class IdempotencyStore {
    <<interface>>
  }
  class NotificationRepository {
    <<interface>>
  }
  class SubscriberRepository {
    <<interface>>
  }
  class NotificationQueue {
    <<interface>>
  }
  class UnitOfWork {
    <<interface>>
  }
  class SmsGateway {
    <<interface>>
  }
  class EmailGateway {
    <<interface>>
  }
  class NotificationLogger {
    <<interface>>
  }
  class ErrorReporter {
    <<interface>>
  }

  class RedisIdempotencyStore
  class InMemoryIdempotencyStore
  class EloquentNotificationRepository
  class EloquentSubscriberRepository
  class LaravelNotificationQueue
  class LaravelUnitOfWork
  class RecordingSmsGateway
  class RecordingEmailGateway
  class LaravelNotificationLogger
  class NoopErrorReporter

  class NotificationStatus {
    <<enumeration>>
  }
  class NotificationStatusTransition
  class Channel {
    <<enumeration>>
  }
  class Priority {
    <<enumeration>>
  }

  BulkNotificationController --> BulkSendHandler : uses
  BulkSendHandler --> BulkSendCommand : in
  BulkSendHandler --> BulkSendResult : out
  SubscriberNotificationsController --> GetSubscriberNotificationsHandler : uses
  SendNotificationJob --> SendNotificationHandler : uses
  SendNotificationJob --> NotificationFailedHandler : failed
  SendNotificationJob --> ErrorReporter : reports
  SimulateDeliveryJob --> SimulateDeliveryHandler : uses

  BulkSendHandler --> IdempotencyStore
  BulkSendHandler --> NotificationRepository
  BulkSendHandler --> SubscriberRepository
  BulkSendHandler --> UnitOfWork
  BulkSendHandler --> NotificationQueue

  SendNotificationHandler --> NotificationRepository
  SendNotificationHandler --> SmsGateway
  SendNotificationHandler --> EmailGateway
  SendNotificationHandler --> NotificationQueue
  SendNotificationHandler --> NotificationLogger

  GetSubscriberNotificationsHandler --> NotificationRepository
  GetSubscriberNotificationsHandler --> SubscriberRepository

  NotificationFailedHandler --> NotificationRepository
  SimulateDeliveryHandler --> NotificationRepository

  NotificationStatusTransition --> NotificationStatus : guards

  IdempotencyStore <|.. RedisIdempotencyStore
  IdempotencyStore <|.. InMemoryIdempotencyStore
  NotificationRepository <|.. EloquentNotificationRepository
  SubscriberRepository <|.. EloquentSubscriberRepository
  NotificationQueue <|.. LaravelNotificationQueue
  UnitOfWork <|.. LaravelUnitOfWork
  SmsGateway <|.. RecordingSmsGateway
  EmailGateway <|.. RecordingEmailGateway
  NotificationLogger <|.. LaravelNotificationLogger
  ErrorReporter <|.. NoopErrorReporter

  classDef adapter fill:#52b788,color:#000
  classDef application fill:#40916c,color:#fff
  classDef domain fill:#2d6a4f,color:#fff
  classDef port fill:#2d6a4f,color:#fff

  class BulkNotificationController adapter
  class SubscriberNotificationsController adapter
  class SendNotificationJob adapter
  class SimulateDeliveryJob adapter

  class BulkSendHandler application
  class SendNotificationHandler application
  class GetSubscriberNotificationsHandler application
  class NotificationFailedHandler application
  class SimulateDeliveryHandler application

  class IdempotencyStore port
  class NotificationRepository port
  class SubscriberRepository port
  class NotificationQueue port
  class UnitOfWork port
  class SmsGateway port
  class EmailGateway port
  class NotificationLogger port
  class ErrorReporter port

  class NotificationStatus domain
  class NotificationStatusTransition domain
  class Channel domain
  class Priority domain
```

| Layer | Classes in diagram |
|-------|-------------------|
| **Adapters** (`Http`, `Jobs`) | Controllers, `SendNotificationJob`, `SimulateDeliveryJob` |
| **Application** | `*Handler`, DTOs `BulkSendCommand` / `BulkSendResult` |
| **Domain** | Enums, `NotificationStatusTransition`, port interfaces, exceptions (see ADR 0008) |
| **Infrastructure** | `Redis*`, `Eloquent*`, `Laravel*`, `Recording*` gateways, `NoopErrorReporter` |

`InMemoryIdempotencyStore` — test driver (`IDEMPOTENCY_DRIVER=memory`). `SendNotificationJob::failed()` resolves `NotificationFailedHandler` via container (Laravel does not DI the second argument).

---

## 4. Bulk send flow (sequence)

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

## 5. Notification status FSM (ADR 0004)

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

## 6. Priority lanes (ADR 0002)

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

**Last-updated:** 2026-06-10 — §3 class diagram (ADR 0007)
