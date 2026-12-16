# 14 — Testing

## Setup

- Framework: Pest PHP ^5.3 (`pestphp/pest`, `pestphp/pest-plugin-laravel`).
- Bootstrap: `tests/Pest.php` (extends `Tests\TestCase`, `expect()->toBeOne()`
  custom expectation; `RefreshDatabase` commented out).
- `tests/TestCase.php` — extends Laravel base TestCase, empty.
- `phpunit.xml` — Unit + Feature testsuites; `tests/` source coverage;
  testing env overrides: `APP_ENV=testing`, `DB_CONNECTION=mysql` (MySQL
  `laravel` DB on 127.0.0.1:3306), `QUEUE_CONNECTION=sync`,
  `SESSION_DRIVER=array`, `CACHE_STORE=array`, `BCRYPT_ROUNDS=4`,
  `PULSE/TELESCOPE/NIGHTWATCH_ENABLED=false`.

## Test files

| File | Content |
|------|---------|
| tests/Unit/ExampleTest.php | `test('that true is true', ...)` — the only test |
| tests/Pest.php | Pest bootstrap |
| tests/TestCase.php | Base test case |

No Feature tests exist. No tests for controllers, models, routes, auth, or
API endpoints. Factories/seeders exist (`UserFactory`, `ReportFactory`,
`DatabaseSeeder`, `ReportSeeder`) but `ReportFactory` references the
nonexistent `App\Models\Report` and `UserFactory` uses columns (`name`,
`password`, `remember_token`) absent from the `users` table — neither is
safe to run as-is.

## How to run

```bash
composer test
# or: php artisan test
# single file: php artisan test tests/Unit/ExampleTest.php
```

Requires a MySQL server reachable at 127.0.0.1:3306 with database `laravel`
(per phpunit.xml) unless `.env.testing` overrides are provided.

## Coverage statement

0% of application code is covered by tests. All behavior documented here is
source-verified only, not test-verified.
