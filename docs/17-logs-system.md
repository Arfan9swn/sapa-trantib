# 17 — Log Sistem

## Ringkasan

Log sistem mencatat peristiwa penting dalam tabel `system_logs` sehingga super admin dapat meninjau aktivitas di aplikasi. Akses dibatasi pada user dengan role `super_admin` saja (bukan `admin`).

## Tabel Database

### `system_logs`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `log_id` | unsignedInteger PK | Primary key |
| `actor_user_id` | unsignedInteger, nullable, FK → users.user_id | User yang melakukan aksi (nullable jika tidak terkait user, mis. OTP) |
| `action` | string | Jenis aksi (lihat daftar di bawah) |
| `entity_type` | string, nullable | Tipe entitas terkait |
| `entity_id` | unsignedInteger, nullable | ID entitas terkait |
| `details` | longText (JSON) | Detail tambahan aksi |
| `ip_address` | string, nullable | IP pelaku |
| `user_agent` | text, nullable | User agent browser |
| `created_at` | timestamp | Waktu catatan dibuat |

### `users.last_seen_at`

Kolom tambahan `timestamp` nullable pada tabel `users`, digunakan untuk menentukan apakah user sedang online: online jika `last_seen_at` dalam 15 menit terakhir. Diperbarui setiap kali login (warga dan admin).

## Aksi yang Tercatat

| Aksi | Entitas | Di-manfaatkan dari |
|------|---------|-------------------|
| `login` | users | WargaLoginController, AdminLoginController |
| `logout` | session | Logout closure (routes/web.php) |
| `account_created` | users | WargaRegisterController, AdminRegisterController, UserManagementController |
| `otp_sent` | otp_verifications | OtpController, otp.resend closure |
| `report_created` | reports | RepsController (API), ReportsController (admin + warga) |
| `new_residence_report_created` | new_residence_reports | ReportsController::newResidenceStore |
| `comment_created` | report_comments | RepsCommentController |

Catatan ditulis via `SystemLog::record(string $action, ?string $entityType, ?int $entityId, array $details = [], ?int $actorUserId = null)`; `actor_user_id` diambil otomatis dari session `auth_user_id` jika tidak disediakan.

## Middleware & Routing

Middleware `App\Http\Middleware\EnsureSuperAdmin` terdaftar sebagai alias `super_admin` di `bootstrap/app.php`. Route log dilindungi:

```
GET /admin/logs          → LogController@index          (admin.logs.index)
GET /admin/logs/dashboard → LogDashboardController@index (admin.logs.dashboard)
```

Kedua route dalam group `middleware(['super_admin'])`. User selain `super_admin` dialihkan kembali (web) atau menerima 403 (JSON).

## Sidebar

Tautan "Log Sistem" ditambahkan ke sidebar admin dan hanya muncul jika `session('auth_user_role') === 'super_admin'`. Tautan mengarah ke `admin.logs.dashboard`.

## Dashboard

`/admin/logs/dashboard` menampilkan:

- Total akun pengguna (`users` count)
- Akun online (last_seen_at dalam 15 menit terakhir)
- Total laporan insiden (`reports` count)
- Total laporan penduduk baru (`new_residence_reports` count)
- 10 aktivitas terbaru dari `system_logs`

Halaman `/admin/logs` menampilkan daftar lengkap log dengan filter aksi, pencarian, dan rentang tanggal.

## Pengujian

`tests/Feature/LogsTest.php` mencakup:

- Penolakan akses untuk `admin` dan `warga`.
- Akses diizinkan untuk `super_admin`.
- Catatan login dan `last_seen_at` saat login warga.
- Pemakaian `SystemLog::record()`.

Jalankan:

```sh
php artisan test --filter=LogsTest
```

Sumber: `app/Models/SystemLog.php`, `app/Http/Controllers/LogController.php`, `app/Http/Controllers/LogDashboardController.php`, `app/Http/Middleware/EnsureSuperAdmin.php`, `routes/web.php`, `resources/views/logs/*.blade.php`, `resources/views/layout/sidebar.blade.php`.
