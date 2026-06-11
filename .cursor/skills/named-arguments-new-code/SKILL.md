---
name: named-arguments-new-code
description: Named arguments in multi-parameter calls in newly created PHP/TS files. Use when implementing new Laravel jobs, tests, or API code in this practice sandbox.
---

# Named arguments (new code)

**RULE:** [`docs/prompt-rules/RULE_Named_Arguments_New_Code.md`](../../../docs/prompt-rules/RULE_Named_Arguments_New_Code.md)  
**SKILL:** [`docs/prompt-rules/SKILL_Named_Arguments_New_Code.md`](../../../docs/prompt-rules/SKILL_Named_Arguments_New_Code.md)

## When to apply

- Создаёте **новый** `.php`, `.ts`, `.vue` файл в рамках scaffold/MVP.
- Пишете **новые** методы/тесты в новых классах.

**Не** переписывайте legacy call sites без запроса.

## PHP (Laravel)

```php
$this->bulkSendHandler->handle(
    request: $request,
    idempotencyKey: $idempotencyKey,
);
```

## Related

- [`../../docs/coding-standard/Practice_Laravel_Quality_Baseline.md`](../../docs/coding-standard/Practice_Laravel_Quality_Baseline.md)
