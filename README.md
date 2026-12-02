# News Portal

News Portal is a generic, settings-driven news site built for public reading, community interaction, editorial management, and search. The site name, contact details, social links, analytics, and optional reCAPTCHA are configured through settings and environment variables.

## Features

- Public: responsive home, latest, breaking, trending, category index and category listings, videos, gallery, article, search, FAQ, contact, and Markdown content pages.
- News: scheduled publication, featured/breaking/home placement, tags, authors, related stories, click-to-play YouTube videos, accessible galleries/lightboxes, comments, favourites, sharing, and view-based trending.
- Editorial: articles, categories, tags, authors, comments, users, banners, gallery, videos, pages, FAQs, settings, contact messages, subscribers, dashboard statistics, CSV export, safe media replacement, and an admin-panel link in the authenticated user menu.
- Marketing: server-rendered SEO metadata, canonical URLs, Open Graph/Twitter cards, JSON-LD, sitemap, robots, RSS, analytics, and settings-backed social links.

## Stack

- Laravel 13 and PHP 8.3+ for routing, validation, authorization, Eloquent, migrations, and caching.
- Inertia.js 2 with React 18 JSX for a server-routed SPA without SSR.
- MySQL 8 FULLTEXT search in production, with a safe SQLite/LIKE fallback for tests and local development.
- Intervention Image v4 for validated WebP image processing.
- Pest 5 with SQLite in-memory feature tests.

## Architecture

Controllers stay thin: `Controller -> FormRequest -> Service -> Model`. Enums represent article, comment, and user states; public scopes enforce visibility. Shared mappers shape article cards, listing services are reused by public lists and feeds, and short-lived caches are invalidated on writes.

Search uses MySQL FULLTEXT ranking with a title boost and a LIKE fallback for short/unsupported terms. Trending combines recent daily views with stable tie-breakers; related articles score shared tags before category and newest fallbacks. SEO is generated server-side in the first HTML response because this application does not use SSR.

```text
app/
  Http/{Controllers,Requests,Middleware}/
  Models/  Services/  Enums/  Rules/
database/{migrations,factories,seeders}/
resources/js/{Components,Layouts,Pages}/
resources/views/  routes/  tests/
```

Data integrity uses restrictive category/author foreign keys, cascading article children, nullable video article links, transactions for multi-table writes, unique-slug generation with race handling, and explicit admin authorization. Uploads use generated names and the public storage disk only serves `storage/app/public` through the storage link.

## Security and performance

Form Requests enforce authorization and validation; CSRF, Eloquent bindings, escaped React/Blade output, Markdown without raw HTML, safe user-content links, upload MIME/dimension limits, password hashing, reCAPTCHA, named rate limits, CSP nonces, security headers, and least-privilege Inertia props are enabled. Public data is published-only and admin routes require `auth` and `admin`.

Public queries eager-load only required data and use short TTL caches, indexed filters, cursor pagination, thumbnails, lazy/async images, a high-priority article hero image, and a lock around trending cache fills. Production static compression should be provided by the web server (gzip/Brotli).

Public media uses lazy thumbnails, click-to-play video iframes, published-only article links, and settings-backed SEO titles/canonicals. The neutral SVG favicon and shared site-name branding prevent framework branding in the browser.

## Setup

Requirements: PHP 8.3+, Composer, Node.js/npm, SQLite for tests, and MySQL 8 for production search.

```bash
composer install
npm install
copy .env.example .env       # cp on Unix
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run dev                  # development
php artisan serve
# npm run build              # production assets
```

Set `APP_NAME`, `APP_URL`, database values, `APP_TIMEZONE`, `ADMIN_EMAIL`, and `ADMIN_PASSWORD` in `.env`. The seeded admin uses those credentials. Set both `RECAPTCHA_SITE_KEY` and `RECAPTCHA_SECRET` to enable reCAPTCHA; leave both empty to disable it. Configure the remaining site values in the admin settings screen.

Run the suite with `php artisan test`; formatting is checked with `./vendor/bin/pint --test`. The repository currently contains 126 feature/unit tests covering public visibility, auth, user features, content management, taxonomy, videos, gallery, categories, admin operations, security, search, uploads, caching, and performance-sensitive query paths.

## Deployment

Use `APP_ENV=production`, `APP_DEBUG=false`, a real `APP_KEY`, HTTPS, and secure database/mail credentials. Run `php artisan config:cache`, `php artisan route:cache`, and `php artisan view:cache` during deployment. There are no queued jobs or scheduled tasks in the application; if those are introduced later, run the corresponding worker/scheduler. Configure the web server for PHP, HTTPS, gzip/Brotli for static assets, and the `public` document root.

See [docs/REQUIREMENTS.md](docs/REQUIREMENTS.md) for the complete assignment traceability matrix and verification references.

## Development approach

The project was built with AI-assisted tooling under the developer's review. Code, security decisions, tests, and final verification remain the developer's responsibility.
