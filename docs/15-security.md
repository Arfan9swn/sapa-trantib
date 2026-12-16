# 15 — Security

## Authentication

- One guard only: `web` (session driver + Eloquent `users` provider).
  `config/auth.php`; `AUTH_GUARD` defaults to `web`.
- No Sanctum, no Passport, no API token guard. `composer.json` has neither
  package.
- Authentication is **custom session-based**, not `auth()->user()`:
  controllers set `auth_user_id`, `auth_user_role`, `auth_user_name`,
  `auth_user_phone` in the session and call `session()->regenerate()`.
  No route applies `auth` middleware; authorization checks are manual
  (`session('auth_user_role')` in `admin`, `super_admin` comparisons).
- Passwords hashed with `Hash::make` (bcrypt, `BCRYPT_ROUNDS=12`).
- `User::getAuthPassword()` returns `password_hash` for the Eloquent provider.
- Warga accounts: no email/password; phone-based login only.

Source: config/auth.php, app/Http/Controllers/Auth/*, app/Models/User.php

## Session

- Driver: database (`SESSION_DRIVER=database`), lifetime 120 min, cookie
  `la/session`-style name from `APP_NAME`.
- `SESSION_SECURE_COOKIE` unset → cookies not flagged Secure; `http_only`
  defaults true, same_site `lax`.
- Logout: clears session keys, `regenerateToken()`, cache-control headers.

Source: config/session.php, routes/web.php logout closure

## CSRF

- `VerifyCsrfToken` is in the `web` middleware group — all `routes/web.php`
  POST/PUT/DELETE routes require `@csrf` (forms include it).
- `routes/api.php` endpoints (`/api/otp/*`) run in the `api` group — **no
  CSRF** (stateless by design).
- `/api/*` resource routes defined in routes/web.php **are** in the web group,
  so CSRF technically applies to their state-changing methods — but they are
  unauthenticated JSON endpoints accepting any origin.

Source: app/Http/Middleware/VerifyCsrfToken.php, bootstrap/app.php, routes/web.php

## Authorization / policies

- `app/Policies/ReportPolicy.php` exists but **references the nonexistent
  `App\Models\Report`** (actual model: `Reps`) and is **not registered** in
  any service provider (`bootstrap/providers.php` registers only
  `AppServiceProvider`). All its methods return `false`. Dead/unused.
- No `can:` middleware, no Gates, no `@can` in views.

Source: app/Policies/ReportPolicy.php, bootstrap/providers.php

## Validation

- Every mutating controller validates input (inline `$request->validate()` /
  `Validator::make`).
- Two FormRequests (`StoreReportRequest`, `UpdateReportRequest`) exist but are
  unused (`authorize()` returns `false`, empty rules).
- File uploads constrained: report image `image|mimes:jpeg,png,jpg,gif,webp|max:2048`;
  API media `file|max:10240` (10 MB). MIME type taken from uploaded file for
  storage record (no server-side re-validation of content).

Source: app/Http/Controllers/ReportsController.php, RepsMediaController.php

## SQL injection

- All access via Eloquent/query builder (parameter bindings).
- `StatRepsController@index` uses `selectRaw('DATE(submitted_at) as date, COUNT(*) as total')` — no user input in the raw SQL.
- `UserManagementController` search uses `like` bindings.

## Rate limiting

- `throttle:api` applies only to `routes/api.php` (OTP endpoints).
- No rate limiting on web routes (login/register have no throttle).

## Output escaping

- Blade `{{ }}` escapes by default; login views use `e()` for user names.
- `report-show.blade.php` renders `{{ $comment->body }}` escaped (stored as-is).

## Known gaps

- No password-reset implementation (route `password.update` undefined).
- Email verification is manual (super admin sets `email_verified_at`);
  OTP confirms code possession only.
- `/api/*` resources are unauthenticated and write-capable.
- No 2FA, no password strength rules beyond min:6, no account lockout.
