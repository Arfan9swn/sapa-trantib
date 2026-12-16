# 02 — Architecture

## MVC flow (request lifecycle)

```mermaid
sequenceDiagram
    participant U as User (browser)
    participant R as Route (routes/web.php or routes/api.php)
    participant M as Middleware (web group: StartSession, ShareErrorsFromSession, VerifyCsrfToken, SubstituteBindings)
    participant C as Controller (app/Http/Controllers/*)
    participant MDL as Eloquent Model (app/Models/*)
    participant DB as MySQL / SQLite
    participant V as Blade View (resources/views/*)
    U->>R: HTTP request
    R->>M: middleware group (web) — session + CSRF
    M->>C: controller@method (or route closure)
    C->>MDL: query / create / update / delete
    MDL->>DB: SQL
    DB-->>MDL: result
    MDL-->>C: model / collection
    C->>V: view('name', $data)  OR  C->>U: response()->json(...)
    V-->>U: HTML
```

Source: bootstrap/app.php (`withRouting`, `withMiddleware`, `withExceptions`), routes/web.php, routes/api.php

## Middleware

Only the default `web` group applies to routes/web.php; `api` group
(`throttle:api`, `SubstituteBindings`) applies to routes/api.php. There are no
custom middleware classes, no `auth`, `verified`, `can:`, or `role:` middleware
on any route. Aliases registered: `throttle`, `auth` (unused).

Source: bootstrap/app.php lines 16-29

## Exception / error rendering

`bootstrap/app.php` `withExceptions` renders JSON when
`$request->is('api/*') || $request->expectsJson()`. No custom `render()`;
Laravel default exception conversion applies:

- 422 validation (JSON): `{"message": "The given data was invalid.", "errors": {…}}`
- Other 4xx/5xx (JSON): `{"message": "…"}`

OtpController@verify returns a non-standard 422 body: `{"message": "…"}` without an `errors` key.

Source: bootstrap/app.php lines 26-29, app/Http/Controllers/OtpController.php lines 73-108

## Auth flow (custom session auth)

```mermaid
flowchart TD
    A[Login / Register form POST] --> B{Controller validates}
    B -->|Admin login| C[Hash::check password + role in [admin,super_admin] + email_verified_at not null]
    B -->|Warga login| D[User where phone_number + role=warga]
    B -->|Admin register| E[Create user role=admin, email_verified_at=null, send OTP email]
    C --> F[Session put auth_user_id/role/name/phone; session()->regenerate()]
    D --> F
    E --> G[Redirect /otp; user enters 6-digit code]
    G --> H[OtpController@verify matches email_verifications row]
    H --> I[Redirect admin.login / admin.register.success]
    F --> J[Subsequent requests read session() keys directly; no auth middleware]
    I --> J
```

Source: app/Http/Controllers/Auth/*, routes/web.php lines 33-74

## File storage

Uploaded report images → `$request->file('image')->store('reports', 'public')`
(storage/app/public/reports, URL via `asset('storage/...')`).
Media API uploads → `store('media', 'public')`.
Filesystem disk `public` URL rooted at `APP_URL/storage`. No `storage:link`
symlink committed; framework auto-registers `storage/{path}` route in local env.

Source: ReportsController.php lines 73-81, 134-142; RepsMediaController.php lines 26, 52-57; config/filesystems.php
