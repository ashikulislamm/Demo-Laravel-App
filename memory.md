# memory.md — Project Memory

Running log of environment facts, decisions and progress for this project.
Update it at the end of every phase. See [Phases.md](Phases.md) for the checklist and [DESIGN.md](DESIGN.md) for the UI spec.

---

## Current Status
- **Phase 1 — Environment & Project Setup:** complete (30 November 2026); commit pending (user will set git identity and commit)
- **Phase 2 — Database:** complete (30 November 2026)
- **Phase 3 — Design System & Layout:** complete (30 November 2026)
- **Phase 4 — Registration:** complete (30 November 2026)
- **Phase 5 — Login:** complete (30 November 2026)
- **Phase 6 — Profile View:** complete (30 November 2026)
- **Phase 7 — Logout:** complete (30 November 2026)
- **Phase 8 — Routing & Polish:** complete (30 November 2026)
- **Phase 9 — Testing:** complete (30 November 2026) — 61 tests green, Pint clean, browser walkthrough passed
- **Next:** Phase 10 — Wrap-up (README, confirm `.env` not committed). The user has since set up git and pushed (`b323db3`, `84b3d23` on origin/master).
- **In progress:** Woodpecker CI deployment to a 1Panel VPS — see "Deployment" below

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
- Vite + Laravel Vite plugin v3.2.1; Tailwind CSS v4 (CSS-first config via `@theme`, no `tailwind.config.js`)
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

## Design System (Phase 3)
- **Tokens** live once in `resources/css/app.css` inside `@theme static { … }` — names match DESIGN.md (`--color-primary`, `--color-text-muted` …) plus `--color-black-hover`, `--color-error-bg`, `--color-success-bg`, `--radius-control`, `--radius-card`, `--shadow-card`, `--focus-ring`, `--width-auth/profile/content`. `static` makes Tailwind always emit them, so they work as `var(--…)` **and** as utilities (`bg-primary`, `text-text-muted`).
- **Component classes** (in `@layer components`): `.app-container`, `.page` (+`.page-top`), `.flash`, `.navbar*`, `.btn`, `.btn-primary|secondary|link`, `.btn-full`, `.field`, `.field-label`, `.input`, `.input-error`, `.field-error`, `.field-hint`, `.checkbox`, `.card`, `.card-auth|profile|wide`, `.card-header|subtitle|body|footer`, `.alert`, `.alert-success|error`, `.text-muted`.
  - Not `.container`: Tailwind v4's `container` utility would override it.
- **Font:** Inter 400/500/600/700 via the Bunny fonts helper in `vite.config.js` and the `@fonts` directive.
- **Layout:** `resources/views/layouts/app.blade.php`.
  - Livewire 4 uses `layouts::app` for full-page components automatically. Blade pages use `<x-layouts::app title="…" align="top">`.
  - The `title` prop / Livewire `#[Title]` → `<title>Title · Demo App</title>`.
  - Shows `session('status')` (success) and `session('error')` flash alerts above the slot.
  - Navbar: `@guest` Login/Register, `@auth` Profile + Logout. The Logout is a POST form to `/logout` with CSRF — **Phase 7 must add that route**. Active link gets `aria-current="page"`.
- **Blade components** (`resources/views/components/`):
  - `<x-button variant="primary|secondary|link" type href full loading="action">`. `loading` adds `wire:loading` → "Please wait…" and disables the button. `href` renders an `<a>`.
  - `<x-input name label type id hint error>`. Shows `$errors->first($name)` automatically and sets `aria-invalid`/`aria-describedby`. Extra attributes (`wire:model`, `autocomplete`) pass through.
  - `<x-card title subtitle size="auth|profile|wide">` with an optional `<x-slot:footer>`.
  - `<x-alert type="success|error">` (`role=status|alert`).
- **Placeholder:** `/` and `/design` → `resources/views/design-preview.blade.php`. Phase 8 changes `/` to a redirect; `/design` can stay or be removed.
- **Tests:** `phpunit.xml` uses in-memory SQLite, so tests never touch `demo_app`. `tests/Feature/LayoutTest.php` covers the guest/auth navbar, component classes and the flash message.
- **360px check:** headless Edge has a minimum window width of about 500px. To test a true 360px viewport, screenshot the page inside a 360px iframe.
- **Livewire 4 note for Phase 4+:** `make:livewire` defaults to single-file components (`make_command.type = sfc`). Use `--class` for a separate PHP class plus view.

## Registration (Phase 4)
- Component: `app/Livewire/Auth/Register.php` (class-based) + `resources/views/livewire/auth/register.blade.php`. Page title via `#[Title('Register')]`; default layout `layouts::app`.
- Route: `Route::livewire('/register', Register::class)->name('register')` inside a `guest` middleware group (Livewire 4 route macro).
- Rules: name required|max:255; email required|email|max:255|unique:users; password required|min:8|confirmed (`password_confirmation` property).
- Name and email are trimmed and the email is lower-cased **before** validation, so the uniqueness check ignores case.
- On success: `User::create` with `Hash::make` → `Registered` event → `Auth::login` → `session()->regenerate()` → `$this->redirect('/profile')`.
- UI: the form uses `wire:submit="register"` and `wire:model` (deferred — no request per keystroke). The button is `<x-button full loading="register">`. The card footer links to `/login`.
- Logged-in users visiting `/register` are redirected by `guest` middleware to `/` (Laravel default until Phase 8 sets it in `bootstrap/app.php`).
- Tests: `tests/Feature/Auth/RegisterTest.php` covers success (hashed password, logged in, redirect), required fields, invalid email, case-insensitive duplicate email, min length, confirmation, inline error markup and guest-only access.
- **Demo data in MySQL:** a browser walkthrough created user id 1 — `Demo User` / `demo.user@example.com` / password `demo-pass-123`. Keep it for testing Login in Phase 5, or delete it.
- Browser end-to-end check: a Node script drives headless Edge over the Chrome DevTools Protocol (`--remote-debugging-port`), using Node's built-in WebSocket. It needs no extra packages. The script lives in the session scratchpad, not the repo.

## Login (Phase 5)
- Component: `app/Livewire/Auth/Login.php` + `resources/views/livewire/auth/login.blade.php`, `#[Title('Login')]`.
- Route: `Route::livewire('/login', Login::class)->name('login')` in the `guest` group. The route name `login` matters: the `auth` middleware redirects guests to `route('login')`.
- Flow:
  1. lower-case and trim the email;
  2. validate (email required|email, password required, remember boolean);
  3. check the rate limiter;
  4. call `Auth::attempt([...], $remember)`;
  5. on success, clear the limiter, call `session()->regenerate()`, then `redirectIntended('/profile')`.
- **Generic error:** invalid credentials and lock-out messages go into a custom error key `credentials`. It is shown as `<x-alert type="error">` at the top of the form, never on a specific field, so it doesn't reveal whether the email exists. The password field is cleared after a failure.
- **Rate limit:** `Login::MAX_ATTEMPTS = 5` failures per `DECAY_SECONDS = 60`, keyed by `email|ip`. It fires the `Lockout` event and uses the framework's `auth.throttle` message. The limiter uses the default cache store (`CACHE_STORE=database` → MySQL `cache` table; tests use `array`).
- "Remember me" sets the `remember_token` column and a `remember_web_*` cookie.
- Messages come from the framework's built-in `auth.failed` and `auth.throttle` translations (no `lang/` folder published).
- Tests: `tests/Feature/Auth/LoginTest.php` covers success with case-insensitive email, intended redirect, remember token, wrong password, unknown email (same message), required fields, lock-out after 5 failures (even with the right password), and limiter cleared on success.

## Profile (Phase 6)
- Component: `app/Livewire/Profile.php` + `resources/views/livewire/profile.blade.php`, `#[Title('Profile')]`.
- Route: `Route::livewire('/profile', Profile::class)->name('profile')` in an `auth` middleware group. Guests are redirected to `route('login')`, and the intended URL is saved so login returns them to `/profile`.
- Data comes only from `Auth::user()` through `#[Computed]` properties (`user`, `initial`, `joined`). No user id comes from the client, so a user can only ever see their own record.
- **Avatar:** first letter of the name (or of the email if the name is blank), upper-cased. CSS `.avatar` is a 72px yellow circle with a black bold letter.
- **Joined date:** `created_at` → timezone `config('app.display_timezone')` → `format('d F Y')`, e.g. `05 November 2026` (DD Month YYYY, per the organisation style guide). Also rendered in `<time datetime="ISO8601">`.
- **Timezone:** a new config key `app.display_timezone` = `env('APP_DISPLAY_TIMEZONE', 'Asia/Dhaka')` in `config/app.php`, also added to `.env.example`. `app.timezone` stays `UTC`, so the database stores UTC.
- New CSS classes: `.profile-header`, `.avatar`, `.details`, `.details-row` (two columns; stacks at ≤400px).
- Logout on the card is `<x-button variant="secondary" full>` inside a POST form to `route('logout')`.
- Tests: `tests/Feature/ProfileTest.php` covers guest redirect + intended URL, own details + DD Month YYYY + avatar, never showing another user, the Dhaka timezone rollover (20:00 UTC 30 Nov → 01 December), and the Logout button.
- For a true 360px browser check, use CDP `Emulation.setDeviceMetricsOverride` with `mobile: true`. It is more reliable than the iframe trick.

## Logout (Phase 7)
- `app/Actions/Logout.php` is an invokable action class, not a Livewire component. It runs:
  1. `Auth::guard('web')->logout()` (also forgets the remember-me cookie);
  2. `session()->invalidate()`;
  3. `session()->regenerateToken()`;
  4. redirect to `route('login')` with `status` = "You have been logged out."
- Route: `Route::post('/logout', Logout::class)->name('logout')` in the `auth` group. A GET returns 405; a guest is redirected to `/login`.
- Both buttons are plain `<form method="POST">` with `@csrf` (navbar `.navbar-link` button, and the profile card secondary button). Plain forms cause a full page load, which is right after logout because the CSRF token changes.
- The layout shows `session('status')` as a success alert. Tests: `tests/Feature/Auth/LogoutTest.php`.

## Routing & Polish (Phase 8)
- Final routes (`routes/web.php`):

  | Route | Name | Middleware | Behaviour |
  |---|---|---|---|
  | `GET /` | `home` | — | → `profile` if logged in, otherwise → `login` |
  | `GET /register` | `register` | `guest` | — |
  | `GET /login` | `login` | `guest` | — |
  | `GET /profile` | `profile` | `auth` | — |
  | `POST /logout` | `logout` | `auth` | — |
  | `GET /design` | `design` | — | Only when `! app()->isProduction()` |
- `bootstrap/app.php`: `redirectGuestsTo(fn () => route('login'))` and `redirectUsersTo(fn () => route('profile'))`. The `guest` middleware now sends logged-in users to `/profile` instead of `/`.
- All views use named routes (`route('login')`, …). The navbar marks the active link with `request()->routeIs()`.
- Titles: `Login · Demo App`, `Register · Demo App`, `Profile · Demo App` (via `#[Title]`), plus `Design preview · Demo App`.
- CSS: `.page:has(.card-auth) .flash { max-width: var(--width-auth) }` lines the flash alert up with the 420px auth card.
- The default `tests/Feature/ExampleTest.php` (it expected `/` → 200) was replaced by `tests/Feature/RoutingTest.php`.
- **Gotcha (Windows PowerShell 5.1):** `Get-Content -Raw` reads UTF-8 files without a BOM as ANSI, which corrupts non-ASCII characters such as `·` → `Â·`. When rewriting files from PowerShell, use `[IO.File]::ReadAllText($p, [Text.Encoding]::UTF8)` and write with `New-Object System.Text.UTF8Encoding($false)`, or use the Edit tool instead.

## Password Show/Hide Toggle (added 30 November 2026, user request)
- Built into `<x-input>`: every `type="password"` field gets an eye-icon button on the right. That's Register (both fields) and Login. Turn it off per field with `:toggle="false"`.
- Uses **Alpine.js** (bundled with Livewire 4, no extra package): `x-data="{ show: false }"` on `.field`, and `x-bind:type="show ? 'text' : 'password'"` on the input.
  - The server still renders `type="password"`, so the password is never exposed before JS runs.
  - The button has `x-cloak`, so it only appears once Alpine is ready.
- Accessibility: a real `<button type="button">` (doesn't submit the form), `aria-controls` = the input id, `aria-label` toggles "Show password"/"Hide password", and `aria-pressed` true/false. Icons are `aria-hidden`.
- Each field toggles independently. The browser check confirmed the shown/hidden state survives a Livewire re-render (a failed submit) and the toggle keeps working afterwards.
- CSS: `.input-wrap`, `.input-has-toggle` (48px right padding), `.input-toggle` (44px tap target, muted → black when pressed, yellow focus ring), `[x-cloak]`. Edge's built-in reveal button (`::-ms-reveal`) is hidden so there's only one toggle.
- Tests: `tests/Feature/PasswordToggleTest.php` (5 tests). Full suite: 50 green.

## Testing (Phase 9)
- Run the tests with `php artisan test` (PHPUnit 12, in-memory SQLite, `CACHE_STORE=array`; never touches `demo_app`). Check style with `php vendor/bin/pint --test`.
- Suite (61 tests / 215 assertions):

  | File | Tests | Covers |
  |---|---|---|
  | `Auth/RegisterTest` | 13 | Success; every validation rule incl. max length; `Registered` event; session regenerated; loading state |
  | `Auth/LoginTest` | 14 | Success; intended URL; remember me; generic errors; lock-out after 5, expiring after 60s (`$this->travel`); `Lockout` event; session id changes; loading state |
  | `Auth/LogoutTest` | 8 | Logout; session invalidated; remember token rotated; POST only; guests; both buttons |
  | `Auth/AuthJourneyTest` | 1 | Register → profile → logout → login → bad login |
  | `ProfileTest` | 6 | — |
  | `RoutingTest` | 8 | — |
  | `LayoutTest` | 5 | — |
  | `PasswordToggleTest` | 5 | — |
  | `Unit/ExampleTest` | 1 | Skeleton placeholder |
- **Mutation check results:**
  - Disabling the rate limiter makes 2 tests fail, as it should.
  - Removing only `session()->regenerate()` from `Login` does **not** fail any test. Laravel's `SessionGuard::login()` already migrates the session, so the explicit call is defence in depth. The session-id tests check the behaviour and say so in comments.
- **Bug found by the walkthrough and fixed:**
  - Livewire re-renders only the component, so the layout's flash message ("You have been logged out.") stayed visible next to a new Login error.
  - The flash wrappers now have `x-data="{ show: true }" x-show="show" x-on:submit.window="show = false"`, which hides them on any form submit.
  - Regression test: `LayoutTest::test_flash_message_hides_when_a_form_is_submitted`.
- **Browser walkthrough:** a CDP script in the session scratchpad (`e2e-walkthrough.mjs`) uses `walkthrough.user@example.com`. It deletes that user before it runs, and the account was removed again afterwards.
  - Count only *visible* alerts (`offsetParent !== null`) when checking messages.
- **MySQL `users` now:** the demo user (id 1) plus one account the user registered manually (id 2). Leave id 2 alone.

## Deployment — Woodpecker CI → VPS with 1Panel (started 01 December 2026)
- User's setup:
  - Code on GitHub `ashikulislamm/Demo-Laravel-App`, branch **master**. The user commits and pushes themselves; commits exist now.
  - VPS runs **1Panel**: a Docker PHP runtime + OpenResty + 1Panel MySQL.
  - Woodpecker is **installed and working** on the same VPS (user confirmed 02 December 2026). A Jenkins alternative was tried and then removed at the user's request.
  - Deploys on **push to master**.
- Files added (not yet committed):
  - `.woodpecker.yml`: assets (node:22-alpine) → test (php:8.3-cli + composer + `php artisan test` + Pint) → vendor-production (`--no-dev`, master only) → deploy (alpine + rsync/ssh, master only).
  - `deploy/woodpecker/docker-compose.yml`: server + agent v3, UI on `127.0.0.1:8010`, reverse-proxied by 1Panel.
  - `deploy/woodpecker/woodpecker.env.example`: the real `woodpecker.env` is git-ignored.
  - `DEPLOYMENT.md`: the full step-by-step guide plus troubleshooting and rollback.
- Deploy design:
  - rsync `-rlz --delete --omit-dir-times`. It **excludes** server-owned paths (`.env`, `storage/`, `bootstrap/cache/`, 1Panel `.user.ini`, `public/storage`), so `--delete` never removes them.
  - Then SSH + `docker exec` into the 1Panel PHP container:
    1. as root: mkdir and chown `storage` + `bootstrap/cache` to www-data;
    2. as www-data: `php artisan migrate --force`, then `php artisan optimize`.
  - Smoke test: `curl $APP_URL/up` and `/login`.
- Secrets (Woodpecker): `ssh_host, ssh_port, ssh_user, ssh_key, ssh_known_hosts, deploy_path` (host path), `app_path` (path in the container, normally `/www/sites/<domain>/index`), `php_container, app_url`.
- **Woodpecker variable gotcha:** Woodpecker substitutes `$VAR` / `${VAR}` when it parses the pipeline. Runtime shell variables (secrets, HOME) must be written `$${VAR}`. A grep found no unescaped `$` left.
- Both YAML files were checked with the `yaml` npm package in the scratchpad. The pipeline has not been run on a real Woodpecker yet.
- Unverified assumptions, listed in DEPLOYMENT.md troubleshooting:
  - PHP-FPM in the 1Panel runtime runs as `www-data`;
  - the 1Panel site path is `/opt/1panel/www/sites/...` (v2) or `/opt/1panel/apps/openresty/openresty/www/sites/...` (v1);
  - OPcache may need `docker restart <container>` after a deploy.
- **Laravel Boost:** CLAUDE.md asks for `composer require laravel/boost --dev` + `php artisan boost:install`. The install was blocked by the permission classifier on 01 December 2026, so Boost is **not installed**. The user can run it themselves.

## How to Run (current)
```powershell
php artisan serve      # http://127.0.0.1:8000
npm run dev            # in a second terminal
```

## Open Items
- [TBC] Git author name/email for commits
- [TBC] Phase 1 commit (blocked on git identity)
