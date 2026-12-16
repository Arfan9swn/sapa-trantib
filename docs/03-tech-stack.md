# 03 — Tech Stack

| Layer | Technology | Version constraint | Source |
|-------|------------|--------------------|--------|
| Framework | Laravel | ^13.17 | composer.json require |
| PHP | ^8.3 (running 8.5.7) | composer.json / `php -v` | composer.json |
| Bootstrapping | bootstrap/app.php (Laravel 11+ application structure, no `app/Http/Kernel.php`) | — | bootstrap/app.php |
| Views | Blade | — | resources/views/*.blade.php |
| CSS | Tailwind CSS via `@tailwindcss/vite` | ^4.0.0 | package.json, vite.config.js, tailwind.config.js |
| Build tool | Vite | ^8.0.0 | package.json, vite.config.js |
| Fonts | Bunny Fonts (Instrument Sans, Lexend) | laravel-vite-plugin/fonts | vite.config.js |
| Charts | Chart.js (CDN, statistics view only) | 4.4.1 | resources/views/statistics/statistics.blade.php |
| HTTP client in views | axios (referenced in report-index; not in package.json) | — | [UNCLEAR] resources/views/reports/report-index.blade.php |
| Testing | Pest PHP | ^5.3 | composer.json require-dev |
| Database | MySQL (.env) / SQLite (config default, .env.example) | — | .env, config/database.php |
| Cache / Queue / Session driver | database | .env | .env |
| Mail driver | smtp (.env), log (.env.example) | — | .env |
| Broadcasting | log driver | — | .env |
| Auth | Custom session-based; Laravel `web` guard (session + Eloquent provider) | — | config/auth.php, controllers |
| API tokens | None (no Sanctum, no Passport) | — | composer.json, config/ |
| Form validation | Laravel FormRequest / inline `$request->validate()` | — | app/Http/Requests/*, controllers |
| Code style | Laravel Pint | ^1.27 | composer.json require-dev |
| Dev tools | Laravel Boost, Pail, PAO, Tinker, Collision | require-dev | composer.json |

Not present: Breeze, Jetstream, Fortify, Sanctum, Passport, Livewire, Inertia,
Vue, React, Dockerfile, docker-compose, Makefile, CI configs (no `.github`,
`.gitlab-ci.yml`).

Source: composer.json, package.json, vite.config.js, .env, .env.example, repo root listing
