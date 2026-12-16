# 11 — Integrations

## Mail (OTP only)

- Mailer: `OtpMail` (`app/Mail/OtpMail.php`), view `emails.otp`,
  subject "Kode OTP Verifikasi - SapaTrantib".
- Sent from: `AdminRegisterController@store`, `OtpController@request`,
  `otp/resend` closure (web.php).
- Transport config: `config/mail.php`; `.env` uses `MAIL_MAILER=smtp`,
  `MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025` (local dev, e.g. Mailpit).
- `.env.example` defaults to `MAIL_MAILER=log`, port 2525.
- Mail sending failures are caught (`\Throwable`) and reported via `report()`
  — registration flow continues even if mail fails.
- No mail queues, no markdown mail classes, no notification classes.

Source: app/Mail/OtpMail.php, config/mail.php, .env, .env.example

## File storage

- Disks: `local` (storage/app/private), `public` (storage/app/public,
  URL `APP_URL/storage`), `s3` (AWS keys configured but empty in .env).
- Report images: `store('reports', 'public')` → `storage/app/public/reports/`,
  served via `asset('storage/...')`.
- API media uploads: `store('media', 'public')`; deletes old file on
  replace/delete via `Storage::disk('public')`.
- No `public/storage` symlink committed (gitignored); Laravel registers a
  fallback `storage/{path}` route in local env.

Source: config/filesystems.php, ReportsController.php, RepsMediaController.php

## Broadcasting

- `BROADCAST_CONNECTION=log`, optional `@laravel/multiplex` package declared
  (optional dependency, not used in code).
- No events, listeners, channels, or WebSocket usage found.

Source: .env, channels.php does not exist, package.json

## Third-party services (configured, unused / empty credentials)

| Service | Config | Env keys | Used in code? |
|---------|--------|----------|---------------|
| AWS SES/S3 | `config/services.php` `ses`, `config/filesystems.php` `s3` | AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION, AWS_BUCKET | No (all empty in .env) |
| Postmark | `services.postmark` | POSTMARK_API_KEY | No |
| Resend | `services.resend` | RESEND_API_KEY | No |
| Slack | `services.slack.notifications` | SLACK_BOT_USER_OAUTH_TOKEN, SLACK_BOT_USER_DEFAULT_CHANNEL | No |

No SDKs (Stripe, etc.) installed; no webhook endpoints; no external API calls
from the application code (axios in `report-index.blade.php` calls the local
`/api/subcategories` endpoint only).

Source: config/services.php, composer.json
