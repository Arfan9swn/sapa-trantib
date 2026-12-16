# 13 — Artisan and Workflows

## Artisan commands

No custom commands in `app/Console/Commands` (directory does not exist).
The only registered command is framework `inspire` (quotes), defined in
`routes/console.php`. No `schedule()` calls anywhere (no `app/Console/Kernel.php`
— Laravel 13 uses `routes/console.php` / `bootstrap/app.php`).

| Command | Source | Purpose |
|---------|--------|---------|
| `inspire` | routes/console.php:6 | Display an inspiring quote |

Standard Laravel commands available (migrate, queue:work, queue:listen,
storage:link, key:generate, config:cache, route:list, etc.).

## Queue

- Default connection: `database` (`QUEUE_CONNECTION=database`), table `jobs`
  (migration `0001_01_01_000002_create_jobs_table` exists).
- No job classes, no listeners, no mail queueing (`OtpMail` uses `Queueable`
  trait but is always sent synchronously via `Mail::to(...)->send()`).
- Failed jobs: `database-uuids`, table `failed_jobs` (config default).

Source: config/queue.php, .env, app/Mail/OtpMail.php

## Scheduler

None. No scheduled tasks defined.

## CI/CD

None. No `.github/workflows`, `.gitlab-ci.yml`, `Dockerfile`,
`docker-compose.yml`, or `Makefile` in the repository.

## Composer scripts (composer.json)

| Script | Command |
|--------|---------|
| `setup` | composer install; copy .env.example; key:generate; migrate --force; npm install; npm run build |
| `dev` | `php artisan serve` + `php artisan queue:listen --tries=1 --timeout=0` + `npm run dev` (concurrently) |
| `test` | `php artisan config:clear` then `php artisan test` (Pest) |

Dev requirements: PHP ^8.3, Composer, Node.js (npm), MySQL or SQLite.
