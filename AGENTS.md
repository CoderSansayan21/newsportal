<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

# Ellsiax News: project guide for AI/dev contributors

News website (internship assignment). Laravel + Inertia + React (JSX, no TS, no SSR) + Tailwind (mobile-first) + MySQL 8. Tests: Pest.
Run: `php artisan serve`, `npm run dev`. Check: `./vendor/bin/pint` and `php artisan test`.
Dev admin: admin@ellsiax.test / Admin@12345 (seeded). DB reset: `php artisan migrate:fresh --seed`.

## Architecture rules
- Controller (thin) -> FormRequest (validate + authorize) -> Service (app/Services) -> Model (relations + scopes).
- Enums in app/Enums (Role, ArticleStatus, CommentStatus). No magic strings.
- Models use `$fillable`; never mass-assign `role` / `is_active`.
- Public visibility only via `Article::published()` and `Comment::approved()`.
- FKs: category/author `restrictOnDelete`; article children cascade; unique slug; favourites unique(user_id, article_id). Multi-table writes in `DB::transaction`.
- Admin routes: `['auth','admin']`, prefix `/admin`, names `admin.*`.
- Frontend: Layouts/ (PublicLayout, AdminLayout), Components/, Pages/{Public,Admin}. Use `useForm`, `route()`, Breeze inputs. Article body = Markdown via `Components/Markdown.jsx` (no raw HTML).
- Images via `ImageService` (WebP + thumb). Use `$article->image_url` / `thumb_url`.
- Mobile-first, 375/768/1024/1440, touch targets >= 44px, visible focus, labels on inputs, alt text.

## Code rules
Minimal, clean code. No unused packages/dead code/duplication. Escape output, Eloquent only (no raw SQL with user input), CSRF, validate uploads, throttle public forms. Add Pest tests (incl. edge cases) for new behaviour. Commit per task: `feat(Txx): ...`.

## Done
T01-T13: setup, migrations, models, factories/seeders, layouts, ArticleService, ImageService, Markdown, admin middleware, dashboard, Articles CRUD.

## Remaining (in order)
- T14-T16 Admin CRUD: categories (block delete if articles), tags, authors. T17 tests.
- T18-T22 Public: home (featured, breaking, latest, trending, popular), TrendingService (article_daily_views, session-deduped views), news details (author, related by shared tags, in-article gallery), latest/category/breaking/trending pages (cursor pagination), search (FULLTEXT on MySQL, LIKE fallback). T23 tests.
- T24-T28 Users: register/login (default role user), comments (pending until approved), favourites, newsletter (idempotent), share buttons (Facebook, X, WhatsApp, copy link). T29 tests.
- T30-T32 Videos (YouTube ID), gallery (+ article gallery), banners.
- T33-T38 Pages (about/privacy/terms, Markdown), FAQ, settings (site name, contact, socials, GA id), contact form + admin messages, comment moderation, user management.
- T39-T42 SEO/perf: server-side meta/OG in app.blade.php, sitemap.xml, robots.txt, GA from settings, caching.
- T43-T44 Security: reCAPTCHA rule on login/register/contact/comment/newsletter, throttling, headers.
- T45-T47 Responsive pass, tests green, README (setup, admin login, technical decisions).

## Definition of done
Admin publishes article -> shows on home -> category -> details -> search; works on mobile; `pint` clean; `php artisan test` green.

## Public site rules (T18-T23)
- Pages in resources/js/Pages/Public using PublicLayout; props are resource-shaped arrays (id, title, slug, excerpt, thumb_url, image_url, category, author, published_at), never whole models.
- Only Article::published() content is ever public; draft and scheduled must never appear (404 on details).
- Eager load relations (no N+1). SEO-friendly slug URLs.
- Mobile-first (375/768/1024/1440), no horizontal scroll, touch targets >= 44px, visible focus, alt text, lazy images with width/height or aspect-ratio.

## Task protocol
After each task: run ./vendor/bin/pint and php artisan test, fix failures, update docs/PROGRESS.md, then STOP and report in under 15 lines (files changed, how to verify in the browser, suggested commit message). Never run git commands. Wait for "next".