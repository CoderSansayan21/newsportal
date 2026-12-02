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
## T20 — News details page
- Status: complete
- Added published-only `/news/{article:slug}` details route with resource-shaped article props, author information, publish date and time, reading time, safe Markdown body, tags, neutral image fallback, and excerpt/body SEO description.
- Added related news ranking through a single shared-tag aggregate query with same-category/newest fallbacks; related cards exclude drafts, scheduled articles, duplicates, and the current article.
- Added accessible responsive in-article image gallery/lightbox, privacy-friendly lazy YouTube embeds, and optional author photo/initials box; category is plain text until the T21 category route exists.
- View counting calls TrendingService only for published non-HEAD requests; session de-duplication remains in the service.
- Added T20 feature coverage for visibility, props/media, related ranking/fallbacks, view counting, HEAD behavior, and bounded query count.
- Browser verification: run `php artisan serve` and `npm run dev`, open a seeded `/news/{slug}` at 375/768/1024/1440px, verify metadata, author, date/time, tags, Markdown, gallery lightbox focus/Esc, videos, and related cards; check a draft/scheduled slug returns 404.
- ./vendor/bin/pint: passed. npm run build: passed. php artisan test: passed (50 tests, 184 assertions).
## T21 — Listing pages
- Status: complete
- Added published-only Latest News, category, Breaking News, and seven-day Trending News routes using one shared `ListingController`, `ArticleListingService`, and `Public/Listing` page.
- Latest, category, and breaking listings use stable `cursorPaginate` ordering by `published_at` then `id` at 12 items per page; malformed or tampered cursors reset to the first page. Trending uses a fixed top-20 `TrendingService` result and therefore has no pagination.
- Added reusable CursorPagination controls, empty-state home link, responsive 1/2/3-column card grid, per-page Head/meta descriptions, and named Ziggy routes for public navigation, card/detail categories, home category blocks, and article links.
- Extracted shared ArticleCardMapper and reused it in HomePageService, TrendingService, RelatedArticlesService, and ArticleListingService to avoid duplicate card shaping.
- Added T21 feature coverage for published-only filtering, category isolation/404/empty state, breaking filtering, trending order, cursor next/reset behavior, and bounded queries.
- Browser verification: run `php artisan serve` and `npm run dev`, open `/latest`, `/breaking`, `/trending`, and `/category/{slug}` at 375/768/1024/1440px; verify card links, category/nav links, Next/Previous cursor navigation, empty category state, and a malformed `?cursor=` returning page one.
- ./vendor/bin/pint: passed. npm run build: passed. php artisan test: passed (55 tests, 283 assertions).
## T22 — News search
- Status: complete
- Added throttled published-only `/search?q=` with normalized terms, empty-term prompt, escaped SQLite LIKE fallback requiring every word, title-first ranking, simple pagination, invalid/out-of-range page reset, and shared ArticleCardMapper props.
- Added MySQL/MariaDB FULLTEXT MATCH/AGAINST ranking with title boost, short-token fallback, and LIKE fallback when FULLTEXT has no rows; SQLite tests cover the fallback branch, while the FULLTEXT branch requires MySQL/MariaDB verification.
- Added dedicated Search page with escaped term display, noindex metadata, result messaging, latest-news empty-state link, and responsive ArticleCard grid.
- Updated PublicLayout desktop/mobile search forms with labels, submit buttons, named search route navigation, and persisted term after navigation.
- Added T22 coverage for empty/no-query behavior, title/excerpt/body matching, multi-word AND matching, visibility, special/injection-like input, long/unicode terms, pagination reset, and throttling.
- Browser verification: run `php artisan serve` and `npm run dev`, search from desktop and the mobile menu using normal, empty, multi-word, Unicode, wildcard, and SQL-looking terms; verify `/search` noindex metadata, result navigation, draft exclusion, and 429 throttling. On MySQL/MariaDB, verify MATCH ranking and short/stopword fallback against the existing FULLTEXT index.
- ./vendor/bin/pint: passed. npm run build: passed. php artisan test: passed (61 tests, 313 assertions).
- Follow-up: fixed MySQL 1064 errors by omitting the unsupported `ESCAPE` clause on MySQL/MariaDB and retaining explicit `ESCAPE '\\'` only for other drivers; LIKE bindings now escape backslash before `%` and `_`. Focused SQL-shape and literal-character tests added.
## T23 — Public site review, hardening and tests

- Status: complete
- Reviewed the public home, details, listing, trending, search, layout, header, and footer flows for published-only visibility, invalid cursors, empty states, view de-duplication, scheduled publication timing, related articles, query bounds, responsive layout, and accessibility.
- Fixed the public footer and navigation so they only link to routes that exist, and added visible focus states to public navigation controls.
- Updated `ContentSeeder` to upsert varied `article_daily_views` rows for published articles across the last seven days, making seeded trending data idempotent and non-empty.
- Confirmed the required article indexes exist: unique slug, status/published_at, category_id, is_featured, and is_breaking; no migration was needed.
- Added public hardening coverage for empty home/trending states, related-article isolation, scheduled publication boundaries, and per-session view counting.
- Verification: `npm run build`, `./vendor/bin/pint --dirty --format agent`, and `php artisan test` passed (69 tests, 357 assertions).
- Manual verification: run `php artisan migrate:fresh --seed`, start `php artisan serve` and `npm run dev`, then check home, `/latest`, `/category/{slug}`, `/breaking`, `/trending`, `/search?q=...`, and `/news/{slug}` at mobile and desktop widths.

## T24 — User features

- Status: complete
- Added role-safe registration, admin/user login redirects, disabled-account rejection, and responsive auth branding from the shared `appName` prop.
- Added public account navigation, favourites toggle/page, published-only approved comments with pending submission flow, relative comment times, and accessible social share/copy controls.
- Added throttled newsletter subscription with normalized unique emails, race-safe duplicate handling, and inline footer feedback.
- Added feature coverage for registration/login, inactive users, comments, published visibility, favourites, newsletter validation/duplicates, and details-page props.
- Verification: run `npm run build`; run Pest with the testing SQLite environment (`78 tests, 421 assertions`); run `./vendor/bin/pint` in a writable checkout; manually check auth, article comments/favourites/sharing, `/account/favourites`, and the footer newsletter at 375/768/1024/1440px.

## T25 — Content pages, FAQ, contact, and settings

- Status: complete
- Added allow-listed cached site settings with transactional updates/cache invalidation, shared `site` props, dynamic site naming, social/contact/footer data, and admin settings form.
- Added published Markdown pages with cached footer links, unique slugs, admin CRUD, active ordered FAQ accordion and admin CRUD, plus public contact form with validation, honeypot protection, throttling, and settings-backed contact details.
- Added admin contact-message inbox with unread-first ordering, read-on-view, delete, unread sidebar badge, and paginated/searchable subscriber management with streamed formula-safe CSV export.
- Added T25 feature coverage for settings authorization/cache sharing, page visibility/slugs/footer invalidation, FAQ ordering/CRUD, contact validation/honeypot/admin handling, and subscriber search/delete/export.
- Verification: run `npm run build`, `./vendor/bin/pint`, and Pest with testing SQLite (`87 tests, 533 assertions`); manually check `/page/about`, `/faq`, `/contact`, admin pages/FAQs/settings/messages/subscribers, footer links, and responsive widths 375/768/1024/1440px.

## T26 — Admin operations

- Status: complete
- Added admin comment moderation with status/search filters, approve/reject/delete, bulk actions, pending sidebar badge, and published-visibility updates.
- Added safe user management with active/role filters, explicit role/active writes, self/last-active-admin protection, cascade deletion verification, and existing-session deactivation logout middleware.
- Added banner CRUD with ImageService cleanup, date-window `active()` scope, placement/sort fields, video CRUD with strict YouTube ID parsing, and gallery CRUD with image thumbnails/cleanup.
- Replaced dashboard counts with short-TTL cached stats for publication states, views, users, subscribers, comments, messages, top articles, and recent activity.
- Added T26 feature coverage: 17 tests, 109 assertions; full feature suite passes at 97 tests and 619 assertions.
- Verification: run `npm run build`, `./vendor/bin/pint`, and Pest with testing SQLite; manually check admin comments/users/banners/videos/gallery/dashboard plus public banners, article videos/gallery at 375/768/1024/1440px.

## T27 - Admin taxonomy and upload UX

- Status: complete
- Added admin Categories, Tags, and Authors CRUD with search, pagination, article counts, unique slugs, cache invalidation, FK-safe deletion, tag pivot detach, and ImageService-backed author photo lifecycle.
- Added quick-add JSON endpoints for article categories/authors/tags, searchable tag chips with keyboard creation, and reusable taxonomy list/form components.
- Added accessible ImageDropzone with client-side type/size checks and wired it to article covers, author photos, banners, and gallery items while preserving server validation and cleanup.
- Added T27 feature coverage for authorization, CRUD/slugs, deletion integrity, quick-add, validation, and author photo replacement.
- Verification: run `npm run build`, `./vendor/bin/pint`, and Pest with testing SQLite; manually check taxonomy CRUD, article quick-add/tag chips, and upload replace/remove flows at 375/768/1024/1440px.

## T28 - SEO and marketing

- Status: complete
- Added server-rendered SEO props and escaped meta tags for title, description, canonical, robots, Open Graph, Twitter, article metadata, RSS alternate link, and settings-backed default OG image.
- Added JSON-LD WebSite/SearchAction, NewsArticle, and breadcrumb schemas with safe JSON_HEX_TAG encoding; removed conflicting public client meta tags while retaining SPA title updates.
- Added cached, bounded published-only sitemap.xml, dynamic robots.txt, and a 20-item RSS feed reusing the published listing query; sitemap cache invalidates on article, category, and page writes.
- Added validated settings-backed Google Analytics with Inertia navigation page views and conditional social links in the public footer.
- Requirements covered: meta tags, Open Graph, sitemap, robots, structured data, RSS, analytics, social links.
- Verification: `npm run build`, `./vendor/bin/pint`, and `php artisan test` passed (109 tests, 688 assertions); manually check HTML source for `/`, `/latest`, `/category/{slug}`, `/news/{slug}`, `/search`, `/sitemap.xml`, `/robots.txt`, `/feed.xml`, analytics, and social links at 375/768/1024/1440px.

## T29 - Security and performance

- Status: complete
- Added conditional fail-closed Google reCAPTCHA v2 verification to contact, comments, registration, and newsletter forms with a reusable lazy-loaded React widget and documented environment keys.
- Added named login/register/public/admin/profile/password rate limiters, Inertia-friendly 429 handling, nonce-based CSP/security headers, production HSTS behavior, safe shared auth props, and route/config/view-cache compatibility.
- Hardened uploads with MIME and dimension validation, preserved generated ImageService filenames, kept Markdown free of raw HTML, added safe user-content link rel attributes, lazy/async image hints, and guarded trending cache fills with a lock.
- Added the missing contact-message read index; existing comment, daily-view, subscriber, favourites, banner, page, and FAQ indexes were verified. Production static compression remains a web-server responsibility.
- Requirements covered: reCAPTCHA, rate limiting, secure headers, XSS/SQLi/CSRF protection, upload safety, caching, lazy loading, indexes.
- Verification: `php artisan route:cache`, `config:cache`, `view:cache`, `./vendor/bin/pint`, `php artisan test` passed (115 tests, 705 assertions), and `npm run build` passed. Bundle: app JS 373.04 kB / 121.96 kB gzip; reCAPTCHA is a separate 0.98 kB / 0.55 kB gzip chunk.
- Manual verification: set both reCAPTCHA env keys and test all four forms, inspect public/admin security headers and CSP nonce, exercise 429 responses, test invalid uploads, and check responsive images at 375/768/1024/1440px.
- Follow-up hardening: public Inertia pages now expose only the authenticated user's display name; privilege and contact fields remain limited to authenticated/admin layouts, with public article prop coverage.

## T30 - Final review, cleanup, and documentation

- Status: complete
- Added the 76-row A-I requirements traceability matrix plus the generic-site J review in `docs/REQUIREMENTS.md`, and replaced the framework README with project setup, architecture, security, performance, deployment, testing, and AI-assisted development documentation.
- Removed unused framework welcome/dashboard/example test artifacts, moved admin/site seed configuration behind config files, made `.env.example` credentials and reCAPTCHA values empty, wired `APP_TIMEZONE`, and removed seeded brand/contact hardcoding.
- Added generic styled Blade error responses for 403, 404, 419, 429, and 500; kept public/admin responsive tables and media bounded; fixed the React `fetchPriority` casing and image metadata; aligned local CSP/Vite development sources to IPv4.
- Removed unused framework welcome/dashboard/example artifacts and verified-unused Sanctum, Breeze, Pail, Pao, `concurrently`, and `@laravel/multiplex` dependencies; regenerated Composer/npm lock and package-discovery metadata.
- Verification: `composer validate --no-check-publish` passed; `./vendor/bin/pint --test` passed; `php artisan test` passed (114 tests, 720 assertions); `npm run build` passed; `php artisan route:list` showed 111 named controller routes with no closures; config cache/clear, view cache, and `php artisan migrate:fresh --seed` passed.
- Manual verification: configure `.env`, run `php artisan serve` and `npm run dev`, check public/auth/admin pages at 375/768/1024/1440px, exercise seeded content and admin login, and inspect SEO/security responses.

## T31 - Recaptcha lifecycle and React warning cleanup

- Status: complete
- Reworked the Recaptcha component around a single module-level script promise, safe ready/load/error handling, StrictMode-safe widget cleanup, reset callbacks, and no-throw grecaptcha calls.
- Made the footer newsletter widget load only after email-field interaction; contact, comment, and registration widgets retain their existing form API and server validation behavior.
- Replaced camel-case `fetchPriority` DOM attributes with the React 18-safe lowercase `fetchpriority` attribute on eager hero images.
- Verification: `./vendor/bin/pint`, `php artisan test`, and `npm run build` passed; manually test with empty reCAPTCHA keys and configured Google test keys, then navigate between Inertia pages without a hard refresh.

## T32 - Admin dashboard list props

- Status: complete
- Dashboard list props now cache plain sequential arrays instead of Eloquent collections, preventing JSON objects from reaching the React dashboard on cache hits.
- Added Inertia coverage for top articles, recent comments, and recent messages across fresh and cached requests, including non-sequential article IDs; added friendly empty states for dashboard lists.
- Verification: run `./vendor/bin/pint` and `php artisan test`.

## T31 - Stability fixes (follow-up)

- Status: complete
- Removed development browser-log artifacts to stop console posts from flooding the single-threaded server.
- Revalidated sequential cached dashboard props and empty states, hardened the singleton reCAPTCHA lifecycle, and confirmed React 18 image priority attributes remain lowercase.
- Verification: run `php artisan optimize:clear`, `php artisan route:list`, `./vendor/bin/pint`, `php artisan test`, and `npm run build`.

## T33 - Settings-backed site title and favicon

- Status: complete
- Seeded a non-framework site name (`News Portal`), tagline, and description; shared site props and first-response titles now use settings with the configured app-name fallback, including admin title formatting.
- Added validated public-disk favicon upload, replacement/removal cleanup, neutral newspaper SVG fallback, settings-page controls, and neutral auth/application branding; removed the empty Laravel favicon and visible framework-name fallbacks.
- Added coverage for shared identity, fallback behavior, favicon rendering/upload lifecycle/validation, and public/auth/admin HTML branding.
- Verification: `./vendor/bin/pint`, `php artisan test`, and `npm run build` passed; run `php artisan migrate:fresh --seed` and inspect `/`, `/login`, and `/admin` in the browser.

## T33 - Remove default framework branding

- Status: complete
- The first-response title now prefers the T28 server SEO title and otherwise uses the settings site name, with `/favicon.svg` as the explicit neutral fallback; `.env.example` and seeded identity use `News Portal`.
- Removed the unused Breeze `ApplicationLogo`, replaced auth layout logos with the shared site-name text link, and confirmed no user-visible Laravel branding remains in React, Blade, or public assets.
 - Verification: run `./vendor/bin/pint`, `php artisan test`, and `npm run build`; inspect the initial HTML and navigate between public/auth/admin pages.

## T36 - Local-safe security headers

- Status: complete
- HSTS and CSP upgrade-insecure-requests are now emitted only for secure production requests; local HTTP keeps the existing nonce and all other CSP sources without HTTPS upgrades.
- Set the example local URL to http://127.0.0.1:8000 and added plain-local and secure-production header coverage.
- Verification: run `./vendor/bin/pint`, `php artisan test`, and `npm run build`; inspect headers with `php artisan serve` locally and HTTPS production configuration.

## T34 - Admin panel link in public user menu

- Status: complete
- Shared the non-sensitive `auth.user.is_admin` boolean on authenticated public pages, added the admin-first item to desktop and mobile public menus, and retained server-side admin middleware protection.
- Added menu close handling for outside clicks, Escape, and Inertia navigation; the admin layout exposes a visible View site link.
- Verification: run `./vendor/bin/pint`, `php artisan test`, and `npm run build`; manually check admin, normal-user, and guest menus at 375px and desktop widths.

## T31 - Stability fixes (final verification)
- Confirmed development browser logging artifacts are absent from Composer, vendor, providers, routes, and browser output; cleared optimized caches.
- Hardened the shared reCAPTCHA script promise for existing scripts, load failures, ready timing, StrictMode remounts, widget cleanup, and safe reset/render calls; newsletter activation remains lazy.
- Confirmed dashboard list props are sequential cached arrays with friendly empty states, local HTTP security headers do not force HTTPS, and React image priority attributes are lowercase.
- Verification: `./vendor/bin/pint`, `php artisan test` (120 tests, 825 assertions), and `npm run build` passed; `php artisan route:list` has no development logger route.

## T35 - Public videos and gallery
- Added public `/videos` and `/gallery` pages with stable paginated public services, published-only linked article props, empty states, SEO props, and sitemap entries.
- Added shared click-to-play VideoCard with lazy YouTube thumbnails, reusable article-detail videos, four latest home videos, and responsive navigation/footer links.
- Added a responsive gallery grid with lazy thumbnails, full-size accessible lightbox, Escape/arrow navigation, previous/next controls, focus trapping, captions, and published-story links.
- Added CSP permission for `i.ytimg.com`; existing `youtube-nocookie.com` frame permission remains scoped to the required host.
- Verification: `./vendor/bin/pint`, `php artisan test`, and `npm run build`; manually check `/videos`, `/gallery`, home media section, article media, pagination, lightbox keyboard controls, and responsive widths 375/768/1024/1440px.

## T33 - Final polish and public categories
- Confirmed the prior branding cleanup is complete: settings/SEO-driven titles, neutral SVG favicon, News Portal example app name, no Breeze user-facing leftovers, and no hardcoded Laravel branding in resources.
- Confirmed the prior admin-panel menu implementation is complete for desktop/mobile menus, privacy-safe `is_admin` sharing, route-change/outside/Escape closing, View site, and admin protection.
- Added public `/categories` with active categories, descriptions, published-only aggregate article counts including zero-count categories, empty state, SEO, navigation/footer links, and sitemap coverage.
- Verification: focused branding/admin/categories tests passed (16 tests, 214 assertions); run `./vendor/bin/pint`, `php artisan test`, and `npm run build`; manually check `/categories` at 375/768/1024/1440px.

