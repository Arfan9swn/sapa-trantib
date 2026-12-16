# 16 — Known Issues, Tech Debt, Open Questions

## Confirmed defects (from code)

| # | Issue | Location | Severity |
|---|-------|----------|----------|
| 1 | `ReportPolicy` references `App\Models\Report` which does not exist (model is `Reps`); policy is unregistered; all methods return `false`. | app/Policies/ReportPolicy.php, bootstrap/providers.php | Medium |
| 2 | Route `rts.check-rt-number` (`GET rts/check-rt-number`) maps to `RTController@checkRtNumber`, which **does not exist** → runtime error. | routes/web.php:334, app/Http/Controllers/RTController.php | High |
| 3 | Forgot-password view posts to `route('password.update')`, which is **undefined** (only `GET /forgot-password` exists, redirecting to admin.login). | resources/views/auth/forgot-password.blade.php:40, routes/web.php:159 | Medium |
| 4 | `resources/views/reports/create.blade.php` is a placeholder: `<html></html>`. The working form posts to `warga.reports.store`. | resources/views/reports/create.blade.php | Low |
| 5 | UI category routes render views `categories.cat-index`, `cat-show`, `cat-edit` which do not exist (files are `index`, `create`, `edit`). | routes/web.php:166-174 | High |
| 6 | `@csrf(@method('DELETE'))` is invalid Blade (`@csrf` takes no arguments) — produces a rendered error. | resources/views/reports/admin.blade.php:55, rts/index.blade.php:61 | Medium |
| 7 | Implicit route model binding uses key `id` by default, but primary keys are `category_id`, `sub_category_id`, `report_id`, `media_id`, `comment_id`, `user_id` — only `RepsActivity` overrides `getRouteKeyName()`. Binding on `{cat}`, `{s_cat}`, `{rep}`, `{rep_media}`, `{rep_comment}`, `{user}`, `{rt}`, `{tag}` likely fails. | routes/web.php, app/Models/*.php | High |
| 8 | `reports.submitted_at` is `NOT NULL` but `ReportsController@store` (web + API) never sets it → insert fails under strict SQL mode. `reporter_rt` is `tinyInteger NOT NULL` but validation allows nullable. | database/migrations/...003, ReportsController.php:45-85 | High |
| 9 | `UserFactory` uses columns `name`, `password`, `remember_token` that do not exist on `users`; references `App\Models\Report` in `ReportFactory` (nonexistent). `DatabaseSeeder` calls `User::factory()` with `name`. | database/factories/*.php, seeders | Medium (test/setup) |
| 10 | Duplicate migrations `2026_10_30_010026` and `2026_10_30_020001` both add `user_type`/`user_type_color` (guarded by `hasColumn`, safe but redundant). Migration `2026_11_10_021815` is empty (no-op). | database/migrations/ | Low |
| 11 | `reports.create` admin form (view) and `ReportsController@store` exist but no `POST /reports` route — admin report creation has no route; store is unreachable via web routes. | routes/web.php | Medium |
| 12 | `OtpController@request` returns the OTP code in plain JSON (`otp_code`) — code leakage via API response. | app/Http/Controllers/OtpController.php:44 | Medium |
| 13 | All `/api/*` resource routes (defined in routes/web.php) are unauthenticated and write-capable — no `auth` middleware applied anywhere. | routes/web.php:360-367 | High |
| 14 | No password reset, no email verification flow beyond manual super-admin approval, no account lockout, login routes have no throttle. | routes/web.php | Medium |

## Tech debt / observations

- `layout.sidebar.blade.php` and `layout.navbar.blade.php` are full HTML
  documents, never included — dead duplicates of content inlined in
  `layout.app.blade.php`.
- `@stack('scripts')` rendered twice in `layout.app.blade.php` (lines 174,
  187).
- No `JsonResource` classes; JSON shape is implicit from controllers.
- Tests: only `tests/Unit/ExampleTest.php` (`true is true`); factories/
  seeders broken (see #9).
- No CI/CD, Docker, or scheduled tasks.
- `StatRepsController` mixes HTML color hex literals in controller
  (`$palette`) duplicated in the Blade view.
- `.env` uses MySQL; `.env.example`/config default SQLite — environment drift.

## Open questions

- Are `/api/*` JSON resource routes intended to be public (no auth)?
- What is the intended auth shape for the API (Sanctum tokens? session? none)?
- Is MySQL or SQLite the production database?
- Where is axios loaded from in `report-index.blade.php` (not in
  package.json)?
- Are the category UI routes (`categories.show`, etc.) intended to point at
  the CategoryManagementController instead of closures with missing views?
