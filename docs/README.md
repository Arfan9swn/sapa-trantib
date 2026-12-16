# Documentation — Sapa-Trantib (Laravel)

Index of all documentation files. Every claim is traceable to a source file path
(`Source: ...` references are included throughout). Nothing here is invented —
if the code does not contain it, it is not documented. Unverified or ambiguous
items are marked `[UNCLEAR]` and listed in [16-known-issues.md](./16-known-issues.md).

## Navigation

| # | File | Purpose |
|---|------|---------|
| 01 | [01-overview.md](./01-overview.md) | Product overview, user roles, key flows |
| 02 | [02-architecture.md](./02-architecture.md) | MVC flow, request lifecycle, auth flow (mermaid) |
| 03 | [03-tech-stack.md](./03-tech-stack.md) | Laravel/PHP/Blade/Vite/MySQL versions |
| 04 | [04-folder-structure.md](./04-folder-structure.md) | Annotated directory tree |
| 05 | [05-routing-and-pages.md](./05-routing-and-pages.md) | Every web + JSON route, controller@method, middleware, views |
| 06 | [06-views-and-components.md](./06-views-and-components.md) | Blade layouts, views, forms |
| 07 | [07-controllers.md](./07-controllers.md) | Every controller method, validation, response |
| 08 | [08-models-and-relations.md](./08-models-and-relations.md) | Eloquent models, attributes, relations |
| 09 | [09-database.md](./09-database.md) | Tables, columns, indexes, FKs, ERD (mermaid) |
| 10 | [10-api/README.md](./10-api/README.md) | API conventions, base URL, auth, errors |
| 10 | [10-api/openapi.yaml](./10-api/openapi.yaml) | OpenAPI 3.1 spec for JSON endpoints |
| 10 | [10-api/endpoints.md](./10-api/endpoints.md) | Human-readable endpoint reference + curl |
| 10 | [10-api/resources.md](./10-api/resources.md) | JsonResource response shapes (none in code) |
| 10 | [10-api/examples/requests.http](./10-api/examples/requests.http) | Runnable HTTP examples |
| 10 | [10-api/examples/payloads/](./10-api/examples/payloads/) | Sample request/response JSON bodies |
| 11 | [11-integrations.md](./11-integrations.md) | Mail, storage, third-party services |
| 12 | [12-environment.md](./12-environment.md) | Environment variables |
| 13 | [13-artisan-and-workflows.md](./13-artisan-and-workflows.md) | Artisan, queue, CI/CD, deploy |
| 14 | [14-testing.md](./14-testing.md) | Test strategy, how to run |
| 15 | [15-security.md](./15-security.md) | Auth, CSRF, validation, policies |
| 16 | [16-known-issues.md](./16-known-issues.md) | TODO/FIXME, tech debt, open questions |
| — | [CHANGELOG.md](./CHANGELOG.md) | Documentation changelog |

## Coverage (at time of writing)

- Web routes: documented 65/65 (UI + form routes from routes/web.php)
- JSON API endpoints: documented 43/43 (39 `/api/*` resources + 2 `/otp/*` in routes/api.php + `/api/subcategories`)
- Controllers: documented 17/17 (incl. abstract base)
- Models: documented 11/11
- DB tables: documented 16/16
- FormRequests: documented 2/2 (StoreReportRequest, UpdateReportRequest — both unused)
- JsonResource classes: 0 (none exist; all JSON controllers return Eloquent models/arrays directly)
- Policies: 1 (ReportPolicy — references nonexistent `App\Models\Report`, unregistered, all return false)
- Artisan commands: 0 custom (`inspire` only, from framework)
- Tests: 1 unit test (tests/Unit/ExampleTest.php); no feature tests

## Source of truth

`routes/web.php`, `routes/api.php`, `app/Http/Controllers/*`, `app/Models/*`,
`database/migrations/*`, `config/*.php`, `resources/views/*.blade.php`.

## How docs were produced

Read the entire repository on branch `main` (commit fb2fc8a), ran
`php artisan route:list` (108 routes including framework `storage/*` and
`_boost/browser-logs` routes), inspected every PHP/Blade/config file listed
above. Generated 2026-12-16.