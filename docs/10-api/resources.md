# 10 — API Response Resources

**No `JsonResource` / `ResourceCollection` classes exist in the code.**
`app/Http/Resources/` does not exist. All JSON endpoints return Eloquent
models, collections, or plain arrays directly via `response()->json(...)`.

Response shapes below are derived from controller `response()->json()` calls
and model attributes (not from resource classes).

## User (UserController)

`GET /api/users`, `POST /api/users`, `GET|PUT|DELETE /api/users/{user}`

Shape (model attributes; `password_hash` hidden via `$hidden`):

```json
{
  "user_id": 1,
  "username": "superadmin",
  "email": "super@example.com",
  "role": "super_admin",
  "email_verified_at": null,
  "user_type": "warga",
  "user_type_color": "#6366f1",
  "full_name": null,
  "phone_number": null,
  "created_at": "2026-10-25T00:00:00.000000Z",
  "updated_at": "2026-10-25T00:00:00.000000Z"
}
```

Index returns a plain array; store/show/update return a single object;
destroy returns `{"message": "Pengguna berhasil dihapus"}`.

Source: app/Http/Controllers/UserController.php, app/Models/User.php

## Cat (CatController)

`GET /api/cats` → array of `Cat::with('subCategories', 'reports')->get()`.
Each item includes attributes plus nested `sub_categories` and `reports`
arrays (eager-loaded at query time).
Store returns single object (201). Update returns single object.

Source: app/Http/Controllers/CatController.php, app/Models/Cat.php

## SubCat (SubCatController)

Same shape as Cat, with nested `category` and `reports`.

Source: app/Http/Controllers/SubCatController.php, app/Models/SubCat.php

## Reps (RepsController)

`GET /api/reps` → array of `Reps::with('category', 'subCategory', 'assignedUser', 'media', 'comments', 'activities')->get()`.
Item attributes: `report_id, reference_code, title, description, category_id, sub_category_id, status, reporter_name, reporter_phone_number, reporter_location, reporter_rt, latitude, longitude, boosts, assigned_to, submitted_at, resolved_at, resolution_note, created_at, updated_at` plus nested relations.

Store (201): `Reps::create(...)->load('category', 'subCategory', 'assignedUser')`.
Show: full eager load. Update: load category/subCategory/assignedUser.
Destroy: `{"message": "Laporan berhasil dihapus"}`.

Source: app/Http/Controllers/RepsController.php, app/Models/Reps.php

## RepsMedia (RepsMediaController)

Index/Show/Update: `RepsMedia` with `report` loaded. Attributes:
`media_id, report_id, media_url, media_type, uploaded_at`.
Accessor `getUrlAttribute` (`asset('storage/' . media_url)`) is **not**
included in `response()->json($media)` (accessors are not appended unless in
`$appends` — none defined).
Store returns 201. Destroy: `{"message": "Media berhasil dihapus"}`.

Source: app/Http/Controllers/RepsMediaController.php, app/Models/RepsMedia.php

## RepsComment / RepsActivity

Comments: attributes `comment_id, report_id, user_id, body, created_at`, with
`report` loaded. Store 201. Destroy: `{"message": "Komentar berhasil dihapus"}`.

Activity: attributes `activity_id, report_id, user_id, action, old_value, new_value, created_at`, with `report`, `user` loaded. Store 201. Destroy: `{"message": "Aktivitas berhasil dihapus"}`.

Source: app/Http/Controllers/RepsCommentController.php, RepsActivityController.php; app/Models/RepsComment.php, RepsActivity.php

## Subcategories lookup

`GET /api/subcategories?category_id=N` → raw array of SubCat objects
(id, category_id, name) — no eager loading, no wrapper.

Source: app/Http/Controllers/ReportsController.php@getSubCategories

## OTP

`POST /api/otp/request` → `{"message", "email", "otp_code"}` (code in plain text).
`POST /api/otp/verify` → `{"message", "user_id"}` on success; 422
`{"message": "..."}` on failure.

Source: app/Http/Controllers/OtpController.php
