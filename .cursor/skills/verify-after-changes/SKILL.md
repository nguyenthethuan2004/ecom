---
name: verify-after-changes
description: >-
  Runs automated checks after code changes in the ecom repo (Laravel + Vite).
  Apply after any file edits, before ending an agent turn, or when the user asks
  to verify, test, or build. The main app lives under laravel/.
---

# Verify After Changes (ecom)

## Principles

After **every** edit in the workspace (especially under `laravel/`), the agent **must** run the checks that match the changed files and **report outcomes** (pass/fail, commands run). On failure, fix and re-run until green, or clearly explain environment blockers.

## Shell (Windows / PowerShell)

- Do not use `&&`; use `;` or `Set-Location laravel` then the command.
- Example: `Set-Location d:\Download\ecom\laravel; php artisan test`

## Command matrix (by area touched)

| Area changed | Command (from `laravel/`) |
|--------------|---------------------------|
| PHP (`app`, `routes`, `config`, `database`, `tests`) | `composer test` or `php artisan test` |
| PHP style (optional, before commit) | `.\vendor\bin\pint --test` (check only) or `.\vendor\bin\pint` (fix) |
| JS/CSS/Vite (`resources/`, `vite.config.js`, `package.json`) | `npm run build` |
| Migrations / seeders | `php artisan migrate --no-interaction` (local DB only) |
| Blade + shop/admin UI | After tests/build: use Browser MCP per `mcp-workflow` when a server is available |

**Safe default:** Any Laravel PHP change → run `php artisan test`. If frontend assets also changed → add `npm run build`.

## Suggested order

1. `Set-Location …\laravel`
2. `php artisan test` (or `composer test`)
3. If Vite/JS/CSS touched → `npm run build`
4. Read IDE/linter diagnostics for edited files when the tool is available

## When **not** to run `migrate:fresh`

Avoid `migrate:fresh` unless the user explicitly asks — it wipes data.

## Before saying "done"

Confirm tests (and build if needed) ran, or state why not (missing `.env`, DB, `node_modules`, etc.).
