---
name: laravel-data-seeding
description: >-
  Adds or updates demo/seed data in the Laravel ecommerce project safely.
  Use when the user asks to add sample data, seed more records, generate test
  orders/revenue, update seeders, or run seeding commands.
---

# Laravel Data Seeding (ecom)

## When to apply

Apply this skill when the user asks to:
- them du lieu mau / seed du lieu
- tao them don hang, doanh thu, user demo
- cap nhat seeder hoac migration lien quan den du lieu demo

## Rules

1. **Do not wipe data unless asked**
   - Never run `migrate:fresh` by default.
   - Use `php artisan db:seed --class=...` for targeted updates when possible.

2. **Data-loss protection is mandatory**
   - Never truncate/delete production-like business data by default (`orders`, `order_items`, `users`, `payments`, `refunds`, `inventories`, `stock_movements`, `reviews`, `addresses`).
   - For any destructive command (`migrate:fresh`, `db:wipe`, `truncate`, mass delete), require explicit user confirmation in the same turn.
   - Before destructive operations, require a backup/export plan and state impact clearly.
   - Prefer additive updates (insert/upsert) over delete-and-recreate.
   - If uncertain whether existing data is important, stop and ask first.

3. **Prefer idempotent seeding**
   - Use `updateOrCreate()` / `firstOrCreate()` for static reference data.
   - Avoid creating duplicates on repeated seed runs.

4. **Keep demo data realistic**
   - Spread timestamps across days/weeks for dashboards.
   - Mix statuses (`completed`, `pending`, `cancelled`) when relevant.
   - Keep totals/tax/shipping internally consistent.

5. **Respect existing data**
   - Do not delete unrelated records.
   - If destructive reset is needed, ask the user first.

## Implementation checklist

- [ ] Identify target entities and seeder file(s).
- [ ] Add/adjust seed logic with repeatable behavior.
- [ ] Run syntax checks for edited PHP files.
- [ ] Run the smallest safe seeding command.
- [ ] Report what was added/updated and exact command run.

## Command guide (PowerShell)

From `laravel/`:

```powershell
# Run one seeder only
php artisan db:seed --class=MenuSeeder

# Run all seeders defined in DatabaseSeeder
php artisan db:seed

# Full reset (ONLY when user explicitly requests)
php artisan migrate:fresh --seed
```

## Response format after seeding

Always include:
- Seeder changed: file path(s)
- Command executed
- Result summary (e.g. "created 50 completed orders", "upserted 7 menu items")
- Any follow-up step (refresh page, clear cache, etc.)

## Destructive-action guardrail template

If a user asks for destructive reset, reply with:
- Scope of data affected
- Risk of losing existing records
- Backup recommendation
- Explicit confirmation request before execution

