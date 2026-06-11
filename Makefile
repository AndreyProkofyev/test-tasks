# Notification Service — ops wrapper (ADR 0006). Run from WSL: make up
COMPOSE ?= docker compose
APP_SERVICE ?= notification_service_app
SMOKE_SCRIPT ?= docs/scripts/smoke-e2e.sh

.PHONY: help init env env-reset up down logs ps migrate wait-app key-generate test test-parallel audit pint phpstan rector lint verify smoke shell inspect-report

help:
	@echo "Targets: env-reset init up down migrate test pint lint verify smoke shell"

# Create .env from example when missing (required for compose bind-mount)
env:
	@test -f .env || cp .env.example .env

# Recreate .env from canonical .env.example (clean bootstrap)
env-reset:
	cp .env.example .env

init: env-reset
	$(COMPOSE) run --rm $(APP_SERVICE) php artisan key:generate --force

wait-app:
	@echo "Waiting for $(APP_SERVICE) (healthcheck)..."
	@i=0; while [ $$i -lt 90 ]; do \
		status=$$($(COMPOSE) ps $(APP_SERVICE) --format '{{.Health}}' 2>/dev/null | head -1); \
		[ "$$status" = "healthy" ] && exit 0; \
		i=$$((i+1)); sleep 2; \
	done; \
	echo "Warning: $(APP_SERVICE) not healthy after 3m — run: make logs"

up: env
	$(COMPOSE) up -d --build
	@$(MAKE) --no-print-directory wait-app
	@$(MAKE) --no-print-directory migrate

down:
	$(COMPOSE) down

logs:
	$(COMPOSE) logs -f --tail=100

ps:
	$(COMPOSE) ps

migrate:
	$(COMPOSE) exec -T $(APP_SERVICE) php artisan migrate --force

key-generate:
	$(COMPOSE) exec -T $(APP_SERVICE) php artisan key:generate --force

test:
	$(COMPOSE) exec -T $(APP_SERVICE) php artisan test

test-parallel:
	$(COMPOSE) exec -T $(APP_SERVICE) php artisan test --parallel

audit:
	$(COMPOSE) exec -T $(APP_SERVICE) composer audit

pint:
	$(COMPOSE) exec -T $(APP_SERVICE) vendor/bin/pint --test

phpstan:
	$(COMPOSE) exec -T $(APP_SERVICE) vendor/bin/phpstan analyse -c config/phpstan.neon --memory-limit=512M

rector:
	$(COMPOSE) exec -T $(APP_SERVICE) vendor/bin/rector process --config bootstrap/rector.php --dry-run

lint: audit pint phpstan rector

verify: lint test test-parallel

smoke:
	sed -i 's/\r$$//' $(SMOKE_SCRIPT)
	bash $(SMOKE_SCRIPT)

shell:
	$(COMPOSE) exec $(APP_SERVICE) bash

inspect-report:
	python3 inspections/parse_report.py
