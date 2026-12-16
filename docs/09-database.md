# 09 — Database

16 tables (11 app domains + 4 framework: password_reset_tokens, sessions, cache,
jobs). Default connection: MySQL per `.env` (`DB_CONNECTION=mysql`, database
`sapatrantib`); config default falls back to SQLite; `.env.example` defaults to
SQLite. Tests use MySQL (`phpunit.xml`). Engine: InnoDB implied by foreign keys.

Source: database/migrations/*.php, config/database.php, .env, .env.example, phpunit.xml

## 09.1 users

| Column | Type | Null | Key | Default | Note |
|--------|------|------|-----|---------|------|
| user_id | unsignedInteger | NO | PK AI | — | |
| username | varchar(50) | YES | UNI | — | nullable after 2026_11_16_000000 |
| email | varchar(255) | YES | UNI | — | nullable after 2026_11_16_000000 |
| password_hash | varchar(255) | YES | | — | nullable after 2026_11_16_000000 |
| role | enum('super_admin','admin','warga') | NO | | 'warga' | |
| email_verified_at | timestamp | YES | | — | added 2026_10_25_000007 |
| user_type | varchar(50) | NO | | 'warga' | added 2026_10_30_010026 |
| user_type_color | varchar(20) | NO | | '#6366f1' | added 2026_10_30_010026 |
| full_name | varchar(255) | YES | | — | added 2026_11_16_000000 |
| phone_number | varchar(25) | YES | UNI | — | added 2026_11_16_000000 |
| created_at, updated_at | timestamp | NO | | — | |

Source: 0001_01_01_000000_create_users_table, 0001...007, 0001...026, 0001...000, 2026_11_16_000000_add_warga_fields_to_users

## 09.2 categories / sub_categories

categories: category_id unsignedInteger PK AI; name varchar(50) UNIQUE;
updated_at timestamp nullable (2026_10_29_011052); created_at timestamp
(2026_11_10_022540). Migration `2026_11_10_021815_add_timestamps_to_categories`
is empty (no-op).

sub_categories: sub_category_id unsignedInteger PK AI; category_id unsignedInteger
FK → categories(category_id) ON DELETE CASCADE; name varchar(100) UNIQUE; no
timestamps (`$timestamps = false` on model).

Source: 2026_10_25_000001/002, 2026_10_29_011052, 2026_11_10_022540

## 09.3 reports

| Column | Type | Null | Key | Default | Note |
|--------|------|------|-----|---------|------|
| report_id | unsignedInteger | NO | PK AI | — | |
| reference_code | varchar(20) | NO | UNI | — | extended 12→20 (2026_11_16_000002) |
| title | varchar(50) | NO | | — | |
| description | text | NO | | — | |
| category_id | unsignedInteger | NO | FK | — | → categories ON DELETE CASCADE |
| sub_category_id | unsignedBigInteger | YES | FK | — | → sub_categories CASCADE; was NOT NULL, made nullable 2026_11_20_010938 + type change |
| status | enum('pending','resolved','rejected') | NO | | 'pending' | |
| reporter_name | varchar(100) | NO | | — | |
| reporter_phone_number | varchar(20) | YES | | — | |
| reporter_location | text | YES | | — | made nullable 2026_11_16_000003 |
| reporter_rt | tinyInteger | NO | | — | |
| latitude | decimal(9,6) | YES | | — | |
| longitude | decimal(9,6) | YES | | — | |
| boosts | integer | NO | | 0 | |
| assigned_to | unsignedInteger | YES | FK | — | → users(user_id) ON DELETE SET NULL |
| submitted_at | timestamp | NO | | — | never set by ReportsController@store |
| resolved_at | timestamp | YES | | — | |
| resolution_note | text | YES | | — | |
| created_at, updated_at | timestamp | NO | | useCurrent | updated_at useCurrentOnUpdate |

Note: `reports.store` never sets `submitted_at` though column is NOT NULL —
insert fails under strict mode unless default supplied. [16-known-issues.md]

Source: 2026_10_25_000003, 2026_11_16_000002, 2026_11_16_000003, 2026_11_20_010938
## 09.4 report_media / report_comments / report_activity

report_media: media_id unsignedInteger PK AI; report_id unsignedInteger FK →
reports(report_id) ON DELETE CASCADE; media_url text; media_type varchar(20);
uploaded_at timestamp. No timestamps on model.

report_comments: comment_id unsignedInteger PK AI; report_id unsignedInteger FK
cascade; user_id unsignedInteger FK → users(user_id) ON DELETE CASCADE; body
text; created_at timestamp. No timestamps on model.

report_activity: activity_id unsignedInteger PK AI; report_id unsignedInteger FK
cascade; user_id unsignedInteger nullable FK → users ON DELETE SET NULL;
action varchar(50); old_value text nullable; new_value text nullable;
created_at timestamp nullable (added 2026_11_19_182124). No timestamps on model.

## 09.5 email_verifications / user_tags / rts / new_residence_reports

email_verifications: otp_id unsignedInteger PK AI; email varchar(255) (index);
otp_code varchar(6); expires_at timestamp; used_at timestamp nullable;
created_at timestamp. No timestamps on model. Table name `email_verifications`,
model `OtpVerification`.

user_tags: tag_id unsignedInteger PK AI; name varchar(50) UNIQUE; color varchar(20)
default '#6366f1'; timestamps. Model `$casts` datetime for timestamps.

rts: rt_id unsignedInteger PK AI; rt_number varchar(10) UNIQUE; head_name
varchar(50); population unsignedInteger default 0; reports_reported unsignedInteger
default 0; report_type enum('category','subcategory') default 'category';
timestamps.

new_residence_reports: new_residence_id unsignedInteger PK AI; user_id unsignedInteger
FK → users(user_id) ON DELETE CASCADE; nik varchar(16); nama varchar(100);
nomor_telepon varchar(20); alamat text; status enum('pending','resolved','rejected')
default 'pending'; created_at/updated_at timestamp useCurrent / useCurrentOnUpdate.

## 09.6 Framework tables

| Table | Purpose | Source migration |
|-------|---------|------------------|
| password_reset_tokens | password broker tokens | 0001_01_01_000000_create_users_table |
| sessions | database session driver | 0001_01_01_000000_create_users_table |
| cache | database cache driver | 0001_01_01_000001_create_cache_table |
| jobs | database queue driver | 0001_01_01_000002_create_jobs_table |
| migrations | migration tracker | framework |

No custom queues/jobs classes; no scheduled tasks.

## 09.7 ERD (mermaid)

```mermaid
erDiagram
    users ||--o{ reports : "assigned_to -> user_id (set null)"
    users ||--o{ report_comments : "user_id -> user_id (cascade)"
    users ||--o{ RepsActivity : "user_id -> user_id (set null)"
    users ||--o{ new_residence_reports : "user_id -> user_id (cascade)"
    categories ||--o{ sub_categories : "category_id (cascade)"
    categories ||--o{ reports : "category_id (cascade)"
    sub_categories ||--o{ reports : "sub_category_id (cascade)"
    reports ||--o{ report_media : "report_id (cascade)"
    reports ||--o{ report_comments : "report_id (cascade)"
    reports ||--o{ RepsActivity : "report_id (cascade)"
    user_tags }o--|| users : "apply updates user_type/color (no FK)"
```

Note: `user_tags` → `users` is **not a real foreign key** — `UserTagController@apply`
updates `users.user_type`/`user_type_color` directly; no DB constraint exists.

Source: database/migrations/*.php

## 09.8 Migration notes / anomalies

- `2026_11_10_021815_add_timestamps_to_categories`: empty `up()`/`down()` (no-op).
- `2026_10_30_010026_add_user_type_columns` and `2026_10_30_020001_add_user_type_columns`
  are duplicates; both are guarded with `Schema::hasColumn` so re-running is safe.
- `reports.reference_code`: varchar(12) → varchar(20).
- `reports.sub_category_id`: unsignedInteger NOT NULL → unsignedBigInteger nullable.
- `reports.reporter_location`: text NOT NULL → nullable.
- `users`: username/email/password_hash made nullable; full_name + phone_number
  (unique) added; model allows null email/password for warga accounts.
- `categories`: timestamps added in two separate migrations; one migration is
  empty.
- `email_verifications` table has index on `email` only.
- Soft deletes: none used anywhere (`softDeletes` never appears in migrations).

