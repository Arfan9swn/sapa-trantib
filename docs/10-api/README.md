# 10 — API Reference

The Sapa-Trantib JSON API has **two surfaces**, both documented here:

## Surface 1 — `routes/api.php` (stateless OTP)

| Method | Path | Middleware | Auth |
|--------|------|------------|------|
| POST | `/api/otp/request` | `api` (`throttle:api`, `SubstituteBindings`) | none |
| POST | `/api/otp/verify` | `api` (`throttle:api`, `SubstituteBindings`) | none |

No session is required. `POST /api/otp/request` returns the OTP code in plain
JSON (`otp_code`) — by design in the current code.

## Surface 2 — `routes/web.php`, `Route::prefix('api')` JSON resources

| Method | Path | Middleware | Auth |
|--------|------|------------|------|
| GET/POST | `/api/users` | `web` (session) | **none enforced** |
| GET/PUT/PATCH/DELETE | `/api/users/{user}` | `web` | none |
| GET/POST | `/api/cats` | `web` | none |
| GET/PUT/PATCH/DELETE | `/api/cats/{cat}` | `web` | none |
| GET/POST | `/api/s-cats` | `web` | none |
| GET/PUT/PATCH/DELETE | `/api/s-cats/{s_cat}` | `web` | none |
| GET/POST | `/api/reps` | `web` | none |
| GET/PUT/PATCH/DELETE | `/api/reps/{rep}` | `web` | none |
| GET/POST | `/api/rep-media` | `web` | none |
| GET/PUT/PATCH/DELETE | `/api/rep-media/{rep_medium}` | `web` | none |
| GET/POST | `/api/rep-comments` | `web` | none |
| GET/PUT/PATCH/DELETE | `/api/rep-comments/{rep_comment}` | `web` | none |
| GET/PUT/PATCH/DELETE | `/api/rep-activity/{rep_activity}` | `web` | none |
| GET | `/api/subcategories?category_id=` | `web` | none |

**No `auth`, Sanctum, Passport, or token guard is configured or applied to any
API route.** `config/auth.php` defines only the `web` guard (session +
Eloquent user provider). These endpoints are unauthenticated as shipped.
`OtpController@request/@verify` on routes/api.php are also unauthenticated.

## Conventions

- **Base URL:** `APP_URL` (`http://localhost:8000` locally).
- **Versioning:** none. No `Accept-Version` header, no `/v1/` prefix.
- **Content-Type:** `application/json` for request/response bodies;
  `/api/rep-media` uploads use `multipart/form-data`.
- **Errors:** Laravel default JSON envelope (confirmed from framework default;
  no custom exception `render()` beyond bootstrap/app.php JSON rendering):

  - 422: `{"message": "The given data was invalid.", "errors": { "<field>": ["..."] }}`
  - Other codes: `{"message": "..."}`
  - `OtpController@verify` returns non-standard 422: `{"message": "..."}`
    without `errors`.
- **Status codes:** 200 (GET/PUT/PATCH/DELETE), 201 (POST store), 422
  (validation), 404 (route model binding failure — rendered as JSON for
  `api/*` paths), 500 (uncaught exception). 401/403/409/429 are not enforced
  by any middleware in the code.
- **Encoding:** UTF-8.

## Files

- [openapi.yaml](./openapi.yaml) — OpenAPI 3.1 specification (machine-readable)
- [endpoints.md](./endpoints.md) — human-readable endpoint reference + curl
- [resources.md](./resources.md) — response shapes (no JsonResource classes
  exist; controllers return Eloquent models/arrays directly)
- [examples/requests.http](./examples/requests.http) — runnable HTTP examples
- [examples/payloads/](./examples/payloads/) — sample request/response bodies

## Open questions

- Whether `/api/*` resource routes are intended to be public (no auth
  middleware). Listed as-is from code; see 16-known-issues.md.
- Implicit route model binding uses key `id` while primary keys are
  `category_id`, `report_id`, etc. (`RepsActivity` overrides
  `getRouteKeyName()` to `activity_id` only). Binding behaviour unverified
  (no tests).
