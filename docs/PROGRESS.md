# Progress

## Part 0 — Admin baseline
- Status: complete
- Verified bootstrap/app.php has one EnsureUserIsAdmin import and one admin alias registration.
- php artisan optimize:clear: passed.
- php artisan route:list --path=admin: passed; 7 admin routes.
- ./vendor/bin/pint: passed.
- php artisan test: passed (25 tests, 61 assertions).

## Part 1 — Admin article creation
- Status: complete
- Intervention Image v4 API verified in ImageService.
- GD WebP support verified by the image feature test.
- Article creation coverage and form error summary added.
- Pint: passed.
- php artisan test: passed (30 tests, 85 assertions).
## T18 — Public home page
- Status: complete
- Built the invokable HomeController and HomePageService with published-only, resource-shaped props.
- Added breaking ticker, featured hero/fallback, latest, temporary views-based trending/popular, category blocks, and active top/sidebar banners.
- Added cached navigation categories through HandleInertiaRequests (5-minute TTL; category management is not implemented yet).
- Added reusable ArticleCard variants and SectionHeading, responsive homepage layout, empty states, placeholders, metadata, and safe banner links.
- Added homepage feature coverage for empty state, visibility filtering, matching sections, category omission, inactive banners, and bounded queries.
- Browser verification: start php artisan serve and npm run dev, open /, verify seeded content at 375/768/1024/1440px, then test an empty database.
- ./vendor/bin/pint: passed. npm run build: passed. php artisan test: passed (37 tests, 102 assertions).
## T19 — TrendingService and view counting
- Status: complete
- Added cached TrendingService trending() (recent daily-view aggregate) and popular() (all-time article views), both published-only and resource-shaped.
- Added atomic daily upsert plus article view increment with per-article session de-duplication, draft/scheduled protection, and date rollover support.
- Replaced T18 temporary views ordering in HomePageService with TrendingService injection; homepage props remain unchanged.
- Added coverage for ordering/window/ties, popular ordering, cache-safe tests, session de-duplication, rollover, visibility, and homepage integration.
- Browser verification: run php artisan serve and npm run dev, open /, confirm Trending and Popular lists; view data can be seeded in article_daily_views and articles.views.
- ./vendor/bin/pint: passed. php artisan test: passed (45 tests, 131 assertions).