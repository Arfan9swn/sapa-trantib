# 08 — Models and Relations

11 Eloquent models in `app/Models/`. None use soft deletes. Casts use Laravel
12 cast methods where shown.

## User (table `users`, PK `user_id`)

Extends `Illuminate\Foundation\Auth\User` (Authenticatable), uses `HasFactory`,
`Notifiable`. `#[Fillable]` + `$fillable`:
`username, email, password_hash, role, email_verified_at, user_type,
user_type_color, full_name, phone_number`.
`#[Hidden]` + `$hidden`: `password_hash, remember_token`.
Casts: `password_hash hashed`, `role string`, `email_verified_at datetime`,
`created_at/updated_at datetime`, `user_type string`, `user_type_color string`.
`getAuthPassword()` returns `password_hash` (so the model works with the Eloquent
user provider).
`isAdmin(): bool` — role in [admin, super_admin].
Relations: `assignedReports()` hasMany Reps (FK `assigned_to` → `user_id`);
`activities()` hasMany RepsActivity (`user_id` → `user_id`).
Source: app/Models/User.php

## Cat (table `categories`, PK `category_id`)

`$fillable = ['name']` (also `#[Fillable(['name'])]`). No timestamps set on
model; migrations add `updated_at` then `created_at` (two separate migrations;
one migration `2026_11_10_021815_add_timestamps_to_categories` is empty).
Relations: `subCategories()` hasMany SubCat; `reports()` hasMany Reps
(FK `category_id` → `category_id`).
Source: app/Models/Cat.php

## SubCat (table `sub_categories`, PK `sub_category_id`)

`$timestamps = false`. `$fillable = ['category_id','name']`.
Relations: `category()` belongsTo Cat; `reports()` hasMany Reps
(FK `sub_category_id` → `sub_category_id`).
Source: app/Models/SubCat.php

## Reps (table `reports`, PK `report_id`)

`$timestamps = true`. `$fillable`: reference_code, title, description,
category_id, sub_category_id, status, reporter_name, reporter_phone_number,
reporter_location, reporter_rt, latitude, longitude, boosts, assigned_to,
submitted_at, resolved_at, resolution_note.
Casts: latitude/longitude `decimal:6`, boosts `integer`,
submitted_at/resolved_at/created_at/updated_at `datetime`.
Relations: `category()`, `subCategory()` (belongsTo); `media()` hasMany RepsMedia;
`comments()` hasMany RepsComment; `activities()` hasMany RepsActivity
(all FK `report_id` → `report_id`); `assignedUser()` belongsTo User
(`assigned_to` → `user_id`).
No `getRouteKeyName` override → implicit binding uses key `id`, which does not
exist on the table (binding caveat, 16-known-issues).
Source: app/Models/Reps.php

## RepsMedia (table `report_media`, PK `media_id`)

`$timestamps = false`. `$fillable`: report_id, media_url, media_type, uploaded_at.
Accessors: `getUrlAttribute` → `asset('storage/' . media_url)`;
`getPathAttribute` → media_url.
Relation: `report()` belongsTo Reps.
Source: app/Models/RepsMedia.php

## RepsComment (table `report_comments`, PK `comment_id`)

`$timestamps = false`. `$fillable`: report_id, body, created_at, user_id.
Relations: `report()` belongsTo Reps; `user()` belongsTo User.
Source: app/Models/RepsComment.php

## RepsActivity (table `report_activity`, PK `activity_id`)

`$timestamps = false`. `$fillable`: report_id, user_id, action, old_value,
new_value, created_at.
Relations: `report()` belongsTo Reps; `user()` belongsTo User.
Overrides `getRouteKeyName(): string` → `'activity_id'` (the only model with
an explicit route key).
Source: app/Models/RepsActivity.php

## NewResidenceReport (table `new_residence_reports`, PK `new_residence_id`)

`$timestamps = true`. `$fillable`: user_id, nik, nama, nomor_telepon, alamat,
status.
Casts: status string, timestamps datetime.
Relation: `user()` belongsTo User.
Source: app/Models/NewResidenceReport.php

## OtpVerification (table `email_verifications`, PK `otp_id`)

`$timestamps = false`. `$fillable`: email, otp_code, expires_at, used_at,
created_at. Casts: datetime for the three timestamp columns.
`isValid(): bool` — `used_at === null && now()->before(expires_at)`.
Source: app/Models/OtpVerification.php

## RT (table `rts`, PK `rt_id`)

`$fillable`: rt_number, head_name, population, reports_reported, report_type.
No casts, no relations, no timestamps setting (migration uses `$table->timestamps()`).
Source: app/Models/RT.php

## UserTag (table `user_tags`, PK `tag_id`)

`$fillable`: name, color. Casts: created_at/updated_at datetime.
No relations.
Source: app/Models/UserTag.php

## Summary table

| Model | Table | PK | Timestamps | Soft deletes | Relations |
|-------|-------|-----|------------|--------------|-----------|
| User | users | user_id | yes | no | assignedReports, activities |
| Cat | categories | category_id | yes (via migrations) | no | subCategories, reports |
| SubCat | sub_categories | sub_category_id | no | no | category, reports |
| Reps | reports | report_id | yes | no | category, subCategory, media, comments, activities, assignedUser |
| RepsMedia | report_media | media_id | no | no | report |
| RepsComment | report_comments | comment_id | no | no | report, user |
| RepsActivity | report_activity | activity_id | no | no | report, user |
| NewResidenceReport | new_residence_reports | new_residence_id | yes | no | user |
| OtpVerification | email_verifications | otp_id | no | no | — |
| RT | rts | rt_id | yes (migration) | no | — |
| UserTag | user_tags | tag_id | yes (migration) | no | — |

Source: app/Models/*.php + database/migrations/*.php
