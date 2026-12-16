# 07 — Controllers

Every public controller method, its validation, authorization, and response.
Auth is session-based (`auth_user_id/role/name/phone`); no route middleware
enforces it — checks are manual inside methods.

## Base

| Controller | Notes | Source |
|------------|-------|--------|
| `App\Http\Controllers\Controller` | abstract, empty body | app/Http/Controllers/Controller.php |

## Auth controllers

### AdminLoginController (`store(Request $request)`)

Validation: `email required|email`, `password required`.
Logic: lookup User by email; `Hash::check` against `password_hash`; role must be
`admin`/`super_admin`; `email_verified_at` not null.
On success: session `auth_user_id/role/name/phone`, `session()->regenerate()`,
redirect `intended(route('reports.admin'))`. On failure: back with errors +
input.
Response: redirect. No FormRequest (inline validate).
Source: app/Http/Controllers/Auth/AdminLoginController.php

### AdminRegisterController (`store(Request $request)`)

Validation: `username required|string|max:255|unique:users,username`,
`email required|string|email|max:255|unique:users,email`,
`password required|string|min:6|confirmed`.
Creates User role=`admin`, `email_verified_at=null`, hashes password; assigns
user_type `admin` / color `#3d5c4c` (creates UserTag if missing); generates OTP,
stores `email_verifications` row, mails `OtpMail` (errors caught/reported).
Session `email`, `otp_for=admin_register`; redirect `otp` with status.
Response: redirect.
Source: app/Http/Controllers/Auth/AdminRegisterController.php

### WargaLoginController (`store(Request $request)`)

Validation: `phone_number required|string|max:25`.
Lookup User where phone_number + role `warga`; else back with error.
Session set + regenerate; redirect `intended(route('warga.reports.create'))`.
Response: redirect.
Source: app/Http/Controllers/Auth/WargaLoginController.php

### WargaRegisterController (`store(Request $request)`)

Validation: `full_name required|string|max:255`,
`phone_number required|string|max:25|unique:users,phone_number`.
Creates User: username = lowercased name with underscores, email null,
password_hash null, role `warga`. Session set + regenerate; redirect
`reports.create` with status.
Response: redirect.
Source: app/Http/Controllers/Auth/WargaRegisterController.php

### OtpController

`request(Request $request): JsonResponse`
- Validation: `email required|email|max:255`.
- Invalidates prior unused OTPs for email, creates new 6-digit code (expires +
10 min), sends `OtpMail` (catch/report).
- Returns JSON 200: `{message, email, otp_code}` (code **leaked in response**).
Source: app/Http/Controllers/OtpController.php lines 14-46

`verify(Request $request): JsonResponse` / redirect
- email = input or session('email'); otp_code assembled from `otp[]` array if
  array input.
- Validation: `email required|email|max:255`, `otp_code required|digits:6`.
- Lookup `OtpVerification` where email/code, `used_at` null, `expires_at > now()`.
- On fail: JSON 422 `{message}` if wantsJson else back with errors.
- On success: mark used; lookup User by email; if missing → JSON 422 or back.
- JSON success: `{message, user_id}` (200). Session flow: if `otp_for` ==
  `admin_register` → `admin.register.success`; else → `admin.login`.
- Does NOT set `email_verified_at` (super admin must verify separately).
Source: app/Http/Controllers/OtpController.php lines 48-119
## ReportsController

| Method | Auth | Validation | Response | Source |
|--------|------|------------|----------|--------|
| `admin()` | none | none | `view('reports.admin', compact('reports'))` — `Reps::latest()->get()` | line 17-21 |
| `create(Request $request)` | none | none | `view('reports.create', compact('categories','subCategories','categoryId'))` | line 24-33 |
| `getSubCategories(Request $request)` | none | none | `response()->json(SubCat::where('category_id', $query)->get())` | line 36-42 |
| `store(Request $request)` | none | inline: title, description, category_id, sub_category_id, status in:, reporter_name, phone, location, rt, lat/long, boosts, image max 2MB | `Reps::create` + optional `RepsMedia` (store 'reports','public'); redirect `reports.admin` + success | line 45-85 |
| `wargaStore(Request $request)` | none | `Validator::make` same rules; merges status/reporter_name/phone/sub_category_id defaults; sets submitted_at, created_at, updated_at, reference_code `WRG-...` | `Reps::create` + media; try/catch → redirect with error | line 88-153 |
| `wargaCreate(Request $request)` | none | none | `view('reports.create')` | line 156-165 |
| `newResidenceCreate()` | none | none | `view('reports.new-residence-report')` | line 168-171 |
| `newResidenceStore(Request $request)` | none | inline: nik, nama, nomor_telepon, alamat | `NewResidenceReport::create` (user_id from session, status pending); catch → back | line 174-202 |
| `newResidenceIndex(Request $request)` | none | status filter | `view('reports.new-residence-index')` paginate 15; warga sees own only | line 205-225 |
| `newResidenceDestroy($id)` | admin/super_admin only (else back error) | none | `NewResidenceReport::findOrFail()->delete()`; back→success | line 228-239 |
| `newResidenceStatus(Request $request, $id)` | admin/super_admin only | `status required|in:pending,resolved,rejected` | findOrFail, save; back→success | line 242-264 |
| `updateStatus(Request $request, Reps $report)` | admin/super_admin only | `status required|in:...` | sets resolved_at when resolved; save; back→success | line 267-287 |
| `destroy(Request $request, Reps $report)` | admin/super_admin or reporter phone match | none | `$report->delete()`; redirect `reports.admin` | line 290-304 |

No FormRequest used; all validation inline (`$request->validate()` / `Validator::make`).
Implicit binding `Reps $report` → PK `report_id` vs default route key `id` caveat (16-known-issues).

Source: app/Http/Controllers/ReportsController.php

## CatController, SubCatController (JSON resources)

| Controller | Method | Validation | Response |
|------------|--------|------------|----------|
| CatController | `index()` | none | `response()->json(Cat::with('subCategories','reports')->get())` |
| | `store(Request $request)` | `name required|string|max:50|unique:categories` | `response()->json($category, 201)` |
| | `show(Cat $category)` | none | `response()->json($category->load('subCategories','reports'))` |
| | `update(Request $request, Cat $category)` | `name sometimes|...|unique:categories,name,id,category_id` | `response()->json($category)` |
| | `destroy(Cat $category)` | none | `response()->json(['message' => 'Kategori berhasil dihapus'])` |
| SubCatController | `index()` | none | `response()->json(SubCat::with('category','reports')->get())` |
| | `store(Request $request)` | `category_id required|exists:categories,category_id`; `name required|string|max:100|unique:sub_categories` | `response()->json($subCat, 201)` |
| | `show(SubCat $subCat)` | none | `response()->json($subCat->load('category','reports'))` |
| | `update(Request $request, SubCat $subCat)` | `category_id sometimes|exists`; `name sometimes|...|unique:sub_categories,name,id` | `response()->json($subCat)` |
| | `destroy(SubCat $subCat)` | none | `response()->json(['message' => 'Sub kategori berhasil dihapus'])` |

All return `JsonResponse`; no auth middleware on routes; implicit binding PK
caveat applies (`SubCat` update unique rule uses `$subCat->sub_category_id`
directly, not route key).
Source: app/Http/Controllers/CatController.php, SubCatController.php

## RTController

| Method | Validation | Response | Source |
|--------|------------|----------|--------|
| `index()` | none | `view('rts.index', compact('rts'))` | line 11-15 |
| `create()` | none | `view('rts.create')` | line 18-21 |
| `store(Request $request)` | `rt_number required|string|digits:3|unique:rts,rt_number`; `head_name required|string|max:50` | `RT::create`; redirect `rts.index` | line 24-35 |
| `show(RT $rt)` | none | empty body (no return) | line 38-41 |
| `edit(RT $rt)` | none | `view('rts.edit', compact('rt'))` | line 44-47 |
| `update(Request $request, RT $rt)` | `rt_number required|string|max:10|unique:rts,rt_number,id`; head_name; population; reports_reported; report_type in:category,subcategory | `$rt->update`; redirect | line 50-64 |
| `destroy(RT $rt)` | none | `$rt->delete()`; redirect | line 67-73 |

Route `rts.check-rt-number` references `checkRtNumber` which does not exist.
Source: app/Http/Controllers/RTController.php

## RepsController (JSON, api.reps.*)

| Method | Validation | Response | Source |
|--------|------------|----------|--------|
| `index(): JsonResponse` | none | `response()->json(Reps::with('category','subCategory','assignedUser','media','comments','activities')->get())` | line 12-15 |
| `store(Request $request): JsonResponse` | `reference_code required|string|max:12|unique:reports`; `title required|max:50`; `description required`; `category_id required|exists`; `sub_category_id required|exists`; `status sometimes|in`; reporter fields; `reporter_rt required|integer`; `submitted_at required|date`; `resolved_at sometimes|date`; `resolution_note sometimes|string`; assigned_to sometimes|exists:users,user_id | `Reps::create`; `response()->json($rep->load(...), 201)` | line 17-42 |
| `show(Reps $rep): JsonResponse` | none | `response()->json($rep->load('category','subCategory','assignedUser','media','comments','activities'))` | line 44-47 |
| `update(Request $request, Reps $rep): JsonResponse` | same fields `sometimes`; `reference_code unique:reports,reference_code,id` | `$rep->update($validated)`; json with load | line 49-74 |
| `destroy(Reps $rep): JsonResponse` | none | `$rep->delete()`; `json(['message' => 'Laporan berhasil dihapus'])` | line 76-81 |

No auth. Implicit binding PK caveat applies.

## RepsMediaController (JSON, api.rep-media.*)

| Method | Validation | Response |
|--------|------------|----------|
| `index()` | none | `response()->json(RepsMedia::with('report')->get())` |
| `store(Request $request)` | `report_id required|exists:reports,report_id`; `file required|file|max:10240`; `media_type sometimes`; `uploaded_at sometimes|date` | store file 'media','public'; create; `json($media->load('report'), 201)` |
| `show(RepsMedia $media)` | none | `response()->json($media->load('report'))` |
| `update(Request $request, RepsMedia $media)` | `report_id sometimes|exists`; `file sometimes|file|max:10240` | delete old file if replaced; update; json |
| `destroy(RepsMedia $media)` | none | delete file from storage + record; `json(['message' => 'Media berhasil dihapus'])` |

Uses `Storage::disk('public')`. Source: app/Http/Controllers/RepsMediaController.php

## RepsCommentController (JSON, api.rep-comments.*)

| Method | Validation | Response |
|--------|------------|----------|
| `index()` | none | `json(RepsComment::with('report')->get())` |
| `store(Request $request)` | `report_id required|exists:reports,report_id`; `body required|string`; `created_at required|date` | `RepsComment::create`; json 201 with load('report') |
| `show(RepsComment $comment)` | none | json load('report') |
| `update(Request $request, RepsComment $comment)` | fields `sometimes` | `$comment->update($validated)`; json |
| `destroy(RepsComment $comment)` | none | delete; `json(['message' => 'Komentar berhasil dihapus'])` |

## RepsActivityController (JSON, api.rep-activity.*)

| Method | Validation | Response |
|--------|------------|----------|
| `index()` | none | `json(RepsActivity::with('report','user')->get())` |
| `store(Request $request)` | `report_id required|exists:reports,report_id`; `user_id sometimes|exists:users,user_id`; `action required|string|max:50`; old/new_value sometimes|string; `created_at required|date` | create; json 201 load |
| `show(RepsActivity $activity)` | none | json load |
| `update(Request $request, RepsActivity $activity)` | fields `sometimes` | update; json |
| `destroy(RepsActivity $activity)` | none | delete; `json(['message' => 'Aktivitas berhasil dihapus'])` |

Model `RepsActivity` overrides `getRouteKeyName()` → `activity_id` (only model
with an explicit route key).
Source: app/Http/Controllers/RepsMediaController.php, RepsCommentController.php, RepsActivityController.php

## StatRepsController

| Method | Response | Source |
|--------|----------|--------|
| `index()` | `view('statistics.statistics', compact('totalReports','dates','lineData','categories','columnDatasets','palette'))` — per-day counts via `selectRaw('DATE(submitted_at) as date, COUNT(*) as total')`, per-category stacked sets, continuous date range via Carbon | line 19-99 |

## UserController (JSON, api.users.*)

| Method | Validation | Response |
|--------|------------|----------|
| `index(): JsonResponse` | none | `response()->json(User::all())` |
| `store(Request $request): JsonResponse` | `username required|max:50|unique:users`; `email required|email|max:255|unique:users`; `password_hash required|string`; `role nullable|in:super_admin,admin` | `User::create` (password hashed via `Hash::make`, role defaults null); `json($user, 201)` |
| `show(User $user): JsonResponse` | none | `response()->json($user)` |
| `update(Request $request, User $user): JsonResponse` | fields `sometimes`; `password_hash` hashed if present | `$user->update($validated)`; json |
| `destroy(User $user): JsonResponse` | none | `$user->delete()`; `json(['message' => 'Pengguna berhasil dihapus'])` |

Note: `store` line 29 references undefined variable `$email` before assignment
(`'email' = $validated['email']` — actually `$email = $validated['email']` in
same expression; PHP evaluates left-to-right? `$email = $validated['email']`
inside array value assignment — this actually works: `$user = [..., 'email' => $email = $validated['email'], ...]` assigns $email then uses it). Not an error.

## UserManagementController (web UI)

| Method | Auth | Validation | Response |
|--------|------|------------|----------|
| `index(Request $request)` | `authenticateAdmin()` → redirect admin.login if fail | — | `view('users.user-index')` paginate 10 + search |
| `create()` | yes | — | `view('users.user-create')` |
| `store(Request $request)` | yes | username unique, email unique, password min:6, role in super_admin/admin, user_type, user_type_color | `User::create` (password_hash, email_verified_at=now()); redirect show |
| `show(User $user)` | yes | — | blocks self; `view('users.user-show')` |
| `edit(User $user)` | yes | — | blocks self; `view('users.user-edit')` |
| `update(Request $request, User $user)` | yes | unique rules with `,$user->user_id,user_id`; password nullable | updates fields; hash if password; redirect show |
| `destroy(User $user)` | yes | — | blocks self; `$user->delete()`; redirect index |

`authenticateAdmin()`: `Session::get('auth_user_role')` in `['admin','super_admin']` else redirect.
Source: app/Http/Controllers/UserManagementController.php

## UserTagController (web UI)

| Method | Auth | Validation | Response |
|--------|------|------------|----------|
| `index()` | yes | — | `view('user-tags.index', compact('tags','users','isSuperAdmin'))` |
| `create()` | yes | — | `view('user-tags.create')` |
| `store(Request $request)` | yes | `name required|string|max:50|unique:user_tags,name`; `color required|string|max:20` | `UserTag::create`; redirect index |
| `edit(UserTag $tag)` | yes | — | `view('user-tags.edit')` |
| `update(Request $request, UserTag $tag)` | yes | name unique with `,$tag->tag_id,tag_id`; color | `$tag->update`; redirect |
| `destroy(UserTag $tag)` | yes | — | `$tag->delete()`; redirect |
| `apply(Request $request)` | yes | `tag_id required|integer|exists:user_tags,tag_id`; `user_ids required|array|min:1`; `user_ids.* integer|exists:users,user_id` | `User::whereIn` update user_type/user_type_color; redirect |

Source: app/Http/Controllers/UserTagController.php

## FormRequests

| Class | authorize() | rules() | Used by |
|-------|-------------|---------|---------|
| `StoreReportRequest` | `return false` | empty array | **No controller** |
| `UpdateReportRequest` | `return false` | empty array | **No controller** |

Both are generated stubs, not wired to any route/controller. All validation in
the code is inline (`$request->validate()` / `Validator::make`).
Source: app/Http/Requests/StoreReportRequest.php, UpdateReportRequest.php

