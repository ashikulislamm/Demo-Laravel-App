# Phases.md — Implementation Phases

Project: simple Laravel + Livewire demo with **Register, Login, Profile view, Logout**.
Database: MySQL / MariaDB. Design: see [DESIGN.md](DESIGN.md) (white theme, yellow + black).

Tick each box as you complete it.

---

## Phase 1 — Environment & Project Setup
- [x] Confirm PHP, Composer, Node.js and MySQL/MariaDB are installed and running
- [x] Create the Laravel project in this folder (`composer create-project laravel/laravel .`)
- [x] Install Livewire (`composer require livewire/livewire`)
- [x] Run `npm install` and confirm `npm run dev` works
- [ ] Commit: "Initial Laravel + Livewire setup"

**Done when**: `php artisan serve` shows the Laravel welcome page. ✅ Verified 30 November 2026 (HTTP 200).

> Notes: Laravel 13.44.1 + Livewire 4.4. PHP 8.3 / Composer / MySQL 8.4 come from Laragon (not on PATH); MySQL must be started in Laragon before Phase 2. Details in [memory.md](memory.md).

## Phase 2 — Database
- [x] Create the database `demo_app` (utf8mb4)
- [x] Update `.env`: `DB_CONNECTION=mysql` (or `mariadb`), host, port, database, username, password
- [x] Run `php artisan migrate`
- [x] Verify the `users` table exists (name, email, password, timestamps)

**Done when**: migrations run without errors and the table is visible in the DB client. ✅ Verified 30 November 2026.

> Notes: MySQL 8.4.3 (Laragon), `demo_app` with `utf8mb4_unicode_ci`, user `root` / empty password (local only). `.env.example` updated to match. Sessions, cache and jobs tables also live in MySQL.

## Phase 3 — Design System & Layout
- [x] Add colour tokens, typography and base styles from DESIGN.md to `resources/css/app.css`
- [x] Create `resources/views/layouts/app.blade.php` (navbar + content slot, Livewire styles/scripts) — Livewire 4 default `layouts::app` (the Livewire 3 path `components/layouts/app.blade.php` no longer applies)
- [x] Navbar shows Login/Register for guests and Profile/Logout for logged-in users
- [x] Create Blade components: `x-button`, `x-input`, `x-card`, `x-alert`

**Done when**: a placeholder page renders with the white/yellow/black theme. ✅ Verified 30 November 2026 at `/` and `/design` (desktop and 360px); `tests/Feature/LayoutTest.php` passes.

> Notes: font switched to Inter (400–700) in `vite.config.js`; `APP_NAME="Demo App"`. The navbar Logout form posts to `/logout`, which Phase 7 must define.

## Phase 4 — Registration
- [x] `php artisan make:livewire Auth/Register` (with `--class` — Livewire 4 defaults to single-file components)
- [x] Form: name, email, password, password confirmation
- [x] Validation: required, valid email, unique email, password min 8 + confirmed
- [x] On submit: create the user (hashed password), log them in, redirect to `/profile`
- [x] Show inline errors per field; show a loading state on the button
- [x] Route `/register` with `guest` middleware

**Done when**: a new user can register and lands on the profile page; the row appears in the DB. ✅ Verified 30 November 2026 — browser walkthrough against MySQL redirected to `/profile` and created the row (bcrypt hash); `tests/Feature/Auth/RegisterTest.php` (9 tests) passes. The `/profile` page itself returns 404 until Phase 6.

## Phase 5 — Login
- [x] `php artisan make:livewire Auth/Login` (with `--class`)
- [x] Form: email, password, remember me
- [x] `Auth::attempt`, regenerate the session, redirect to `/profile`
- [x] Show a generic error on invalid credentials
- [x] Rate limit login attempts (e.g. 5 per minute)
- [x] Route `/login` with `guest` middleware

**Done when**: a registered user can log in; wrong credentials show an error. ✅ Verified 30 November 2026 — browser walkthrough against MySQL (wrong password → generic error; 6th failed attempt → lock-out message; correct login + remember me → `/profile` with `remember_web_*` cookie); `tests/Feature/Auth/LoginTest.php` (10 tests) passes.

## Phase 6 — Profile View
- [x] `php artisan make:livewire Profile` (with `--class`)
- [x] Show avatar initial, name, email and joined date (DD Month YYYY)
- [x] Route `/profile` with `auth` middleware
- [x] Unauthenticated visitors are redirected to `/login`

**Done when**: logged-in user sees their own details; guests cannot access the page. ✅ Verified 30 November 2026 — browser walkthrough against MySQL (guest → `/login` → log in → back to `/profile` showing the right details; no horizontal scroll at 360px); `tests/Feature/ProfileTest.php` (6 tests) passes.

> Notes: joined date is shown in Asia/Dhaka (`config('app.display_timezone')`, env `APP_DISPLAY_TIMEZONE`); data stays in UTC. The profile card's Logout button posts to `/logout`, which Phase 7 adds.

## Phase 7 — Logout
- [x] Add a `logout` action (Livewire component or action): `Auth::logout()`, invalidate the session, regenerate the token — invokable `App\Actions\Logout`, `POST /logout` (auth + CSRF)
- [x] Wire the Logout button in the navbar and on the profile card
- [x] Redirect to `/login` with a success message

**Done when**: after logout, `/profile` redirects to `/login`. ✅ Verified 30 November 2026 — browser walkthrough against MySQL for both Logout buttons; `tests/Feature/Auth/LogoutTest.php` (7 tests) passes.

## Phase 8 — Routing & Polish
- [x] `/` redirects to `/profile` (logged in) or `/login` (guest)
- [x] Set the auth redirect behaviour in `bootstrap/app.php`
- [x] Add a custom page `<title>` per page
- [x] Check the responsive layout at mobile width (360px)
- [x] Add links between Login and Register pages

**Done when** (implied): ✅ Verified 30 November 2026 — `/` redirects correctly for guests and logged-in users; `/login` and `/register` send logged-in users to `/profile`; titles are `Login · Demo App`, `Register · Demo App`, `Profile · Demo App`; no horizontal scroll at 360px on all three pages; footer links work both ways. `tests/Feature/RoutingTest.php` (8 tests) passes. Full suite: 45 tests green.

> Notes: `/design` (component showcase) now only exists outside production. Views use named routes (`route('login')` etc.). The flash message lines up with the 420px auth card.

## Phase 9 — Testing
- [x] Feature tests with `Livewire::test()`:
  - [x] Register succeeds and rejects invalid or duplicate input — `tests/Feature/Auth/RegisterTest.php` (13)
  - [x] Login succeeds and fails with wrong credentials — `tests/Feature/Auth/LoginTest.php` (14)
  - [x] Profile requires auth — `tests/Feature/ProfileTest.php` (6)
  - [x] Logout ends the session — `tests/Feature/Auth/LogoutTest.php` (8)
  - [x] Plus: full journey in one test (`AuthJourneyTest`), routing (`RoutingTest`), layout (`LayoutTest`), password toggle (`PasswordToggleTest`)
- [x] Run `php artisan test` — all green (61 tests, 215 assertions); `vendor/bin/pint --test` passes
- [x] Manual walkthrough: register → profile → logout → login → bad login

**Result** (30 November 2026):
- The browser walkthrough ran against MySQL with a fresh account; all 10 steps pass.
- It found one bug, now fixed: a stale "You have been logged out." message stayed on screen next to a new login error. Flash messages now hide when a form is submitted, and a regression test covers it.
- A mutation check confirmed the rate-limit tests fail if the limiter is removed.

## Phase 10 — Wrap-up
- [ ] Write a short `README.md` (setup steps, `.env` DB config, how to run)
- [ ] Confirm `.env` is not committed
- [ ] Final commit

---

## Out of Scope (possible future phases)
Email verification, password reset, profile editing, avatar upload, roles/permissions, social login.
