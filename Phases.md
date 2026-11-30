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
- [ ] Add colour tokens, typography and base styles from DESIGN.md to `resources/css/app.css`
- [ ] Create `resources/views/components/layouts/app.blade.php` (navbar + content slot, Livewire styles/scripts)
- [ ] Navbar shows Login/Register for guests and Profile/Logout for logged-in users
- [ ] Create Blade components: `x-button`, `x-input`, `x-card`, `x-alert`

**Done when**: a placeholder page renders with the white/yellow/black theme.

## Phase 4 — Registration
- [ ] `php artisan make:livewire Auth/Register`
- [ ] Form: name, email, password, password confirmation
- [ ] Validation: required, valid email, unique email, password min 8 + confirmed
- [ ] On submit: create the user (hashed password), log them in, redirect to `/profile`
- [ ] Show inline errors per field; show a loading state on the button
- [ ] Route `/register` with `guest` middleware

**Done when**: a new user can register and lands on the profile page; the row appears in the DB.

## Phase 5 — Login
- [ ] `php artisan make:livewire Auth/Login`
- [ ] Form: email, password, remember me
- [ ] `Auth::attempt`, regenerate the session, redirect to `/profile`
- [ ] Show a generic error on invalid credentials
- [ ] Rate limit login attempts (e.g. 5 per minute)
- [ ] Route `/login` with `guest` middleware

**Done when**: a registered user can log in; wrong credentials show an error.

## Phase 6 — Profile View
- [ ] `php artisan make:livewire Profile`
- [ ] Show avatar initial, name, email and joined date (DD Month YYYY)
- [ ] Route `/profile` with `auth` middleware
- [ ] Unauthenticated visitors are redirected to `/login`

**Done when**: logged-in user sees their own details; guests cannot access the page.

## Phase 7 — Logout
- [ ] Add a `logout` action (Livewire component or action): `Auth::logout()`, invalidate the session, regenerate the token
- [ ] Wire the Logout button in the navbar and on the profile card
- [ ] Redirect to `/login` with a success message

**Done when**: after logout, `/profile` redirects to `/login`.

## Phase 8 — Routing & Polish
- [ ] `/` redirects to `/profile` (logged in) or `/login` (guest)
- [ ] Set the auth redirect behaviour in `bootstrap/app.php`
- [ ] Add a custom page `<title>` per page
- [ ] Check the responsive layout at mobile width (360px)
- [ ] Add links between Login and Register pages

## Phase 9 — Testing
- [ ] Feature tests with `Livewire::test()`:
  - [ ] Register succeeds and rejects invalid or duplicate input
  - [ ] Login succeeds and fails with wrong credentials
  - [ ] Profile requires auth
  - [ ] Logout ends the session
- [ ] Run `php artisan test` — all green
- [ ] Manual walkthrough: register → profile → logout → login → bad login

## Phase 10 — Wrap-up
- [ ] Write a short `README.md` (setup steps, `.env` DB config, how to run)
- [ ] Confirm `.env` is not committed
- [ ] Final commit

---

## Out of Scope (possible future phases)
Email verification, password reset, profile editing, avatar upload, roles/permissions, social login.
