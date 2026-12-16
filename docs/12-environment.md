# 12 — Environment Variables

Every key referenced in `config/*.php` or code. `.env` (local, gitignored)
differs from `.env.example`: `DB_CONNECTION=mysql` (database `sapatrantib`),
`MAIL_MAILER=smtp`, plus `VIEW_CACHE=false`; `.env.example` defaults to
SQLite + log mailer.

Source: .env, .env.example, config/*.php

## Variables defined in .env / .env.example

| Variable | Purpose | Example (.env) | Required? |
|----------|---------|----------------|-----------|
| APP_NAME | Application name | Laravel | No |
| APP_ENV | Environment | local | No |
| APP_KEY | Encryption key (app will fail without) | base64:… | Yes |
| APP_DEBUG | Debug/error detail | true | No |
| APP_URL | Base URL | http://localhost:8000 | No |
| VIEW_CACHE | (custom, not in config) | false | No |
| APP_LOCALE | Locale | en | No |
| APP_FALLBACK_LOCALE | Fallback locale | en | No |
| APP_FAKER_LOCALE | Faker locale | en_US | No |
| APP_MAINTENANCE_DRIVER | Maintenance mode driver | file | No |
| APP_MAINTENANCE_STORE | Maintenance store (commented out) | database | No |
| BCRYPT_ROUNDS | Password hashing cost | 12 | No |
| LOG_CHANNEL | Log channel | stack | No |
| LOG_STACK | Stack channels | single | No |
| LOG_DEPRECATIONS_CHANNEL | Deprecations channel | null | No |
| LOG_LEVEL | Log level | debug | No |
| DB_CONNECTION | Database connection | mysql | Yes (for MySQL) |
| DB_HOST | DB host | 127.0.0.1 | No |
| DB_PORT | DB port | 3306 | No |
| DB_DATABASE | DB name | sapatrantib | No |
| DB_USERNAME | DB user | root | No |
| DB_PASSWORD | DB password | (empty) | No |
| SESSION_DRIVER | Session driver | database | No |
| SESSION_LIFETIME | Session minutes | 120 | No |
| SESSION_ENCRYPT | Encrypt session data | false | No |
| SESSION_PATH | Session cookie path | / | No |
| SESSION_DOMAIN | Session cookie domain | null | No |
| BROADCAST_CONNECTION | Broadcast driver | log | No |
| FILESYSTEM_DISK | Default disk | local | No |
| QUEUE_CONNECTION | Queue driver | database | No |
| CACHE_STORE | Default cache store | database | No |
| MEMCACHED_HOST | Memcached host | 127.0.0.1 | No |
| REDIS_CLIENT | Redis client | phpredis | No |
| REDIS_HOST | Redis host | 127.0.0.1 | No |
| REDIS_PASSWORD | Redis password | null | No |
| REDIS_PORT | Redis port | 6379 | No |
| MAIL_MAILER | Mail transport | smtp | No |
| MAIL_SCHEME | Mail scheme | null | No |
| MAIL_HOST | SMTP host | 127.0.0.1 | No |
| MAIL_PORT | SMTP port | 1025 | No |
| MAIL_USERNAME | SMTP user | null | No |
| MAIL_PASSWORD | SMTP pass | null | No |
| MAIL_FROM_ADDRESS | From address | hello@example.com | No |
| MAIL_FROM_NAME | From name | ${APP_NAME} | No |
| AWS_ACCESS_KEY_ID | AWS key | (empty) | No |
| AWS_SECRET_ACCESS_KEY | AWS secret | (empty) | No |
| AWS_DEFAULT_REGION | AWS region | us-east-1 | No |
| AWS_BUCKET | S3 bucket | (empty) | No |
| AWS_USE_PATH_STYLE_ENDPOINT | S3 path style | false | No |
| VITE_APP_NAME | Vite app name | ${APP_NAME} | No |

## Variables referenced only in config (defaults apply)

`APP_MAINTENANCE_STORE`, `DB_URL`, `DB_SOCKET`, `DB_CHARSET`, `DB_COLLATION`,
`DB_FOREIGN_KEYS`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_CONNECTION`,
`SESSION_TABLE`, `SESSION_STORE`, `SESSION_COOKIE`, `SESSION_SECURE_COOKIE`,
`SESSION_HTTP_ONLY`, `SESSION_SAME_SITE`, `SESSION_PARTITIONED_COOKIE`,
`DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER`,
`DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`,
`DB_CACHE_LOCK_TABLE`, `REDIS_URL`, `REDIS_USERNAME`, `REDIS_DB`,
`REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`,
`REDIS_BACKOFF_CAP`, `REDIS_CLUSTER`, `REDIS_PERSISTENT`,
`REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `REDIS_CACHE_DB`,
`MAIL_URL`, `MAIL_LOG_CHANNEL`, `MAIL_EHLO_DOMAIN`, `MAIL_SENDMAIL_PATH`,
`AWS_URL`, `AWS_ENDPOINT`, `POSTMARK_API_KEY`, `RESEND_API_KEY`,
`SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`,
`CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `MEMCACHED_PORT`,
`MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`,
`AUTH_GUARD` (default `web`), `AUTH_PASSWORD_BROKER` (default `users`),
`AUTH_MODEL` (default `App\Models\User`),
`AUTH_PASSWORD_RESET_TOKEN_TABLE` (default `password_reset_tokens`),
`AUTH_PASSWORD_TIMEOUT` (default 10800), `LOG_DAILY_DAYS`,
`LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`,
`LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`,
`LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `QUEUE_FAILED_DRIVER`.

Test-only overrides (phpunit.xml): `DB_CONNECTION=mysql`, `QUEUE_CONNECTION=sync`,
`SESSION_DRIVER=array`, `CACHE_STORE=array`, `BROADCAST_CONNECTION=null`,
`BCRYPT_ROUNDS=4`, `PULSE_ENABLED`, `TELESCOPE_ENABLED`, `NIGHTWATCH_ENABLED`.

Notes:
- `SESSION_SECURE_COOKIE` unset → session cookies not marked Secure in dev.
- `MAIL_MAILER=smtp` in .env with host 127.0.0.1:1025 (local SMTP, no
  credentials) — OTP mail fails silently if nothing listens.
- AWS credentials are empty; S3/SES unused.
