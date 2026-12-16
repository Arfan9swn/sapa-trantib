# 06 — Views and Components

## Layouts

**`resources/views/layout/app.blade.php`** — the only layout actually extended.
All 31 content views use `@extends('layout.app')`. It contains:

- HTML shell (`<html lang="id">`), Vite entry `@vite(['resources/css/app.css', 'resources/js/app.js'])`.
- Inline sidebar (not a partial): admin vs warga menu branches based on
  `session('auth_user_id')`/`session('auth_user_role')`; admin links:
  `admin-users.index`, `reports.admin`, `warga.reports.new-residence.index`,
  `rts.index`, `admin-user-tags.index`, `admin-categories.index`, `statistics`;
  warga links: `reports.index`, `warga.reports.create`,
  `warga.reports.create.new-residence`, `warga.reports.new-residence.index`.
- Inline navbar with greeting (`Selamat datang kembali`).
- Logout form POST `route('logout')` with `@csrf`.
- `@stack('scripts')` rendered twice (lines 174 and 187).
- No `@section('content')` default — child views must define it.

Source: resources/views/layout/app.blade.php

**`resources/views/layout.sidebar.blade.php`** — a complete standalone HTML
document duplicating app.blade.php's sidebar/navbar; **never `@include`ed or
`@extends`ed**. Dead/unused duplicate.

**`resources/views/layout.navbar.blade.php`** — partial-style navbar fragment
with welcome/initials logic; **never `@include`ed anywhere**. Dead/unused.

Source: grep over resources/views — only `@extends('layout.app')` exists; no
`@include`, `@component`, `@slot`.

## Views index (part 1)

| View path | Route(s) using it | Handler | Layout | Notes |
|-----------|-------------------|---------|--------|-------|
| auth/landing-page | GET / | closure | layout.app | Landing |
| auth/account-type-sel | GET account-type | closure | layout.app | Role selector |
| auth/admin-login | GET admin/login | closure | layout.app | POSTs admin.login.post |
| auth/admin-register | GET admin/register | closure | layout.app | POSTs admin.register.post |
| auth/register-success | GET admin/register-success | closure | layout.app | |
| auth/warga-login | GET warga/login | closure | layout.app | POSTs warga.login.post |
| auth/warga-register | GET warga/register | closure | layout.app | POSTs warga.register.post |
| auth/otp | GET otp | closure | layout.app | OTP input (6 slots), resend AJAX |
| auth/forgot-password | GET forgot-password | closure | layout.app | Posts undefined route('password.update') |
| categories/index | GET admin/categories | CatMgmt@index | layout.app | Subcategory counts |
| categories/create | GET admin/categories/create | @create | layout.app | Dynamic sub rows (JS) |
| categories/edit | GET admin/categories/{category}/edit | @edit | layout.app | Change detection (JS) |
| View path | Route(s) using it | Handler | Layout | Notes |
|-----------|-------------------|---------|--------|-------|
| reports/report-index | GET reports | closure | layout.app | Filter form, axios /api/subcategories |
| reports/report-create | GET reports/create | ReportsController@create | layout.app | **Placeholder `<html></html>`** |
| reports/report-show | GET reports/{report} | closure | layout.app | Comment form POSTs reports.comments.store |
| reports/admin | GET reports/admin | closure | layout.app | Simple table, delete forms |
| reports/admin-report | GET reports/admin | closure | layout.app | Filter + inline status select + delete |
| reports/create | GET warga/reports/create | ReportsController@wargaCreate | layout.app | Report form w/ geolocation, posts warga.reports.store |
| reports/new-residence-report | GET warga/reports/create/new-residence | @newResidenceCreate | layout.app | NIK/nama/phone/address form |
| reports/new-residence-index | GET warga/reports/new-residence | @newResidenceIndex | layout.app | Paginated, admin actions |
| users/user-index | GET users | UserMgmt@index | layout.app | Search, pagination, verify/delete |
| users/user-create | GET users/create | @create | layout.app | |
| users/user-show | GET users/{user} | @show | layout.app | Delete form |
| users/user-edit | GET users/{user}/edit | @edit | layout.app | |
| users/sa-user | GET admin/pending, users/sa-user | closures | layout.app | Pending admin verify table |
| rts/index | GET rts | RTController@index | layout.app | |
| rts/create | GET rts/create | @create | layout.app | |
| rts/edit | GET rts/{rt}/edit | @edit | layout.app | |
| user-tags/index | GET admin/user-tags | UserTagController@index | layout.app | Tag list + apply form |
| user-tags/create | GET admin/user-tags/create | @create | layout.app | |
| user-tags/edit | GET admin/user-tags/{tag}/edit | @edit | layout.app | |
| activities/log | GET activities | closure | layout.app | JS calls /api/* resources directly |
| statistics/statistics | GET statistics | StatRepsController@index | layout.app | Chart.js CDN |
| emails/otp | OtpMail content | OtpMail | — | OTP email template |

Source: routes/web.php + view files

## Forms

All mutating forms: POST + `@csrf`. Method spoofing where needed:
- categories edit/destroy: `@method('PUT')` / `@method('DELETE')`; inline
  destroy form in index view.
- rts edit/destroy: `@method('PUT')` / `@method('DELETE')`; index view uses
  `@csrf(@method('DELETE'))` — **invalid Blade** (`@csrf` takes no arguments).
- users show/edit/destroy: `@method('DELETE')`, `@method('PUT')`.
- user-tags edit/destroy/apply: standard.
- reports destroy/status: inline forms with `@csrf` / `@method('DELETE')`.
- otp verify: hidden email field + six `otp[{i}]` inputs.

Errors via `$errors->any()`/`$errors->all()`; flashes `success`/`error`/
`warning`/`status`/`info`.

## Assets

- `resources/js/app.js` — empty.
- `resources/css/app.css` — Tailwind `@import`, `@theme` (Instrument Sans,
  Lexend), fallback utility layer (Tailwind content scanning does not resolve
  Blade templates in this environment).
- Images: `public/images/login-bg.jpg`, `public/images/landing-report.jpg`
  via `asset()`.
- Uploads: `storage/app/public/reports`, `storage/app/public/media` (public
  disk), served via `asset('storage/...')`. No committed `public/storage`
  symlink (gitignored).

Source: resources/css/app.css, resources/js/app.js, config/filesystems.php

