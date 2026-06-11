# Notification Service

Микросервис массовых SMS/Email уведомлений (тестовое задание, Laravel 12).

**Стек:** PHP 8.4, PostgreSQL, Redis, RabbitMQ, Docker Compose.

---

## Quick Start

**Требования:** Docker Engine + Docker Compose v2.

```bash
git clone <repo-url>
cd <repo>
make init    # cp .env.example → .env + APP_KEY
make up
```

Пересоздать `.env` с нуля: `make env-reset` затем `make init` или `make up` (entrypoint сгенерирует `APP_KEY`).

Альтернатива без Makefile:

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec -T notification_service_app php artisan migrate --force
```

Первый запуск: entrypoint выполнит `composer install` (если нет `vendor/`), `key:generate`, миграции.

| Сервис | URL |
|--------|-----|
| HTTP API | http://localhost:8081 |
| Health | http://localhost:8081/up |
| Swagger UI | http://localhost:8081/api/documentation |
| RabbitMQ management | http://localhost:15672 (guest/guest — только local dev) |

```bash
make ps          # статус контейнеров
make migrate     # миграции
make test        # PHPUnit — полный suite, sequential (27 tests)
make test-parallel  # ParaTest — тот же suite, parallel workers
make audit       # composer audit — security advisories
make verify      # audit + lint + test + test-parallel (submit gate)
make down        # остановить стек
```

Учётные данные БД в `.env.example` (`notify` / `notify_secret`) — только для локальной разработки.

---

## API

| Method | Path | Описание |
|--------|------|----------|
| `POST` | `/api/notifications/bulk` | Массовая отправка; заголовок **`Idempotency-Key`** обязателен |
| `GET` | `/api/subscribers/{id}/notifications` | История уведомлений подписчика |

**Документация:**

- Swagger UI: http://localhost:8081/api/documentation
- OpenAPI JSON: http://localhost:8081/docs/api-docs.json
- Postman: импорт [`docs/api/postman/notification-service.json`](docs/api/postman/notification-service.json)

Обновить OpenAPI после изменений кода:

```bash
docker compose exec -T notification_service_app php artisan l5-swagger:generate
```

### Примеры curl

Bulk (marketing SMS):

```bash
curl -s -X POST http://localhost:8081/api/notifications/bulk \
  -H 'Content-Type: application/json' \
  -H 'Idempotency-Key: demo-key-001' \
  -H 'X-Request-Uuid: 00000000-0000-4000-8000-000000000001' \
  -d '{
    "channel": "sms",
    "body": "Your parcel is ready",
    "priority": "marketing",
    "recipient_ids": ["subscriber-1"]
  }'
```

История подписчика:

```bash
curl -s http://localhost:8081/api/subscribers/subscriber-1/notifications
```

Ответ bulk: **202** (новый batch) или **200** (idempotent replay). Статусы: `queued` → `sent` → `delivered` | `dropped`.

---

## Ops & troubleshooting

| Документ | Содержание |
|----------|------------|
| [docs/ops/RUNBOOK.md](docs/ops/RUNBOOK.md) | Запуск, workers, миграции, тесты |
| [docs/ops/RUNBOOK_TROUBLESHOOTING.md](docs/ops/RUNBOOK_TROUBLESHOOTING.md) | Симптом → диагностика → fix |
| [docs/ops/FAILURE_MODES.md](docs/ops/FAILURE_MODES.md) | Матрица отказов (ADR) |

---

## Development (contributors)

| Артефакт | Путь |
|----------|------|
| ТЗ | [`docs/source/TEST_ASSIGNMENT.md`](docs/source/TEST_ASSIGNMENT.md) |
| ADR | [`docs/adr/README.md`](docs/adr/README.md) |
| Roadmap | [`docs/roadmap/ROADMAP_Notification_Service.md`](docs/roadmap/ROADMAP_Notification_Service.md) |
| План | [`docs/plans/PLAN.md`](docs/plans/PLAN.md) |
| Coding bar | [`docs/coding-standard/INDEX.md`](docs/coding-standard/INDEX.md) |

Архитектура: Pragmatic Hexagonal (`app/Domain`, `app/Application`, `app/Infrastructure`).

## License

[MIT](LICENSE)

**Last-updated:** 2026-06-10
