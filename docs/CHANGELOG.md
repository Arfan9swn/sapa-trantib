# Changelog — Documentation

## 2026-12-16 — Initial documentation

Complete documentation pass over the repository (branch `main`, commit fb2fc8a):

- docs/README.md — index + coverage
- docs/01-overview.md — product overview, roles, key flows
- docs/02-architecture.md — MVC flow, request lifecycle, auth flow (mermaid)
- docs/03-tech-stack.md — versions (Laravel 13, PHP 8.3+, Tailwind 4, Vite, Pest)
- docs/04-folder-structure.md — annotated directory tree
- docs/05-routing-and-pages.md — all 67 web routes + 41 API resources + 2 OTP endpoints
- docs/06-views-and-components.md — Blade layouts, views, forms
- docs/07-controllers.md — all 17 controllers, methods, validation, responses
- docs/08-models-and-relations.md — 11 Eloquent models, attributes, relations
- docs/09-database.md — 16 tables, columns, FKs, ERD (mermaid), migration notes
- docs/10-api/README.md — API conventions, two surfaces
- docs/10-api/openapi.yaml — OpenAPI 3.1 spec (43 endpoints)
- docs/10-api/endpoints.md — human-readable endpoint reference + curl
- docs/10-api/resources.md — response shapes (no JsonResource classes exist)
- docs/10-api/examples/requests.http — runnable HTTP examples
- docs/10-api/examples/payloads/ — sample JSON bodies (5 files)
- docs/11-integrations.md — mail, storage, broadcasting, third-party services
- docs/12-environment.md — all environment variables
- docs/13-artisan-and-workflows.md — Artisan, queue, scheduler, CI/CD
- docs/14-testing.md — Pest setup, how to run
- docs/15-security.md — auth, CSRF, policies, validation, gaps
- docs/16-known-issues.md — defects, tech debt, open questions
- docs/CHANGELOG.md — this file
