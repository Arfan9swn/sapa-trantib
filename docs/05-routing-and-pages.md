# 05 — Routing and Pages
## 05.2 OTP (session-based admin email verification)

| Method | URI | Named route | Handler | Middleware | Response | Source |
|--------|-----|-------------|---------|------------|----------|--------|
| GET | `otp` | `otp` | closure | web | `view('auth.otp')` | web.php:79 |
| POST | `otp/request` | `otp.request` | `OtpController@request` | web | JSON `{message, email, otp_code}` | web.php:83 |
| POST | `otp/resend` | `otp.resend` | closure | web | back with errors or status; rate-limited 60s via session | web.php:89 |
| POST | `otp/verify` | `otp.verify` | `OtpController@verify` | web | JSON or redirect `admin.login` / `admin.register.success` | web.php:86 |

Also stateless twins on `routes/api.php`: `POST api/otp/request`,
`POST api/otp/verify` (see 05.11).

## 05.3 Admin — pending admin verification

| Method | URI | Named route | Handler | Middleware | Response / view | Source |
|--------|-----|-------------|---------|------------|-----------------|--------|
| GET | `admin/pending` | `admin.pending` | closure | web | `view('users.sa-user', ['pendingAdmins' => ...])` | web.php:132 |
| POST | `admin/verify/{user}` | `admin.verify` | closure | web | session role check `super_admin`; sets `email_verified_at` | web.php:140 |

Same UI rendered at `GET users/sa-user` (`super-admin.user`).

Route model binding on `{user}` → `User` (implicit; PK `user_id` ≠ default key
`id` — binding likely fails, [16-known-issues.md]).

## 05.4 Categories (UI — closure-based, NO controllers)

| Method | URI | Named route | Handler | Response / view | Source |
|--------|-----|-------------|---------|-----------------|--------|
| GET | `categories` | `categories.index` | closure | `view('categories.cat-index')` | web.php:166 |
| GET | `categories/{category}` | `categories.show` | closure | `view('categories.cat-show', ['category' => $category])` | web.php:170 |
| GET | `categories/{category}/edit` | `categories.edit` | closure | `view('categories.cat-edit', ['category' => $category])` | web.php:174 |

**Missing views:** `resources/views/categories/cat-index.blade.php`,
`cat-show.blade.php`, `cat-edit.blade.php` do not exist (only `index`,
`create`, `edit` exist). These three routes will error. [16-known-issues.md]

## 05.5 Reports (reps)


All routes below are from the application code. Framework-registered routes
(`storage/{path}`, `_boost/browser-logs`, `up`) are excluded. Route list
verified with `php artisan route:list` (108 routes incl. framework ones).

Middleware: every `routes/web.php` route runs in the `web` group
(StartSession, ShareErrorsFromSession, VerifyCsrfToken, SubstituteBindings).
**No route applies `auth`, `verified`, `can:`, `role:`, or `throttle`**.
Authorization is manual session checks inside controllers/views
(`session('auth_user_role')`). `routes/api.php` runs in the `api` group
(`throttle:api`, `SubstituteBindings`).

Source: bootstrap/app.php lines 16-29, routes/web.php, routes/api.php

## 05.1 Public / auth routes

| Method | URI | Named route | Handler | Middleware | Response / view | Source |
|--------|-----|-------------|---------|------------|-----------------|--------|
| GET | `/` | — | closure | web | `view('auth.landing-page')` | web.php:24 |
| GET | `account-type` | `account.type` | closure | web | `view('auth.account-type-sel')` | web.php:42 |
| GET | `admin/login` | `admin.login` | closure | web | `view('auth.admin-login')` | web.php:33 |
| POST | `admin/login` | `admin.login.post` | `Auth\AdminLoginController@store` | web | session set → redirect `reports.admin`, or back with errors | web.php:38 |
| GET | `admin/register` | `admin.register` | closure | web | `view('auth.admin-register')` | web.php:46 |
| POST | `admin/register` | `admin.register.post` | `Auth\AdminRegisterController@store` | web | creates User (role=admin, unverified), sends OTP, → `/otp` | web.php:50 |
| GET | `admin/register-success` | `admin.register.success` | closure | web | `view('auth.register-success')` | web.php:54 |
| GET | `warga/login` | `warga.login` | closure | web | `view('auth.warga-login')` | web.php:69 |
| POST | `warga/login` | `warga.login.post` | `Auth\WargaLoginController@store` | web | phone lookup (role=warga), session set, → `warga.reports.create` | web.php:73 |
| GET | `warga/register` | `warga.register` | closure | web | `view('auth.warga-register')` | web.php:62 |
| POST | `warga/register` | `warga.register.post` | `Auth\WargaRegisterController@store` | web | creates User (role=warga, name+phone only), session set | web.php:66 |
| GET | `forgot-password` | `forgot-password` | closure | web | `redirect()->route('admin.login')` | web.php:159 |
| POST | `logout` | `logout` | closure | web | clears auth session, → `warga.login` | web.php:337 |

CSRF: all POST forms use `@csrf`. No `@method` needed here (all POST).
Forgot-password view (`auth.forgot-password`) posts to `route('password.update')`
which is **undefined** — dead form. [16-known-issues.md]
## 05.5 Reports (reps)

| Method | URI | Named route | Handler | Middleware | Request validation | Response / view | Source |
|--------|-----|-------------|---------|------------|--------------------|-----------------|--------|
| GET | `reports` | `reports.index` | closure | web | query filters status/category_id/sub_category_id | `view('reports.report-index')` paginate 15 | web.php:181 |
| GET | `reports/create` | `reports.create` | `ReportsController@create` | web | — | `view('reports.create')` (placeholder `<html></html>`) | web.php:212 |
| GET | `reports/admin` | `reports.admin` | closure | web | filters + search | `view('reports.admin-report')` | web.php:214 |
| GET | `reports/{report}` | `reports.show` | closure | web | — | `view('reports.report-show')` with comments+media | web.php:246 |
| POST | `reports/{report}/comments` | `reports.comments.store` | closure | web | none (raw `request('body')`) | `RepsComment::create`, back→success | web.php:252 |
| DELETE | `reports/{report}` | `reports.destroy` | `ReportsController@destroy` | web | role admin/super_admin or reporter phone match | back→reports.admin | web.php:263 |
| POST | `reports/{report}/status` | `reports.status.update` | `ReportsController@updateStatus` | web | role admin/super_admin; `status in:pending,resolved,rejected` | back→success | web.php:264 |

- `reports.index` status map: `pending→pending`, `denied→rejected`, `complete→resolved`.
- `reports.destroy`: non-admin may delete only if `reporter_phone_number`
  matches session `auth_user_phone`.
- `reports.show` eager-loads `category, subCategory, comments.user, media`.
- `{report}` implicit binding → `Reps` (PK `report_id` ≠ `id` — likely fails,
  [16-known-issues.md]).
- `reports.create` view is a placeholder (`<html></html>`); the working admin
  create form is `resources/views/reports/create.blade.php` which posts to
  `warga.reports.store`.

Warga report submission:

| Method | URI | Named route | Handler | Validation | Response |
|--------|-----|-------------|---------|------------|----------|
| GET | `warga/reports/create` | `warga.reports.create` | `ReportsController@wargaCreate` | — | `view('reports.create')` |
| POST | `warga/reports` | `warga.reports.store` | `ReportsController@wargaStore` | inline Validator (title, description, category_id, sub_category_id, status in:, reporter_name, phone, location, rt, lat/long, boosts, image max 2MB) | redirect `reports.admin` + success, or back with errors/input |
| POST | `warga/reports/new-residence` | `warga.reports.store.new-residence` | `ReportsController@newResidenceStore` | nik, nama, nomor_telepon, alamat | redirect `warga.reports.new-residence.index` |
| GET | `warga/reports/new-residence` | `warga.reports.new-residence.index` | `ReportsController@newResidenceIndex` | status filter | `view('reports.new-residence-index')` paginate 15 |
| GET | `warga/reports/create/new-residence` | `warga.reports.create.new-residence` | `ReportsController@newResidenceCreate` | — | `view('reports.new-residence-report')` |
| DELETE | `warga/reports/new-residence/{id}` | `warga.reports.new-residence.destroy` | `ReportsController@newResidenceDestroy` | admin only | back→success |
| POST | `warga/reports/new-residence/{id}/status` | `warga.reports.new-residence.status` | `ReportsController@newResidenceStatus` | admin only; status in: | back→success |

`wargaStore` merges defaults: status `pending`, reporter_name from session or
'Warga', phone from session, reference_code `WRG-<uniqid>`.
NewResidenceReport sets `user_id` from session `auth_user_id`.

## 05.6 Category management (admin CRUD, CategoryManagementController)

| Method | URI | Named route | Controller@method | Auth check | View | Source |
|--------|-----|-------------|-------------------|------------|------|--------|
| GET | `admin/categories` | `admin-categories.index` | @index | `authenticateAdmin()` (admin/super_admin session) | `categories.index` | web.php:274 |
| GET | `admin/categories/create` | `admin-categories.create` | @create | yes | `categories.create` | web.php:275 |
| POST | `admin/categories` | `admin-categories.store` | @store | yes | validation name unique; redirect | web.php:276 |
| GET | `admin/categories/{category}/edit` | `admin-categories.edit` | @edit | yes | `categories.edit` | web.php:277 |
| PUT | `admin/categories/{category}` | `admin-categories.update` | @update | yes | validation + change-detection logic | web.php:278 |
| DELETE | `admin/categories/{category}` | `admin-categories.destroy` | @destroy | yes | cascade deletes subcategories (FK onDelete cascade) | web.php:279 |

Store validation: `name required|string|max:50|unique:categories`,
`sub_categories nullable|array`, `sub_categories.* string|max:100`.
Update validation adds `sub_category_ids`, `deleted_sub_category_ids` arrays.
Implicit binding `{category}` → Cat (PK mismatch caveat, 16-known-issues).

## 05.7 Users (admin CMS, UserManagementController)

| Method | URI | Named route | Controller@method | Auth | View | Source |
|--------|-----|-------------|-------------------|------|------|--------|
| GET | `users` | `admin-users.index` | @index | authenticateAdmin | `users.user-index` (paginate 10, search) | web.php:284 |
| GET | `users/create` | `admin-users.create` | @create | yes | `users.user-create` | web.php:285 |
| POST | `users` | `admin-users.store` | @store | yes | validation → redirect show | web.php:286 |
| GET | `users/{user}` | `admin-users.show` | @show | yes | `users.user-show` (blocks self) | web.php:287 |
| GET | `users/{user}/edit` | `admin-users.edit` | @edit | yes | `users.user-edit` (blocks self) | web.php:288 |
| PUT | `users/{user}` | `admin-users.update` | @update | yes | validation → redirect show | web.php:289 |
| DELETE | `users/{user}` | `admin-users.destroy` | @destroy | yes | blocks self → redirect index | web.php:290 |
| GET | `users/sa-user` | `super-admin.user` | closure | none in route | `users.sa-user` | web.php:291 |

Store validation: username unique, email unique, password min:6, role
in:super_admin,admin, user_type sometimes, user_type_color sometimes.
Update: password nullable. Self-show/self-edit/self-delete blocked.

## 05.8 User tags (admin CRUD + apply, UserTagController)

| Method | URI | Named route | Controller@method | Auth | View | Source |
|--------|-----|-------------|-------------------|------|------|--------|
| GET | `admin/user-tags` | `admin-user-tags.index` | @index | yes | `user-tags.index` | web.php:300 |
| GET | `admin/user-tags/create` | `admin-user-tags.create` | @create | yes | `user-tags.create` | web.php:301 |
| POST | `admin/user-tags` | `admin-user-tags.store` | @store | yes | name unique, color | web.php:302 |
| GET | `admin/user-tags/{tag}/edit` | `admin-user-tags.edit` | @edit | yes | `user-tags.edit` | web.php:303 |
| PUT | `admin/user-tags/{tag}` | `admin-user-tags.update` | @update | yes | name unique, color | web.php:304 |
| DELETE | `admin/user-tags/{tag}` | `admin-user-tags.destroy` | @destroy | yes | — | web.php:305 |
| POST | `admin/user-tags/apply` | `admin-user-tags.apply` | @apply | yes | tag_id + user_ids[] → updates users.user_type/color | web.php:306 |

## 05.9 RT management (RTController)

| Method | URI | Named route | Controller@method | Validation | View | Source |
|--------|-----|-------------|-------------------|------------|------|--------|
| GET | `rts` | `rts.index` | @index | — | `rts.index` | web.php:326 |
| GET | `rts/create` | `rts.create` | @create | — | `rts.create` | web.php:327 |
| POST | `rts` | `rts.store` | @store | rt_number digits:3 unique, head_name | redirect index | web.php:328 |
| GET | `rts/{rt}/edit` | `rts.edit` | @edit | — | `rts.edit` | web.php:329 |
| PUT | `rts/{rt}` | `rts.update` | @update | rt_number, head_name, population, reports_reported, report_type | redirect index | web.php:330 |
| DELETE | `rts/{rt}` | `rts.destroy` | @destroy | — | redirect index | web.php:331 |
| GET | `rts/check-rt-number` | `rts.check-rt-number` | @checkRtNumber | — | — | web.php:334 |

**`RTController` has no `checkRtNumber` method** — this route errors at runtime.
[16-known-issues.md] `RTController@show` exists but is not routed (empty body).

## 05.10 Statistics

| Method | URI | Named route | Controller@method | View | Source |
|--------|-----|-------------|-------------------|------|--------|
| GET | `statistics` | `statistics` | `StatRepsController@index` | `statistics.statistics` (Chart.js line + stacked column) | web.php:269 |

Aggregates `Reps` by `DATE(submitted_at)`; builds continuous date range from
min to max submitted_at; per-category stacked datasets. Sidebar shows RT menu
only for admins, warga menu otherwise.

## 05.11 JSON API resources (defined in routes/web.php, `Route::prefix('api')`)

Serves JSON (`response()->json()`), web middleware group (session),
**no auth middleware**, no `JsonResource` classes — Eloquent models/arrays
returned directly. Named `api.*`. Full contracts in 10-api/openapi.yaml.

| Method | URI | Named route | Controller@method | Auth |
|--------|-----|-------------|-------------------|------|
| GET | `api/users` | `api.users.index` | `UserController@index` | none |
| POST | `api/users` | `api.users.store` | `UserController@store` | none |
| GET | `api/users/{user}` | `api.users.show` | `UserController@show` | none |
| PUT/PATCH | `api/users/{user}` | `api.users.update` | `UserController@update` | none |
| DELETE | `api/users/{user}` | `api.users.destroy` | `UserController@destroy` | none |
| GET | `api/cats` | `api.cats.index` | `CatController@index` | none |
| POST | `api/cats` | `api.cats.store` | `CatController@store` | none |
| GET | `api/cats/{cat}` | `api.cats.show` | `CatController@show` | none |
| PUT/PATCH | `api/cats/{cat}` | `api.cats.update` | `CatController@update` | none |
| DELETE | `api/cats/{cat}` | `api.cats.destroy` | `CatController@destroy` | none |
| GET | `api/s-cats` | `api.s-cats.index` | `SubCatController@index` | none |
| POST | `api/s-cats` | `api.s-cats.store` | `SubCatController@store` | none |
| GET | `api/s-cats/{s_cat}` | `api.s-cats.show` | `SubCatController@show` | none |
| PUT/PATCH | `api/s-cats/{s_cat}` | `api.s-cats.update` | `SubCatController@update` | none |
| DELETE | `api/s-cats/{s_cat}` | `api.s-cats.destroy` | `SubCatController@destroy` | none |

| GET | `api/reps` | `api.reps.index` | `RepsController@index` | none |
| POST | `api/reps` | `api.reps.store` | `RepsController@store` | none |
| GET | `api/reps/{rep}` | `api.reps.show` | `RepsController@show` | none |
| PUT/PATCH | `api/reps/{rep}` | `api.reps.update` | `RepsController@update` | none |
| DELETE | `api/reps/{rep}` | `api.reps.destroy` | `RepsController@destroy` | none |
| GET | `api/rep-media` | `api.rep-media.index` | `RepsMediaController@index` | none |
| POST | `api/rep-media` | `api.rep-media.store` | `RepsMediaController@store` | none |
| GET | `api/rep-media/{rep_medium}` | `api.rep-media.show` | `RepsMediaController@show` | none |
| PUT/PATCH | `api/rep-media/{rep_medium}` | `api.rep-media.update` | `RepsMediaController@update` | none |
| DELETE | `api/rep-media/{rep_medium}` | `api.rep-media.destroy` | `RepsMediaController@destroy` | none |
| GET | `api/rep-comments` | `api.rep-comments.index` | `RepsCommentController@index` | none |
| POST | `api/rep-comments` | `api.rep-comments.store` | `RepsCommentController@store` | none |
| GET | `api/rep-comments/{rep_comment}` | `api.rep-comments.show` | `RepsCommentController@show` | none |
| PUT/PATCH | `api/rep-comments/{rep_comment}` | `api.rep-comments.update` | `RepsCommentController@update` | none |
| DELETE | `api/rep-comments/{rep_comment}` | `api.rep-comments.destroy` | `RepsCommentController@destroy` | none |
| GET | `api/rep-activity` | `api.rep-activity.index` | `RepsActivityController@index` | none |
| POST | `api/rep-activity` | `api.rep-activity.store` | `RepsActivityController@store` | none |
| GET | `api/rep-activity/{rep_activity}` | `api.rep-activity.show` | `RepsActivityController@show` | none |
| PUT/PATCH | `api/rep-activity/{rep_activity}` | `api.rep-activity.update` | `RepsActivityController@update` | none |
| DELETE | `api/rep-activity/{rep_activity}` | `api.rep-activity.destroy` | `RepsActivityController@destroy` | none |
| GET | `api/subcategories` | `api.subcategories` | `ReportsController@getSubCategories` | none |

All implicit route bindings on `{cat}`, `{s_cat}`, `{rep}`, `{rep_media}`,
`{rep_comment}`, `{rep_activity}`, `{user}` use the default route key `id`,
while primary keys are `category_id`, `sub_category_id`, `report_id`,
`media_id`, `comment_id`, `activity_id`, `user_id` — bindings will fail
unless resolved another way. [16-known-issues.md]

Full JSON request/response contracts: 07-controllers.md, 08-models-and-relations.md,
10-api/openapi.yaml, 10-api/endpoints.md.

## 05.12 Route counts

- Web UI/form routes (routes/web.php, non-api): 67 (including closures)
- JSON resource routes (routes/web.php `api.` group): 41
- Stateless OTP (routes/api.php): 2
- Framework routes excluded: `storage/{path}` ×2, `_boost/browser-logs`, `up`

Source: routes/web.php, routes/api.php, `php artisan route:list`

