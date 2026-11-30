# memory.md — Project Memory

Running log of environment facts, decisions and progress for this project.
Update it at the end of every phase. See [Phases.md](Phases.md) for the checklist and [DESIGN.md](DESIGN.md) for the UI spec.

---

## Current Status
- **Phase 1 — Environment & Project Setup:** complete (30 November 2026); commit pending (user will set git identity and commit)
- **Phase 2 — Database:** complete (30 November 2026)
- **Next:** Phase 3 — Design System & Layout

## Environment (local Windows machine)
| Tool | Version | Location |
|---|---|---|
| PHP | 8.3.37 (ZTS, x64) | `C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64` |
| Composer | 2.10.3 | `C:\laragon\bin\composer` |
| MySQL | 8.4.3 | `C:\laragon\bin\mysql\mysql-8.4.3-winx64` |
| Node.js / npm | 26.13.1 / 11.20.0 | on PATH |

- PHP, Composer and MySQL come from **Laragon** and are **not on the system PATH**. In a fresh terminal, either use the Laragon terminal or run (PowerShell):
  ```powershell
  $env:Path = "C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64;C:\laragon\bin\composer;C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin;$env:Path"
  ```
- MySQL is **not running** by default — start it from Laragon ("Start All") before running the app.
- Required PHP extensions confirmed: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`, `intl`.
- Git has **no user.name / user.email** configured on this machine.

## Stack (installed)
- Laravel framework **v13.44.1** (skeleton `laravel/laravel` v13.11.0)
- Livewire **v4.4** (`livewire/livewire ^4.4`)
- Vite + Laravel Vite plugin v3.2.1; Tailwind is included in the default skeleton
- PHPUnit 12 for tests

## Decisions & Notes
- The project folder was not empty (`.git`, DESIGN.md, Phases.md), so the skeleton was created in a temporary subfolder and moved into the root.
- The installer created `.env` with **SQLite**; Phase 2 switched it to **MySQL**. The leftover `database/database.sqlite` is unused and git-ignored.

## Database (Phase 2)
- Connection: `mysql`, `127.0.0.1:3306`, database `demo_app`, charset `utf8mb4`, collation `utf8mb4_unicode_ci`
- Credentials: `root` with an empty password (Laragon default, local development only — never use in production)
- `.env.example` mirrors these settings (without secrets)
- Tables after `php artisan migrate`: `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`
- `users` columns: `id`, `name`, `email` (unique), `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`
- `SESSION_DRIVER=database`, so sessions are stored in MySQL → MySQL must be running for any page to load
- The skeleton ships its own `README.md`, `CLAUDE.md` and `AGENTS.md`; README will be rewritten in Phase 10.
- Dev server check: `php artisan serve` → HTTP 200 with the Laravel welcome page; `npm run dev` → Vite on `http://localhost:5173`; `npm run build` succeeds.
- Vite prints an optional hint about the `fontaine` package for font fallbacks — harmless, ignore for now.

## How to Run (current)
```powershell
php artisan serve      # http://127.0.0.1:8000
npm run dev            # in a second terminal
```

## Open Items
- [TBC] Git author name/email for commits
- [TBC] Phase 1 commit (blocked on git identity)
