# 01 — Product Overview

**Sapa-Trantib** is a Laravel 13 community-reporting web application. Residents
("warga") report incidents in their neighborhood; admins and super admins manage
reports, users, categories, RT (neighborhood unit) data, and statistics. The UI
is server-rendered Blade with a dark green theme; JSON is served from `/api/*`
resource routes and `/otp/*` endpoints.

Source: routes/web.php, resources/views/*

## User roles

| Role | Source column | Access |
|------|---------------|--------|
| `super_admin` | `users.role` enum | Full admin CMS + verify pending admin accounts |
| `admin` | `users.role` enum | Admin CMS (reports, categories, users, tags, RT, statistics) |
| `warga` | `users.role` enum (default) | Submit reports, view reports, new-residence registration |

Authentication is custom session-based (keys `auth_user_id`, `auth_user_role`,
`auth_user_name`, `auth_user_phone` in the session). Laravel's `web` guard is
configured but the app does not use `auth()->user()` or `auth` middleware
anywhere — controllers read session values directly.

Source: app/Models/User.php (role enum `super_admin, admin, warga`), routes/web.php
(auth controllers put `auth_user_*` into session), config/auth.php

## Key flows

1. **Landing page** (`GET /`): `auth.landing-page` → "Lapor" button →
   `account-type` selector → choose Admin or Warga registration.
2. **Admin registration** (`POST /admin/register` → AdminRegisterController@store):
   creates `User` with `role = admin`, `email_verified_at = null`, sends OTP
   email, redirects to `/otp`; super admin must verify the account
   (`POST /admin/verify/{user}` sets `email_verified_at`) before login works.
3. **Admin login** (`POST /admin/login` → AdminLoginController@store): email +
   password, role must be `admin`/`super_admin`, email must be verified;
   stores `auth_user_*` session; redirects to `reports.admin`.
4. **Warga registration/login**: name + phone only (no email/password).
   `POST /warga/register` → WargaRegisterController@store; `POST /warga/login`
   → WargaLoginController@store (phone lookup, role = warga).
5. **Submit a report** (`POST /warga/reports` → ReportsController@wargaStore):
   title, description, category, sub-category, location, optional image stored
   on `public` disk under `reports/`, `RepsMedia` record created, reference code
   `WRG-<8 hex chars>` generated. Admin equivalent:
   `POST /reports` (via `ReportsController@store` — wait, there is no
   `/reports` POST route; admin creates via `ReportsController@create` +
   `ReportsController@store`? `reports.create` → ReportsController@create
   renders form; the form posts to `warga.reports.store`. There is no dedicated
   admin report-create POST — see known issues).
6. **Report detail & comments** (`GET /reports/{report}` → closure →
   `reports.report-show`; `POST /reports/{report}/comments` → closure creates
   `RepsComment`).
7. **Admin actions**: change report status
   (`POST /reports/{report}/status` → ReportsController@updateStatus), delete
   report (`DELETE /reports/{report}` → ReportsController@destroy), admin report
   list (`GET /reports/admin` → closure → `reports.admin-report`).
8. **New-residence reports** (`NewResidenceReport`): warga submits NIK/name/
   phone/address (`POST /warga/reports/new-residence` →
   ReportsController@newResidenceStore); admin lists/filters/deletes/changes
   status.
9. **Statistics** (`GET /statistics` → StatRepsController@index): per-day report
   counts (line chart) and per-category per-day stacked columns (Chart.js).
10. **OTP** (`POST /otp/request`, `POST /otp/verify`): email-based 6-digit code,
    valid 10 minutes, stored in `email_verifications` table. Also exposed
    stateless at `POST /api/otp/request`, `POST /api/otp/verify`.

## Features NOT in the code (do not document as existing)

- Password reset (view `auth.forgot-password` posts to `route('password.update')`
  which is undefined — see 16-known-issues.md).
- Email verification via Laravel's built-in MustVerifyEmail (commented out in
  User model).
- Sanctum / Passport / API tokens.
- Role-based middleware (`role:`, `can:`) on routes — none applied.
- Any `JsonResource` classes.
- Any scheduled jobs, custom Artisan commands, or CI config.
