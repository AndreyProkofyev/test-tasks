# PHPStorm — project setup (`132849981`)

**Last-updated:** 2026-06-11  
**Inspections:** [`../../inspections/README.md`](../../inspections/README.md)

## P1 — Sources & Inspect scope (one-time)

### 1. PHP / Composer

1. **Settings → PHP** — language level **8.4** (match `docker-compose` / ADR 0001).
2. **Settings → PHP → Composer** — enable Composer; path to project `composer.json`.
3. Wait for index + `.phpstorm.meta.php` / stubs from `vendor/` (local `composer install` on host optional; container has vendor via mount).

### 2. Test Sources Root

1. Right-click **`tests/`** → **Mark Directory as → Test Sources Root**.
2. Confirms PSR-4 `Tests\` ↔ `tests/` (see `composer.json` `autoload-dev`).

Fixes false **PhpIllegalPsrClassPathInspection** on `tests/Feature/Notification/*`.

### 3. Custom scope «Notification Service — inspect»

**Settings → Appearance & Behavior → Scopes → +**

| Field | Value |
|-------|--------|
| Name | `Notification Service — inspect` |
| Pattern | see below |

**Include** (union):

```
file[vacancy_132849981_notification_service]:app//*
file[vacancy_132849981_notification_service]:tests//*
file[vacancy_132849981_notification_service]:bootstrap/app.php
file[vacancy_132849981_notification_service]:bootstrap/rector.php
file[vacancy_132849981_notification_service]:config/phpstan.neon
file[vacancy_132849981_notification_service]:config/idempotency.php
file[vacancy_132849981_notification_service]:routes/api.php
```

**Exclude** (if scope UI supports, or use negation in profile):

- `vendor`
- `storage`
- `bootstrap/cache`
- `resources/views/vendor`
- `public/vendor`

### 4. Inspect Code

**Code → Inspect Code…** → Scope: **Notification Service — inspect** (not whole project).

Export XML → [`../../inspections/`](../../inspections/) → `python3 inspections/parse_report.py`.

## P2 / P3 (code)

| Item | Status |
|------|--------|
| P2 `return null` in `bootstrap/app.php` exception renderers | **done** |
| P3 `@property` on Eloquent models | **done** — `NotificationModel`, `NotificationBatchModel`, `SubscriberModel` |

## Quality gate (canon)

PHPStorm ≠ submit bar. Before commit/submit:

```bash
make verify
```

PHPStan: `config/phpstan.neon` level 5 on `app/` only.
