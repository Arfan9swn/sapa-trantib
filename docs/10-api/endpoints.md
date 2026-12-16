# 10 — API Endpoints (human-readable)

Base URL: `http://localhost:8000` (APP_URL). All paths shown relative.
See [openapi.yaml](./openapi.yaml) for the machine-readable contract and
[examples/requests.http](./examples/requests.http) for runnable calls.

Auth: **none enforced on any endpoint** (no `auth` middleware, no Sanctum).

## OTP

### POST /api/otp/request
Send 6-digit OTP to email. Creates/refreshes `email_verifications` row (10 min
TTL), emails `OtpMail`. Returns `otp_code` in plain text.

Request: `{"email": "admin@example.com"}`
Response 200: `{"message": "Kode OTP telah dikirim ke email Anda", "email": "...", "otp_code": "123456"}`
Response 422: validation errors (`{"message": "The given data was invalid.", "errors": {...}}`).

```http
POST /api/otp/request
Content-Type: application/json

{"email":"admin@example.com"}
```

### POST /api/otp/verify
Verify code. Body: `{"email": "...", "otp_code": "123456"}` (also accepts
`otp[]` array slots). On success marks code used, looks up user by email.

Response 200: `{"message": "Kode OTP telah diverifikasi. Silakan tunggu super admin menyetujui akun Anda.", "user_id": 4}`
Response 422: `{"message": "Kode OTP tidak valid atau sudah kadaluarsa."}` (no `errors` key)
Response 422 (unknown email): `{"message": "Akun belum terdaftar. Hubungi super admin untuk membuat akun admin."}`

## Users (`api.users`)

### GET /api/users
`User::all()` → array of user objects.

### POST /api/users
Create user. Rules: `username` required unique ≤50, `email` required email unique ≤255, `password_hash` required string (hashed before insert), `role` nullable in [super_admin, admin].
Response 201: user object.

### GET /api/users/{user}
Single user (implicit binding; PK caveat — see openapi notes).

### PUT/PATCH /api/users/{user}
Partial update; password hashed when present.

### DELETE /api/users/{user}
`{"message": "Pengguna berhasil dihapus"}`.

User object shape:
`user_id, username, email, role, email_verified_at, user_type, user_type_color, full_name, phone_number, created_at, updated_at` (`password_hash` hidden).

## Categories (`api.cats`)

GET /api/cats → `Cat::with('subCategories','reports')->get()`
POST /api/cats → `name` required ≤50 unique → 201
GET/PUT/DELETE /api/cats/{cat} → update name (unique, except self), delete (cascade to sub_categories via FK).

## Subcategories (`api.s-cats`)

GET /api/s-cats → `SubCat::with('category','reports')->get()`
POST → `category_id` required exists categories, `name` required ≤100 unique → 201
GET/PUT/DELETE /api/s-cats/{s_cat}

## Reports (`api.reps`)

GET /api/reps → all reports with category, subCategory, assignedUser, media, comments, activities.
POST /api/reps → rules: `reference_code` required unique ≤12, `title` ≤50, `description`, `category_id`, `sub_category_id` exists, `status` enum pending/resolved/rejected, reporter fields, `reporter_rt` integer, `submitted_at` date, ... → 201 with loaded relations.
Note: `submitted_at` NOT NULL in table but never set by `ReportsController@store` (API or web).
GET/PUT/DELETE /api/reps/{rep}. Update allows `sometimes` all fields; sets `resolved_at`/`null` on status change? — no, that's `updateStatus` (web only); API update just updates fields.

## Media (`api.rep-media`)

GET /api/rep-media → with report.
POST /api/rep-media → multipart: `report_id` required exists, `file` required max 10240 KB, optional `media_type`, `uploaded_at`. File stored on `public` disk under `media/`.
GET/PUT/DELETE /api/rep-media/{rep_medium}. Update may replace file (old file deleted from storage).

## Comments (`api.rep-comments`)

GET /api/rep-comments → with report.
POST → `report_id` required exists, `body` required string, `created_at` required date → 201.
GET/PUT/DELETE /api/rep-comments/{rep_comment}.

## Activity (`api.rep-activity`)

GET /api/rep-activity → with report, user.
POST → `report_id` required exists, `user_id` optional exists users, `action` required string ≤50, `old_value`/`new_value` optional string, `created_at` required date → 201.
GET/PUT/DELETE /api/rep-activity/{rep_activity}. Only model with explicit `getRouteKeyName()` → `activity_id`.

## Subcategory lookup (AJAX)

GET /api/subcategories?category_id=1 → `SubCat::where('category_id', ...)->get()` array. Used by Blade views.

## Errors

| Code | Shape | When |
|------|-------|------|
| 422 | `{"message": "The given data was invalid.", "errors": {"field": ["..."]}}` | inline validation failure |
| 422 | `{"message": "..."}` | OtpController invalid code / unknown email |
| 404 | `{"message": "..."}` | route model binding failure (JSON for api/* paths) |
| 500 | `{"message": "..."}` | uncaught exception |
