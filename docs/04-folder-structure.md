# 04 — Folder Structure

Annotated tree of the application code (vendor/, node_modules/, build output,
storage/framework caches excluded).

```
sapa-trantib/
├── composer.json              # Laravel 13.17, PHP ^8.3, Pest/Pint dev deps
├── .env.example               # Env template (sqlite default)
├── .env                       # Local env (MySQL sapatrantib, ignored by git)
├── artisan                    # Artisan CLI entrypoint
├── bootstrap/
│   ├── app.php                # Route/middleware/exception config (no Kernel.php)
│   ├── providers.php          # [AppServiceProvider]
│   └── cache/                 # framework bootstrap caches
├── config/                    # app, auth, cache, database, filesystems, logging,
│                              # mail, queue, services, session
├── database/
│   ├── migrations/            # 20 migrations (users, categories, sub_categories,
│   │                          # reports, report_media, report_comments,
│   │                          # report_activity, email_verifications, user_tags,
│   │                          # rts, new_residence_reports + alterations)
│   ├── factories/             # UserFactory, ReportFactory (ReportFactory references
│   │                          # nonexistent App\Models\Report)
│   └── seeders/               # DatabaseSeeder, ReportSeeder (empty)
├── app/
│   ├── Http/
│   │   ├── Controllers/       # 17 controllers (incl. base abstract Controller)
│   │   │   ├── Auth/          # AdminLogin, AdminRegister, WargaLogin, WargaRegister
│   │   │   ├── ReportsController
│   │   │   ├── RepsController (/api/reps JSON resource)
│   │   │   ├── CatController, SubCatController, RTController
│   │   │   ├── RepsMediaController, RepsCommentController, RepsActivityController
│   │   │   ├── StatRepsController, UserController (/api/users JSON resource)
│   │   │   ├── UserManagementController, UserTagController, OtpController
│   │   │   └── Controller.php (abstract, empty)
│   │   ├── Middleware/        # VerifyCsrfToken only
│   │   └── Requests/          # StoreReportRequest, UpdateReportRequest (unused)
│   ├── Mail/                  # OtpMail
│   ├── Models/                # 11 Eloquent models
│   ├── Policies/              # ReportPolicy (references nonexistent App\Models\Report)
│   └── Providers/             # AppServiceProvider (binds RateLimiter singleton)
├── helpers/                   # empty directory
├── routes/
│   ├── web.php                # UI + form routes + /api/* JSON resources
│   ├── api.php                # POST /otp/request, POST /otp/verify
│   └── console.php            # `inspire` command only
├── resources/
│   ├── views/                 # 33 Blade views (all extend layout.app)
│   ├── css/app.css            # Tailwind @import + theme
│   └── js/app.js              # empty
├── public/
│   ├── build/                 # Vite build output (gitignored)
│   └── images/                # login-bg.jpg, landing-report.jpg
├── tests/
│   ├── Unit/ExampleTest.php   # only test (true is true)
│   ├── TestCase.php
│   └── Pest.php
├── phpunit.xml                # Pest/PHPUnit; testing env uses MySQL
└── docs/                      # this documentation
```

Source: repository listing (all files read during discovery)
